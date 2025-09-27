<?php
global $pdo;
require_once 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    try {
        $stmt = $pdo->prepare("DELETE FROM todos WHERE id = ?");
        $stmt->execute([$id]);
    } catch (PDOException $e) {
        // Можно добавить логирование ошибки
    }
}

header('Location: index.php');
exit;