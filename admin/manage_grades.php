<?php session_start(); if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') header("Location: ../login.php"); include '../includes/db.php';
$enrollments = $conn->query("SELECT enrollments.id, students.name, courses.name AS course, enrollments.grade FROM enrollments JOIN students ON enrollments.student_id = students.id JOIN courses ON enrollments.course_id = courses.id");
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $grade = $_POST['grade'];
    $conn->query("UPDATE enrollments SET grade = '$grade' WHERE id = $id");
    header("Location: manage_grades.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF