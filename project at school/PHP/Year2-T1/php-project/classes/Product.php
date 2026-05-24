<?php
class Product
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAllProducts($limit = 100, $offset = 0)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM products WHERE status = 'active' ORDER BY id DESC LIMIT :limit OFFSET :offset");
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getProductById($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function searchProducts($search)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM products WHERE (name LIKE ? OR description LIKE ?) AND status = 'active'");
        $stmt->execute(["%$search%", "%$search%"]);
        return $stmt->fetchAll();
    }

    public function getProductsByCategory($category)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM products WHERE category = ? AND status = 'active'");
        $stmt->execute([$category]);
        return $stmt->fetchAll();
    }

    public function createProduct($data)
    {
        $sql = "INSERT INTO products (name, description, price, stock, category, image, status) VALUES (?, ?, ?, ?, ?, ?, 'active')";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            $data['name'],
            $data['description'],
            $data['price'],
            $data['stock'],
            $data['category'],
            $data['image']
        ]);
    }

    public function updateProduct($id, $data)
    {
        $sql = "UPDATE products SET name = ?, description = ?, price = ?, stock = ?, category = ?, image = ? WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            $data['name'],
            $data['description'],
            $data['price'],
            $data['stock'],
            $data['category'],
            $data['image'],
            $id
        ]);
    }

    public function deleteProduct($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM products WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function getProductCount()
    {
        $stmt = $this->pdo->query("SELECT COUNT(*) as count FROM products WHERE status = 'active'");
        return $stmt->fetch()['count'];
    }
}
