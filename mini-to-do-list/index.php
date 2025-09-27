<?php
global $pdo;
require_once 'config.php';

// Получаем все задачи, сортируем по дате создания (новые сверху)
$stmt = $pdo->query("SELECT * FROM todos ORDER BY created_at DESC");
$todos = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Функция для определения CSS-класса приоритета
function getPriorityClass($priority) {
    switch ($priority) {
        case 'низкий': return 'priority-low';
        case 'средний': return 'priority-medium';
        case 'высокий': return 'priority-high';
        default: return '';
    }
}

// Функция для форматирования даты
function formatDueDate($date) {
    if (!$date) return 'Нет срока';

    $currentYear = date('Y');
    $dueYear = date('Y', strtotime($date));

    if ($currentYear != $dueYear) {
        return date('d.m.Y', strtotime($date));
    } else {
        return date('d M', strtotime($date));
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Neon To-Do List</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;700&family=Roboto+Mono:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="container">
    <header class="app-header">
        <h1><i class="fas fa-list-check"></i> Task Manager</h1>
        <p>Организуйте свои задачи</p>
    </header>

    <div class="add-task-section">
        <a href="add.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Новая задача
        </a>
    </div>

    <div class="tasks-grid">
        <?php if (empty($todos)): ?>
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <h3>Список задач пуст</h3>
                <p>Начните добавлять задачи, чтобы организовать ваш день</p>
            </div>
        <?php else: ?>
            <?php foreach ($todos as $todo): ?>
                <div class="task-card <?= $todo['status'] === 'выполнена' ? 'completed' : '' ?>">
                    <div class="task-header">
                        <span class="priority-dot <?= getPriorityClass($todo['priority']) ?>"></span>
                        <h3 class="task-title"><?= htmlspecialchars($todo['title']) ?></h3>
                        <div class="task-actions">
                            <?php if ($todo['status'] !== 'выполнена'): ?>
                                <a href="update_status.php?id=<?= $todo['id'] ?>&status=выполнена"
                                   class="btn-icon" title="Отметить выполненной">
                                    <i class="fas fa-check"></i>
                                </a>
                            <?php else: ?>
                                <a href="update_status.php?id=<?= $todo['id'] ?>&status=не выполнена"
                                   class="btn-icon" title="Вернуть в работу">
                                    <i class="fas fa-undo"></i>
                                </a>
                            <?php endif; ?>
                            <a href="edit.php?id=<?= $todo['id'] ?>" class="btn-icon" title="Редактировать">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="delete.php?id=<?= $todo['id'] ?>"
                               class="btn-icon delete"
                               title="Удалить"
                               onclick="return confirm('Удалить эту задачу?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </div>

                    <?php if (!empty($todo['description'])): ?>
                        <p class="task-description"><?= nl2br(htmlspecialchars($todo['description'])) ?></p>
                    <?php endif; ?>

                    <div class="task-footer">
                            <span class="task-due-date">
                                <i class="fas fa-calendar"></i>
                                <?= formatDueDate($todo['due_date']) ?>
                            </span>
                        <span class="task-priority <?= getPriorityClass($todo['priority']) ?>">
                                <?= $todo['priority'] ?>
                            </span>
                        <span class="task-created">
                                <?= date('d.m.Y H:i', strtotime($todo['created_at'])) ?>
                            </span>
                    </div>

                    <?php if ($todo['status'] === 'выполнена'): ?>
                        <div class="completed-overlay">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<script>
    // Динамические эффекты
    document.addEventListener('DOMContentLoaded', function() {
        const taskCards = document.querySelectorAll('.task-card');
        taskCards.forEach((card, index) => {
            card.style.animationDelay = `${index * 0.1}s`;
        });
    });
</script>
</body>
</html>