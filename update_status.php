<?php
require 'config.php';
$id = $_GET['id'] ?? null;
if ($id) {
    $stmt = $pdo->prepare("UPDATE doctor_visits SET status='выполнена' WHERE id=?");
    $stmt->execute([$id]);
}
header('Location: index.php');
exit;
