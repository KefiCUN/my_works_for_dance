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
$status_filter = $_GET['status'] ?? '';

// Базовый SQL запрос
$sql = "
    SELECT s.*, u.name as user_name 
    FROM schools s 
    LEFT JOIN users u ON s.user_id = u.id 
    WHERE 1=1
";

$params = [];

// Добавляем поиск по названию
if (!empty($search)) {
    $sql .= " AND s.name LIKE ?";
    $params[] = "%$search%";
}

// Добавляем фильтр по статусу
if ($status_filter === 'verified') {
    $sql .= " AND s.verified = 1";
} elseif ($status_filter === 'pending') {
    $sql .= " AND s.verified = 0";
}

// Сортировка
$sql .= " ORDER BY s.created_at DESC";

// Подготавливаем и выполняем запрос
$schools_stmt = $pdo->prepare($sql);
$schools_stmt->execute($params);
$schools = $schools_stmt->fetchAll();

// Обработка действий
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    $school_id = $_GET['id'] ?? null;
    
    switch ($action) {
        case 'verify':
            if ($school_id) {
                $stmt = $pdo->prepare("UPDATE schools SET verified = 1 WHERE id = ?");
                $stmt->execute([$school_id]);
                header("Location: schools.php?message=verified");
                exit;
            }
            break;
            
        case 'reject':
            if ($school_id) {
                $stmt = $pdo->prepare("UPDATE schools SET verified = 0 WHERE id = ?");
                $stmt->execute([$school_id]);
                header("Location: schools.php?message=rejected");
                exit;
            }
            break;
            
        case 'delete':
            if ($school_id) {
                $stmt = $pdo->prepare("DELETE FROM schools WHERE id = ?");
                $stmt->execute([$school_id]);
                header("Location: schools.php?message=deleted");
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
    <title>Управление школами | Админ-панель</title>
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
        .status-rejected { color: var(--danger); }
        
        .table-hover tbody tr:hover {
            background-color: rgba(0,0,0,0.02);
        }
        
        .action-buttons {
            min-width: 200px;
        }
        
        .filter-form .form-control,
        .filter-form .form-select {
            border-radius: 6px;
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
                    <a class="nav-link active" href="schools.php">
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

<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="fw-bold text-dark">
                    <i class="fas fa-school me-2"></i>Управление школами
                </h1>
                <a href="../add-school.php" class="btn btn-primary">
                    <i class="fas fa-plus-circle me-2"></i>Добавить школу
                </a>
            </div>

            <!-- Уведомления -->
            <?php if (isset($_GET['message'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php
                    switch ($_GET['message']) {
                        case 'verified': echo 'Школа успешно верифицирована!'; break;
                        case 'rejected': echo 'Школа отклонена!'; break;
                        case 'deleted': echo 'Школа успешно удалена!'; break;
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
                            <div class="col-md-6">
                                <div class="input-group">
                                    <input type="text" 
                                           class="form-control" 
                                           name="search" 
                                           placeholder="Поиск по названию школы..."
                                           value="<?= htmlspecialchars($search) ?>">
                                    <button class="btn btn-outline-primary" type="submit">
                                        <i class="fas fa-search"></i>
                                    </button>
                                    <?php if (!empty($search)): ?>
                                        <a href="schools.php?status=<?= htmlspecialchars($status_filter) ?>" 
                                           class="btn btn-outline-secondary" 
                                           title="Очистить поиск">
                                            <i class="fas fa-times"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex gap-2 justify-content-end">
                                    <select class="form-select w-auto" name="status" onchange="this.form.submit()">
                                        <option value="">Все статусы</option>
                                        <option value="verified" <?= $status_filter === 'verified' ? 'selected' : '' ?>>Проверенные</option>
                                        <option value="pending" <?= $status_filter === 'pending' ? 'selected' : '' ?>>На модерации</option>
                                    </select>
                                    <?php if (!empty($search) || !empty($status_filter)): ?>
                                        <a href="schools.php" class="btn btn-outline-danger">
                                            <i class="fas fa-times me-2"></i>Сбросить
                                        </a>
                                    <?php endif; ?>
                                    <button class="btn btn-outline-secondary">
                                        <i class="fas fa-download me-2"></i>Экспорт
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Таблица школ -->
            <div class="card dashboard-card">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0 section-title">
                        <i class="fas fa-list me-2"></i> Список школ
                        <?php if (!empty($search) || !empty($status_filter)): ?>
                            <small class="text-muted fs-6">
                                (отфильтровано: <?= count($schools) ?>)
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
                                    <th>BDC код</th>
                                    <th>Название</th>
                                    <th>Город</th>
                                    <th>Статус</th>
                                    <th>Рейтинг</th>
                                    <th>Добавлено</th>
                                    <th class="action-buttons">Действия</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($schools)): ?>
                                    <tr>
                                        <td colspan="8" class="text-center py-4 text-muted">
                                            <i class="fas fa-school fa-2x mb-3"></i>
                                            <p>
                                                <?php if (!empty($search) || !empty($status_filter)): ?>
                                                    Школы по вашему запросу не найдены
                                                <?php else: ?>
                                                    Нет школ для отображения
                                                <?php endif; ?>
                                            </p>
                                            <?php if (!empty($search) || !empty($status_filter)): ?>
                                                <a href="schools.php" class="btn btn-primary btn-sm">
                                                    Показать все школы
                                                </a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($schools as $school): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($school['id']) ?></td>
                                            <td>
                                                <span class="badge bg-secondary">BDC-<?= str_pad($school['id'], 4, '0', STR_PAD_LEFT) ?></span>
                                            </td>
                                            <td>
                                                <strong><?= htmlspecialchars($school['name']) ?></strong>
                                                <?php if ($school['user_name']): ?>
                                                    <br><small class="text-muted">Добавил: <?= htmlspecialchars($school['user_name']) ?></small>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= htmlspecialchars($school['city']) ?></td>
                                            <td>
                                                <?php if ($school['verified'] == 1): ?>
                                                    <span class="badge bg-success status-verified">
                                                        <i class="fas fa-check-circle me-1"></i>Проверено
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge bg-warning status-pending">
                                                        <i class="fas fa-clock me-1"></i>На модерации
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <span class="badge bg-primary">9.25</span>
                                            </td>
                                            <td>
                                                <small class="text-muted">
                                                    <?= date('d.m.Y', strtotime($school['created_at'])) ?>
                                                </small>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <!-- Кнопка просмотра карточки школы -->
                                                    <a href="../school.php?id=<?= $school['id'] ?>" 
                                                       class="btn btn-outline-primary" 
                                                       title="Просмотр карточки"
                                                       target="_blank">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <?php if ($school['verified'] == 0): ?>
                                                        <a href="?action=verify&id=<?= $school['id'] ?>&search=<?= urlencode($search) ?>&status=<?= urlencode($status_filter) ?>" 
                                                           class="btn btn-outline-success" 
                                                           title="Верифицировать">
                                                            <i class="fas fa-check"></i>
                                                        </a>
                                                    <?php else: ?>
                                                        <a href="?action=reject&id=<?= $school['id'] ?>&search=<?= urlencode($search) ?>&status=<?= urlencode($status_filter) ?>" 
                                                           class="btn btn-outline-warning" 
                                                           title="Отклонить">
                                                            <i class="fas fa-times"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                    <a href="?action=delete&id=<?= $school['id'] ?>&search=<?= urlencode($search) ?>&status=<?= urlencode($status_filter) ?>" 
                                                       class="btn btn-outline-danger" 
                                                       title="Удалить" 
                                                       onclick="return confirm('Удалить школу?')">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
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
                            Показано <?= count($schools) ?> школ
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
        console.log('Страница управления школами загружена');
        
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