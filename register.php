<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    include 'includes/db.php';

    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $email = $_POST['email'];
    $student_name = $_POST['student_name'];
    $father_name = $_POST['father_name'];
    $mother_name = $_POST['mother_name'];
    $contact_no = $_POST['contact_no'];
    $fee = $_POST['fee'];
    $class = $_POST['class'];
    $photo_path = '';

    // Upload directory
    $uploadDir = "assets/images/uploads/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    // Handle photo upload
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $fileName = time() . "_" . basename($_FILES["photo"]["name"]);
        $targetFile = $uploadDir . $fileName;
        $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

        if (in_array($fileType, ['jpg', 'jpeg', 'png']) && $_FILES["photo"]["size"] <= 5000000) {
            move_uploaded_file($_FILES["photo"]["tmp_name"], $targetFile);
            $photo_path = $targetFile;
        }
    }

    // Insert into users table (SECURE)
    $stmtUser = $conn->prepare(
        "INSERT INTO users (username, password, role, email) VALUES (?, ?, 'student', ?)"
    );
    $stmtUser->bind_param("sss", $username, $password, $email);
    $stmtUser->execute();
    $user_id = $stmtUser->insert_id;

    // Insert into students table
    $stmtStudent = $conn->prepare(
        "INSERT INTO students 
        (user_id, name, father_name, mother_name, contact_no, photo, fee, class)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
    );

    $stmtStudent->bind_param(
        "isssssss",
        $user_id,
        $student_name,
        $father_name,
        $mother_name,
        $contact_no,
        $photo_path,
        $fee,
        $class
    );

    $stmtStudent->execute();

    header("Location: login.php");
    exit;
}
?>
