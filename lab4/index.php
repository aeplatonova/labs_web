<?php
$name = '';
$email = '';
$source = '';

if (isset($_GET['name'])) {
    $name = $_GET['name'];
}
if (isset($_GET['email'])) {
    $email = $_GET['email'];
}
if (isset($_GET['source'])) {
    $source = $_GET['source'];
}

include 'header.php';
?>
<main>
    <h1>Форма обратной связи</h1>

    <form action="home.php" method="post" enctype="multipart/form-data">
        <div class="form-row">
            <label for="name">ФИО</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>" required>
        </div>

        <div class="form-row">
            <label for="email">Ваш email</label>
            <input type="email" id="email" name="email" placeholder="example@mail.ru" value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>" required>
        </div>

        <div class="form-row">
            <label for="message">Сообщение</label>
            <textarea id="message" name="message" required></textarea>
        </div>

        <div class="form-row">
            <label for="category">Тема обращения</label>
            <select id="category" name="category">
                <option value="propose">Предложение</option>
                <option value="complaint">Жалоба</option>
            </select>
        </div>

        <div class="form-row">
            <span class="field-title">Откуда узнали о нас?</span>
            <div class="radio-group">
                <label>
                    <input type="radio" name="source" value="internet" <?php if ($source == 'internet') echo 'checked'; ?> required>
                    Реклама из интернета
                </label>
                <label>
                    <input type="radio" name="source" value="friends" <?php if ($source == 'friends') echo 'checked'; ?>>
                    Рассказали друзья
                </label>
            </div>
        </div>

        <div class="form-row">
            <label for="attachment">Выбор файла</label>
            <input type="file" id="attachment" name="attachment">
        </div>

        <div class="form-row">
            <span class="field-title">Согласие</span>
            <label class="consent">
                <input type="checkbox" name="agreement" required>
                Даю согласие на обработку данных
            </label>
        </div>

        <div class="button-row">
            <button type="submit">Отправить</button>
        </div>
    </form>
</main>
</body>
</html>
