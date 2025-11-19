<?php
session_start();
require 'config/db.php';

// Поиск
$search = trim($_GET['search'] ?? '');

// Фильтры
$city_id = $_GET['city_id'] ?? '';
$verified_only = $_GET['verified_only'] ?? 0;
$min_rating = $_GET['min_rating'] ?? 0;
$style_filter = $_GET['style'] ?? '';

// Получаем список городов для фильтра
$cities_stmt = $pdo->query("SELECT id, name FROM cities ORDER BY name");
$cities = $cities_stmt->fetchAll();

// Получаем уникальные стили для фильтра
$styles_stmt = $pdo->query("SELECT DISTINCT main_style FROM schools WHERE main_style IS NOT NULL AND main_style != '' ORDER BY main_style");
$styles = $styles_stmt->fetchAll();

// Основной запрос для школ
$sql = "SELECT s.*, c.name AS city_name 
        FROM schools s 
        JOIN cities c ON s.city_id = c.id 
        WHERE s.is_published = 1";

$params = [];
$conditions = [];

// Поиск
if ($search !== '') {
    $conditions[] = "(s.name LIKE ? OR c.name LIKE ? OR s.description LIKE ? OR s.styles LIKE ?)";
    $params = array_merge($params, ["%$search%", "%$search%", "%$search%", "%$search%"]);
}

// Фильтр по городу
if ($city_id !== '' && is_numeric($city_id)) {
    $conditions[] = "s.city_id = ?";
    $params[] = $city_id;
}

// Фильтр по проверенным школам
if ($verified_only) {
    $conditions[] = "s.verified = 1";
}

// Фильтр по минимальному рейтингу
if ($min_rating > 0) {
    $conditions[] = "s.rating >= ?";
    $params[] = $min_rating;
}

// Фильтр по стилю
if ($style_filter !== '') {
    $conditions[] = "(s.main_style = ? OR s.styles LIKE ?)";
    $params[] = $style_filter;
    $params[] = "%$style_filter%";
}

// Добавляем условия к запросу
if (!empty($conditions)) {
    $sql .= " AND " . implode(" AND ", $conditions);
}

// Сортировка по рейтингу (по убыванию)
$sql .= " ORDER BY s.rating DESC, s.reviews_count DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$schools = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Каталог школ танцев</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .hero-section {
            background: linear-gradient(135deg, #2c3e50, #1a1a2e);
            color: white;
            padding: 5rem 0 4rem;
            margin-bottom: 3rem;
        }
        .school-card {
            transition: transform 0.3s;
            height: 100%;
            border: 1px solid #dee2e6;
            border-radius: 0.75rem;
            overflow: hidden;
        }
        .school-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .badge-verified {
            background-color: #28a745;
            font-size: 0.8rem;
        }
        .rating-stars {
            color: #FFD700;
            font-size: 1.4rem;
        }
        .filter-card {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
        }
        .active-filters {
            background: #e7f3ff;
            border-radius: 0.5rem;
            padding: 1rem;
        }
        .filter-badge {
            background: #007bff;
            color: white;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-size: 0.875rem;
        }

        /* УМНАЯ ШАПКА */
        header {
            transition: all 0.3s ease;
            background: rgba(0,0,0,0.9);
            backdrop-filter: blur(10px);
        }
        .navbar-search {
            opacity: 0;
            visibility: hidden;
            transition: all 0.35s ease;
            transform: translateY(-15px);
        }
        .navbar-search.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        .header-search-form .input-group {
            max-width: 500px;
            margin: 0 auto;
        }
        @media (max-width: 768px) {
            .header-search-form .input-group {
                max-width: 100%;
            }
        }
    </style>
</head>
<body>

    <!-- УМНАЯ ШАПКА -->
    <header class="sticky-top shadow">
        <div class="container py-3">
            <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap">

                <a href="index.php" class="d-flex align-items-center text-white text-decoration-none">
                    <i class="fas fa-dance fa-2x me-3"></i>
                    <h4 class="mb-0 fw-bold">Каталог школ танцев</h4>
                </a>

                <!-- Поиск в шапке (появляется при скролле) -->
                <div class="navbar-search header-search-form flex-grow-1">
                    <form method="GET" action="index.php" class="row g-3 justify-content-center">
                        <div class="col-md-6">
                            <div class="input-group input-group-lg">
                                <input type="text" name="search" class="form-control form-control-lg" placeholder="Поиск школы или города..." value="<?= htmlspecialchars($search) ?>">
                                <button class="btn btn-primary btn-lg" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <div>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="dashboard.php" class="btn btn-outline-light me-2">Личный кабинет</a>
                        <a href="logout.php" class="btn btn-outline-danger">Выйти</a>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-outline-light btn-lg px-5">
                            <i class="fas fa-sign-in-alt me-2"></i>Войти
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>

    <!-- ГЕРОЙ-СЕКЦИЯ С ПОИСКОМ -->
    <section class="hero-section">
        <div class="container text-center">
            <h1 class="display-4 mb-4 fw-bold">Найдите идеальную школу танцев</h1>
            <p class="lead mb-5">Крупнейший каталог танцевальных школ России</p>
            
            <form method="GET" action="index.php" class="row g-3 justify-content-center">
                <div class="col-md-6">
                    <div class="input-group input-group-lg">
                        <input type="text" name="search" class="form-control form-control-lg" 
                               placeholder="Поиск по названию школы или городу..." value="<?= htmlspecialchars($search) ?>">
                        <button class="btn btn-primary btn-lg" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <div class="container">

        <!-- Активные фильтры -->
        <?php if ($city_id || $verified_only || $min_rating || $style_filter): ?>
        <div class="row mb-3">
            <div class="col-12">
                <div class="active-filters">
                    <h6 class="mb-2">Активные фильтры:</h6>
                    <div class="d-flex flex-wrap gap-2">
                        <?php if ($city_id): ?>
                            <?php 
                            $city_name = '';
                            foreach ($cities as $city) {
                                if ($city['id'] == $city_id) {
                                    $city_name = $city['name'];
                                    break;
                                }
                            }
                            ?>
                            <span class="filter-badge">
                                Город: <?= htmlspecialchars($city_name) ?>
                                <a href="<?= remove_filter('city_id') ?>" class="text-white ms-1">×</a>
                            </span>
                        <?php endif; ?>

                        <?php if ($verified_only): ?>
                            <span class="filter-badge">
                                Только проверенные
                                <a href="<?= remove_filter('verified_only') ?>" class="text-white ms-1">×</a>
                            </span>
                        <?php endif; ?>

                        <?php if ($min_rating): ?>
                            <span class="filter-badge">
                                Рейтинг от <?= $min_rating ?>
                                <a href="<?= remove_filter('min_rating') ?>" class="text-white ms-1">×</a>
                            </span>
                        <?php endif; ?>

                        <?php if ($style_filter): ?>
                            <span class="filter-badge">
                                Стиль: <?= htmlspecialchars($style_filter) ?>
                                <a href="<?= remove_filter('style') ?>" class="text-white ms-1">×</a>
                            </span>
                        <?php endif; ?>

                        <a href="index.php" class="btn btn-sm btn-outline-danger">Сбросить все</a>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- ФИЛЬТРЫ -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow-sm filter-card">
                    <div class="card-body">
                        <h5 class="card-title mb-4">
                            <i class="fas fa-filter text-primary me-2"></i>Фильтры
                        </h5>
                        <form method="GET" action="index.php" class="row g-3">
                            <!-- Поиск (скрытый) -->
                            <input type="hidden" name="search" value="<?= htmlspecialchars($search) ?>">
                            
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Город</label>
                                <select name="city_id" class="form-select">
                                    <option value="">Все города</option>
                                    <?php foreach ($cities as $city): ?>
                                        <option value="<?= $city['id'] ?>" <?= $city_id == $city['id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($city['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-bold">Стиль танца</label>
                                <select name="style" class="form-select">
                                    <option value="">Все стили</option>
                                    <?php foreach ($styles as $style_item): ?>
                                        <option value="<?= htmlspecialchars($style_item['main_style']) ?>" <?= $style_filter == $style_item['main_style'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($style_item['main_style']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-2">
                                <label class="form-label fw-bold">Рейтинг от</label>
                                <select name="min_rating" class="form-select">
                                    <option value="0">Любой</option>
                                    <option value="6" <?= $min_rating == 6 ? 'selected' : '' ?>>6+</option>
                                    <option value="7" <?= $min_rating == 7 ? 'selected' : '' ?>>7+</option>
                                    <option value="8" <?= $min_rating == 8 ? 'selected' : '' ?>>8+</option>
                                    <option value="9" <?= $min_rating == 9 ? 'selected' : '' ?>>9+</option>
                                </select>
                            </div>

                            <div class="col-md-2">
                                <label class="form-label fw-bold">Статус</label>
                                <select name="verified_only" class="form-select">
                                    <option value="0">Все школы</option>
                                    <option value="1" <?= $verified_only ? 'selected' : '' ?>>Только проверенные</option>
                                </select>
                            </div>

                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-search me-2"></i>Применить
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Информация о результатах -->
        <div class="row mb-3">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <h5>
                        Найдено школ: <span class="text-primary"><?= count($schools) ?></span>
                    </h5>
                    <?php if (!empty($schools)): ?>
                        <div class="text-muted">
                            Сортировка: по рейтингу
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- СПИСОК ШКОЛ ИЗ БАЗЫ -->
        <div class="row g-4">
            <?php if (empty($schools)): ?>
                <div class="col-12">
                    <div class="alert alert-info text-center py-5">
                        <i class="fas fa-search fa-3x mb-3"></i>
                        <h4>Школы не найдены</h4>
                        <p>Попробуйте изменить параметры поиска или <a href="index.php">сбросить фильтры</a></p>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($schools as $school): ?>
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card school-card h-100 shadow-sm">
                            <?php if ($school['verified']): ?>
                                <div class="position-absolute top-0 end-0 p-2">
                                    <span class="badge badge-verified text-white">Проверено</span>
                                </div>
                            <?php endif; ?>

                            <div class="card-body d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <h5 class="card-title mb-0"><?= htmlspecialchars($school['name']) ?></h5>
                                </div>

                                <h6 class="text-muted mb-3">
                                    <i class="fas fa-map-marker-alt text-secondary me-2"></i>
                                    <?= htmlspecialchars($school['city_name']) ?>
                                </h6>

                                <?php if ($school['main_style']): ?>
                                    <div class="mb-2">
                                        <span class="badge bg-light text-dark border">
                                            <i class="fas fa-music me-1"></i><?= htmlspecialchars($school['main_style']) ?>
                                        </span>
                                    </div>
                                <?php endif; ?>

                                <p class="card-text flex-grow-1">
                                    <?= nl2br(htmlspecialchars(mb_substr($school['description'], 0, 150))) ?>...
                                </p>

                                <div class="mb-3">
                                    <div class="rating-stars d-inline">
                                        <?php
                                        $rating = $school['rating'] ?? 0;
                                        $full = floor($rating);
                                        $half = $rating - $full >= 0.25 ? true : false;
                                        for ($i = 1; $i <= 10; $i++) {
                                            if ($i <= $full) echo '★';
                                            elseif ($half && $i == $full + 1) echo '⭐';
                                            else echo '☆';
                                        }
                                        ?>
                                    </div>
                                    <div class="text-muted ms-2 d-inline"><?= number_format($rating, 2) ?> из 10</div>
                                    <?php if ($school['reviews_count'] > 0): ?>
                                        <div class="text-muted small">(<?= $school['reviews_count'] ?> отзывов)</div>
                                    <?php endif; ?>
                                </div>

                                <a href="school.php?id=<?= $school['id'] ?>" class="btn btn-outline-primary w-100 rounded-pill mt-auto">
                                    <i class="fas fa-eye me-2"></i> Подробнее
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Футер -->
    <footer class="bg-dark text-light py-5 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6"><h5>Каталог школ танцев</h5><p>Лучший способ найти подходящую школу танцев в вашем городе.</p></div>
                <div class="col-md-3"><h5>Навигация</h5><ul class="list-unstyled"><li><a href="index.php" class="text-light text-decoration-none">Главная</a></li></ul></div>
                <div class="col-md-3"><h5>Контакты</h5><p>Email: info@dance-schools.ru</p></div>
            </div>
            <hr>
            <div class="text-center"><p>&copy; 2025 Каталог школ танцев. Все права защищены.</p></div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const header = document.querySelector('header');
        const searchInHeader = document.querySelector('.navbar-search');
        const heroSection = document.querySelector('.hero-section');

        window.addEventListener('scroll', () => {
            if (window.pageYOffset > heroSection.offsetHeight - 120) {
                searchInHeader.classList.add('show');
            } else {
                searchInHeader.classList.remove('show');
            }
        });
    </script>
</body>
</html>

<?php
// Функция для удаления конкретного фильтра из URL
function remove_filter($filter_name) {
    $params = $_GET;
    unset($params[$filter_name]);
    return 'index.php?' . http_build_query($params);
}
?>