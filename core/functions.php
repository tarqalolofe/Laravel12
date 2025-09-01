<?php
function redirect($url) {
    header('Location: ' . $url);
    exit();
}

function checkLogin() {
    session_start();
    if (!isset($_SESSION['user_id'])) {
        redirect('/auth/login');
    }
}

function checkRole($role) {
    session_start();
    if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== $role) {
        redirect('/auth/login');
    }
}
