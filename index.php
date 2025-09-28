<?php
// Load existing tasks
$tasks = file_exists('data.json') ? json_decode(file_get_contents('data.json'), true) : [];

// Add new task
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['task'])) {
    $tasks[] = [
        'id' => uniqid(),
        'text' => htmlspecialchars($_POST['task']),
        'status' => 'brain-dump'
    ];
    file_put_contents('data.json', json_encode($tasks, JSON_PRETTY_PRINT));
    header("Location: index.php");
    exit;
}

// Delete a task
if (isset($_GET['delete'])) {
    $tasks = array_filter($tasks, fn($t) => $t['id'] !== $_GET['delete']);
    file_put_contents('data.json', json_encode(array_values($tasks), JSON_PRETTY_PRINT));
    header("Location: index.php");
    exit;
}

// Update status via AJAX
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    foreach ($tasks as &$task) {
        if ($task['id'] === $_POST['id']) {
            $task['status'] = $_POST['update_status'];
            break;
        }
    }
    file_put_contents('data.json', json_encode($tasks, JSON_PRETTY_PRINT));
    echo 'Updated';
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Time First Box - Brain Dump</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>🧠 Brain Dump</h1>

    <form method="POST">
        <input type="text" name="task" placeholder="Dump a task from your brain..." required>
        <button type="submit">Add</button>
    </form>

    <div class="container">
        <div class="box" id="brain-dump" ondrop="drop(event)" ondragover="allowDrop(event)">
            <h2>🧠 Brain Dump</h2>
            <?php foreach ($tasks as $task): ?>
                <?php if ($task['status'] === 'brain-dump'): ?>
                    <div class="task" draggable="true" ondragstart="drag(event)" id="<?= $task['id'] ?>">
                        <?= $task['text'] ?>
                        <a href="?delete=<?= $task['id'] ?>" class="delete">✖</a>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>

        <div class="box urgent" id="urgent" ondrop="drop(event)" ondragover="allowDrop(event)">
            <h2>🔥 Urgent / Important</h2>
            <?php foreach ($tasks as $task): ?>
                <?php if ($task['status'] === 'urgent'): ?>
                    <div class="task urgent-task" draggable="true" ondragstart="drag(event)" id="<?= $task['id'] ?>">
                        <?= $task['text'] ?>
                        <a href="?delete=<?= $task['id'] ?>" class="delete">✖</a>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>
