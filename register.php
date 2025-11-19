<?php
session_start();
require 'config/db.php';

// Если уже залогинен — сразу в личный кабинет
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];

    // Валидация
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Неверный формат email";
    }
    if (strlen($password) < 6) {
        $errors[] = "Пароль должен быть не менее 6 символов";
    }
    if ($password !== $password_confirm) {
        $errors[] = "Пароли не совпадают";
    }

    // Проверка, есть ли уже такой email
    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = "Пользователь с таким email уже существует";
        }
    }

    // Если всё ок — сохраняем
    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (email, password, role) VALUES (?, ?, 'owner')");
        $stmt->execute([$email, $hash]);

        $_SESSION['success'] = "Регистрация успешна! Теперь войдите в аккаунт.";
        header("Location: login.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация | Каталог школ танцев</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {background: linear-gradient(135deg, #2c3e50, #1a1a2e); min-height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'Segoe UI', sans-serif;}
        .register-card {background: white; border-radius: 1rem; box-shadow: 0 20px 40px rgba(0,0,0,0.2); padding: 3rem 2.5rem; max-width: 460px; width: 100%;}
        .register-title {font-weight: 700; font-size: 2rem; text-align: center; margin-bottom: 2.5rem; color: #1a1a2e;}
        .form-control-lg {padding: 0.9rem 1.2rem; border-radius: 0.6rem; border: 1.5px solid #ced4da;}
        .btn-register {background: #0d6efd; border: none; border-radius: 0.6rem; padding: 0.9rem; font-weight: 600; font-size: 1.1rem;}
        .btn-register:hover {background: #0b5ed7; transform: translateY(-2px);}
        .login-link {text-align: center; margin-top: 1.5rem; font-size: 0.95rem;}
        .login-link a {color: #0d6efd; font-weight: 600;}
        .alert {border-radius: 0.6rem; margin-bottom: 1rem;}
    </style>
</head>
<body>

<div class="register-card">
    <h2 class="register-title">Создать аккаунт</h2>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $e): ?>
                <p class="mb-0"><?= htmlspecialchars($e) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-4">
            <label class="form-label fw-semibold">Email</label>
            <input type="email" name="email" class="form-control form-control-lg" placeholder="Введите ваш email" required>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Пароль</label>
            <input type="password" name="password" class="form-control form-control-lg" placeholder="Придумайте надёжный пароль" required minlength="6">
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Подтвердите пароль</label>
            <input type="password" name="password_confirm" class="form-control form-control-lg" placeholder="Повторите пароль" required minlength="6">
        </div>

        <button type="submit" class="btn btn-primary btn-register w-100">Зарегистрироваться</button>
    </form>

    <div class="login-link">
        Уже есть аккаунт? <a href="login.php">Войти</a>
    </div>

    <div class="text-center mt-4 text-muted small">
        Регистрация бесплатная. После неё вы сможете добавить свою школу.
    </div>
</div>

</body>
</html>