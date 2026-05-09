<?php
session_start();
if (!isset($_SESSION['userId'])) { // Если не залогинен - отправка на страницу входа
    header('Location: ../index.php');
    exit;
}

require_once('config.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $course = $_POST['course'];
    $date = $_POST['date'];
    $payment = $_POST['payment'];

    $stmt = $conn->prepare('INSERT INTO `requests`(`userID`, `course`, `date`, `payment`) VALUES (?, ?, ?, ?)');
    $stmt->bind_param('isss', $_SESSION['userId'], $course, $date, $payment);
    if (!($stmt->execute())) {
        header('Location: ../request.php?err=Ошибка в выполнении запроса');
        exit;
    } else {
        header('Location: ../requests.php');
        exit;
    }
} else {
    header('Location: ../request.php?err=Метод запроса должен быть POST');
    exit;
}
?>