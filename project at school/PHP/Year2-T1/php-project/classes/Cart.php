<?php
class Cart
{
    private $sessionKey = 'shopping_cart';

    public function __construct()
    {
        if (!isset($_SESSION[$this->sessionKey])) {
            $_SESSION[$this->sessionKey] = [];
        }
    }

    public function addItem($productId, $quantity = 1, $price = 0, $name = '')
    {
        if (isset($_SESSION[$this->sessionKey][$productId])) {
            $_SESSION[$this->sessionKey][$productId]['quantity'] += $quantity;
        } else {
            $_SESSION[$this->sessionKey][$productId] = [
                'product_id' => $productId,
                'quantity' => $quantity,
                'price' => $price,
                'name' => $name
            ];
        }
    }

    public function removeItem($productId)
    {
        unset($_SESSION[$this->sessionKey][$productId]);
    }

    public function updateQuantity($productId, $quantity)
    {
        if (isset($_SESSION[$this->sessionKey][$productId])) {
            if ($quantity <= 0) {
                $this->removeItem($productId);
            } else {
                $_SESSION[$this->sessionKey][$productId]['quantity'] = $quantity;
            }
        }
    }

    public function getItems()
    {
        return $_SESSION[$this->sessionKey];
    }

    public function getItemCount()
    {
        $count = 0;
        foreach ($_SESSION[$this->sessionKey] as $item) {
            $count += $item['quantity'];
        }
        return $count;
    }

    public function getTotal()
    {
        $total = 0;
        foreach ($_SESSION[$this->sessionKey] as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return $total;
    }

    public function clear()
    {
        $_SESSION[$this->sessionKey] = [];
    }

    public function isEmpty()
    {
        return empty($_SESSION[$this->sessionKey]);
    }
}
