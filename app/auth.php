<?php
declare(strict_types=1);
require_once __DIR__ . "/storage.php";

function auth_start(): void {
    if (session_status() === PHP_SESSION_NONE) session_start();
}

function current_user(): ?array {
    auth_start();
    return $_SESSION["user"] ?? null;
}

function require_login(): void {
    if (!current_user()) {
        header("Location: /login.php");
        exit;
    }
}

function register_user(string $name, string $email, string $password): string {
    $users = read_json("users.json");
    foreach ($users as $u) {
        if (strtolower($u["email"]) === strtolower($email)) return "Email already exists.";
    }
    $users[] = [
        "id" => bin2hex(random_bytes(8)),
        "name" => $name,
        "email" => $email,
        "password_hash" => password_hash($password, PASSWORD_DEFAULT),
    ];
    write_json("users.json", $users);
    return "";
}

function login_user(string $email, string $password): string {
    auth_start();
    $users = read_json("users.json");
    foreach ($users as $u) {
        if (strtolower($u["email"]) === strtolower($email) && password_verify($password, $u["password_hash"])) {
            $_SESSION["user"] = ["id"=>$u["id"], "name"=>$u["name"], "email"=>$u["email"]];
            return "";
        }
    }
    return "Wrong email or password.";
}

function logout_user(): void {
    auth_start();
    $_SESSION = [];
    session_destroy();
}