<?php
session_start();
require "db.php";

/* ---------- LOGIN CHECK ---------- */
if (!isset($_SESSION["user_id"])) {
    die("Please login first");
}
$user_id = $_SESSION["user_id"];

/* ---------- CREATE TABLES ---------- */
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255),
    xp INT DEFAULT 0,
    level INT DEFAULT 0
)");

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    name VARCHAR(255),
    priority ENUM('High','Medium','Low') DEFAULT 'Medium',
    done BOOLEAN DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)");

/* ---------- USER DATA ---------- */
$user_data = mysqli_query($conn, "SELECT * FROM users WHERE id=$user_id");
$user = mysqli_fetch_assoc($user_data);

/* ---------- FORM HANDLING ---------- */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // ADD TASK
    if (isset($_POST["add"])) {
        $task = mysqli_real_escape_string($conn, $_POST["task"]);
        $priority = mysqli_real_escape_string($conn, $_POST["priority"]);

        mysqli_query($conn,
            "INSERT INTO tasks (user_id, name, priority)
             VALUES ($user_id, '$task', '$priority')"
        );
    }

    // DONE TASK
    if (isset($_POST["done"])) {
        $id = (int)$_POST["id"];

        $q = mysqli_query($conn,
            "SELECT done FROM tasks WHERE id=$id AND user_id=$user_id"
        );
        $t = mysqli_fetch_assoc($q);

        if ($t && !$t["done"]) {
            mysqli_query($conn, "UPDATE tasks SET done=1 WHERE id=$id");
            mysqli_query($conn, "UPDATE users SET xp = xp + 10 WHERE id=$user_id");
        }
    }

    // DELETE TASK
    if (isset($_POST["delete"])) {
        $id = (int)$_POST["id"];
        mysqli_query($conn,
            "DELETE FROM tasks WHERE id=$id AND user_id=$user_id"
        );
    }

    // EDIT TASK
    if (isset($_POST["edit"])) {
        $id = (int)$_POST["id"];
        $new_task = mysqli_real_escape_string($conn, $_POST["new_task"]);
        $new_priority = mysqli_real_escape_string($conn, $_POST["new_priority"]);

        mysqli_query($conn,
            "UPDATE tasks
             SET name='$new_task', priority='$new_priority'
             WHERE id=$id AND user_id=$user_id"
        );
    }

    // LEVEL UP
    $check = mysqli_query($conn, "SELECT xp, level FROM users WHERE id=$user_id");
    $u = mysqli_fetch_assoc($check);

    if ($u["xp"] >= 30) {
        mysqli_query($conn,
            "UPDATE users SET level = level + 1, xp = 0 WHERE id=$user_id"
        );
    }

    header("Location: index.php");
    exit();
}

/* ---------- FETCH TASKS ---------- */
$tasks_query = mysqli_query($conn,
    "SELECT * FROM tasks WHERE user_id=$user_id"
);
$tasks = mysqli_fetch_all($tasks_query, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>TaskBuddy Dashboard</title>
<style>
body {
    margin: 0;
    font-family: Arial;
    background: linear-gradient(135deg, #020617, #0f172a);
    color: white;
}
.container {
    width: 1000px;
    margin: auto;
    padding: 30px;
}
.top {
    display: flex;
    justify-content: space-between;
}
.stats {
    display: flex;
    justify-content: space-between;
    margin: 40px 0;
}
.bar {
    width: 250px;
    height: 14px;
    background: #334155;
    border-radius: 20px;
    overflow: hidden;
    margin: 10px auto;
}
.fill {
    height: 100%;
    background: linear-gradient(90deg, #22c55e, #38bdf8);
}
.task {
    background: #020617;
    padding: 20px;
    border-radius: 15px;
    margin: 15px 0;
    display: flex;
    justify-content: space-between;
}
.actions button, .actions a {
    font-size: 20px;
    background: none;
    border: none;
    color: white;
    cursor: pointer;
    margin-left: 10px;
}
</style>
</head>

<body>
<div class="container">

<div class="top">
    <h1>Hello, <?= htmlspecialchars($user["name"]) ?> 👋</h1>
    <a href="logout.php">Logout</a>
</div>

<div class="stats">
    <div>Tasks<br><b><?= count($tasks) ?></b></div>

    <div>
        Goals
        <div class="bar">
            <div class="fill" style="width:<?= ($user["xp"]/30)*100 ?>%"></div>
        </div>
        <?= $user["xp"] ?>/30 XP
    </div>

    <div>Level<br><b><?= $user["level"] ?></b></div>
</div>

<form method="POST">
    <input name="task" placeholder="New task" required>
    <select name="priority">
        <option>High</option>
        <option>Medium</option>
        <option>Low</option>
    </select>
    <button name="add">Add</button>
</form>

<h2>Tasks</h2>

<?php foreach ($tasks as $t): ?>
<div class="task">

<?php if (isset($_GET["edit_id"]) && $_GET["edit_id"] == $t["id"]): ?>

<form method="POST">
    <input type="hidden" name="id" value="<?= $t["id"] ?>">
    <input name="new_task" value="<?= htmlspecialchars($t["name"]) ?>">
    <select name="new_priority">
        <option <?= $t["priority"]=="High"?"selected":"" ?>>High</option>
        <option <?= $t["priority"]=="Medium"?"selected":"" ?>>Medium</option>
        <option <?= $t["priority"]=="Low"?"selected":"" ?>>Low</option>
    </select>
    <button name="edit">Save</button>
    <a href="index.php">Cancel</a>
</form>

<?php else: ?>

<div>
    <h3><?= htmlspecialchars($t["name"]) ?></h3>
    <p>Priority: <?= $t["priority"] ?></p>
</div>

<div class="actions">
    <form method="POST" style="display:inline;">
        <input type="hidden" name="id" value="<?= $t["id"] ?>">
        <button name="done">✔</button>
        <button name="delete">🗑</button>
    </form>
    <a href="?edit_id=<?= $t["id"] ?>">✏️</a>
</div>

<?php endif; ?>

</div>
<?php endforeach; ?>

</div>
</body>
</html>
