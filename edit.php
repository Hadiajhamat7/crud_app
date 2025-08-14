<?php
include 'db.php';

$id = $_GET['id'];
$item = $conn->query("SELECT * FROM items WHERE id=$id")->fetch_assoc();

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $conn->query("UPDATE items SET name='$name', description='$description' WHERE id=$id");
    header("Location: index.php?msg=updated"); // Toast will appear in index.php
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Item</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body[data-theme="dark"] {
            background-color: #121212;
            color: #e0e0e0;
        }
        body[data-theme="dark"] .card {
            background-color: #1e1e1e;
            color: #e0e0e0;
        }
        body[data-theme="dark"] input,
        body[data-theme="dark"] textarea {
            background-color: #2c2c2c;
            color: #fff;
            border: 1px solid #555;
        }
        body[data-theme="dark"] a {
            color: #90caf9;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Edit Item</h2>
        <button id="themeToggle" class="btn btn-outline-secondary">🌙 Dark Mode</button>
    </div>

    <div class="card p-4 shadow">
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="name" value="<?= $item['name'] ?>" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control"><?= $item['description'] ?></textarea>
            </div>
            <button type="submit" name="update" class="btn btn-success">Update</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<script>
    const themeToggle = document.getElementById('themeToggle');
    const body = document.body;

    // Load saved theme
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme) {
        body.setAttribute('data-theme', savedTheme);
        themeToggle.textContent = savedTheme === 'dark' ? '☀️ Light Mode' : '🌙 Dark Mode';
    } else {
        body.setAttribute('data-theme', 'light');
    }

    // Toggle theme and save
    themeToggle.addEventListener('click', () => {
        let newTheme = body.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
        body.setAttribute('data-theme', newTheme);
        localStorage.setItem('theme', newTheme);
        themeToggle.textContent = newTheme === 'dark' ? '☀️ Light Mode' : '🌙 Dark Mode';
    });
</script>
</body>
</html>
