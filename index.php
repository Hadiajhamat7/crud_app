<?php
include 'db.php';

// Create
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $conn->query("INSERT INTO items (name, description) VALUES ('$name', '$description')");
    header("Location: index.php?msg=added");
    exit;
}

// Read
$result = $conn->query("SELECT * FROM items");
$msg = isset($_GET['msg']) ? $_GET['msg'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD App</title>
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
        body[data-theme="dark"] .table {
            color: #e0e0e0;
        }
        body[data-theme="dark"] .table thead {
            background-color: #333;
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

        /* Slide-in & fade-out animation */
        @keyframes slideInRight {
            from {
                transform: translateX(120%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        @keyframes fadeOut {
            from { opacity: 1; }
            to { opacity: 0; }
        }
        .toast.show {
            animation: slideInRight 0.5s ease forwards;
        }
        .toast.hide {
            animation: fadeOut 0.5s ease forwards;
        }
    </style>
</head>
<body>
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">PHP MySQL CRUD App</h2>
        <button id="themeToggle" class="btn btn-outline-secondary">🌙 Dark Mode</button>
    </div>

    <div class="card p-4 mb-4 shadow">
        <h4>Add Item</h4>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control"></textarea>
            </div>
            <button type="submit" name="add" class="btn btn-primary">Add</button>
        </form>
    </div>

    <div class="card p-4 shadow">
        <h4>Items</h4>
        <div class="table-responsive">
            <table class="table table-bordered table-hover mt-3">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th><th>Name</th><th>Description</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= $row['name'] ?></td>
                        <td><?= $row['description'] ?></td>
                        <td>
                            <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger"
                               onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Toast container -->
<div class="position-fixed top-0 end-0 p-3" style="z-index: 1100">
    <div id="actionToast" class="toast align-items-center border-0" role="alert">
        <div class="d-flex">
            <div class="toast-body" id="toastMessage">
                Action completed successfully!
            </div>
            <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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

    // Toast message display
    const msg = "<?= $msg ?>";
    const toastEl = document.getElementById('actionToast');
    const toastMessage = document.getElementById('toastMessage');

    if (msg) {
        let bgClass = "text-bg-success"; // default green
        if (msg === 'added') {
            toastMessage.textContent = "✅ Item added successfully!";
            bgClass = "text-bg-success";
        }
        if (msg === 'updated') {
            toastMessage.textContent = "✏️ Item updated successfully!";
            bgClass = "text-bg-primary";
        }
        if (msg === 'deleted') {
            toastMessage.textContent = "🗑️ Item deleted successfully!";
            bgClass = "text-bg-danger";
        }

        // Apply the background color class
        toastEl.className = `toast align-items-center border-0 ${bgClass}`;

        // Show toast and handle fade-out animation
        const toast = new bootstrap.Toast(toastEl, { delay: 3000 });
        toastEl.addEventListener('hidden.bs.toast', () => {
            toastEl.classList.add('hide');
        });
        toast.show();
    }
</script>
</body>
</html>
