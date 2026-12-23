<?php
declare(strict_types=1);

return [
    'home' => [PageController::class, 'home'],
    'menu' => [PageController::class, 'menu'],
    'about' => [PageController::class, 'about'],
    'language' => [PageController::class, 'language'],
    'register' => [AuthController::class, 'register'],
    'login' => [AuthController::class, 'login'],
    'logout' => [AuthController::class, 'logout'],
    'profile' => [AuthController::class, 'profile'],
    'forgot-password' => [AuthController::class, 'forgotPassword'],
    'reset-password' => [AuthController::class, 'resetPassword'],
    'cart' => [OrderController::class, 'cart'],
    'cart-action' => [OrderController::class, 'cartAction'],
    'checkout' => [OrderController::class, 'checkout'],
    'order-success' => [OrderController::class, 'success'],
    'admin' => [AdminController::class, 'dashboard'],
    'admin-products' => [AdminController::class, 'products'],
    'admin-product-save' => [AdminController::class, 'saveProduct'],
    'admin-product-delete' => [AdminController::class, 'deleteProduct'],
    'admin-orders' => [AdminController::class, 'orders'],
    'admin-order-status' => [AdminController::class, 'updateOrder'],
    'admin-users' => [AdminController::class, 'users'],
    'admin-user-status' => [AdminController::class, 'updateUserStatus'],
    '404' => [PageController::class, 'notFound'],
];
