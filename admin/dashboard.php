<?php
session_start();
require '../config/db.php';

// Защита: только админ!
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Получаем статистику из базы данных
$total_users_stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
$total_users = $total_users_stmt->fetch()['count'];

// Получаем статистику по ролям пользователей
$admins_stmt = $pdo->query("SELECT COUNT(*) as count FROM users WHERE role = 'admin'");
$total_admins = $admins_stmt->fetch()['count'];

$moderators_stmt = $pdo->query("SELECT COUNT(*) as count FROM users WHERE role = 'moderator'");
$total_moderators = $moderators_stmt->fetch()['count'];

$users_stmt = $pdo->query("SELECT COUNT(*) as count FROM users WHERE role = 'user'");
$total_regular_users = $users_stmt->fetch()['count'];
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
        :root {
            --primary: #2c3e50;
            --secondary: #e67e22;
            --accent: #3498db;
            --light: #f5f5f5;
            --dark: #1a1a2e;
            --success: #27ae60;
            --warning: #f39c12;
            --danger: #e74c3c;
            --gray: #95a5a6;
        }
        
        body {
            background-color: #f8f9fa;
            color: #333;
            line-height: 1.6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar-admin {
            background: linear-gradient(135deg, var(--primary), var(--dark)) !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .dashboard-card {
            transition: transform 0.3s;
            border: none;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        
        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        
        .card-title {
            font-weight: 600;
            color: var(--primary);
        }
        
        .admin-container {
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .quick-actions .btn {
            border-radius: 25px;
            padding: 10px 20px;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .quick-actions .btn:hover {
            transform: translateY(-2px);
        }
        
        .user-info-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 12px;
        }
        
        .nav-link {
            color: rgba(255,255,255,0.8) !important;
            transition: all 0.3s;
            border-radius: 5px;
            margin: 2px 0;
        }
        
        .nav-link:hover, .nav-link.active {
            color: white !important;
            background: rgba(255,255,255,0.1);
        }
        
        .section-title {
            border-bottom: 2px solid var(--secondary);
            padding-bottom: 0.5rem;
            margin-bottom: 1.5rem;
            color: var(--primary);
        }
    </style>
</head>
<body>

<!-- Навбар -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-admin sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center fw-bold" href="dashboard.php">
            <i class="fas fa-tachometer-alt me-2"></i>Админ панель
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="adminNavbar">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="dashboard.php">
                        <i class="fas fa-home me-1"></i> Дашборд
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="schools.php">
                        <i class="fas fa-school me-1"></i> Школы
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="users.php">
                        <i class="fas fa-users me-1"></i> Пользователи
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../index.php">
                        <i class="fas fa-eye me-1"></i> Просмотр сайта
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../logout.php">
                        <i class="fas fa-sign-out-alt me-1"></i> Выйти
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="admin-container mt-4">
    <div class="container">
        <h1 class="mb-4 fw-bold text-dark">Панель управления каталогом</h1>
        
        <!-- Статистика пользователей -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card dashboard-card bg-primary text-white">
                    <div class="card-body text-center p-4">
                        <div class="stat-number"><?= $total_users ?></div>
                        <div class="card-title">Всего пользователей</div>
                        <small><i class="fas fa-users me-1"></i> Зарегистрировано в системе</small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-3">
                <div class="card dashboard-card bg-success text-white">
                    <div class="card-body text-center p-4">
                        <div class="stat-number"><?= $total_admins ?></div>
                        <div class="card-title">Администраторов</div>
                        <small><i class="fas fa-user-shield me-1"></i> Полный доступ</small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-3">
                <div class="card dashboard-card bg-warning text-dark">
                    <div class="card-body text-center p-4">
                        <div class="stat-number"><?= $total_moderators ?></div>
                        <div class="card-title">Модераторов</div>
                        <small><i class="fas fa-user-check me-1"></i> Ограниченный доступ</small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-3">
                <div class="card dashboard-card bg-info text-white">
                    <div class="card-body text-center p-4">
                        <div class="stat-number"><?= $total_regular_users ?></div>
                        <div class="card-title">Обычных пользователей</div>
                        <small><i class="fas fa-user me-1"></i> Базовые права</small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Быстрые действия -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card dashboard-card">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0 section-title">
                            <i class="fas fa-bolt text-warning me-2"></i> Быстрые действия
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="quick-actions d-flex gap-3 flex-wrap">
                            <a href="../add-school.php" class="btn btn-primary">
                                <i class="fas fa-plus-circle me-2"></i> Добавить школу
                            </a>
                            <a href="schools.php" class="btn btn-success">
                                <i class="fas fa-school me-2"></i> Управление школами
                            </a>
                            <a href="users.php" class="btn btn-warning">
                                <i class="fas fa-user-cog me-2"></i> Управление пользователями
                            </a>
                            <a href="../index.php" class="btn btn-info">
                                <i class="fas fa-external-link-alt me-2"></i> Перейти на сайт
                            </a>
                            <button class="btn btn-outline-secondary">
                                <i class="fas fa-download me-2"></i> Экспорт данных
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <!-- Информация о пользователе -->
            <div class="col-md-4 mb-4">
                <div class="card dashboard-card user-info-card">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px;">
                                <i class="fas fa-user-shield text-primary fa-2x"></i>
                            </div>
                            <div>
                                <h5 class="card-title mb-1">Администратор</h5>
                                <p class="card-text mb-0 opacity-75"><?= htmlspecialchars($_SESSION['user_email']) ?></p>
                            </div>
                        </div>
                        
                        <div class="mt-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Статус:</span>
                                <span class="badge bg-success">Активен</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Роль:</span>
                                <span class="badge bg-primary">Администратор</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Последний вход:</span>
                                <span>Сегодня</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Системная информация -->
                <div class="card dashboard-card mt-4">
                    <div class="card-header bg-white">
                        <h6 class="card-title mb-0">
                            <i class="fas fa-info-circle text-info me-2"></i> Системная информация
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Версия системы:</span>
                            <span class="text-muted">v1.0.0</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>База данных:</span>
                            <span class="text-success">Активна</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Статус API:</span>
                            <span class="text-success">Работает</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Последние действия -->
            <div class="col-md-8 mb-4">
                <div class="card dashboard-card">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0 section-title">
                            <i class="fas fa-history text-secondary me-2"></i> Последние действия
                        </h5>
                        <a href="#" class="btn btn-sm btn-outline-primary">Все действия</a>
                    </div>
                    <div class="card-body">
                        <div class="list-group list-group-flush">
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-user-plus text-primary me-2"></i>
                                    <span>Зарегистрирован новый пользователь</span>
                                </div>
                                <small class="text-muted">2 часа назад</small>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-user-check text-success me-2"></i>
                                    <span>Пользователь подтвержден</span>
                                </div>
                                <small class="text-muted">5 часов назад</small>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-cog text-warning me-2"></i>
                                    <span>Обновлены настройки системы</span>
                                </div>
                                <small class="text-muted">Вчера</small>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-shield-alt text-info me-2"></i>
                                    <span>Выполнено резервное копирование</span>
                                </div>
                                <small class="text-muted">2 дня назад</small>
                            </div>
                        </div>
                        
                        <div class="text-center mt-3">
                            <a href="#" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-sync-alt me-2"></i> Загрузить больше
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Футер -->
<footer class="bg-dark text-light py-4 mt-5">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <h5>Каталог школ танцев</h5>
                <p class="mb-0">Панель администратора</p>
            </div>
            <div class="col-md-6 text-md-end">
                <p class="mb-0">&copy; 2025 Каталог школ танцев. Все права защищены.</p>
                <small>Версия системы: 1.0.0</small>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        console.log('Админ-панель загружена');
    });
</script>
</body>
</html>