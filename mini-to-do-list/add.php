<?php
global $pdo;
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $priority = $_POST['priority'];
    $due_date = $_POST['due_date'] ?: null;

    // Валидация
    if (empty($title)) {
        $error = "Название задачи обязательно для заполнения";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO todos (title, description, priority, due_date) VALUES (?, ?, ?, ?)");
            $stmt->execute([$title, $description, $priority, $due_date]);

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            $error = "Ошибка при добавлении задачи: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Добавить задачу - Neon To-Do List</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;700&family=Roboto+Mono:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="container">
    <header class="app-header">
        <h1><i class="fas fa-plus"></i> Новая задача</h1>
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
                       value="<?= isset($_POST['title']) ? htmlspecialchars($_POST['title']) : '' ?>">
            </div>

            <div class="form-group">
                <label for="description">Описание</label>
                <textarea id="description" name="description" rows="4"><?= isset($_POST['description']) ? htmlspecialchars($_POST['description']) : '' ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="priority">Приоритет</label>
                    <select id="priority" name="priority">
                        <option value="низкий">Низкий</option>
                        <option value="средний" selected>Средний</option>
                        <option value="высокий">Высокий</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="due_date">Срок выполнения</label>
                    <input type="date" id="due_date" name="due_date"
                           value="<?= isset($_POST['due_date']) ? htmlspecialchars($_POST['due_date']) : '' ?>">
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Сохранить задачу
                </button>
                <a href="index.php" class="btn btn-secondary">Отмена</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>