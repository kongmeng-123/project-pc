<?php
class User
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function register($email, $password, $fullName)
    {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $sql = "INSERT INTO users (email, password, full_name, created_at) VALUES (?, ?, ?, NOW())";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$email, $hashedPassword, $fullName]);
    }

    public function login($email, $password)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = ? AND status = 'active'");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }

    public function getUserById($id)
    {
        $stmt = $this->pdo->prepare("SELECT id, email, full_name, created_at FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function updateProfile($userId, $data)
    {
        $sql = "UPDATE users SET full_name = ?, email = ? WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$data['full_name'], $data['email'], $userId]);
    }

    public function resetPassword($email, $newPassword)
    {
        $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
        $sql = "UPDATE users SET password = ? WHERE email = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$hashedPassword, $email]);
    }

    public function getAllUsers()
    {
        $stmt = $this->pdo->query("SELECT id, email, full_name, status, created_at FROM users ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public function getUserCount()
    {
        $stmt = $this->pdo->query("SELECT COUNT(*) as count FROM users");
        return $stmt->fetch()['count'];
    }
}
