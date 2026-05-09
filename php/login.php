<?php
session_start();
if (isset($_SESSION['userId'])) {
    header('Location: ../requests.php');
    exit;
}

require_once('config.php');



if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login = $_POST['login'];
    
    $passw = $_POST['passw'];
    
    if ($login == 'Admin' && $passw == 'KorokNET') {
        $_SESSION['login'] = 'admin';
        header('Location: ../admin.php');
        exit;
    }

    if (!(strlen($login) >= 6 && preg_match('/^[a-zA-Z0-9]+$/', $login))) { // Валидация после проверки на админа
        header('Location: ../index.php?err=Логин: латиница и цифры, мин. 6 символов');
        exit;
    }
    if (strlen($passw) < 8) {
        header('Location: ../index.php?err=Пароль: мин. 8 символов');
        exit;
    }

    $stmt = $conn->prepare('SELECT `id`, `passw` FROM `users` WHERE `login` = ?');
    $stmt->bind_param('s', $login);
    $stmt->bind_result($userId, $passwHash);
    if (!($stmt->execute())) {
        header('Location: ../index.php?err=Ошибка в выполнении запроса');
        exit;
    }
    $stmt->store_result();
    
    if ($stmt->num_rows === 0) {
        // Пользователь не найден
        header('Location: ../index.php?err=Неверный логин или пароль');
        exit;
    }

    $stmt->fetch();

    if (password_verify($passw, $passwHash)) {
        $_SESSION['login'] = $login;
        $_SESSION['userId'] = $userId;
        header('Location: ../requests.php');
        exit;
    } else {
        header('Location: ../index.php?err=Пароль или логин не правильные');
        exit;
    }
} else {
    header('Location: ../index.php?err=Метод запроса должен быть POST');
    exit;
}
?>