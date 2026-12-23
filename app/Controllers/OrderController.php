<?php
declare(strict_types=1);

final class OrderController extends Controller
{
    public function cartAction(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit;
        }
        verifyCsrf();
        $cart = $_SESSION['cart'] ?? [];
        $action = inputString($_POST, 'action');
        $id = inputInt($_POST, 'product_id');
        if ($action === 'add' && $id > 0) {
            $quantity = max(1, inputInt($_POST, 'quantity', 1));
            $cart[$id] = min(20, (int)($cart[$id] ?? 0) + $quantity);
            flash('success', __('cart.added'));
        } elseif ($action === 'update') {
            foreach ((array)($_POST['quantity'] ?? []) as $productId => $quantity) {
                if (!is_string($productId) || !is_string($quantity)) continue;
                $productId = filter_var($productId, FILTER_VALIDATE_INT);
                $quantity = filter_var($quantity, FILTER_VALIDATE_INT);
                if ($productId === false || $quantity === false) continue;
                if ($quantity < 1) unset($cart[$productId]);
                elseif ($quantity <= 20) $cart[$productId] = $quantity;
            }
            flash('success', __('cart.updated'));
        } elseif ($action === 'remove' && $id > 0) {
            unset($cart[$id]);
        }
        $_SESSION['cart'] = $cart;
        redirectBack('cart');
    }

    public function cart(): void
    {
        $lines = [];
        $total = 0;
        try {
            $db = Database::connection();
            $model = new Product($db);
            foreach ($_SESSION['cart'] ?? [] as $id => $quantity) {
                $product = $model->find((int)$id);
                if (!$product || !$product['active']) {
                    unset($_SESSION['cart'][$id]);
                    continue;
                }
                $product['quantity'] = (int)$quantity;
                $product['line_total'] = (int)$product['price'] * (int)$quantity;
                $total += $product['line_total'];
                $lines[] = $product;
            }
        } catch (Throwable $error) {
            logError($error);
            flash('error', __('errors.database'));
        }
        $this->view('pages/cart', compact('lines', 'total'));
    }

    public function checkout(): void
    {
        $cart = $_SESSION['cart'] ?? [];
        $errors = [];
        if (!$cart) {
            flash('error', __('cart.empty'));
            $this->redirect('menu');
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrf();
            try {
                $id = (new OrderService(new Order(Database::connection())))->place($_POST, $cart);
                unset($_SESSION['cart']);
                $_SESSION['last_order_id'] = $id;
                $this->redirect('order-success');
            } catch (InvalidArgumentException|DomainException $error) {
                $errors[] = $error->getMessage();
            } catch (Throwable $error) {
                logError($error);
                $errors[] = __('errors.database');
            }
        }
        $summary = [];
        $total = 0;
        try {
            $products = new Product(Database::connection());
            foreach ($cart as $productId => $quantity) {
                $product = $products->find((int)$productId);
                if (!$product || !$product['active']) {
                    unset($_SESSION['cart'][$productId]);
                    continue;
                }
                $lineTotal = (int)$product['price'] * (int)$quantity;
                $total += $lineTotal;
                $summary[] = ['name' => $product['display_name'], 'quantity' => (int)$quantity, 'line_total' => $lineTotal];
            }
        } catch (Throwable $error) {
            logError($error);
            $errors[] = __('errors.database');
        }
        if (!$summary && !$errors) {
            flash('error', __('cart.empty'));
            $this->redirect('menu');
        }
        $this->view('pages/checkout', compact('errors', 'summary', 'total'));
    }

    public function success(): void
    {
        $id = (int)($_SESSION['last_order_id'] ?? 0);
        if (!$id) $this->redirect('home');
        try {
            $order = (new Order(Database::connection()))->find($id);
        } catch (Throwable $error) {
            logError($error);
            $order = null;
        }
        unset($_SESSION['last_order_id']);
        $this->view('pages/order-success', compact('order'));
    }
}
