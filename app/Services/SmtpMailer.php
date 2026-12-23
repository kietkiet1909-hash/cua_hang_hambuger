<?php
declare(strict_types=1);

final class SmtpMailer
{
    private string $host;
    private string $username;
    private string $password;
    private string $from;
    private string $fromName;
    private int $port;
    private string $security;

    public function __construct()
    {
        $this->host = (string)(getenv('SMTP_HOST') ?: '');
        $this->username = (string)(getenv('SMTP_USER') ?: '');
        $this->password = (string)(getenv('SMTP_PASS') ?: '');
        $this->from = (string)(getenv('MAIL_FROM') ?: '');
        $this->fromName = (string)(getenv('MAIL_FROM_NAME') ?: APP_NAME);
        $this->port = (int)(getenv('SMTP_PORT') ?: 587);
        $this->security = strtolower((string)(getenv('SMTP_SECURE') ?: 'tls'));
    }

    public function isConfigured(): bool
    {
        return $this->host !== '' && $this->username !== '' && $this->password !== '' &&
            filter_var($this->from, FILTER_VALIDATE_EMAIL) !== false;
    }

    public function sendPasswordReset(string $recipient, string $resetUrl): void
    {
        if (!$this->isConfigured() || !filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('SMTP configuration or recipient is invalid.');
        }
        if (!in_array($this->security, ['tls', 'ssl', 'none'], true)) {
            throw new RuntimeException('SMTP_SECURE must be tls, ssl, or none.');
        }

        $scheme = $this->security === 'ssl' ? 'ssl://' : 'tcp://';
        $socket = @stream_socket_client($scheme . $this->host . ':' . $this->port, $errno, $errstr, 10, STREAM_CLIENT_CONNECT, stream_context_create([
            'ssl' => ['verify_peer' => true, 'verify_peer_name' => true],
        ]));
        if (!$socket) {
            throw new RuntimeException('Could not connect to SMTP server: ' . $errstr, $errno);
        }
        stream_set_timeout($socket, 10);
        try {
            $this->expect($socket, [220]);
            $this->command($socket, 'EHLO localhost', [250]);
            if ($this->security === 'tls') {
                $this->command($socket, 'STARTTLS', [220]);
                if (!stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                    throw new RuntimeException('Could not negotiate SMTP TLS.');
                }
                $this->command($socket, 'EHLO localhost', [250]);
            }
            $this->command($socket, 'AUTH LOGIN', [334]);
            $this->command($socket, base64_encode($this->username), [334]);
            $this->command($socket, base64_encode($this->password), [235]);
            $this->command($socket, 'MAIL FROM:<' . $this->from . '>', [250]);
            $this->command($socket, 'RCPT TO:<' . $recipient . '>', [250, 251]);
            $this->command($socket, 'DATA', [354]);

            $subject = '=?UTF-8?B?' . base64_encode(APP_NAME . ' - Password reset') . '?=';
            $fromName = str_replace(["\r", "\n", '"'], ['', '', "'"], $this->fromName);
            $body = APP_NAME . "\r\n\r\nUse this secure, one-time link to reset your password. It expires in 30 minutes:\r\n" . $resetUrl . "\r\n\r\nIf you did not request this, you can ignore this message.";
            $message = "From: \"{$fromName}\" <{$this->from}>\r\nTo: <{$recipient}>\r\nSubject: {$subject}\r\nMIME-Version: 1.0\r\nContent-Type: text/plain; charset=UTF-8\r\n\r\n";
            $message .= preg_replace('/^\./m', '..', str_replace(["\r\n", "\r", "\n"], "\r\n", $body));
            if (fwrite($socket, $message . "\r\n.\r\n") === false) {
                throw new RuntimeException('Could not send SMTP message body.');
            }
            $this->expect($socket, [250]);
            $this->command($socket, 'QUIT', [221]);
        } finally {
            fclose($socket);
        }
    }

    private function command($socket, string $command, array $expected): string
    {
        if (fwrite($socket, $command . "\r\n") === false) {
            throw new RuntimeException('Could not write SMTP command.');
        }
        return $this->expect($socket, $expected);
    }

    private function expect($socket, array $expected): string
    {
        $response = '';
        do {
            $line = fgets($socket, 515);
            if ($line === false) {
                throw new RuntimeException('SMTP server closed the connection unexpectedly.');
            }
            $response .= $line;
        } while (isset($line[3]) && $line[3] === '-');

        $code = (int)substr($response, 0, 3);
        if (!in_array($code, $expected, true)) {
            throw new RuntimeException('SMTP server returned an unexpected response: ' . trim($response));
        }
        return $response;
    }
}
