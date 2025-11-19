<?php
session_start();
require 'config/db.php';

$search = trim($_GET['search'] ?? '');

// Запрос всех школ с именем города
if ($search !== '') {
    $stmt = $pdo->prepare("
        SELECT s.*, c.name AS city_name 
        FROM schools s 
        LEFT JOIN cities c ON s.city_id = c.id 
        WHERE s.name LIKE ? OR c.name LIKE ? 
        ORDER BY s.rating DESC
    ");
    $stmt->execute(["%$search%", "%$search%"]);
} else {
    $stmt = $pdo->query("
        SELECT s.*, c.name AS city_name 
        FROM schools s 
        LEFT JOIN cities c ON s.city_id = c.id 
        ORDER BY s.rating DESC
    ");
}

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

                <div class="navbar-search header-search-form flex-grow-1">
                    <form method="GET" action="index.php" class="row g-3 justify-content-center">
                        <div class="col-md-6 mx-auto">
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
                        <a href="dashboard.php" class="btn btn-outline-light btn-lg">Личный кабинет</a>
                        <a href="logout.php" class="btn btn-outline-danger btn-lg ms-3">Выйти</a>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-outline-light btn-lg px-5">
                            <i class="fas fa-sign-in-alt me-2"></i>Войти
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>

    <!-- ГЕРОЙ-СЕКЦИЯ -->
    <section class="hero-section">
        <div class="container text-center">
            <h1 class="display-4 mb-4 fw-bold">Найдите идеальную школу танцев</h1>
            <p class="lead mb-5">Крупнейший каталог танцевальных школ с подробной информацией и отзывами</p>
            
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

    <!-- СПИСОК ШКОЛ -->
    <div class="container my-5">
        <div class="row g-4">
            <?php if (empty($schools)): ?>
                <div class="col-12">
                    <div class="alert alert-info text-center py-5">
                        <i class="fas fa-search fa-3x mb-3"></i>
                        <h4>Школы не найдены</h4>
                        <p>Попробуйте изменить запрос или добавить новую школу</p>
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
                                    <?= htmlspecialchars($school['city_name'] ?? $school['city']) ?>
                                </h6>

                                <p class="card-text flex-grow-1">
                                    <?= nl2br(htmlspecialchars(mb_substr($school['description'] ?? '', 0, 150))) ?>...
                                </p>

                                <div class="mb-3">
                                    <div class="rating-stars d-inline">
                                        <?= str_repeat('★', floor($school['rating'])) ?>
                                        <?= ($school['rating'] - floor($school['rating'])) >= 0.5 ? '☆' : '' ?>
                                        <?= str_repeat('☆', 10 - ceil($school['rating'])) ?>
                                    </div>
                                    <div class="text-muted ms-2 d-inline"><?= number_format($school['rating'], 2) ?> из 10</div>
                                </div>

                                <a href="school.php?id=<?= $school['id'] ?>" class="btn btn-outline-primary w-100 rounded-pill mt-auto">
                                    <i class="fas fa-eye me-2"></i>Подробнее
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

    <script>
        const header = document.querySelector('header');
        const searchInHeader = document.querySelector('.navbar-search');
        const heroSection = document.querySelector('.hero-section');

        window.addEventListener('scroll', () => {
            if (window.pageYOffset > heroSection.offsetHeight - 120) {
                searchInHeader.classList.add('show');
                header.style.background = 'rgba(0,0,0,0.95)';
                header.style.backdropFilter = 'blur(10px)';
            } else {
                searchInHeader.classList.remove('show');
                header.style.background = '';
                header.style.backdropFilter = '';
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>