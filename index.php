<?php session_start(); include 'includes/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shree A.B English Academy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">Shree A.B English Academy</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#courses">Courses</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item"><a class="nav-link" href="student/dashboard.php">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    <section id="home" class="hero py-5">
        <div class="container text-center">
            <h1>Welcome to Shree A.B English Academy</h1>
            <p>Located in Krishnapur 1, Domilla, Kanchanpur. Empowering students with quality English education.</p>
            <a href="#contact" class="btn btn-primary btn-lg">Enroll Now</a>
        </div>
    </section>
    <section id="about" class="py-5">
        <div class="container">
            <h2>About Us</h2>
            <p>Shree A.B English Academy is dedicated to providing excellent English language education in a supportive environment.</p>
        </div>
    </section>
    <section id="courses" class="bg-light py-5">
        <div class="container">
            <h2>Our Courses</h2>
            <div class="row">
                <?php
                $result = $conn->query("SELECT * FROM courses");
                while ($row = $result->fetch_assoc()) {
                    echo "<div class='col-md-4 col-sm-6'><div class='card'><div class='card-body'><h5 class='card-title'>{$row['name']}</h5><p class='card-text'>{$row['description']}</p></div></div></div>";
                }
                ?>
            </div>
        </div>
    </section>
    <section id="contact" class="py-5">
        <div class="container">
            <h2>Contact Us</h2>
            <form action="contact.php" method="POST" class="row g-3">
                <div class="col-md-6"><label class="form-label">Name</label><input type="text" name="name" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
                <div class="col-12"><label class="form-label">Message</label><textarea name="message" class="form-control" rows="3" required></textarea></div>
                <div class="col-12"><button type="submit" class="btn btn-primary">Send</button></div>
            </form>
            <p class="mt-3">Address: Krishnapur 1, Domilla, Kanchanpur | Phone: +977-XXX-XXXXXX | Email: info@shreeabacademy.com</p>
        </div>
    </section>
    <footer class="bg-dark text-white text-center py-3">
        <p>&copy; 2023 Shree A.B English Academy. All rights reserved.</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
</body>
</html>