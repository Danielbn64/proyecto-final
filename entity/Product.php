<?php

class Product {

    private $id;
    private $user_id;
    private $name;
    private $quantity;
    private $product_image;

    public function getId(){
        return $this->id;
    }

    public function setId($id){
        $this->id = $id;
    }

    public function getUserId(){
        return $this->user_id;
    }

    public function setUserId($user_id){
        $this->user_id = $user_id;
    }

    public function getName(){
        return $this->name;
    }

    public function setName($name){
        $this->name = $name;
    }

    public function getQuantity(){
        return $this->quantity;
    }

    public function setQuantity($quantity){
        $this->quantity = $quantity;
    }

    public function getProductImage(){
        return $this->product_image;
    }

    public function setProductImage($product_image){
        $this->product_image = $product_image;
    }
}