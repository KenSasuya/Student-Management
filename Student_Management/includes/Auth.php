<?php
// includes/Auth.php - Authentication class

class Auth {
    private $conn;
    private $table = 'users';

    public function __construct($db) {
        $this->conn = $db;
    }

    // Register user
    public function register($username, $email, $password, $role = 'student') {
        // Check if user exists
        $query = "SELECT id FROM " . $this->table . " WHERE username = '" . $this->conn->real_escape_string($username) . "' OR email = '" . $this->conn->real_escape_string($email) . "'";
        $result = $this->conn->query($query);

        if ($result->num_rows > 0) {
            return false;
        }

        // Hash password
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);

        $query = "INSERT INTO " . $this->table . " (username, email, password, role)
                VALUES ('" . $this->conn->real_escape_string($username) . "', 
                        '" . $this->conn->real_escape_string($email) . "', 
                        '" . $hashed_password . "', 
                        '" . $this->conn->real_escape_string($role) . "')";

        return $this->conn->query($query);
    }

    // Login user
    public function login($username, $password) {
        $query = "SELECT id, username, email, password, role FROM " . $this->table . " WHERE username = '" . $this->conn->real_escape_string($username) . "'";
        $result = $this->conn->query($query);

        if ($result->num_rows === 0) {
            return false;
        }

        $user = $result->fetch_assoc();
        // Verify password
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            return true;
        }

        return false;
    }

    // Logout user
    public function logout() {
        session_destroy();
        return true;
    }

    // Check if user is logged in
    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    // Get current user
    public function getCurrentUser() {
        if ($this->isLoggedIn()) {
            return $_SESSION;
        }
        return null;
    }
}
?>
