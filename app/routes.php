<?php

use App\Controllers\AuthController;
use App\Controllers\UserController;
use App\Controllers\CategoryController;
use App\Controllers\ProductController;

// مسار الصفحة الرئيسية
$router->get('/', function() {
    require_once __DIR__ . "/views/home.php";
});

// 🔹 مسارات المصادقة (تسجيل الدخول والخروج)
$router->get('/auth/login', 'AuthController@loginForm');  // عرض نموذج تسجيل الدخول
$router->post('/auth/login', 'AuthController@login');    // إرسال بيانات تسجيل الدخول
$router->get('/auth/logout', 'AuthController@logout');   // تسجيل الخروج

// 🔹 مسارات المستخدمين
$router->get('/users', 'UserController@index');         // عرض جميع المستخدمين
$router->get('/users/create', 'UserController@create'); // عرض نموذج إنشاء مستخدم جديد
$router->post('/users/create', 'UserController@store'); // حفظ المستخدم الجديد
$router->get('/users/edit/{id}', 'UserController@edit'); // عرض نموذج تعديل مستخدم
$router->post('/users/edit/{id}', 'UserController@update'); // تحديث بيانات المستخدم
$router->get('/users/delete/{id}', 'UserController@delete'); // حذف مستخدم

// 🔹 مسارات الفئات (التصنيفات)
$router->get('/categories', 'CategoryController@index'); // عرض جميع الفئات
$router->get('/categories/create', 'CategoryController@create'); // نموذج إنشاء فئة جديدة
$router->post('/categories/create', 'CategoryController@store'); // حفظ الفئة الجديدة
$router->get('/categories/edit/{id}', 'CategoryController@edit'); // تعديل فئة
$router->post('/categories/edit/{id}', 'CategoryController@update'); // تحديث الفئة
$router->get('/categories/delete/{id}', 'CategoryController@delete'); // حذف الفئة

// 🔹 مسارات المنتجات
$router->get('/products', 'ProductController@index'); // عرض جميع المنتجات
$router->get('/products/create', 'ProductController@create'); // نموذج إنشاء منتج جديد
$router->post('/products/create', 'ProductController@store'); // حفظ المنتج الجديد
$router->get('/products/edit/{id}', 'ProductController@edit'); // تعديل منتج
$router->post('/products/edit/{id}', 'ProductController@update'); // تحديث المنتج
$router->get('/products/delete/{id}', 'ProductController@delete'); // حذف منتج

?>
