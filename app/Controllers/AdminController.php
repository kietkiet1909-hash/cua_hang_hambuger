<?php
declare(strict_types=1);

final class AdminController extends Controller
{
    private function authorize(): void
    {
        AuthMiddleware::requireAdmin();
    }

    public function dashboard(): void
    {
        $this->authorize();
        try {
            $orders = new Order(Database::connection());
            $stats = ['orders' => $orders->count(), 'revenue' => $orders->revenue(), 'recent' => $orders->recent()];
        } catch (Throwable $error) {
            logError($error);
            $stats = ['orders' => 0, 'revenue' => 0, 'recent' => []];
            flash('error', __('errors.database'));
        }
        $this->view('admin/dashboard', compact('stats'));
    }

    public function products(): void
    {
        $this->authorize();
        $search = trim(inputString($_GET, 'q'));
        $page = max(1, inputInt($_GET, 'page', 1));
        $editing = null;
        try {
            $model = new Product(Database::connection());
            $totalPages = max(1, (int)ceil($model->adminCount($search) / 15));
            $page = min($page, $totalPages);
            $products = $model->adminAll($search, 15, ($page - 1) * 15);
            if (!empty($_GET['edit'])) $editing = $model->find((int)$_GET['edit']);
        } catch (Throwable $error) {
            logError($error);
            $products = [];
            $totalPages = 1;
            flash('error', __('errors.database'));
        }
        $this->view('admin/products', compact('products', 'search', 'editing', 'page', 'totalPages'));
    }

    public function saveProduct(): void
    {
        $this->authorize();
        verifyCsrf();
        $data = [
            'id' => inputInt($_POST, 'id'),
            'name' => trim(inputString($_POST, 'name')),
            'description' => trim(inputString($_POST, 'description')),
            'price' => filter_var(inputString($_POST, 'price'), FILTER_VALIDATE_FLOAT),
            'category' => inputString($_POST, 'category'),
            'image' => inputString($_POST, 'image', 'assets/images/burger.svg'),
            'featured' => isset($_POST['featured']) ? 1 : 0,
            'active' => isset($_POST['active']) ? 1 : 0,
        ];
        if (mb_strlen($data['name']) < 2 || mb_strlen($data['name']) > 150 || $data['price'] === false || $data['price'] <= 0 || $data['price'] > 9999999999 || floor((float)$data['price']) !== (float)$data['price'] ||
            !in_array($data['category'], ['burgers', 'sides', 'drinks'], true) ||
            !preg_match('#^assets/images/[a-z0-9_-]+\.svg$#', $data['image'])) {
            flash('error', __('validation.product'));
            $this->redirect('admin-products');
        }
        try {
            (new Product(Database::connection()))->save($data);
            flash('success', __('admin.product_saved'));
        } catch (Throwable $error) {
            logError($error);
            flash('error', __('errors.database'));
        }
        $this->redirect('admin-products');
    }

    public function deleteProduct(): void
    {
        $this->authorize();
        verifyCsrf();
        try {
            (new Product(Database::connection()))->delete(inputInt($_POST, 'id'));
            flash('success', __('admin.product_deleted'));
        } catch (Throwable $error) {
            logError($error);
            flash('error', __('admin.product_delete_error'));
        }
        $this->redirect('admin-products');
    }

    public function orders(): void
    {
        $this->authorize();
        $page = max(1, inputInt($_GET, 'page', 1));
        try {
            $model = new Order(Database::connection());
            $totalPages = max(1, (int)ceil($model->count() / 20));
            $page = min($page, $totalPages);
            $orders = $model->recent(20, ($page - 1) * 20);
        } catch (Throwable $error) {
            logError($error);
            $orders = [];
            $totalPages = 1;
            flash('error', __('errors.database'));
        }
        $this->view('admin/orders', compact('orders', 'page', 'totalPages'));
    }

    public function updateOrder(): void
    {
        $this->authorize();
        verifyCsrf();
        $status = inputString($_POST, 'status');
        if (!in_array($status, ['pending', 'confirmed', 'preparing', 'completed', 'cancelled'], true)) {
            flash('error', __('admin.invalid_status'));
            $this->redirect('admin-orders');
        }
        try {
            (new Order(Database::connection()))->updateStatus(inputInt($_POST, 'id'), $status);
            flash('success', __('admin.order_updated'));
        } catch (Throwable $error) {
            logError($error);
            flash('error', __('errors.database'));
        }
        $this->redirect('admin-orders');
    }

    public function users(): void
    {
        $this->authorize();
        $search = trim(inputString($_GET, 'q'));
        $page = max(1, inputInt($_GET, 'page', 1));
        try {
            $model = new User(Database::connection());
            $totalPages = max(1, (int)ceil($model->adminCount($search) / 20));
            $page = min($page, $totalPages);
            $users = $model->adminAll($search, 20, ($page - 1) * 20);
        } catch (Throwable $error) {
            logError($error);
            $users = [];
            $totalPages = 1;
            flash('error', __('errors.database'));
        }
        $this->view('admin/users', compact('users', 'search', 'page', 'totalPages'));
    }

    public function updateUserStatus(): void
    {
        $this->authorize();
        verifyCsrf();
        $active = inputString($_POST, 'active');
        if (!in_array($active, ['0', '1'], true)) {
            flash('error', __('admin.invalid_user_status'));
            $this->redirect('admin-users');
        }
        try {
            $updated = (new User(Database::connection()))->setCustomerActive(inputInt($_POST, 'id'), $active === '1');
            flash($updated ? 'success' : 'error', $updated ? __('admin.user_updated') : __('admin.user_update_error'));
        } catch (Throwable $error) {
            logError($error);
            flash('error', __('errors.database'));
        }
        $this->redirect('admin-users');
    }
}
