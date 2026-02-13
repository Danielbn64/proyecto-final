<?php

//require_once 'repository/ProductRepository.php';

class ProductService
{
    private $productRepository;

    public function __construct(ProductRepository $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    public function saveProducts($user_id, $product)
    {
        return $this->productRepository->save($user_id, $product);
    }
}
