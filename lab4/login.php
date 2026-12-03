<?php
$answer = '';

if (isset($_POST['login']) && isset($_POST['password'])) {
    if ($_POST['login'] == 'student' && $_POST['password'] == '12345') {
        $answer = 'Авторизация прошла успешно!';
    } else {
        $answer = 'Неверный логин или пароль.';
    }
}

include 'header.php';
?>
<main>
    <h1>Форма авторизации</h1>

    <form action="login.php" method="post">
        <div class="form-row">
            <label for="login">Логин</label>
            <input type="text" id="login" name="login" required>
        </div>

        <div class="form-row">
            <label for="password">Пароль</label>
            <input type="password" id="password" name="password" required>
        </div>

        <div class="button-row">
            <button type="submit">Войти</button>
        </div>
    </form>

    <?php if ($answer != '') { ?>
        <p><?php echo $answer; ?></p>
    <?php } ?>
</main>
</body>
</html>
