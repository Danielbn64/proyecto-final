<?php
class UserRepository implements IUserRepository
{
    private $db;

    public function __construct(Connection $db)
    {
        $this->db = $db->connect();
    }

    public function login($user)
    {
        $email = $user->getEmail();
        $password = $user->getPassword();
        try {
            $sql = "SELECT * FROM users WHERE email = :email";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($result && password_verify($password, $result['PASSWORD'])) {
                return $result;
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
        }
        return false;
    }

    public function findById($id) {}

    public function save($user)
    {
        try {
            $sql = "INSERT INTO users (name, surnames, email, password, role, image)
            VALUES (:name, :surnames, :email, :password, :role, :image)";

            $stmt = $this->db->prepare($sql);

            $name = $user->getName();
            $surnames = $user->getSurnames();
            $email = $user->getEmail();
            $password = password_hash($user->getPassword(), PASSWORD_BCRYPT);
            $role = $user->getRole();
            $image = $user->getImage();

            $stmt->bindParam(':name', $name, PDO::PARAM_STR);
            $stmt->bindParam(':surnames', $surnames, PDO::PARAM_STR);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->bindParam(':password', $password, PDO::PARAM_STR);
            $stmt->bindParam(':role', $role, PDO::PARAM_STR);
            $stmt->bindParam(':image', $image, PDO::PARAM_STR);

            $stmt->execute();
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }

    public function addCustomerId($customer_id, $user_id)
    {
        try {
            $sql = "UPDATE users SET customer_id = :customer_id WHERE id = :user_id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':customer_id', $customer_id, PDO::PARAM_STR);
            $stmt->bindParam(':user_id', $user_id, PDO::PARAM_STR);

            $stmt->execute();
            return $stmt->rowCount();
        } catch (PDOException $e) {
            return false;
        }
    }

    public function update($user_id, $user)
    {
        try {
            $sql = "UPDATE users SET name = :name, 
            surnames = :surnames, 
            email = :email, 
            password = :password
            WHERE id = :user_id";

            $name = $user->getName();
            $surnames = $user->getSurnames();
            $email = $user->getEmail();
            $password = password_hash($user->getPassword(), PASSWORD_BCRYPT);

            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':name', $name, PDO::PARAM_STR);
            $stmt->bindParam(':surnames', $surnames, PDO::PARAM_STR);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->bindParam(':password', $password, PDO::PARAM_STR);
            $stmt->bindParam(':user_id', $user_id, PDO::PARAM_STR);

            $stmt->execute();
            return $stmt->rowCount();
        } catch (PDOException $e) {
            return $e;
        }
    }

    public function delete($user_id)
    {
        try {
            $sql = "DELETE FROM users WHERE id = :user_id";
            $stmt =  $this->db->prepare($sql);
            $stmt->bindParam(':user_id', $user_id, PDO::PARAM_STR);
            $stmt->execute();
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }
}
