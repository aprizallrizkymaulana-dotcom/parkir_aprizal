<?php
require_once __DIR__ . '/../models/User.php';

class AuthController {

    public function login() {


    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $username = $_POST['username'];
        $password = $_POST['password'];

        $user = User::login($username, $password);

        if ($user) {

            $_SESSION['login'] = true;
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            // 🔥 redirect sesuai role
            if ($user['role'] == 'owner') {
                header("Location: /parkir/public/?action=owner");
            } else {
                header("Location: /parkir/public/");
            }

            exit;

        } else {
            $error = "Login gagal!";
        }
    }

    include __DIR__ . '/../views/login.php';
}

    public function logout() {
        session_start();
        session_destroy();
        header("Location: /parkir/public/?action=login");
    }


}