<?php
declare(strict_types=1);

abstract class Controller
{
    protected function view(string $name, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $viewFile = ROOT_PATH . '/resources/views/' . $name . '.php';
        if (!is_file($viewFile)) {
            throw new RuntimeException('View not found.');
        }
        ob_start();
        try {
            require $viewFile;
            $content = ob_get_clean();
        } catch (Throwable $error) {
            ob_end_clean();
            throw $error;
        }
        require ROOT_PATH . '/resources/views/layouts/header.php';
        echo $content;
        require ROOT_PATH . '/resources/views/layouts/footer.php';
    }

    protected function redirect(string $route, array $params = []): never
    {
        header('Location: ' . url($route, $params), true, 303);
        exit;
    }
}
