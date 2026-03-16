<?php session_start(); if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') header("Location: ../login.php"); include '../includes/db.php';
$courses = $conn->query("SELECT * FROM courses");
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $faculty_id = $_POST['faculty_id'];
    $conn->query("INSERT INTO courses (name, description, faculty_id) VALUES ('$name', '$description', $faculty_id)");
    header("Location: manage_courses.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Courses</title>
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
        <h1>Manage Courses</h1>
        <form method="POST" class="row g-3 mb-4">
            <div class="col-md-4"><input type="text" name="name" class="form-control" placeholder="Course Name" required></div>
            <div class="col-md-4"><input type="text" name="description" class="form-control" placeholder="Description" required></div>
            <div class="col-md-4"><input type="number" name="faculty_id" class="form-control" placeholder="Faculty ID" required></div>
            <div class="col-12"><button type="submit" class="btn btn-primary">Add Course</button></div>
        </form>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead><tr><th>Name</th><th>Description</th><th>Faculty ID</th></tr></thead>
                <tbody>
                    <?php while ($row = $courses->fetch_assoc()): ?>
                    <tr><td><?php echo $row['name']; ?></td><td><?php echo $row['description']; ?></td><td><?php echo $row['faculty_id']; ?></td></tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/script.js"></script>
</body>
</html>