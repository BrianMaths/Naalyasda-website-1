<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Ministries - Naalya SDA Church</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="index.php">Naalya SDA Church</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navmenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navmenu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
        <li class="nav-item"><a class="nav-link active" href="ministries.php">Ministries</a></li>
        <li class="nav-item"><a class="nav-link" href="sermons.php">Sermons</a></li>
        <li class="nav-item"><a class="nav-link" href="gallery.php">Gallery</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- PAGE HEADER -->
<header class="header-banner" style="background-color:#003366; padding: 60px 20px; text-align:center; color:white;">
    <h1>Our Ministries</h1>
    <p>Serving God, Serving Others</p>
</header>

<!-- MINISTRY SECTION -->
<div class="container my-5">
    <div class="row g-4">

        <!-- Youth Ministry -->
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h4 class="card-title">Youth Ministry</h4>
                    <p class="card-text">Empowering young people spiritually, emotionally, and socially through fellowship, Bible study, and community activities.</p>
                </div>
            </div>
        </div>

        <!-- Children Ministry -->
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h4 class="card-title">Children's Ministry</h4>
                    <p class="card-text">Teaching children about Jesus in a fun, safe, and engaging environment with Sabbath School classes and activities.</p>
                </div>
            </div>
        </div>

        <!-- Women's Ministry -->
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h4 class="card-title">Women's Ministry</h4>
                    <p class="card-text">Supporting women through prayer groups, mentorship, community outreach, and spiritual growth programs.</p>
                </div>
            </div>
        </div>

        <!-- Men's Ministry -->
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h4 class="card-title">Men's Ministry</h4>
                    <p class="card-text">Building strong men of faith through Bible study, leadership training, and service activities.</p>
                </div>
            </div>
        </div>

        <!-- Choir -->
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h4 class="card-title">Choir & Music Ministry</h4>
                    <p class="card-text">Leading the church in worship through music, training singers, and preparing special music programs.</p>
                </div>
            </div>
        </div>

        <!-- Community Service -->
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h4 class="card-title">Community Service</h4>
                    <p class="card-text">Reaching out to the community through acts of compassion, charity events, and health outreach programs.</p>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- FOOTER -->
<footer class="py-4 bg-primary text-white text-center">
    © <?php echo date("Y"); ?> Naalya SDA Church
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<img src="assets/images/image5.jpg" class="img-fluid" alt="Youth Ministry">
</body>
</html>

