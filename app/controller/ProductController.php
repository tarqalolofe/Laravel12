<?php
namespace Controllers;

use Models\Product;
use Core\Controller;

class ProductController extends Controller {
    private $product;

    public function __construct() {
        $this->product = new Product();
    }

    // عرض قائمة المنتجات
    public function index() {
        $products = $this->product->getAll();
        $this->view('products/index', ['products' => $products]);
    }

    // عرض صفحة إنشاء منتج جديد
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $_POST;
            // هنا سيتم تحميل صورة المنتج أيضًا
            $image = $this->uploadImage();
            $data['image'] = $image;
            $this->product->create($data);
            redirect('/products');
        }
        $this->view('products/create');
    }

    // رفع الصورة للمنتج
    private function uploadImage() {
        $targetDir = "../public/assets/images/";
        $targetFile = $targetDir . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile);
        return "assets/images/" . basename($_FILES["image"]["name"]);
    }
}
