<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация | Каталог школ танцев</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #2c3e50, #1a1a2e);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .register-card {
            background: white;
            border-radius: 1rem;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            padding: 3rem 2.5rem;
            width: 100%;
            max-width: 460px;
        }
        .register-title {
            font-weight: 700;
            font-size: 2rem;
            text-align: center;
            margin-bottom: 2.5rem;
            color: #1a1a2e;
        }
        .form-control-lg {
            padding: 0.9rem 1.2rem;
            border-radius: 0.6rem;
            border: 1.5px solid #ced4da;
        }
        .form-control-lg:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.25rem rgba(13,110,253,0.15);
        }
        .btn-register {
            background: #0d6efd;
            border: none;
            border-radius: 0.6rem;
            padding: 0.9rem;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }
        .btn-register:hover {
            background: #0b5ed7;
            transform: translateY(-2px);
        }
        .login-link {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 0.95rem;
        }
        .login-link a {
            color: #0d6efd;
            font-weight: 600;
            text-decoration: none;
        }
        .login-link a:hover {
            text-decoration: underline;
        }
        .demo-info {
            background: #e7f3ff;
            border-radius: 0.6rem;
            padding: 1.2rem;
            margin-top: 2rem;
            font-size: 0.92rem;
            color: #1e40af;
            border-left: 4px solid #0d6efd;
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="register-card">
        <h2 class="register-title">Создать аккаунт</h2>

        <form method="POST" action="register.php">
            <div class="mb-4">
                <label for="email" class="form-label fw-semibold text-dark">Email</label>
                <input type="email" name="email" class="form-control form-control-lg" id="email" 
                       placeholder="Введите ваш email" required>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label fw-semibold text-dark">Пароль</label>
                <input type="password" name="password" class="form-control form-control-lg" id="password" 
                       placeholder="Придумайте надёжный пароль" required minlength="6">
            </div>

            <div class="mb-4">
                <label for="password_confirm" class="form-label fw-semibold text-dark">Подтвердите пароль</label>
                <input type="password" name="password_confirm" class="form-control form-control-lg" id="password_confirm" 
                       placeholder="Повторите пароль" required minlength="6">
            </div>

            <button type="submit" class="btn btn-primary btn-register w-100">
                Зарегистрироваться
            </button>
        </form>

        <!-- Ссылка на вход -->
        <div class="login-link">
            Уже есть аккаунт? 
            <a href="login.php">Войти</a>
        </div>

        <!-- Информация -->
        <div class="demo-info">
            <p class="mb-1"><strong>Регистрация бесплатная и занимает 10 секунд</strong></p>
            <p class="mb-0">После регистрации вы сможете добавлять свою школу в каталог</p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>