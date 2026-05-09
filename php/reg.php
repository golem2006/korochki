<?php
session_start();
if (isset($_SESSION['userId'])) {
    header('Location: ../requests.php');
    exit;
}

require_once('config.php');



if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login = $_POST['login'];
    if (!(strlen($login) >= 6 && preg_match('/^[a-zA-Z0-9]+$/', $login))) {
        header('Location: ../index.php?err=Логин: латиница и цифры, мин. 6 символов');
        exit;
    }
    $passw = $_POST['passw'];
    if (strlen($passw) < 8) {
        header('Location: ../index.php?err=Пароль: мин. 8 символов');
        exit;
    }
    $passw = password_hash($passw, PASSWORD_DEFAULT);
    $fio = $_POST['fio'];
    if (!(preg_match('/^[а-яА-ЯёЁ\s]+$/u', $fio))) {
        header('Location: ../index.php?err=ФИО: кириллица и пробелы');
        exit;
    }
    $tel = trim($_POST['tel']);
    if (strlen($tel) < 11) {
        header('Location: ../index.php?err=Телефон: 11 цифр');
        exit;
    }
    $mail = trim($_POST['mail']);
    
    $stmt = $conn->prepare('INSERT INTO `users`(`login`, `passw`, `fio`, `tel`, `mail`) VALUES (?, ?, ?, ?, ?)');
    $stmt->bind_param('sssss', $login, $passw, $fio, $tel, $mail);
    $stmt->store_result();
    try {
        if ($stmt->execute()) {
            $_SESSION['login'] = $login;
            $_SESSION['userId'] = $stmt->insert_id;
            header('Location: ../requests.php');
            exit;
        }
    } catch (\Throwable $th) {
        $error_code = $stmt->errno; // Получаем код ошибки из объекта prepared statement
    
        if ($error_code == 1062) {
            header('Location: ../index.php?err=Логин '. htmlspecialchars($login) . ' занят');
            exit;
        } else {
            // Обработка других возможных ошибок выполнения
            header('Location: ../index.php?err=Ошибка при выполнении запроса');
            exit;
        }
     }
} else {
    header('Location: ../index.php?err=Метод запроса должен быть POST');
    exit;
}
?>