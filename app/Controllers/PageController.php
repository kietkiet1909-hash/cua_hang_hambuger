<?php
declare(strict_types=1);

final class PageController extends Controller
{
    public function home(): void
    {
        try {
            $products = (new Product(Database::connection()))->featured();
        } catch (Throwable $error) {
            logError($error);
            $products = [];
            flash('error', __('errors.database'));
        }
        $this->view('pages/home', compact('products'));
    }

    public function menu(): void
    {
        $search = trim(inputString($_GET, 'q'));
        $category = trim(inputString($_GET, 'category'));
        $page = max(1, inputInt($_GET, 'page', 1));
        try {
            $model = new Product(Database::connection());
            $totalPages = max(1, (int)ceil($model->countAll($search, $category) / 12));
            $page = min($page, $totalPages);
            $products = $model->all($search, $category, 12, ($page - 1) * 12);
        } catch (Throwable $error) {
            logError($error);
            $products = [];
            flash('error', __('errors.database'));
            $page = 1;
            $totalPages = 1;
        }
        $this->view('pages/menu', compact('products', 'search', 'category', 'page', 'totalPages'));
    }

    public function about(): void
    {
        $this->view('pages/about');
    }

    public function language(): void
    {
        verifyCsrf();
        $language = inputString($_POST, 'language');
        if (!setLanguage($language)) {
            flash('error', __('errors.language'));
            redirectBack();
        }
        if (currentUser()) {
            try {
                $stmt = Database::connection()->prepare('UPDATE users SET language=? WHERE id=?');
                $stmt->execute([$language, currentUser()['id']]);
                $_SESSION['user']['language'] = $language;
            } catch (Throwable $error) {
                logError($error);
                flash('error', __('errors.database'));
            }
        }
        $return = inputString($_POST, 'return');
        $parts = parse_url($return);
        if ($parts !== false && isset($parts['path'])) {
            $query = [];
            parse_str($parts['query'] ?? '', $query);
            unset($query['lang']);
            $_POST['return'] = $parts['path'] . ($query ? '?' . http_build_query($query) : '');
        }
        redirectBack();
    }

    public function notFound(): void
    {
        $this->view('errors/404');
    }
}
