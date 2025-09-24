<?php
require 'config.php';

$id = $_GET['id'] ?? null;
if (!$id) exit('ID не указан');

$stmt = $pdo->prepare("SELECT * FROM doctor_visits WHERE id = ?");
$stmt->execute([$id]);
$visit = $stmt->fetch();

if (!$visit) exit('Визит не найден');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = htmlspecialchars($_POST['title']);
    $description = htmlspecialchars($_POST['description']);
    $doctor_name = htmlspecialchars($_POST['doctor_name']);
    $visit_date = $_POST['visit_date'];

    $stmt = $pdo->prepare("UPDATE doctor_visits SET title=?, description=?, doctor_name=?, visit_date=? WHERE id=?");
    $stmt->execute([$title, $description, $doctor_name, $visit_date, $id]);
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Редактировать визит</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5 bg-light">
<div class="container">
    <h1 class="mb-4">Редактировать визит</h1>
    <form method="post">
        <div class="mb-3">
            <label>Название визита</label>
            <input type="text" name="title" class="form-control" required value="<?= htmlspecialchars($visit['title']) ?>">
        </div>
        <div class="mb-3">
            <label>Описание</label>
            <textarea name="description" class="form-control"><?= htmlspecialchars($visit['description']) ?></textarea>
        </div>
        <div class="mb-3">
            <label>Имя врача</label>
            <input type="text" name="doctor_name" class="form-control" required value="<?= htmlspecialchars($visit['doctor_name']) ?>">
        </div>
        <div class="mb-3">
            <label>Дата и время визита</label>
            <input type="datetime-local" name="visit_date" class="form-control" required value="<?= date('Y-m-d\TH:i', strtotime($visit['visit_date'])) ?>">
        </div>
        <button type="submit" class="btn btn-success">Сохранить</button>
        <a href="index.php" class="btn btn-secondary">Отмена</a>
    </form>
</div>
</body>
</html>
