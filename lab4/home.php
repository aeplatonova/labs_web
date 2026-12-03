<?php
if (!isset($_POST['name'])) {
    header('Location: index.php');
    exit;
}

$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];
$category = $_POST['category'];
$source = $_POST['source'];
$fileName = '';

if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] == 0) {
    $fileName = $_FILES['attachment']['name'];
}

include 'header.php';
?>
<main>
    <h1>Ответ на обращение</h1>
    <p>Здравствуйте, <?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>!</p>

    <?php if ($category == 'propose') { ?>
        <p>Спасибо за ваше предложение:</p>
    <?php } else { ?>
        <p>Мы рассмотрим вашу жалобу:</p>
    <?php } ?>

    <div class="message">
        <?php echo nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8')); ?>
    </div>

    <?php if ($fileName != '') { ?>
        <p>Прикреплённый файл: <?php echo htmlspecialchars($fileName, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php } ?>

    <a class="button" href="index.php?name=<?php echo urlencode($name); ?>&email=<?php echo urlencode($email); ?>&source=<?php echo urlencode($source); ?>">Заполнить снова</a>
</main>
</body>
</html>
