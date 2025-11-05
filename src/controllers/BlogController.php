<?php
class BlogController {
    private $postModel;
    private $categoryModel;
    
    public function __construct($db) {
        $this->postModel = new PostModel($db);
        $this->categoryModel = new PostCategoryModel($db);
    }
    
    public function index() {
        $posts = $this->postModel->getPublishedPosts();
        $categories = $this->categoryModel->getAllCategories();
        
        return [
            'view' => 'front/blog/index.php',
            'data' => [
                'posts' => $posts,
                'categories' => $categories
            ]
        ];
    }
    
    public function show($slug) {
        $post = $this->postModel->getPostBySlug($slug);
        
        if (!$post) {
            return [
                'view' => 'errors/404.php',
                'data' => []
            ];
        }
        
        return [
            'view' => 'front/blog/detail.php',
            'data' => ['post' => $post]
        ];
    }
}
?>
