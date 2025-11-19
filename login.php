<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход | Каталог школ танцев</title>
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
        .login-card {
            background: white;
            border-radius: 1rem;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            padding: 3rem 2.5rem;
            width: 100%;
            max-width: 440px;
        }
        .login-title {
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
        .btn-login {
            background: #0d6efd;
            border: none;
            border-radius: 0.6rem;
            padding: 0.9rem;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }
        .btn-login:hover {
            background: #0b5ed7;
            transform: translateY(-2px);
        }
        .register-link {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 0.95rem;
        }
        .register-link a {
            color: #0d6efd;
            font-weight: 600;
            text-decoration: none;
        }
        .register-link a:hover {
            text-decoration: underline;
        }
        .demo-info {
            background: #f8f9fa;
            border-radius: 0.6rem;
            padding: 1.2rem;
            margin-top: 2rem;
            font-size: 0.92rem;
            color: #495057;
            border-left: 4px solid #0d6efd;
        }
        .demo-info strong {
            color: #1a1a2e;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <h2 class="login-title">Каталог школ танцев</h2>

        <form method="POST" action="login.php">
            <div class="mb-4">
                <label for="email" class="form-label fw-semibold text-dark">Email</label>
                <input type="email" name="email" class="form-control form-control-lg" id="email" 
                       placeholder="Введите ваш email" required>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label fw-semibold text-dark">Пароль</label>
                <input type="password" name="password" class="form-control form-control-lg" id="password" 
                       placeholder="Введите ваш пароль" required>
            </div>

            <button type="submit" class="btn btn-primary btn-login w-100">
                Войти
            </button>
        </form>

        <!-- Подсказка о регистрации -->
        <div class="register-link">
            Нет аккаунта? 
            <a href="register.php">Зарегистрируйтесь бесплатно</a>
        </div>

        <!-- Демо-доступ -->
        <div class="demo-info text-center">
            <p class="mb-2"><strong>Демо-доступ для просмотра:</strong></p>
            <p class="mb-0">Email: <strong>admin@dance-schools.ru</strong></p>
            <p>Пароль: <strong>admin123</strong></p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>