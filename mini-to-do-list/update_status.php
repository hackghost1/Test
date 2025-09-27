<?php
global $pdo;
require_once 'config.php';

if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = $_GET['id'];
    $status = $_GET['status'];

    // Валидация статуса
    if (!in_array($status, ['не выполнена', 'выполнена'])) {
        header('Location: index.php');
        exit;
    }

    try {
        $stmt = $pdo->prepare("UPDATE todos SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
    } catch (PDOException $e) {
        // Можно добавить логирование ошибки
    }
}

header('Location: index.php');
exit;