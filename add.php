<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = htmlspecialchars($_POST['title']);
    $description = htmlspecialchars($_POST['description']);
    $doctor_name = htmlspecialchars($_POST['doctor_name']);
    $visit_date = $_POST['visit_date'];

    $stmt = $pdo->prepare("INSERT INTO doctor_visits (title, description, doctor_name, visit_date) VALUES (?, ?, ?, ?)");
    $stmt->execute([$title, $description, $doctor_name, $visit_date]);
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Добавить визит</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5 bg-light">
<div class="container">
    <h1 class="mb-4">Добавить визит</h1>
    <form method="post">
        <div class="mb-3">
            <label>Название визита</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Описание</label>
            <textarea name="description" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label>Имя врача</label>
            <input type="text" name="doctor_name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Дата и время визита</label>
            <input type="datetime-local" name="visit_date" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Сохранить</button>
        <a href="index.php" class="btn btn-secondary">Отмена</a>
    </form>
</div>
</body>
</html>
