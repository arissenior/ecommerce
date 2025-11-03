<?php
class HomeController {
    private $productModel;
    
    public function __construct($db) {
        $this->productModel = new ProductModel($db);
    }
    
    public function index() {
        $products = $this->productModel->getFeaturedProducts();
        return [
            'view' => 'front/home.php',
            'data' => ['products' => $products]
        ];
    }
}
?>