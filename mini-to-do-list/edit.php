<?php
global $pdo;
require_once 'config.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = $_GET['id'];

// Получаем данные задачи
$stmt = $pdo->prepare("SELECT * FROM todos WHERE id = ?");
$stmt->execute([$id]);
$todo = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$todo) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $priority = $_POST['priority'];
    $due_date = $_POST['due_date'] ?: null;

    if (empty($title)) {
        $error = "Название задачи обязательно для заполнения";
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE todos SET title = ?, description = ?, priority = ?, due_date = ? WHERE id = ?");
            $stmt->execute([$title, $description, $priority, $due_date, $id]);

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            $error = "Ошибка при обновлении задачи: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редактировать задачу - Neon To-Do List</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;700&family=Roboto+Mono:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="container">
    <header class="app-header">
        <h1><i class="fas fa-edit"></i> Редактировать задачу</h1>
        <a href="index.php" class="btn btn-back">
            <i class="fas fa-arrow-left"></i> Назад
        </a>
    </header>

    <div class="form-container">
        <?php if (isset($error)): ?>
            <div class="alert alert-error"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" class="task-form">
            <div class="form-group">
                <label for="title">Название задачи *</label>
                <input type="text" id="title" name="title" required
                       value="<?= htmlspecialchars($todo['title']) ?>">
            </div>

            <div class="form-group">
                <label for="description">Описание</label>
                <textarea id="description" name="description" rows="4"><?= htmlspecialchars($todo['description']) ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="priority">Приоритет</label>
                    <select id="priority" name="priority">
                        <option value="низкий" <?= $todo['priority'] === 'низкий' ? 'selected' : '' ?>>Низкий</option>
                        <option value="средний" <?= $todo['priority'] === 'средний' ? 'selected' : '' ?>>Средний</option>
                        <option value="высокий" <?= $todo['priority'] === 'высокий' ? 'selected' : '' ?>>Высокий</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="due_date">Срок выполнения</label>
                    <input type="date" id="due_date" name="due_date"
                           value="<?= $todo['due_date'] ? htmlspecialchars($todo['due_date']) : '' ?>">
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Сохранить изменения
                </button>
                <a href="index.php" class="btn btn-secondary">Отмена</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>