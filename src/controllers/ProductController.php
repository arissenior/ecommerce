<?php
class ProductController {
    private $productModel;
    private $categoryModel;
    
    public function __construct($db) {
        $this->productModel = new ProductModel($db);
        $this->categoryModel = new CategoryModel($db);
    }
    
    public function list() {
        $search = $_GET['search'] ?? '';
        $category_id = $_GET['category_id'] ?? '';
        
        if (!empty($search)) {
            $products = $this->productModel->searchProducts($search);
        } elseif (!empty($category_id)) {
            $products = $this->productModel->getProductsByCategory($category_id);
        } else {
            $products = $this->productModel->getAllProducts();
        }
        
        $categories = $this->categoryModel->getAllCategories();
        
        return [
            'view' => 'front/product/list.php',
            'data' => [
                'products' => $products,
                'categories' => $categories,
                'search' => $search,
                'category_id' => $category_id
            ]
        ];
    }
    
    public function detail($id) {
        $product = $this->productModel->getProductById($id);
        
        if (!$product) {
            return [
                'view' => 'errors/404.php',
                'data' => []
            ];
        }
        
        $relatedProducts = $this->productModel->getRelatedProducts($id, $product['category_id']);
        
        return [
            'view' => 'front/product/detail.php',
            'data' => [
                'product' => $product,
                'relatedProducts' => $relatedProducts
            ]
        ];
    }
}
?>