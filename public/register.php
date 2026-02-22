<?php
require_once __DIR__ . "/../app/auth.php";
auth_start();

if (current_user()) { header("Location: /index.php"); exit; }

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($name === "" || $email === "" || $password === "") {
        $error = "Please fill all fields.";
    } else {
        $error = register_user($name, $email, $password);
        if ($error === "") {
            login_user($email, $password);
            header("Location: /index.php");
            exit;
        }
    }
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Register</title>
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-5">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h1 class="h4 mb-3">Create account</h1>
                    <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

                    <form method="POST" class="vstack gap-3">
                        <div>
                            <label class="form-label">Name</label>
                            <input class="form-control" name="name" required>
                        </div>
                        <div>
                            <label class="form-label">Email</label>
                            <input class="form-control" type="email" name="email" required>
                        </div>
                        <div>
                            <label class="form-label">Password</label>
                            <input class="form-control" type="password" name="password" required minlength="6">
                        </div>
                        <button class="btn btn-dark">Register</button>
                        <div class="small text-muted">Already have an account? <a href="/login.php">Login</a></div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>