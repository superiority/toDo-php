<?php
session_start();
if(!isset($_SESSION['tasks'])) {
    $_SESSION['tasks'] = [];
}

if (isset($_POST['new_task']) && $_POST['new_task'] !== '') {
    $_SESSION['tasks'][] = htmlspecialchars($_POST['new_task']);
}

if(isset($_GET['delete'])) {
    $index = $_GET['delete'];
    if(isset($_SESSION['tasks'][$index])) {
        unset($_SESSION['tasks'][$index]);
    $_SESSION['tasks']=array_values($_SESSION['tasks']);
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>ToDo-лист на PHP</title>
</head>
<body>
<h1>Мой ToDo-лист</h1>

<form method="POST">
    <input type="text" name="new_task" placeholder="Новая задача">
    <button type="submit">Добавить</button>
</form>

<h3>Задачи:</h3>
<ul>
    <?php if (empty($_SESSION['tasks'])): ?>
        <li>Нет задач</li>
    <?php else: ?>
        <?php foreach ($_SESSION['tasks'] as $i => $task): ?>
            <li>
                <?= $task ?>
                <a href="?delete=<?= $i ?>">❌</a>
            </li>
        <?php endforeach; ?>
    <?php endif; ?>
</ul>
</body>
</html>

