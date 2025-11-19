<?php
session_start();
require 'config/db.php';

// Получаем ID школы из параметра URL
$school_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!$school_id) {
    header('Location: index.php');
    exit;
}

// Запрос данных школы с названием города
$sql = "SELECT s.*, c.name AS city_name 
        FROM schools s 
        JOIN cities c ON s.city_id = c.id 
        WHERE s.id = ? AND s.is_published = 1";

$stmt = $pdo->prepare($sql);
$stmt->execute([$school_id]);
$school = $stmt->fetch();

// Если школа не найдена
if (!$school) {
    die("Школа не найдена или не опубликована.");
}

// Парсим JSON с социальными ссылками
$social_links = json_decode($school['social_links'] ?? '[]', true);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($school['name']) ?> - Школа танцев</title>
    
    <!-- Подключение Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Подключение иконок FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #2c3e50;
            --secondary: #e67e22;
            --accent: #3498db;
            --light: #f5f5f5;
            --dark: #2c3e50;
            --success: #27ae60;
            --warning: #f39c12;
            --danger: #e74c3c;
            --gray: #95a5a6;
        }
        
        body {
            background-color: #f8f9fa;
            color: #333;
            line-height: 1.6;
            padding-top: 0;
        }
        
        .school-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin: 20px auto;
            max-width: 1200px;
        }
        
        .school-header {
            background: linear-gradient(135deg, var(--primary), #1a1a2e);
            color: white;
            padding: 25px 30px;
        }
        
        .bdc-badge {
            background: rgba(255, 255, 255, 0.2);
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 1.1rem;
            font-weight: bold;
        }
        
        .verification-badge {
            background: var(--success);
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
        }
        
        .style-badge {
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.9rem;
            margin: 2px;
        }
        
        .style-badge.primary {
            background: var(--secondary);
            color: white;
        }
        
        .style-badge.secondary {
            background: #e8f4fc;
            color: var(--accent);
            border: 1px solid var(--accent);
        }
        
        .social-link {
            display: flex;
            align-items: center;
            padding: 8px 15px;
            background: #f5f5f5;
            border-radius: 5px;
            text-decoration: none;
            color: #333;
            transition: all 0.3s;
            flex-direction: column;
            text-align: center;
            min-width: 120px;
        }
        
        .social-link:hover {
            background: #e5e5e5;
            transform: translateY(-2px);
        }
        
        .social-link i {
            margin-right: 0;
            font-size: 1.5rem;
            margin-bottom: 5px;
        }
        
        .social-link-name {
            font-size: 0.8rem;
            margin-top: 3px;
            color: #666;
        }
        
        .teacher-card {
            background: #f9f9f9;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
        }
        
        .teacher-style {
            font-size: 0.8rem;
            color: var(--secondary);
            font-weight: bold;
        }
        
        .info-block {
            position: relative;
            margin-bottom: 2rem;
        }
        
        .block-number {
            position: absolute;
            top: 0;
            right: 0;
            background: var(--secondary);
            color: white;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 0.9rem;
        }
        
        .section-title {
            border-bottom: 2px solid var(--secondary);
            padding-bottom: 0.5rem;
            margin-bottom: 1.5rem;
            color: var(--primary);
        }
        
        .rating-stars {
            color: #FFD700;
            font-size: 1.4rem;
        }
        
        .back-button {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .back-button:hover {
            background: rgba(255, 255, 255, 0.3);
            color: white;
        }
        
        .contact-btn {
            background: var(--warning);
            border: none;
            padding: 10px 20px;
            border-radius: 25px;
            font-weight: bold;
            transition: all 0.3s;
        }
        
        .contact-btn:hover {
            background: #e67e22;
            transform: translateY(-2px);
        }

        /* УМНАЯ ШАПКА из index.php */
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
            
            .school-header {
                padding: 15px;
            }
            
            .header-actions {
                flex-direction: column;
                gap: 10px;
                margin-top: 15px;
            }
            
            .school-basic-info {
                flex-direction: column;
                text-align: center;
            }
            
            .school-images {
                margin: 0 auto 15px;
                align-items: center;
            }
        }
    </style>
</head>
<body>

    <!-- УМНАЯ ШАПКА из index.php -->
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
                                <input type="text" name="search" class="form-control form-control-lg" placeholder="Поиск школы или города...">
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

    <!-- Шапка профиля школы -->
    <div class="school-card">
        <div class="school-header">
            <div class="d-flex justify-content-between align-items-start flex-wrap">
                <div class="flex-grow-1">
                    <a href="index.php" class="back-button d-inline-flex align-items-center mb-3">
                        <i class="fas fa-arrow-left me-2"></i> Назад к каталогу
                    </a>
                    
                    <div class="d-flex align-items-center mb-2 flex-wrap">
                        <span class="bdc-badge me-2"><?= htmlspecialchars($school['bdc_code']) ?></span>
                        <?php if ($school['verified']): ?>
                        <span class="verification-badge">
                            <i class="fas fa-check-circle me-1"></i> Проверенная школа
                        </span>
                        <?php endif; ?>
                    </div>
                    
                    <h1 class="h2 mb-1"><?= htmlspecialchars($school['name']) ?></h1>
                    <?php if ($school['full_name']): ?>
                    <p class="mb-0 opacity-75"><?= htmlspecialchars($school['full_name']) ?></p>
                    <?php endif; ?>
                </div>
                
                <!-- Только 2 кнопки как просили -->
                <div class="header-actions d-flex gap-2">
                    <?php if ($school['phone']): ?>
                    <a href="tel:<?= htmlspecialchars($school['phone']) ?>" class="btn btn-light">
                        <i class="fas fa-phone me-1"></i> Позвонить
                    </a>
                    <?php endif; ?>
                    
                    <button class="btn contact-btn">
                        <i class="fas fa-pencil-alt me-1"></i> Записаться
                    </button>
                </div>
            </div>
        </div>
        
        <div class="row g-0">
            <!-- Левая колонка -->
            <div class="col-lg-4 border-end p-4">
                <!-- Блок 1: Основная информация -->
                <div class="info-block">
                    <span class="block-number">1</span>
                    
                    <h2 class="h5 section-title">
                        <i class="fas fa-info-circle text-secondary me-2"></i> Основная информация
                    </h2>
                    
                    <div class="school-basic-info d-flex flex-column">
                        <div class="school-images d-flex justify-content-center mb-3">
                            <div class="d-flex flex-column align-items-center">
                                <div class="school-avatar bg-light rounded d-flex align-items-center justify-content-center mb-2" style="width: 120px; height: 120px;">
                                    <?php if ($school['logo']): ?>
                                        <img src="<?= htmlspecialchars($school['logo']) ?>" alt="Логотип" class="img-fluid rounded" style="max-width: 100%; max-height: 100%;">
                                    <?php else: ?>
                                        <i class="fas fa-school text-muted fa-2x"></i>
                                    <?php endif; ?>
                                </div>
                                <small class="text-muted">Логотип школы</small>
                            </div>
                        </div>
                        
                        <div class="school-details">
                            <!-- Рейтинг -->
                            <div class="school-rating d-flex align-items-center justify-content-center mb-3">
                                <div class="rating-stars me-2">
                                    <?php
                                    $rating = $school['rating'] ?? 0;
                                    $full_stars = floor($rating);
                                    $half_star = ($rating - $full_stars) >= 0.5;
                                    $empty_stars = 5 - $full_stars - ($half_star ? 1 : 0);
                                    
                                    for ($i = 0; $i < $full_stars; $i++) {
                                        echo '<i class="fas fa-star"></i>';
                                    }
                                    
                                    if ($half_star) {
                                        echo '<i class="fas fa-star-half-alt"></i>';
                                    }
                                    
                                    for ($i = 0; $i < $empty_stars; $i++) {
                                        echo '<i class="far fa-star"></i>';
                                    }
                                    ?>
                                </div>
                                <div class="rating-value fw-bold"><?= number_format($rating, 1) ?>/5</div>
                                <?php if ($school['reviews_count'] > 0): ?>
                                <div class="text-muted ms-2">(<?= $school['reviews_count'] ?> отзывов)</div>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Местоположение -->
                            <div class="location text-muted mb-3 text-center">
                                <i class="fas fa-map-marker-alt me-1"></i> 
                                <strong><?= htmlspecialchars($school['city_name']) ?></strong>
                                <?php if ($school['address']): ?>
                                <br><?= htmlspecialchars($school['address']) ?>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Описание -->
                            <?php if ($school['description']): ?>
                            <div class="description text-dark">
                                <p><?= nl2br(htmlspecialchars($school['description'])) ?></p>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Блок 2: Направления танцев -->
                <div class="info-block">
                    <span class="block-number">2</span>
                    
                    <h2 class="h5 section-title">
                        <i class="fas fa-music text-secondary me-2"></i> Направления танцев
                    </h2>
                    
                    <?php if ($school['main_style'] || $school['styles']): ?>
                    <div class="mb-3">
                        <?php if ($school['main_style']): ?>
                        <div class="fw-bold mb-2">Основной стиль:</div>
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <span class="style-badge primary"><?= htmlspecialchars($school['main_style']) ?></span>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($school['styles']): ?>
                        <div class="fw-bold mb-2">Все стили:</div>
                        <div class="d-flex flex-wrap gap-2">
                            <?php
                            $styles = explode(',', $school['styles']);
                            foreach ($styles as $style):
                                $style = trim($style);
                                if ($style && $style !== $school['main_style']):
                            ?>
                                <span class="style-badge secondary"><?= htmlspecialchars($style) ?></span>
                            <?php
                                endif;
                            endforeach;
                            ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php else: ?>
                    <p class="text-muted">Информация о стилях танцев пока не добавлена.</p>
                    <?php endif; ?>
                </div>
                
                <!-- Блок 3: Контакты -->
                <div class="info-block">
                    <span class="block-number">3</span>
                    
                    <h2 class="h5 section-title">
                        <i class="fas fa-phone text-secondary me-2"></i> Контакты
                    </h2>
                    
                    <div class="contact-info">
                        <?php if ($school['phone']): ?>
                        <div class="mb-3">
                            <div class="fw-bold">Телефон:</div>
                            <div>
                                <a href="tel:<?= htmlspecialchars($school['phone']) ?>" class="text-decoration-none">
                                    <?= htmlspecialchars($school['phone']) ?>
                                </a>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($school['contact_email']): ?>
                        <div class="mb-3">
                            <div class="fw-bold">Email:</div>
                            <div>
                                <a href="mailto:<?= htmlspecialchars($school['contact_email']) ?>" class="text-decoration-none">
                                    <?= htmlspecialchars($school['contact_email']) ?>
                                </a>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($school['website']): ?>
                        <div class="mb-3">
                            <div class="fw-bold">Сайт:</div>
                            <div>
                                <a href="<?= htmlspecialchars($school['website']) ?>" target="_blank" class="text-decoration-none">
                                    <?= htmlspecialchars($school['website']) ?>
                                </a>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Блок 4: Социальные сети -->
                <?php if (!empty($social_links)): ?>
                <div class="info-block">
                    <span class="block-number">4</span>
                    
                    <h2 class="h5 section-title">
                        <i class="fas fa-share-alt text-secondary me-2"></i> Социальные сети
                    </h2>
                    
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach ($social_links as $link): 
                            $platform = strtolower($link['platform'] ?? '');
                            $icon_class = "fab fa-{$platform}";
                            
                            // Для некоторых платформ нужны специальные иконки
                            if ($platform === 'tiktok') $icon_class = "fab fa-tiktok";
                            if ($platform === 'vk') $icon_class = "fab fa-vk";
                            if ($platform === 'telegram') $icon_class = "fab fa-telegram";
                        ?>
                        <a href="<?= htmlspecialchars($link['url']) ?>" target="_blank" class="social-link">
                            <i class="<?= $icon_class ?>"></i> 
                            <span><?= htmlspecialchars($link['platform']) ?></span>
                            <?php if (!empty($link['description'])): ?>
                            <span class="social-link-name"><?= htmlspecialchars($link['description']) ?></span>
                            <?php endif; ?>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Правая колонка -->
            <div class="col-lg-8 p-4">
                <!-- Блок 5: Дополнительная информация -->
                <div class="info-block">
                    <span class="block-number">5</span>
                    
                    <h2 class="h5 section-title">
                        <i class="fas fa-star text-secondary me-2"></i> Дополнительная информация
                    </h2>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="fw-bold text-muted">Код школы:</div>
                                <div class="h5 text-primary"><?= htmlspecialchars($school['bdc_code']) ?></div>
                            </div>
                            
                            <div class="mb-3">
                                <div class="fw-bold text-muted">Статус:</div>
                                <div>
                                    <?php if ($school['verified']): ?>
                                    <span class="badge bg-success">Проверенная школа</span>
                                    <?php else: ?>
                                    <span class="badge bg-secondary">На проверке</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="fw-bold text-muted">Дата добавления:</div>
                                <div><?= date('d.m.Y', strtotime($school['created_at'])) ?></div>
                            </div>
                            
                            <div class="mb-3">
                                <div class="fw-bold text-muted">Последнее обновление:</div>
                                <div><?= date('d.m.Y H:i', strtotime($school['updated_at'])) ?></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Дополнительные поля можно добавить здесь -->
                    <div class="mt-4 p-3 bg-light rounded">
                        <h6 class="fw-bold">Информация для связи</h6>
                        <p class="mb-0 small">
                            Для получения подробной информации о расписании, стоимости занятий и наличии мест 
                            свяжитесь с администрацией школы по указанным контактам.
                        </p>
                    </div>
                </div>
                
                <!-- Блок 6: Фотогалерея -->
                <div class="info-block">
                    <span class="block-number">6</span>
                    
                    <h2 class="h5 section-title">
                        <i class="fas fa-camera text-secondary me-2"></i> Фотогалерея
                    </h2>
                    
                    <?php if ($school['photos']): 
                        $photos = json_decode($school['photos'], true);
                        if (!empty($photos)):
                    ?>
                        <div class="row g-2">
                            <?php foreach (array_slice($photos, 0, 6) as $index => $photo): ?>
                            <div class="col-4 col-md-2">
                                <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 100px; background-image: url('<?= htmlspecialchars($photo) ?>'); background-size: cover; background-position: center;">
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="row g-2">
                            <?php for ($i = 1; $i <= 6; $i++): ?>
                            <div class="col-4 col-md-2">
                                <div class="bg-light rounded d-flex align-items-center justify-content-center text-muted" style="height: 100px;">
                                    Фото <?= $i ?>
                                </div>
                            </div>
                            <?php endfor; ?>
                        </div>
                        <p class="text-muted mt-2 small">Школа пока не добавила фотографии</p>
                    <?php 
                        endif;
                    else: 
                    ?>
                    <div class="text-center py-4">
                        <i class="fas fa-camera fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Фотогалерея пока пуста</p>
                    </div>
                    <?php endif; ?>
                </div>
                
                <!-- Блок 7: Отзывы -->
                <div class="info-block">
                    <span class="block-number">7</span>
                    
                    <h2 class="h5 section-title">
                        <i class="fas fa-comments text-secondary me-2"></i> Отзывы
                    </h2>
                    
                    <?php if ($school['reviews_count'] > 0): ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        У школы <?= $school['reviews_count'] ?> отзывов со средним рейтингом <?= number_format($school['rating'], 1) ?>/5
                    </div>
                    
                    <!-- Здесь можно вывести несколько последних отзывов -->
                    <div class="text-center py-3">
                        <button class="btn btn-outline-primary">
                            <i class="fas fa-eye me-2"></i> Показать все отзывы
                        </button>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-4">
                        <i class="fas fa-comment-slash fa-2x text-muted mb-3"></i>
                        <p class="text-muted">Пока нет отзывов о школе</p>
                        <button class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-pen me-2"></i> Оставить первый отзыв
                        </button>
                    </div>
                    <?php endif; ?>
                </div>
                
                <!-- Блок 8: Похожие школы -->
                <div class="info-block">
                    <span class="block-number">8</span>
                    
                    <h2 class="h5 section-title">
                        <i class="fas fa-school text-secondary me-2"></i> Похожие школы
                    </h2>
                    
                    <div class="alert alert-light">
                        <i class="fas fa-info-circle me-2"></i>
                        Рекомендации по похожим школам появятся здесь в ближайшее время
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Футер из index.php -->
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

    <!-- Подключение Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Простой скрипт для обработки записи на занятие
        document.addEventListener('DOMContentLoaded', function() {
            const signupBtn = document.querySelector('.contact-btn');
            
            if (signupBtn) {
                signupBtn.addEventListener('click', function() {
                    const schoolName = '<?= addslashes($school['name']) ?>';
                    const phone = '<?= addslashes($school['phone']) ?>';
                    const email = '<?= addslashes($school['contact_email']) ?>';
                    
                    let message = `Я хочу записаться в школу "${schoolName}"`;
                    
                    if (phone) {
                        message += `\nТелефон для связи: ${phone}`;
                    }
                    
                    if (email) {
                        message += `\nEmail: ${email}`;
                    }
                    
                    alert('Форма записи скоро будет доступна!\n\n' + message);
                });
            }

            // Скрипт для умной шапки из index.php
            const header = document.querySelector('header');
            const searchInHeader = document.querySelector('.navbar-search');
            const schoolCard = document.querySelector('.school-card');

            if (schoolCard) {
                window.addEventListener('scroll', () => {
                    if (window.pageYOffset > 100) {
                        searchInHeader.classList.add('show');
                    } else {
                        searchInHeader.classList.remove('show');
                    }
                });
            }
        });
    </script>
</body>
</html>