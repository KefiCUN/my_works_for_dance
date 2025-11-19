<?php
session_start();
require '../config/db.php';

// Защита: только админ!
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Параметры фильтрации и поиска
$search = $_GET['search'] ?? '';
$role_filter = $_GET['role'] ?? '';
$verified_filter = $_GET['verified'] ?? '';

// Базовый SQL запрос
$sql = "SELECT * FROM users WHERE 1=1";
$params = [];

// Добавляем поиск по email и имени
if (!empty($search)) {
    $sql .= " AND (email LIKE ? OR name LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

// Добавляем фильтр по роли
if (!empty($role_filter)) {
    $sql .= " AND role = ?";
    $params[] = $role_filter;
}

// Добавляем фильтр по верификации
if ($verified_filter === 'verified') {
    $sql .= " AND verified = 1";
} elseif ($verified_filter === 'not_verified') {
    $sql .= " AND verified = 0";
}

// Сортировка
$sql .= " ORDER BY created_at DESC";

// Подготавливаем и выполняем запрос
$users_stmt = $pdo->prepare($sql);
$users_stmt->execute($params);
$users = $users_stmt->fetchAll();

// Обработка действий
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    $user_id = $_GET['id'] ?? null;
    
    switch ($action) {
        case 'verify':
            if ($user_id) {
                $stmt = $pdo->prepare("UPDATE users SET verified = 1 WHERE id = ?");
                $stmt->execute([$user_id]);
                header("Location: users.php?message=verified");
                exit;
            }
            break;
            
        case 'unverify':
            if ($user_id) {
                $stmt = $pdo->prepare("UPDATE users SET verified = 0 WHERE id = ?");
                $stmt->execute([$user_id]);
                header("Location: users.php?message=unverified");
                exit;
            }
            break;
            
        case 'make_admin':
            if ($user_id) {
                $stmt = $pdo->prepare("UPDATE users SET role = 'admin' WHERE id = ?");
                $stmt->execute([$user_id]);
                header("Location: users.php?message=admin_created");
                exit;
            }
            break;
            
        case 'make_owner':
            if ($user_id) {
                $stmt = $pdo->prepare("UPDATE users SET role = 'owner' WHERE id = ?");
                $stmt->execute([$user_id]);
                header("Location: users.php?message=owner_created");
                exit;
            }
            break;
            
        case 'make_moderator':
            if ($user_id) {
                $stmt = $pdo->prepare("UPDATE users SET role = 'moderator' WHERE id = ?");
                $stmt->execute([$user_id]);
                header("Location: users.php?message=moderator_created");
                exit;
            }
            break;
            
        case 'delete':
            if ($user_id) {
                // Проверяем, не удаляет ли пользователь сам себя
                if ($user_id == $_SESSION['user_id']) {
                    header("Location: users.php?error=self_delete");
                    exit;
                }
                
                // Проверяем, есть ли у пользователя школы
                $schools_stmt = $pdo->prepare("SELECT COUNT(*) FROM schools WHERE user_id = ?");
                $schools_stmt->execute([$user_id]);
                $schools_count = $schools_stmt->fetchColumn();
                
                if ($schools_count > 0) {
                    header("Location: users.php?error=user_has_schools");
                    exit;
                }
                
                $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
                $stmt->execute([$user_id]);
                header("Location: users.php?message=deleted");
                exit;
            }
            break;
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление пользователями | Админ-панель</title>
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
        }
        
        .navbar-admin {
            background: linear-gradient(135deg, var(--primary), var(--dark)) !important;
        }
        
        .dashboard-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        
        .section-title {
            border-bottom: 2px solid var(--secondary);
            padding-bottom: 0.5rem;
            margin-bottom: 1.5rem;
            color: var(--primary);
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
        
        .status-verified { color: var(--success); }
        .status-pending { color: var(--warning); }
        
        .role-admin { background-color: var(--danger) !important; }
        .role-owner { background-color: var(--accent) !important; }
        .role-moderator { background-color: var(--secondary) !important; }
        
        .table-hover tbody tr:hover {
            background-color: rgba(0,0,0,0.02);
        }
        
        .action-buttons {
            min-width: 180px;
        }
        
        .filter-form .form-control,
        .filter-form .form-select {
            border-radius: 6px;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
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
                    <a class="nav-link" href="dashboard.php">
                        <i class="fas fa-home me-1"></i> Дашборд
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="schools.php">
                        <i class="fas fa-school me-1"></i> Школы
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="users.php">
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

<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="fw-bold text-dark">
                    <i class="fas fa-users me-2"></i>Управление пользователями
                </h1>
                <!-- Кнопка "Добавить пользователя" удалена -->
            </div>

            <!-- Уведомления -->
            <?php if (isset($_GET['message'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php
                    switch ($_GET['message']) {
                        case 'verified': echo 'Пользователь успешно верифицирован!'; break;
                        case 'unverified': echo 'Пользователь снят с верификации!'; break;
                        case 'admin_created': echo 'Пользователю назначена роль администратора!'; break;
                        case 'owner_created': echo 'Пользователю назначена роль владельца школы!'; break;
                        case 'moderator_created': echo 'Пользователю назначена роль модератора!'; break;
                        case 'deleted': echo 'Пользователь успешно удален!'; break;
                    }
                    ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Ошибки -->
            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php
                    switch ($_GET['error']) {
                        case 'self_delete': echo 'Вы не можете удалить свой собственный аккаунт!'; break;
                        case 'user_has_schools': echo 'Невозможно удалить пользователя, у которого есть школы!'; break;
                    }
                    ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Фильтры и поиск -->
            <div class="card dashboard-card mb-4">
                <div class="card-body">
                    <form method="GET" class="filter-form">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="input-group">
                                    <input type="text" 
                                           class="form-control" 
                                           name="search" 
                                           placeholder="Поиск по email или имени..."
                                           value="<?= htmlspecialchars($search) ?>">
                                    <button class="btn btn-outline-primary" type="submit">
                                        <i class="fas fa-search"></i>
                                    </button>
                                    <?php if (!empty($search)): ?>
                                        <a href="users.php?role=<?= htmlspecialchars($role_filter) ?>&verified=<?= htmlspecialchars($verified_filter) ?>" 
                                           class="btn btn-outline-secondary" 
                                           title="Очистить поиск">
                                            <i class="fas fa-times"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <select class="form-select" name="role" onchange="this.form.submit()">
                                    <option value="">Все роли</option>
                                    <option value="admin" <?= $role_filter === 'admin' ? 'selected' : '' ?>>Администраторы</option>
                                    <option value="owner" <?= $role_filter === 'owner' ? 'selected' : '' ?>>Владельцы школ</option>
                                    <option value="moderator" <?= $role_filter === 'moderator' ? 'selected' : '' ?>>Модераторы</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <div class="d-flex gap-2">
                                    <select class="form-select" name="verified" onchange="this.form.submit()">
                                        <option value="">Все статусы</option>
                                        <option value="verified" <?= $verified_filter === 'verified' ? 'selected' : '' ?>>Верифицированные</option>
                                        <option value="not_verified" <?= $verified_filter === 'not_verified' ? 'selected' : '' ?>>Не верифицированные</option>
                                    </select>
                                    <?php if (!empty($search) || !empty($role_filter) || !empty($verified_filter)): ?>
                                        <a href="users.php" class="btn btn-outline-danger">
                                            <i class="fas fa-times"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Таблица пользователей -->
            <div class="card dashboard-card">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0 section-title">
                        <i class="fas fa-list me-2"></i> Список пользователей
                        <?php if (!empty($search) || !empty($role_filter) || !empty($verified_filter)): ?>
                            <small class="text-muted fs-6">
                                (отфильтровано: <?= count($users) ?>)
                            </small>
                        <?php endif; ?>
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Пользователь</th>
                                    <th>Email</th>
                                    <th>Роль</th>
                                    <th>Статус</th>
                                    <th>Дата регистрации</th>
                                    <th class="action-buttons">Действия</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($users)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center py-4 text-muted">
                                            <i class="fas fa-users fa-2x mb-3"></i>
                                            <p>
                                                <?php if (!empty($search) || !empty($role_filter) || !empty($verified_filter)): ?>
                                                    Пользователи по вашему запросу не найдены
                                                <?php else: ?>
                                                    Нет пользователей для отображения
                                                <?php endif; ?>
                                            </p>
                                            <?php if (!empty($search) || !empty($role_filter) || !empty($verified_filter)): ?>
                                                <a href="users.php" class="btn btn-primary btn-sm">
                                                    Показать всех пользователей
                                                </a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($users as $user): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($user['id']) ?></td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="user-avatar me-3">
                                                        <?= strtoupper(substr($user['name'] ?: $user['email'], 0, 1)) ?>
                                                    </div>
                                                    <div>
                                                        <strong><?= htmlspecialchars($user['name'] ?: 'Без имени') ?></strong>
                                                        <?php if ($user['id'] == $_SESSION['user_id']): ?>
                                                            <br><small class="text-muted">(Вы)</small>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><?= htmlspecialchars($user['email']) ?></td>
                                            <td>
                                                <?php
                                                $role_classes = [
                                                    'admin' => 'role-admin',
                                                    'owner' => 'role-owner', 
                                                    'moderator' => 'role-moderator'
                                                ];
                                                $role_labels = [
                                                    'admin' => 'Админ',
                                                    'owner' => 'Владелец',
                                                    'moderator' => 'Модератор'
                                                ];
                                                ?>
                                                <span class="badge <?= $role_classes[$user['role']] ?>">
                                                    <?= $role_labels[$user['role']] ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if ($user['verified'] == 1): ?>
                                                    <span class="badge bg-success status-verified">
                                                        <i class="fas fa-check-circle me-1"></i>Верифицирован
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge bg-warning status-pending">
                                                        <i class="fas fa-clock me-1"></i>Не верифицирован
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <small class="text-muted">
                                                    <?= date('d.m.Y H:i', strtotime($user['created_at'])) ?>
                                                </small>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <!-- Кнопка просмотра профиля -->
                                                    <a href="../profile.php?id=<?= $user['id'] ?>" 
                                                       class="btn btn-outline-primary" 
                                                       title="Просмотр профиля"
                                                       target="_blank">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    
                                                    <!-- Кнопки верификации -->
                                                    <?php if ($user['verified'] == 0): ?>
                                                        <a href="?action=verify&id=<?= $user['id'] ?>&search=<?= urlencode($search) ?>&role=<?= urlencode($role_filter) ?>&verified=<?= urlencode($verified_filter) ?>" 
                                                           class="btn btn-outline-success" 
                                                           title="Верифицировать">
                                                            <i class="fas fa-check"></i>
                                                        </a>
                                                    <?php else: ?>
                                                        <a href="?action=unverify&id=<?= $user['id'] ?>&search=<?= urlencode($search) ?>&role=<?= urlencode($role_filter) ?>&verified=<?= urlencode($verified_filter) ?>" 
                                                           class="btn btn-outline-warning" 
                                                           title="Снять верификацию">
                                                            <i class="fas fa-times"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                    
                                                    <!-- Выпадающее меню для смены роли -->
                                                    <div class="btn-group">
                                                        <button type="button" class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown" title="Сменить роль">
                                                            <i class="fas fa-user-cog"></i>
                                                        </button>
                                                        <ul class="dropdown-menu">
                                                            <li>
                                                                <a class="dropdown-item" href="?action=make_admin&id=<?= $user['id'] ?>&search=<?= urlencode($search) ?>&role=<?= urlencode($role_filter) ?>&verified=<?= urlencode($verified_filter) ?>">
                                                                    <i class="fas fa-crown text-danger me-2"></i>Сделать админом
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a class="dropdown-item" href="?action=make_owner&id=<?= $user['id'] ?>&search=<?= urlencode($search) ?>&role=<?= urlencode($role_filter) ?>&verified=<?= urlencode($verified_filter) ?>">
                                                                    <i class="fas fa-school text-primary me-2"></i>Сделать владельцем
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a class="dropdown-item" href="?action=make_moderator&id=<?= $user['id'] ?>&search=<?= urlencode($search) ?>&role=<?= urlencode($role_filter) ?>&verified=<?= urlencode($verified_filter) ?>">
                                                                    <i class="fas fa-shield-alt text-warning me-2"></i>Сделать модератором
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                    
                                                    <!-- Кнопка удаления -->
                                                    <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                                        <a href="?action=delete&id=<?= $user['id'] ?>&search=<?= urlencode($search) ?>&role=<?= urlencode($role_filter) ?>&verified=<?= urlencode($verified_filter) ?>" 
                                                           class="btn btn-outline-danger" 
                                                           title="Удалить" 
                                                           onclick="return confirm('Удалить пользователя? Это действие нельзя отменить.')">
                                                            <i class="fas fa-trash"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-muted">
                            Показано <?= count($users) ?> пользователей
                        </div>
                        <nav>
                            <ul class="pagination mb-0">
                                <li class="page-item disabled"><a class="page-link" href="#">Назад</a></li>
                                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                <li class="page-item"><a class="page-link" href="#">2</a></li>
                                <li class="page-item"><a class="page-link" href="#">3</a></li>
                                <li class="page-item"><a class="page-link" href="#">Вперед</a></li>
                            </ul>
                        </nav>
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
        console.log('Страница управления пользователями загружена');
        
        // Авто-сабмит формы поиска при очистке
        const searchInput = document.querySelector('input[name="search"]');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                if (this.value === '') {
                    this.form.submit();
                }
            });
        }
    });
</script>
</body>
</html>