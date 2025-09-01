<?php
namespace App\Controllers;

use App\Models\UserModel;
use Exception;

class AuthController {
    protected $userModel;
    public function logout() {
        session_start();
        session_unset();
        session_destroy();
        
        // إعادة التوجيه إلى صفحة تسجيل الدخول
        header("Location: " . PATH . "/auth/login");
        exit();
    }
}
    public function __construct() {
        $this->userModel = new UserModel();
    }

    // تسجيل الدخول
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'];
            $password = $_POST['password'];

            // جلب المستخدم من قاعدة البيانات
            $user = $this->userModel->getByEmail($email);

            // التحقق من كلمة المرور
            if ($user && password_verify($password, $user['password'])) {
                session_start();
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_role'] = $user['role'];
                header('Location: /public/app/views/admin/dashboard.php'); // تأكد من مسار الصفحة
                exit();
            } else {
                echo "البريد الإلكتروني أو كلمة المرور غير صحيحة.";
            }
        }
    }

    // تسجيل الخروج
    public function logout() {
        session_start();
        session_destroy();
        header('Location: /public/app/views/auth/login.php'); // تأكد من مسار صفحة تسجيل الدخول
        exit();
    }

    // التسجيل
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $first_name = $_POST['first_name'];
                $last_name = $_POST['last_name'];
                $email = $_POST['email'];
                $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
                $birth_date = $_POST['birth_date'];
                $phone = $_POST['phone'];

                // التحقق من العمر
                $birthDate = new \DateTime($birth_date);
                $today = new \DateTime();
                $age = $today->diff($birthDate)->y;

                if ($age < 18) {
                    throw new Exception("يجب أن يكون عمرك 18 عامًا على الأقل للتسجيل.");
                }

                // التحقق من البريد الإلكتروني الفريد
                if ($this->userModel->checkEmailExists($email)) {
                    throw new Exception("البريد الإلكتروني مسجل بالفعل.");
                }

                // التحقق من تنسيق الهاتف
                if (!preg_match('/^(70|71|73|77|78)\d{6}$/', $phone)) {
                    throw new Exception("رقم الهاتف غير صالح.");
                }

                // إدراج المستخدم الجديد في قاعدة البيانات
                $this->userModel->create([
                    'first_name' => $first_name,
                    'last_name' => $last_name,
                    'email' => $email,
                    'password' => $password,
                    'birth_date' => $birth_date,
                    'role' => 'user',
                    'phone' => $phone
                ]);

                header('Location: /public/app/views/auth/login.php'); // تأكد من المسار
                exit();
            } catch (Exception $e) {
                echo $e->getMessage();
            }
        }
    }
}
