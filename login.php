<?php
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    if ($username == "admin" && $password == "admin123") {
        $_SESSION["admin"] = $username;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin - My Store</title>
    <style>
        body {
            font-family: Arial;
            background: #eaf2f8;
            text-align: center;
            padding-top: 100px;
        }
        .login {
            background: white;
            width: 320px;
            margin: auto;
            padding: 25px;
            border-radius: 12px;
        }
        input, button {
            width: 90%;
            padding: 12px;
            margin: 10px;
        }
        button {
            background: blue;
            color: white;
            border: none;
        }
    </style>
</head>
<body>

<div class="login">
    <h2>Login Admin</h2>

    <p style="color:red;">
        <?= $error ?>
    </p>

    <form method="POST">
        <input type="text" name="username"
        placeholder="Username" required>

        <input type="password" name="password"
        placeholder="Password" required>

        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>