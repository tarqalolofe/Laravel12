<?php
namespace Controllers;

use Models\Category;
use Core\Controller;

class CategoryController extends Controller {
    private $category;

    public function __construct() {
        $this->category = new Category();
    }

    // عرض قائمة الأقسام
    public function index() {
        $categories = $this->category->getAll();
        $this->view('categories/index', ['categories' => $categories]);
    }

    // عرض صفحة إنشاء قسم جديد
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $_POST;
            $this->category->create($data);
            redirect('/category');
        }
        $this->view('categories/create');
    }
}
