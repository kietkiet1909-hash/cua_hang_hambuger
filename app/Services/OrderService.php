<?php
declare(strict_types=1);

final class OrderService
{
    public function __construct(private Order $orders) {}

    public function place(array $input, array $cart): int
    {
        $name = trim(inputString($input, 'name'));
        $email = trim(inputString($input, 'email'));
        $phone = trim(inputString($input, 'phone'));
        $note = trim(inputString($input, 'note'));
        if (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
            throw new InvalidArgumentException(__('validation.name'));
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException(__('validation.email'));
        }
        if (!preg_match('/^[0-9+\s().-]{8,20}$/', $phone)) {
            throw new InvalidArgumentException(__('validation.phone'));
        }
        if (mb_strlen($note) > 500) {
            throw new InvalidArgumentException(__('validation.note'));
        }
        return $this->orders->create(compact('name', 'email', 'phone', 'note'), $cart);
    }
}
