<?php
session_start();
require_once('php/config.php');
if (!isset($_SESSION['userId'])) { // Если не залогинен - отправка на страницу входа
    header('Location: ../index.php');
    exit;
}
$stmt = $conn->prepare('SELECT * FROM `requests` WHERE `userId` = ?');
$stmt->bind_param('i', $_SESSION['userId']);
$stmt->execute();
$requests = $stmt->get_result();
//$requests = $requestsResult->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>корочки.есть</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body class="wrapper">
    <header class="col">
        <h1>Корочки.есть</h1>
        <nav class="row">
            <a href="#">Просмотр заявок</a>
            <a href="request.php">Создать заявку</a>
            <div class='right'>
                <?php
                echo htmlspecialchars($_SESSION['login']);
                ?>
                <a href="php/exit.php">Выйти</a>
            </div>
            
        </nav>
    </header>
    <main>
        <h2>Просмотр заявок</h2>
        <div class="requests">
        <?php
        
        foreach ($requests as $key => $request) {
            // var_dump($request);
            echo('<p>Курс:'. $request['course'].' Начало обучения:'. $request['date'].' Оплата:'. $request['payment'].' Статус:'. $request['status'].'</p>');
        }
        ?>
        </div>
    </main>
    <footer>
        Корочки.есть @Все права защищены
    </footer>
</body>
</html>