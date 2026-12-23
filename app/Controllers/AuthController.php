<?php
declare(strict_types=1);

final class AuthController extends Controller
{
    public function register(): void
    {
        if (currentUser()) {
            $this->redirect('profile');
        }
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrf();
            $name = trim(inputString($_POST, 'name'));
            $email = strtolower(trim(inputString($_POST, 'email')));
            $password = inputString($_POST, 'password');
            if (mb_strlen($name) < 2 || mb_strlen($name) > 100) $errors[] = __('validation.name');
            if (strlen($email) > 190 || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = __('validation.email');
            if (strlen($password) < 10 || strlen($password) > 72 || !preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) $errors[] = __('validation.password');
            try {
                $users = new User(Database::connection());
                if (!$errors && $users->findByEmail($email)) $errors[] = __('validation.email_exists');
                if (!$errors) {
                    $users->create($name, $email, $password);
                    flash('success', __('auth.register_success'));
                    $this->redirect('login');
                }
            } catch (Throwable $error) {
                logError($error);
                $errors[] = __('errors.database');
            }
        }
        $this->view('auth/register', compact('errors'));
    }

    public function login(): void
    {
        if (currentUser()) $this->redirect('profile');
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrf();
            $email = strtolower(trim(inputString($_POST, 'email')));
            $password = inputString($_POST, 'password');
            if (strlen($email) > 190 || strlen($password) > 1024) {
                $this->view('auth/login', ['error' => __('auth.login_error')]);
                return;
            }
            try {
                $service = new AuthService(Database::connection(), new User(Database::connection()));
                if ($service->login($email, $password)) {
                    flash('success', __('auth.login_success'));
                    $this->redirect(currentUser()['role'] === 'admin' ? 'admin' : 'profile');
                }
                $error = __('auth.login_error');
            } catch (Throwable $exception) {
                logError($exception);
                $error = __('errors.database');
            }
        }
        $this->view('auth/login', compact('error'));
    }

    public function logout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit;
        }
        verifyCsrf();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], '', $params['secure'], $params['httponly']);
        }
        session_destroy();
        header('Location: ' . url('home'), true, 303);
        exit;
    }

    public function profile(): void
    {
        AuthMiddleware::requireUser();
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrf();
            try {
                $db = Database::connection();
                $userModel = new User($db);
                $name = trim(inputString($_POST, 'name'));
                $phone = trim(inputString($_POST, 'phone'));
                $language = inputString($_POST, 'language', getCurrentLanguage());
                $newPassword = inputString($_POST, 'new_password');
                if (mb_strlen($name) < 2 || mb_strlen($name) > 100) $errors[] = __('validation.name');
                if ($phone !== '' && !preg_match('/^[0-9+\s().-]{8,20}$/', $phone)) $errors[] = __('validation.phone');
                if (!isset(getAvailableLanguages()[$language])) $errors[] = __('errors.language');
                if ($newPassword !== '') {
                    $currentPassword = inputString($_POST, 'current_password');
                    $stmt = $db->prepare('SELECT password_hash FROM users WHERE id=?');
                    $stmt->execute([currentUser()['id']]);
                    if (!password_verify($currentPassword, (string)$stmt->fetchColumn())) {
                        $errors[] = __('auth.current_password_error');
                    }
                    if (strlen($newPassword) < 10 || strlen($newPassword) > 72 || !preg_match('/[A-Za-z]/', $newPassword) || !preg_match('/[0-9]/', $newPassword)) {
                        $errors[] = __('validation.password');
                    }
                }
                if (!$errors) {
                    $db->beginTransaction();
                    $userModel->updateProfile((int)currentUser()['id'], $name, $phone, $language);
                    if ($newPassword !== '') {
                        $userModel->updatePassword((int)currentUser()['id'], $newPassword);
                    }
                    $db->commit();
                    $_SESSION['user']['name'] = $name;
                    $_SESSION['user']['phone'] = $phone;
                    $_SESSION['user']['language'] = $language;
                    setLanguage($language);
                    flash('success', __('auth.profile_saved'));
                }
            } catch (Throwable $error) {
                if (isset($db) && $db->inTransaction()) $db->rollBack();
                logError($error);
                $errors[] = __('errors.database');
            }
        }
        $this->view('auth/profile', compact('errors'));
    }

    public function forgotPassword(): void
    {
        $tokenForLocal = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrf();
            $email = strtolower(trim(inputString($_POST, 'email')));
            if (strlen($email) <= 190 && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                try {
                    $token = (new AuthService(Database::connection(), new User(Database::connection())))->createResetToken($email);
                    if ($token) {
                        $mailer = new SmtpMailer();
                        if ($mailer->isConfigured()) {
                            $baseUrl = APP_URL !== '' ? APP_URL : 'http://localhost' . BASE_URL;
                            $mailer->sendPasswordReset($email, $baseUrl . '/index.php?' . http_build_query(['r' => 'reset-password', 'token' => $token]));
                        } elseif (APP_ENV === 'local') {
                            $tokenForLocal = $token;
                        }
                    }
                } catch (Throwable $error) {
                    logError($error);
                    flash('error', __('errors.email'));
                }
            }
            flash('success', __('auth.reset_requested'));
        }
        $this->view('auth/forgot-password', compact('tokenForLocal'));
    }

    public function resetPassword(): void
    {
        $token = inputString($_GET, 'token', inputString($_POST, 'token'));
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrf();
            $password = inputString($_POST, 'password');
            if (strlen($password) < 10 || strlen($password) > 72 || !preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
                $error = __('validation.password');
            } else {
                try {
                    $ok = (new AuthService(Database::connection(), new User(Database::connection())))->resetPassword($token, $password);
                    if ($ok) {
                        flash('success', __('auth.password_reset'));
                        $this->redirect('login');
                    }
                    $error = __('auth.invalid_reset');
                } catch (Throwable $exception) {
                    logError($exception);
                    $error = __('errors.database');
                }
            }
        }
        $this->view('auth/reset-password', compact('token', 'error'));
    }
}
