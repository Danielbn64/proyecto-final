<?php

class ProductRepository implements IProductRepository
{
    private $db;

    public function __construct(Connection $db)
    {
        $this->db = $db->connect();
    }

    public function save($user_id, $products){
        try {
            $sql = 'INSERT INTO products (user_id, name, quantity, product_image) VALUES (:user_id, :name, :quantity, :product_image)';
            $stmt = $this->db->prepare($sql);
            foreach ($products->products as $product) {
                $stmt->execute([
                    ":user_id" => $user_id,
                    ':name' => $product->name,
                    ':product_image' => $product->image,
                    ':quantity' => $product->quantity
                ]);
            }
            return true;
        } catch (PDOException $e) {
            return "Error en la ineserción: " . $e->getMessage();
        }
    }
}