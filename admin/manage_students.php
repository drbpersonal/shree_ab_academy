<?php session_start(); if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') header("Location: ../login.php"); include '../includes/db.php';
$students = $conn->query("SELECT * FROM students");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Students</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="../index.php">Shree A.B English Academy</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="../logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container py-5">
        <h1>Manage Students</h1>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead><tr><th>Name</th><th>Father</th><th>Mother</th><th>Contact</th><th>Fee</th><th>Class</th><th>Photo</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php while ($row = $students->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['father_name']; ?></td>
                        <td><?php echo $row['mother_name']; ?></td>
                        <td><?php echo $row['contact_no']; ?></td>
                        <td><?php echo $row['fee']; ?></td>
                        <td><?php echo $row['class']; ?></td>
                        <td><img src="<?php echo $row['photo'] ?: '../assets/images/profile_placeholder.png'; ?>" alt="Photo" class="img-fluid" style="max-width: 50px;"></td>
                        <td><a href="edit_student.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a> <a href="delete_student.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger">Delete</a></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/script.js"></script>
</body>
</html>