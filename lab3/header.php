<?php
$title = 'Платонова А.Е., 251-361 Лабораторная работа №3' . $pageTitle;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <div class="header-inner">
        <div class="logo">Мир морских свинок</div>
        <nav>
            <a href="<?php
                $link = 'index.php';
                $name = 'Главная';
                $current_page = ($page === 'home');
                echo $link;
            ?>"<?php
                if ($current_page) echo ' class="selected_menu"';
                echo '>' . $name;
            ?></a>
            <a href="<?php
                $link = 'care.php';
                $name = 'Уход';
                $current_page = ($page === 'care');
                echo $link;
            ?>"<?php
                if ($current_page) echo ' class="selected_menu"';
                echo '>' . $name;
            ?></a>
            <a href="<?php
                $link = 'facts.php';
                $name = 'Интересные факты';
                $current_page = ($page === 'facts');
                echo $link;
            ?>"<?php
                if ($current_page) echo ' class="selected_menu"';
                echo '>' . $name;
            ?></a>
        </nav>
    </div>
</header>
<main>
