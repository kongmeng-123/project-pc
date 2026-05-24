<?php
session_start();
require_once '../config/database.php';

// Set JSON header
header('Content-Type: application/json');

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}

try {
    // Handle Add/Update Product
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $productId = $_POST['id'] ?? null;
        $name = trim($_POST['name']);
        $description = trim($_POST['description'] ?? '');
        $price = floatval($_POST['price']);
        $stock = intval($_POST['stock'] ?? 0);
        $category = trim($_POST['category'] ?? 'Other');

        // Validate required fields
        if (empty($name) || $price <= 0) {
            echo json_encode(['success' => false, 'message' => 'Name and valid price are required']);
            exit();
        }

        // Handle image upload
        $imageName = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $fileType = $_FILES['image']['type'];

            if (in_array($fileType, $allowedTypes)) {
                $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $imageName = 'product_' . time() . '_' . uniqid() . '.' . $extension;
                $uploadPath = '../images/' . $imageName;

                // Create images directory if it doesn't exist
                if (!file_exists('../images')) {
                    mkdir('../images', 0777, true);
                }

                if (!move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                    echo json_encode(['success' => false, 'message' => 'Failed to upload image']);
                    exit();
                }
            } else {
                echo json_encode(['success' => false, 'message' => 'Invalid image type. Only JPG, PNG, GIF, and WebP allowed']);
                exit();
            }
        }

        // Update or Insert
        if ($productId) {
            // UPDATE existing product
            if ($imageName) {
                $sql = "UPDATE products SET name = ?, description = ?, price = ?, stock = ?, category = ?, image = ?, updated_at = NOW() WHERE id = ?";
                $stmt = $pdo->prepare($sql);
                $result = $stmt->execute([$name, $description, $price, $stock, $category, $imageName, $productId]);
            } else {
                $sql = "UPDATE products SET name = ?, description = ?, price = ?, stock = ?, category = ?, updated_at = NOW() WHERE id = ?";
                $stmt = $pdo->prepare($sql);
                $result = $stmt->execute([$name, $description, $price, $stock, $category, $productId]);
            }

            if ($result) {
                // Log activity
                logActivity($pdo, $_SESSION['admin_id'] ?? 1, 'update_product', 'product', $productId);

                echo json_encode([
                    'success' => true,
                    'message' => 'Product updated successfully',
                    'productId' => $productId
                ]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to update product']);
            }
        } else {
            // INSERT new product
            $sql = "INSERT INTO products (name, description, price, stock, category, image, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())";
            $stmt = $pdo->prepare($sql);
            $result = $stmt->execute([$name, $description, $price, $stock, $category, $imageName]);

            if ($result) {
                $newProductId = $pdo->lastInsertId();

                // Log activity
                logActivity($pdo, $_SESSION['admin_id'] ?? 1, 'create_product', 'product', $newProductId);

                echo json_encode([
                    'success' => true,
                    'message' => 'Product added successfully',
                    'productId' => $newProductId
                ]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to add product']);
            }
        }
    }

    // Handle DELETE
    elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE' || (isset($_GET['action']) && $_GET['action'] === 'delete')) {
        $productId = $_GET['id'] ?? null;

        if (!$productId) {
            echo json_encode(['success' => false, 'message' => 'Product ID is required']);
            exit();
        }

        // Get product image before deletion
        $stmt = $pdo->prepare("SELECT image FROM products WHERE id = ?");
        $stmt->execute([$productId]);
        $product = $stmt->fetch();

        // Delete product
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $result = $stmt->execute([$productId]);

        if ($result) {
            // Delete image file if exists
            if ($product && $product['image']) {
                $imagePath = '../images/' . $product['image'];
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
            }

            // Log activity
            logActivity($pdo, $_SESSION['admin_id'] ?? 1, 'delete_product', 'product', $productId);

            echo json_encode(['success' => true, 'message' => 'Product deleted successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to delete product']);
        }
    }

    // Handle GET single product
    elseif ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
        $productId = $_GET['id'];

        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$productId]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($product) {
            echo json_encode(['success' => true, 'product' => $product]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Product not found']);
        }
    }

    // Handle GET all products (with filters)
    elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $search = $_GET['search'] ?? '';
        $category = $_GET['category'] ?? '';
        $limit = intval($_GET['limit'] ?? 100);
        $offset = intval($_GET['offset'] ?? 0);

        $sql = "SELECT * FROM products WHERE 1=1";
        $params = [];

        if ($search) {
            $sql .= " AND (name LIKE ? OR description LIKE ?)";
            $params[] = "%$search%";
            $params[] = "%$search%";
        }

        if ($category) {
            $sql .= " AND category = ?";
            $params[] = $category;
        }

        $sql .= " ORDER BY id DESC LIMIT :limit OFFSET :offset";
        
        $stmt = $pdo->prepare($sql);
        // Bind search/category params if they exist
        $idx = 1;
        if ($search) {
            $stmt->bindValue($idx++, "%$search%");
            $stmt->bindValue($idx++, "%$search%");
        }
        if ($category) {
            $stmt->bindValue($idx++, $category);
        }
        
        // Use named parameters or position? I'll use named for LIMIT/OFFSET to be safe
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Get total count
        $countSql = "SELECT COUNT(*) as total FROM products WHERE 1=1";
        $countParams = [];

        if ($search) {
            $countSql .= " AND (name LIKE ? OR description LIKE ?)";
            $countParams[] = "%$search%";
            $countParams[] = "%$search%";
        }

        if ($category) {
            $countSql .= " AND category = ?";
            $countParams[] = $category;
        }

        $stmt = $pdo->prepare($countSql);
        $stmt->execute($countParams);
        $total = $stmt->fetch()['total'];

        echo json_encode([
            'success' => true,
            'products' => $products,
            'total' => $total,
            'limit' => $limit,
            'offset' => $offset
        ]);
    }
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}

// Helper function to log admin activities
function logActivity($pdo, $adminId, $action, $entityType, $entityId, $oldValues = null, $newValues = null) {
    try {
        $sql = "INSERT INTO activity_logs (admin_id, action, entity_type, entity_id, old_values, new_values, ip_address, user_agent, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $adminId,
            $action,
            $entityType,
            $entityId,
            $oldValues ? json_encode($oldValues) : null,
            $newValues ? json_encode($newValues) : null,
            $_SERVER['REMOTE_ADDR'] ?? null,
            $_SERVER['HTTP_USER_AGENT'] ?? null
        ]);
    } catch (PDOException $e) {
        // Silently fail - logging shouldn't break the main operation
        error_log("Failed to log activity: " . $e->getMessage());
    }
}
?>