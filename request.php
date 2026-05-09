<?php
session_start();
// Страница создания заявки
require_once('php/config.php');
if (!isset($_SESSION['userId'])) { // Если не залогинен - отправка на страницу входа
    header('Location: ../index.php');
    exit;
}
$stmt = $conn->prepare('SELECT * FROM `requests` WHERE `userId` = ?');
$stmt->bind_param('i', $_SESSION['userId']);
$stmt->execute();
$requestsResult = $stmt->get_result();
$requests = $requestsResult->fetch_assoc();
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
            <a href="requests.php">Просмотр заявок</a>
            <a href="#">Создать заявку</a>
            <div class='right'>
                <?php
                echo htmlspecialchars($_SESSION['login']);
                ?>
                <a href="php/exit.php">Выйти</a>
            </div>
            
        </nav>
    </header>
    <main>
        <h2>Создание заявки</h2>
        <form action="php/request.php" method="post" id="requestForm" class="col form">
            <input type="text" placeholder="Наименование курса" name="course" required>
            <input type="date" placeholder="Желаемая дата начала обучения" name="date" required>
            <select name="payment" id="payment">
                <option value="Наличными">Наличными</option>
                <option value="Перевод по номеру телефона">Перевод по номеру телефона</option>
            </select>
            <input type="submit" value="Отправить">
        </form>
        <p class="err">
        <?php
        if (isset($_GET['err'])) {
            echo htmlspecialchars($_GET['err']);
        }
        ?>
        </p>
    </main>
    <footer>
        Корочки.есть @Все права защищены
    </footer>
</body>
</html>