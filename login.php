<?php
session_start();
require 'config/db.php';

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_name'] = $user['name'] ?? 'Пользователь';

        // Перенаправляем в зависимости от роли
        if ($user['role'] === 'admin') {
            header("Location: admin/dashboard.php");
        } else {
            header("Location: dashboard.php");
        }
        exit;
    } else {
        $error = "Неверный email или пароль";
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход | Каталог школ танцев</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {background: linear-gradient(135deg, #2c3e50, #1a1a2e); min-height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'Segoe UI', sans-serif;}
        .login-card {background: white; border-radius: 1rem; box-shadow: 0 20px 40px rgba(0,0,0,0.2); padding: 3rem 2.5rem; max-width: 440px; width: 100%;}
        .login-title {font-weight: 700; font-size: 2rem; text-align: center; margin-bottom: 2.5rem; color: #1a1a2e;}
        .form-control-lg {padding: 0.9rem 1.2rem; border-radius: 0.6rem; border: 1.5px solid #ced4da;}
        .btn-login {background: #0d6efd; border: none; border-radius: 0.6rem; padding: 0.9rem; font-weight: 600; font-size: 1.1rem;}
        .btn-login:hover {background: #0b5ed7; transform: translateY(-2px);}
        .register-link a {color: #0d6efd; font-weight: 600;}
    </style>
</head>
<body>

<div class="login-card">
    <h2 class="login-title">Каталог школ танцев</h2>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-4">
            <label class="form-label fw-semibold">Email</label>
            <input type="email" name="email" class="form-control form-control-lg" placeholder="Введите ваш email" required>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Пароль</label>
            <input type="password" name="password" class="form-control form-control-lg" placeholder="Введите ваш пароль" required>
        </div>

        <button type="submit" class="btn btn-primary btn-login w-100">Войти</button>
    </form>

    <div class="text-center mt-4">
        Нет аккаунта? <a href="register.php" class="register-link">Зарегистрируйтесь бесплатно</a>
    </div>

    <div class="text-center mt-4 text-muted small border-top pt-3">
        Демо-доступ:<br>
        <strong>admin@dance-schools.ru</strong> / <strong>admin123</strong>
    </div>
</div>

</body>
</html>