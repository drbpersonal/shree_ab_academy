<?php session_start(); if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') header("Location: ../login.php"); include '../includes/db.php';
$announcements = $conn->query("SELECT * FROM announcements ORDER BY created_at DESC");
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $conn->query("INSERT INTO announcements (title, content) VALUES ('$title', '$content')");
    header("Location: manage_announcements.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Announcements</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="../index.php">Shree A.B English Academy</a>
        </div>
    </nav>
    <div class="container py-5">
        <h1>Manage Announcements</h1>
        <form method="POST" class="row g-3 mb-4">
            <div class="col-md-6"><input type="text" name="title" class="form-control" placeholder="Title" required></div>
            <div class="col-md-6"><textarea name="content" class="form-control" placeholder="Content" required></textarea></div>
            <div class="col-12"><button type="submit" class="btn btn-primary">Add Announcement</button></div>
        </form>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead><tr><th>Title</th><th>Content</th><th>Date</th></tr></thead>
                <tbody>
                    <?php while ($row = $announcements->fetch_assoc()): ?>
                    <tr><td><?php echo $row['title']; ?></td><td><?php echo $row['content']; ?></td><td><?php echo $row['created_at']; ?></td></tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/script.js"></script>
</body>
</html>