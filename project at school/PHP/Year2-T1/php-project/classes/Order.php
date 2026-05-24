<?php
class Order
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function createOrder($userId, $cartItems, $shippingInfo)
    {
        $totalAmount = 0;
        foreach ($cartItems as $item) {
            $totalAmount += $item['price'] * $item['quantity'];
        }

        $sql = "INSERT INTO orders (user_id, total_amount, status, shipping_address, created_at) VALUES (?, ?, 'pending', ?, NOW())";
        $stmt = $this->pdo->prepare($sql);

        if ($stmt->execute([$userId, $totalAmount, json_encode($shippingInfo)])) {
            $orderId = $this->pdo->lastInsertId();

            // Add order items
            foreach ($cartItems as $item) {
                $this->addOrderItem($orderId, $item['product_id'], $item['quantity'], $item['price']);
            }

            return $orderId;
        }
        return false;
    }

    private function addOrderItem($orderId, $productId, $quantity, $price)
    {
        $sql = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$orderId, $productId, $quantity, $price]);
    }

    public function getOrderById($orderId)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM orders WHERE id = ?");
        $stmt->execute([$orderId]);
        return $stmt->fetch();
    }

    public function updateOrderStatus($orderId, $status)
    {
        $sql = "UPDATE orders SET status = ?, updated_at = NOW() WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$status, $orderId]);
    }

    public function getOrdersByUser($userId)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function getAllOrders()
    {
        $stmt = $this->pdo->query("SELECT * FROM orders ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public function getOrderItems($orderId)
    {
        $stmt = $this->pdo->prepare("SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    }

    public function getOrderCount()
    {
        $stmt = $this->pdo->query("SELECT COUNT(*) as count FROM orders");
        return $stmt->fetch()['count'];
    }

    public function getTotalRevenue()
    {
        $stmt = $this->pdo->query("SELECT SUM(total_amount) as total FROM orders WHERE status != 'cancelled'");
        $result = $stmt->fetch();
        return $result['total'] ?? 0;
    }
}
