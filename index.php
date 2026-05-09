<?php
session_start();
if (isset($_SESSION['userId'])) {
    header('Location: requests.php');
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
    <header>
        <h1>Корочки.есть</h1>

    </header>
    <main>
        <h2>Регистрация</h2>
        <form action="php/reg.php" method="post" id="regForm" class="col form">
            <input type="text" placeholder="Логин" name="login" required>
            <input type="password" placeholder="Пароль" name="passw" required>
            <input type="text" placeholder="ФИО" name="fio" required>
            <input type="tel" placeholder="Телефон" name="tel" required>
            <input type="email" placeholder="Почта" name="mail" required>
            <input type="submit" value="Зарегистрироваться">
        </form>
        <form action="php/login.php" method="post" id="loginForm" class="hide col form">
            <input type="text" placeholder="Логин" name="login" required>
            <input type="password" placeholder="Пароль" name="passw" required>
            <input type="submit" value="Войти">
        </form>
        <p class="err">
            <?php // Вывод ошибок
            if (isset($_GET['err'])) {
                echo htmlspecialchars($_GET['err']);
            }
            ?>
        </p>
        <div class="row"><p class="switch" data-bool="0">Есть аккаунт? </p><span class="switchBtn">Войти</span></div>
    </main>
    <footer>
        Корочки.есть @Все права защищены
    </footer>
    <script>
        document.querySelector('.switchBtn').addEventListener('click', function() {
            if (document.querySelector('.switch').dataset.bool == '0') {
                document.querySelector('#regForm').classList.add('hide');
                document.querySelector('#loginForm').classList.remove('hide');
                document.querySelector('.switch').dataset.bool = '1';
                document.querySelector('.switch').textContent = 'Нет аккаунта?';
                document.querySelector('.switchBtn').textContent = 'Зарегистрироваться';
                document.querySelector('h2').textContent = 'Вход';
            } else if (document.querySelector('.switch').dataset.bool == '1') {
                document.querySelector('#regForm').classList.remove('hide');
                document.querySelector('#loginForm').classList.add('hide');
                document.querySelector('.switch').dataset.bool = '0';
                document.querySelector('.switch').textContent = 'Есть аккаунт?';
                document.querySelector('.switchBtn').textContent = 'Войти';
                document.querySelector('h2').textContent = 'Регистрация';
            }
        });
    </script>
</body>
</html>