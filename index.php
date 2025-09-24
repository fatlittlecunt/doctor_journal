<?php
require 'config.php';

$stmt = $pdo->query("SELECT * FROM doctor_visits ORDER BY created_at DESC");
$visits = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Журнал посещений врача</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
            padding: 40px;
        }
        h1 {
            margin-bottom: 30px;
            color: #343a40;
        }
        .table th, .table td {
            vertical-align: middle;
        }
        .btn-status {
            min-width: 150px; /* минимальная ширина для статуса */
        }
        .actions {
            display: flex;
            gap: 5px;        /* расстояние между кнопками */
        }
        .actions .btn {
            flex: 1;          /* все кнопки одинаковой ширины */
            text-align: center;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Журнал посещений врача</h1>
    <a href="add.php" class="btn btn-primary mb-3">Добавить визит</a>
    <table class="table table-bordered table-hover shadow-sm bg-white rounded">
        <thead class="table-light">
            <tr>
                <th>Название</th>
                <th>Описание</th>
                <th>Врач</th>
                <th>Дата визита</th>
                <th>Статус</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($visits as $visit): ?>
            <tr>
                <td><?= htmlspecialchars($visit['title']) ?></td>
                <td><?= htmlspecialchars($visit['description']) ?></td>
                <td><?= htmlspecialchars($visit['doctor_name']) ?></td>
                <td><?= htmlspecialchars($visit['visit_date']) ?></td>
                <td>
                    <?php if($visit['status'] == 'выполнена'): ?>
                        <span class="badge bg-success">Выполнена</span>
                    <?php else: ?>
                        <span class="badge bg-warning text-dark">Не выполнена</span>
                    <?php endif; ?>
                </td>
                <td class="actions">
                    <a href="edit.php?id=<?= $visit['id'] ?>" class="btn btn-warning btn-sm">Редактировать</a>
                    <a href="delete.php?id=<?= $visit['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Удалить визит?')">Удалить</a>
                    <?php if($visit['status'] != 'выполнена'): ?>
                        <a href="update_status.php?id=<?= $visit['id'] ?>" class="btn btn-success btn-sm">Отметить выполненным</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
