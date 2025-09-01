<?php
namespace Controllers;

use Models\User;
use Core\Controller;

class UserController extends Controller {
    private $user;

    public function __construct() {
        $this->user = new User();
    }

    public function index() {
        $users = $this->user->getAll();
        $this->view('users/index', ['users' => $users]);
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $_POST;
            $this->user->create($data);
            redirect('/users');
        }
        $this->view('users/create');
    }
}
