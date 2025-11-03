<?php
class OrderController {
    private $orderModel;
    private $cartModel;
    
    public function __construct($db) {
        $this->orderModel = new OrderModel($db);
        $this->cartModel = new CartModel($db);
    }
    
    public function checkout() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: /ecommerce/pages/login.php");
            exit;
        }
        
        $cartItems = $this->cartModel->getCartItems($_SESSION['user_id']);
        
        if (empty($cartItems)) {
            header("Location: /ecommerce/pages/cart.php");
            exit;
        }
        
        $total = 0;
        foreach ($cartItems as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        if ($_POST) {
            $orderData = [
                'user_id' => $_SESSION['user_id'],
                'total_amount' => $total,
                'shipping_address' => $_POST['shipping_address'] ?? '',
                'billing_address' => $_POST['billing_address'] ?? $_POST['shipping_address'],
                'payment_method' => $_POST['payment_method'] ?? 'card'
            ];
            
            $order_id = $this->orderModel->createOrder($orderData, $cartItems);
            
            if ($order_id) {
                $this->cartModel->clearCart($_SESSION['user_id']);
                header("Location: /ecommerce/pages/order_confirmation.php?id=" . $order_id);
                exit;
            }
        }
        
        return [
            'view' => 'front/checkout.php',
            'data' => [
                'cartItems' => $cartItems,
                'total' => $total
            ]
        ];
    }
    
    public function confirmation($order_id) {
        if (!isset($_SESSION['user_id'])) {
            header("Location: /ecommerce/pages/login.php");
            exit;
        }
        
        $order = $this->orderModel->getOrderById($order_id, $_SESSION['user_id']);
        
        if (!$order) {
            header("Location: /ecommerce/pages/index.php");
            exit;
        }
        
        $orderItems = $this->orderModel->getOrderItems($order_id);
        
        return [
            'view' => 'front/order_confirmation.php',
            'data' => [
                'order' => $order,
                'orderItems' => $orderItems
            ]
        ];
    }
    
    public function history() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: /ecommerce/pages/login.php");
            exit;
        }
        
        $orders = $this->orderModel->getUserOrders($_SESSION['user_id']);
        
        return [
            'view' => 'front/order_history.php',
            'data' => ['orders' => $orders]
        ];
    }
}
?>