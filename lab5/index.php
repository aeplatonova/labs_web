<?php
include "db.php";
$terms = mysqli_query($mysql, "SELECT * FROM terms ORDER BY id");
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Лабораторная работа 5 Платонова А.Е. 251-361</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Мир морских свинок</h1>
        <p>Небольшой словарь по уходу за морскими свинками</p>
    </header>

    <main class="container">
        <section class="panel">
            <h2>Словарь терминов</h2>
            <table>
                <tr>
                    <th>Термин</th>
                    <th>Определение</th>
                </tr>
                <?php while ($item = mysqli_fetch_assoc($terms)) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item["name"]); ?></td>
                        <td><?php echo htmlspecialchars($item["definition"]); ?></td>
                    </tr>
                <?php } ?>
            </table>
        </section>

        <section class="panel">
            <h2>Галерея</h2>
            <p>Наведи курсор на картинку, чтобы увидеть её название.</p>
            <div class="gallery">
                <?php
                $images = mysqli_query($mysql, "SELECT name, image FROM terms ORDER BY id");
                while ($item = mysqli_fetch_assoc($images)) {
                ?>
                    <div class="picture">
                        <?php $imagePath = $item["image"];
                        if (strpos($imagePath, "http://") !== 0 &&
                            strpos($imagePath, "https://") !== 0) {
                                $imagePath = "img/" . $imagePath;
                            }?>

<img src="<?php echo htmlspecialchars($imagePath); ?>"
     title="<?php echo htmlspecialchars($item["name"]); ?>"
     alt="<?php echo htmlspecialchars($item["name"]); ?>">
                        <p><?php echo htmlspecialchars($item["name"]); ?></p>
                    </div>
                <?php } ?>
            </div>
        </section>

        <section class="panel center">
            <h2>Знаешь ещё один термин?</h2>
            <p>Добавь его в наш словарь!</p>
            <a class="button" href="add.php">Добавить термин</a>
        </section>
    </main>

    <footer>Лабораторная работа № 5 Платонова А.Е. гр. 251-361</footer>
</body>
</html>
