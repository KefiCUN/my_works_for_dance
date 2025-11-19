<?php
session_start();
require 'config/db.php';

// Защита: если не залогинен — кидаем на вход
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Если админ случайно зашёл сюда — перекидываем в админку
if ($_SESSION['user_role'] === 'admin') {
    header("Location: admin/dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет | Каталог школ танцев</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {background: linear-gradient(135deg, #2c3e50, #1a1a2e); min-height: 100vh; font-family: 'Segoe UI', sans-serif;}
        .card {border-radius: 1rem; box-shadow: 0 10px 30px rgba(0,0,0,0.2);}
        .btn-logout {border-radius: 0.6rem;}
    </style>
</head>
<body class="text-white">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card bg-dark text-white">
                    <div class="card-body p-5">
                        <h2 class="mb-4">
                            Привет, <?= htmlspecialchars($_SESSION['user_email']) ?>!
                        </h2>
                        <p class="lead">Добро пожаловать в личный кабинет</p>
                        <hr class="border-secondary">

                        <div class="row g-4 mt-3">
                            <div class="col-md-6">
                                <a href="add-school.php" class="btn btn-primary btn-lg w-100 p-4">
                                    Добавить свою школу
                                </a>
                            </div>
                            <div class="col-md-6">
                                <a href="my-schools.php" class="btn btn-outline-light btn-lg w-100 p-4">
                                    Мои школы (0)
                                </a>
                            </div>
                        </div>

                        <div class="mt-5 text-center">
                            <a href="logout.php" class="btn btn-outline-danger btn-logout px-5">
                                Выйти из аккаунта
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>