<?php
session_start();
require '../config/db.php';

// Защита: только админ!
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель | Каталог школ танцев</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {background: #1a1a2e; color: white; min-height: 100vh; font-family: 'Segoe UI', sans-serif;}
        .navbar-admin {background: #0d1117 !important;}
        .card {border-radius: 1rem;}
    </style>
</head>
<body>

<nav class="navbar navbar-dark navbar-admin shadow">
    <div class="container-fluid">
        <span class="navbar-brand mb-0 h1">Админ-панель</span>
        <a href="../logout.php" class="btn btn-outline-danger">Выйти</a>
    </div>
</nav>

<div class="container py-5">
    <h1 class="mb-4">Управление каталогом</h1>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card bg-dark text-white">
                <div class="card-body text-center p-4">
                    <h3>Все школы</h3>
                    <h2 class="text-primary">1</h2>
                    <a href="schools.php" class="btn btn-primary mt-3">Управление</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-dark text-white">
                <div class="card-body text-center p-4">
                    <h3>Пользователи</h3>
                    <h2 class="text-success">2</h2>
                    <a href="users.php" class="btn btn-success mt-3">Список</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-dark text-white">
                <div class="card-body text-center p-4">
                    <h3>На модерации</h3>
                    <h2 class="text-warning">0</h2>
                    <a href="moderate.php" class="btn btn-warning mt-3 text-dark">Проверить</a>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-5 p-4 bg-dark rounded">
        <p>Вы вошли как: <strong><?= htmlspecialchars($_SESSION['user_email']) ?></strong> (Администратор)</p>
    </div>
</div>

</body>
</html>