<?php
// Динамическая страница: содержимое формируется на сервере при каждом запросе
require 'config.php';
date_default_timezone_set('Europe/Moscow');           // время сервера — московское
session_start();                                   // сессия → cookie PHPSESSID
$_SESSION['visits'] = ($_SESSION['visits'] ?? 0) + 1;

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {       // отправка формы методом POST
    $author = trim($_POST['author'] ?? '');
    $text   = trim($_POST['text'] ?? '');
    if ($author === '' || $text === '') {
        $error = 'Заполните оба поля';
    } else {
        // подготовленный запрос защищает от SQL-инъекций
        $st = db()->prepare('INSERT INTO messages (author, text) VALUES (?, ?)');
        $st->execute([$author, $text]);
        header('Location: index.php');            // ответ 302 → повторный GET (PRG)
        exit;
    }
}
$messages = db()->query('SELECT author, text, created_at FROM messages ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title>Гостевая книга — динамический сайт</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header><h1>Гостевая книга</h1><p>PHP + SQLite · ЛР №8 · Джупин И.О.</p></header>
  <main>
    <p>Время на сервере: <b><?= date('d.m.Y H:i:s') ?></b>.
       Вы открыли страницу <b><?= $_SESSION['visits'] ?></b> раз(а) за сессию.</p>
    <form method="post">
      <input name="author" placeholder="Ваше имя" maxlength="50">
      <textarea name="text" placeholder="Сообщение" maxlength="500"></textarea>
      <button>Отправить</button>
      <?php if ($error): ?><p class="err"><?= $error ?></p><?php endif; ?>
    </form>
    <h2>Сообщения (<?= count($messages) ?>)</h2>
    <?php foreach ($messages as $m): ?>
      <div class="msg">
        <b><?= htmlspecialchars($m['author']) ?></b>
        <span><?= $m['created_at'] ?></span>
        <p><?= htmlspecialchars($m['text']) ?></p>
      </div>
    <?php endforeach; ?>
  </main>
</body>
</html>
