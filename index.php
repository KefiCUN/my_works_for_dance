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

        /* УМНАЯ ШАПКА */
        header {
            transition: all 0.3s ease;
            background: rgb(0,0,0,0.9);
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

        /* Чтобы поиск в шапке был ТОЧНО КАК в hero */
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

                <!-- Логотип -->
                <a href="index.php" class="d-flex align-items-center text-white text-decoration-none">
                    <i class="fas fa-dance fa-2x me-3"></i>
                    <h4 class="mb-0 fw-bold">Каталог школ танцев</h4>
                </a>

                <!-- Поиск в шапке — появляется при прокрутке -->
                <div class="navbar-search header-search-form flex-grow-1">
                    <form method="GET" action="index.php" class="row g-3 justify-content-center">
                        <div class="col-md-6">
                            <div class="input-group input-group-lg">
                                <input type="text" name="search" class="form-control form-control-lg"
                                       placeholder="Поиск по названию школы или городу..."
                                       value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                                <button class="btn btn-primary btn-lg" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Войти -->
                <div>
                    <a href="login.php" class="btn btn-outline-light btn-lg px-5">
                        <i class="fas fa-sign-in-alt me-2"></i>Войти
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- ГЕРОЙ-СЕКЦИЯ -->
    <section class="hero-section">
        <div class="container text-center">
            <h1 class="display-4 mb-4 fw-bold">Найдите идеальную школу танцев</h1>
            <p class="lead mb-5">Крупнейший каталог танцевальных школ с подробной информацией и отзывами</p>
            
            <!-- Главное поле поиска -->
            <form method="GET" action="index.php" class="row g-3 justify-content-center">
                <div class="col-md-6">
                    <div class="input-group input-group-lg">
                        <input type="text" name="search" 
                               class="form-control form-control-lg" 
                               placeholder="Поиск по названию школы или городу..." 
                               value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                        <button class="btn btn-primary btn-lg" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <!-- Фильтры -->
    <div class="container">
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-4">Фильтры</h5>
                        <form class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Город</label>
                                <select class="form-select"><option>Все города</option></select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Статус</label>
                                <select class="form-select"><option>Все школы</option><option>Только проверенные</option></select>
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary w-100">Применить</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Карточка TangoS -->
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5 col-xl-4 mb-4">
                <div class="card school-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h5 class="card-title mb-0">TangoS</h5>
                            <span class="badge badge-verified text-white">Проверено</span>
                        </div>
                        <h6 class="text-muted mb-3">
                            <i class="fas fa-map-marker-alt text-secondary me-2"></i>Самара
                        </h6>
                        <p class="card-text mb-4">
                            Школа Аргентинского танго в Самаре.<br>
                            Профессиональные преподаватели с многолетним опытом...
                        </p>
                        <div class="mb-3">
                            <div class="rating-stars d-inline">★★★★★★★★★★</div>
                            <div class="text-muted ms-2 d-inline">9.25 из 10</div>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-0 pt-0">
                        <a href="#" class="btn btn-outline-primary w-100 rounded-pill">
                            <i class="fas fa-eye me-2"></i>Подробнее
                        </a>
                    </div>
                </div>
            </div>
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

    <!-- JavaScript — плавное появление поиска в шапке -->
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