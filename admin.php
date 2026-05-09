<?php
session_start();
// Страница просмотра заявок
require_once('php/config.php');
$requests = $conn->query('SELECT * FROM `requests` WHERE 1');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $userID = $_POST['userID'];
    $status = $_POST['status'];

    
    $stmt = $conn->prepare('UPDATE `requests` SET `status`=? WHERE `userID` = ?');
    $stmt->bind_param('si', $status, $userID);
    if (!($stmt->execute())) {
        header('Location: admin.php?err=Ошибка в выполнении запроса');
        exit;
    } else {
        header('Location: admin.php');
        exit;
    }
}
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
    </header>
    <main>
        <h2>Панель администратора</h2>
        <div class="requests col">
        <?php
        
        foreach ($requests as $key => $request) {
            // var_dump($request);
            echo('<form method="post" action="admin.php" class="row"><input type="hidden" name="userID" value="'.$request['userID'].'">Курс:'. $request['course'].' Начало обучения:'. $request['date'].' Оплата:'. $request['payment'].'
             Статус:
             <select name="status" id="status">
                <option value="'.$request['status'].'">'.$request['status'].'</option>
                <option value="Новая">Новая</option>
                <option value="Идёт обучение">Идёт обучение</option>
                <option value="Обучение завершено">Обучение завершено</option>
            </select>
            <input type="submit" value="Сохранить">
            </form>');
        }
        ?>
        </div>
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