<?php
// logout.php — безопасный выход из аккаунта

session_start();

// Уничтожаем ВСЁ, что связано с сессией
session_destroy();

// Дополнительно очищаем переменные (на всякий случай)
$_SESSION = [];

// Удаляем cookie сессии (если есть)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Перенаправляем на главную страницу
header("Location: index.php");
exit;
?>