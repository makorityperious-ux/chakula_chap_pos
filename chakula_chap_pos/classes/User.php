<?php
// classes/User.php
class User {
    public int $user_id;
    public string $username;
    public string $password;
    public string $role;

    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function login(string $username, string $password): bool {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // Document required SHA-256 for password hashing comparison
            $hashed_input = hash('sha256', $password);
            
            if ($hashed_input === $user['password']) {
                // Initialize session
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }
                
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['username'] = $user['username'];
                
                return true;
            }
        }
        return false;
    }

    public function logout(): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_unset();
        session_destroy();
    }
}
?>
