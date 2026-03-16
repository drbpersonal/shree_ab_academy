<?php session_start(); if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') header("Location: ../login.php"); include '../includes/db.php';
$faculty = $conn->query("SELECT * FROM faculty");
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $subject = $_POST['subject'];
    $email = $_POST['email'];
    $conn->query("INSERT INTO faculty (name, subject, email) VALUES ('$name', '$subject', '$email')");
    header("Location: manage_faculty.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Faculty</title>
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
        <h1>Manage Faculty</h1>
        <form method="POST" class="row g-3 mb-4">
            <div class="col-md-4"><input type="text" name="name" class="form-control" placeholder="Name" required></div>
            <div class="col-md-4"><input type="text" name="subject" class="form-control" placeholder="Subject" required></div>
            <div class="col-md-4"><input type="email" name="email" class="form-control" placeholder="Email" required></div>
            <div class="col-12"><button type="submit" class="btn btn-primary">Add Faculty</button></div>
        </form>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead><tr><th>Name</th><th>Subject</th><th>Email</th></tr></thead>
                <tbody>
                    <?php while ($row = $faculty->fetch_assoc()): ?>
                    <tr><td><?php echo $row['name']; ?></td><td><?php echo $row['subject']; ?></td><td><?php echo $row['email']; ?></td></tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/script.js"></script>
</body>
</html>