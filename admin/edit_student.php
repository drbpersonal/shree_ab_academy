<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}
include '../includes/db.php';

$id = $_GET['id'];
$student = $conn->query("SELECT * FROM students WHERE id = $id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_name = $_POST['student_name'];
    $father_name = $_POST['father_name'];
    $mother_name = $_POST['mother_name'];
    $contact_no = $_POST['contact_no'];
    $fee = $_POST['fee'];
    $class = $_POST['class'];
    $photo_path = $student['photo'];
    
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $target_dir = "../assets/images/uploads/";
        $target_file = $target_dir . basename($_FILES["photo"]["name"]);
        if (in_array(strtolower(pathinfo($target_file, PATHINFO_EXTENSION)), ['jpg', 'png', 'jpeg']) && $_FILES["photo"]["size"] < 5000000) {
            move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file);
            $photo_path = $target_file;
        }
    }
    
    $stmt = $conn->prepare("UPDATE students SET name=?, father_name=?, mother_name=?, contact_no=?, photo=?, fee=?, class=? WHERE id=?");
    $stmt->bind_param("sssssdsi", $student_name, $father_name, $mother_name, $contact_no, $photo_path, $fee, $class, $id);
    $stmt->execute();
    header("Location: manage_students.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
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
                    <li class="nav-item"><a class="nav-link" href="manage_students.php">Back to Manage Students</a></li>
                    <li class="nav-item"><a class="nav-link" href="../logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container py-5">
        <h1>Edit Student</h1>
        <form method="POST" enctype="multipart/form-data" class="row g-3">
            <div class="col-md-6"><label class="form-label">Student Name</label><input type="text" name="student_name" value="<?php echo $student['name']; ?>" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Father Name</label><input type="text" name="father_name" value="<?php echo $student['father_name']; ?>" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Mother Name</label><input type="text" name="mother_name" value="<?php echo $student['mother_name']; ?>" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Contact No</label><input type="text" name="contact_no" value="<?php echo $student['contact_no']; ?>" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Fee</label><input type="number" step="0.01" name="fee" value="<?php echo $student['fee']; ?>" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Class</label><select name="class" class="form-select" required>
                <option value="Nursery" <?php if($student['class']=='Nursery') echo 'selected'; ?>>Nursery</option>
                <option value="LKG" <?php if($student['class']=='LKG') echo 'selected'; ?>>LKG</option>
                <option value="UKG" <?php if($student['class']=='UKG') echo 'selected'; ?>>UKG</option>
                <option value="1" <?php if($student['class']=='1') echo 'selected'; ?>>1</option>
                <option value="2" <?php if($student['class']=='2') echo 'selected'; ?>>2</option>
                <option value="3" <?php if($student['class']=='3') echo 'selected'; ?>>3</option>
                <option value="4" <?php if($student['class']=='4') echo 'selected'; ?>>4</option>
                <option value="5" <?php if($student['class']=='5') echo 'selected'; ?>>5</option>
                <option value="6" <?php if($student['class']=='6') echo 'selected'; ?>>6</option>
                <option value="7" <?php if($student['class']=='7') echo 'selected'; ?>>7</option>
                <option value="8" <?php if($student['class']=='8') echo 'selected'; ?>>8</option>
            </select></div>
            <div class="col-12"><label class="form-label">Update Photo</label><input type="file" name="photo" class="form-control" accept="image/*"></div>
            <div class="col-12"><img src="<?php echo $student['photo'] ?: '../assets/images/profile_placeholder.png'; ?>" alt="Current Photo" class="img-fluid mb-3" style="max-width: 150px;"></div>
            <div class="col-12"><button type="submit" class="btn btn-primary">Update Student</button></div>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/script.js"></script>
</body>
</html>