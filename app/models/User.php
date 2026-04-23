<?php
require_once __DIR__ . '/../../config/database.php';

class User {

    public static function login($username, $password) {
    global $conn;

    $data = $conn->query("SELECT * FROM users WHERE username='$username'");

    if ($data->num_rows > 0) {
        $user = $data->fetch_assoc();

        // kalau pakai plain password
        if ($password == $user['password']) {
            return $user;
        }
    }

    return false;
}}