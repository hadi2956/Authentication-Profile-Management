<?php
class User
{
    private $db;


    public function __construct($pdo)
    {
        $this->db = $pdo;
    }


    public function register($name, $email, $password)
    {
        try {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users (name, email, password) VALUES (:name, :email, :password)";
            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':password' => $hashed_password
            ]);

            return true;
        } catch (PDOException $e) {
            return false;
        }
    }

    public function login($email, $password)
    {
        try {
            $sql = "SELECT * FROM users WHERE email = :email";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                return $user;
            }
            return false;
        } catch (PDOException $e) {
            return false;
        }
    }

    public function updateProfile($id, $name, $email)
    {
        try {
            $sql = "UPDATE users SET name = :name, email = :email WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':id' => $id
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }
    public function changePassword($id, $current_password, $new_password)
    {

        $stmt = $this->db->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([$id]);
        $user = $stmt->fetch();


        if ($user && password_verify($current_password, $user['password'])) {

            $hashed_new_password = password_hash($new_password, PASSWORD_DEFAULT);


            $updateStmt = $this->db->prepare("UPDATE users SET password = ? WHERE id = ?");
            return $updateStmt->execute([$hashed_new_password, $id]);
        }
        return false;
    }
}
