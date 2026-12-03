
<?php
include "db.php";

$success = false;
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"] ?? "");
    $definition = trim($_POST["definition"] ?? "");
    $image = trim($_POST["image"] ?? "");

    if ($name == "" || $definition == "" || $image == "") {
        $error = "Заполни все поля.";
    } elseif (!filter_var($image, FILTER_VALIDATE_URL) ||
              (strpos($image, "https://") !== 0 &&
               strpos($image, "http://") !== 0)) {
        $error = "Введи правильную ссылку на изображение.";
    } elseif (strlen($image) > 2048) {
        $error = "Ссылка слишком длинная.";
    } else {
        $query = mysqli_prepare($mysql, "INSERT INTO terms (name, definition, image) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($query, "sss", $name, $definition, $image);

        if (mysqli_stmt_execute($query)) {
            $success = true;
        } else {
            $error = "Не удалось добавить запись.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Добавить термин</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Мир морских свинок</h1>
        <p>Добавление нового термина</p>
    </header>

    <main class="container">
        <section class="panel form-panel">
            <?php if ($success) { ?>
                <h2>Термин успешно добавлен!</h2>
                <p>Новая запись сохранена в базе данных.</p>
                <a class="button" href="index.php">Вернуться на главную</a>
            <?php } else { ?>
                <h2>Новый термин</h2>

                <?php if ($error != "") { ?>
                    <p class="error"><?php echo $error; ?></p>
                <?php } ?>

                <form action="add.php" method="post">
                    <label for="name">Название термина</label>
                    <input type="text" id="name" name="name" required maxlength="100"
                           value="<?php echo htmlspecialchars($name ?? ''); ?>">

                    <label for="definition">Определение</label>
                    <textarea id="definition" name="definition" rows="4" required><?php echo htmlspecialchars($definition ?? ''); ?></textarea>

                    <label for="image">Ссылка на изображение</label>
                    <input type="url" id="image" name="image"
                           placeholder="https://site.ru/image.jpg"
                           value="<?php echo htmlspecialchars($image ?? ''); ?>"
                           maxlength="2048" required>

                    <button type="submit">Сохранить в базу</button>
                </form>

                <p><a href="index.php">Вернуться на главную</a></p>
            <?php } ?>
        </section>
    </main>

    <footer>Лабораторная работа № 5 · PHP и MySQL</footer>
</body>
</html>
