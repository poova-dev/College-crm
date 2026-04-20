<?php include 'config/db.php'; ?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>KGASC - Government Arts and Science College Karambakkudi</title>
    <link
      rel="stylesheet"
      href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"
      integrity="sha384-JcKb8q3iqJ61gNV9KGb8thSsNjpSL0n8PARn9HuZOnIxN0hoP+VmmDGMN5t9UJ0Z"
      crossorigin="anonymous"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Bree+Serif&family=Caveat:wght@400;700&family=Lobster&family=Monoton&family=Open+Sans:ital,wght@0,400;0,700;1,400;1,700&family=Playfair+Display+SC:ital,wght@0,400;0,700;1,700&family=Playfair+Display:ital,wght@0,400;0,700;1,700&family=Roboto:ital,wght@0,400;0,700;1,400;1,700&family=Source+Sans+Pro:ital,wght@0,400;0,700;1,700&family=Work+Sans:ital,wght@0,400;0,700;1,700&display=swap"
      rel="stylesheet"
    />
    <style>
      :root {
        --primary-color: #12599f;
        --secondary-color: #e74c3c;
        --light-color: #f8f9fa;
        --dark-color: #343a40;
      }

      body {
        font-family: "Roboto", sans-serif;
        background-color: #f5f5f5;
      }

      .navbar {
        background-color: var(--primary-color) !important;
        padding: 15px 0;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
      }

      .navbar-brand {
        font-family: "Bree Serif", serif;
        font-size: 28px;
        color: white !important;
        font-weight: bold;
      }

      .nav-link {
        color: rgba(255, 255, 255, 0.8) !important;
        font-size: 16px;
        margin: 0 10px;
        transition: all 0.3s;
      }

      .nav-link:hover {
        color: white !important;
        transform: translateY(-2px);
      }

      .home-page-title {
        font-family: "Bree Serif", serif;
        font-size: 28px;
        text-align: center;
        padding: 30px 0;
        color: var(--primary-color);
        background-color: white;
        margin-bottom: 0;
      }

      .carousel {
        margin-bottom: 30px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
      }

      .carousel-item img {
        height: 500px;
        object-fit: cover;
      }

      .carousel-caption {
        background-color: rgba(0, 0, 0, 0.6);
        padding: 20px;
        border-radius: 5px;
      }

      .events-container {
        padding: 30px 0;
        background-color: white;
      }

      .event-card {
        background-color: white;
        border-radius: 10px;
        padding: 20px;
        margin: 15px;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        transition: all 0.3s;
        text-align: center;
      }

      .event-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
      }

      .event-img {
        width: 100%;
        height: 180px;
        object-fit: cover;
        border-radius: 8px;
        margin-bottom: 15px;
      }

      .event-heading {
        font-family: "Bree Serif", serif;
        color: var(--primary-color);
        font-size: 20px;
        margin-bottom: 10px;
      }

      .event-description {
        color: var(--dark-color);
        font-size: 14px;
        margin-bottom: 15px;
      }

      .btn-container {
        text-align: center;
        padding: 30px 0;
        background-color: var(--light-color);
      }

      .action-btn {
        margin: 0 15px;
        padding: 12px 30px;
        font-size: 16px;
        font-weight: bold;
        border-radius: 50px;
        background-color: var(--primary-color);
        border: none;
        transition: all 0.3s;
      }

      .action-btn:hover {
        background-color: var(--secondary-color);
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
      }

      footer {
        background-color: var(--primary-color);
        color: white;
        padding: 30px 0;
        text-align: center;
      }

      @media (max-width: 768px) {
        .home-page-title {
          font-size: 22px;
          padding: 20px 15px;
        }

        .carousel-item img {
          height: 300px;
        }

        .action-btn {
          margin: 10px;
          display: block;
          width: 80%;
          margin-left: auto;
          margin-right: auto;
        }
      }
    </style>
  </head>

  <body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-light">
      <div class="container">
        <a class="navbar-brand" href="#">KGASC</a>
        <button
          class="navbar-toggler"
          type="button"
          data-toggle="collapse"
          data-target="#navbarNav"
          aria-controls="navbarNav"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ml-auto">
            <li class="nav-item active">
              <a class="nav-link" href="#">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#">About</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="registranpage.php">Registration</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="admin/admin.html">Admin</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="view_books.php">Library</a>
            </li>
            <li class="nav-item dropdown">
              <a
                class="nav-link dropdown-toggle"
                href="#"
                id="navbarDropdown"
                role="button"
                data-toggle="dropdown"
                aria-haspopup="true"
                aria-expanded="false"
              >
                Departments
              </a>
              <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                <a class="dropdown-item" href="#">Computer Science</a>
                <a class="dropdown-item" href="#">Mathematics</a>
                <a class="dropdown-item" href="#">Commerce</a>
                <a class="dropdown-item" href="#">Chemistry</a>
                <a class="dropdown-item" href="#">Physics</a>
                <a class="dropdown-item" href="#">Tamil</a>
                <a class="dropdown-item" href="#">English</a>
              </div>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#">Contact</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <!-- College Title -->
    <h1 class="home-page-title">
      GOVERNMENT ARTS AND SCIENCE COLLEGE<br />KARAMBAKKUDI
    </h1>

    <!-- Carousel -->
    <div id="mainCarousel" class="carousel slide" data-ride="carousel">
      <ol class="carousel-indicators">
        <li data-target="#mainCarousel" data-slide-to="0" class="active"></li>
        <li data-target="#mainCarousel" data-slide-to="1"></li>
        <li data-target="#mainCarousel" data-slide-to="2"></li>
      </ol>
      <div class="carousel-inner">
        <div class="carousel-item active">
          <img
            src="https://www.kgasc.co.in/assets/img/Slider/Building%20Final.jpg"
            class="d-block w-100"
            alt="College Building"
          />
          <div class="carousel-caption d-none d-md-block">
            <h5>Our Campus</h5>
            <p>Beautiful infrastructure with modern facilities</p>
          </div>
        </div>
        <div class="carousel-item">
          <img
            src="https://img.freepik.com/free-vector/hand-drawn-sport-club-template_23-2150399669.jpg"
            class="d-block w-100"
            alt="Sports Activities"
          />
          <div class="carousel-caption d-none d-md-block">
            <h5>Sports & Activities</h5>
            <p>Encouraging students in sports and extracurricular activities</p>
          </div>
        </div>
        <div class="carousel-item">
          <img
            src="https://img.freepik.com/free-photo/row-students-doing-exam_1098-174.jpg"
            class="d-block w-100"
            alt="Academic Excellence"
          />
          <div class="carousel-caption d-none d-md-block">
            <h5>Academic Excellence</h5>
            <p>Dedicated to providing quality education</p>
          </div>
        </div>
      </div>
      <a
        class="carousel-control-prev"
        href="#mainCarousel"
        role="button"
        data-slide="prev"
      >
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="sr-only">Previous</span>
      </a>
      <a
        class="carousel-control-next"
        href="#mainCarousel"
        role="button"
        data-slide="next"
      >
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="sr-only">Next</span>
      </a>
    </div>

    <!-- Events Section -->
    <div class="container mt-5">
  <h2 class="text-center text-primary mb-4">Latest Notices</h2>
  <div class="row">
    <?php
    $notices = $conn->query("SELECT * FROM notices ORDER BY created_at DESC LIMIT 3");
    while ($notice = $notices->fetch_assoc()):
    ?>
      <div class="col-md-4">
        <div class="event-card">
          <h4 class="event-heading"><?= htmlspecialchars($notice['heading']) ?></h4>
          <p class="event-description"><?= nl2br(htmlspecialchars($notice['content'])) ?></p>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</div>

<?php
require 'config/db.php';
$events = $conn->query("SELECT * FROM events ORDER BY created_at DESC LIMIT 6"); // latest 6 images
?>
<div class="container py-4">
    <h2 class="text-center text-2xl font-bold mb-4">📅 Recent Events</h2>
    <div class="row">
        <?php while ($event = $events->fetch_assoc()): ?>
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm">
                <img src="uploads/events/<?= htmlspecialchars($event['image']) ?>" class="card-img-top" style="height: 200px; object-fit: cover;">
                <div class="card-body p-2">
                    <small class="text-muted">Uploaded on <?= date("d M Y", strtotime($event['created_at'])) ?></small>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>


    <!-- Action Buttons -->
    <div class="btn-container">
  <a href="student/studentlogin.php" class="btn action-btn text-white">Students</a>
  <a href="admin/staff_login.php" class="btn action-btn text-white">Teachers</a>
  <a href="parentlogin.php" class="btn action-btn text-white">Parents</a>
</div>


    <!-- Footer -->
    <footer>
      <div class="container">
        <div class="row">
          <div class="col-md-4">
            <h5>Quick Links</h5>
            <ul class="list-unstyled">
              <li><a href="#" class="text-white">Home</a></li>
              <li><a href="#" class="text-white">About Us</a></li>
              <li><a href="#" class="text-white">Academics</a></li>
              <li><a href="#" class="text-white">Admissions</a></li>
              <li><a href="#" class="text-white">Contact</a></li>
            </ul>
          </div>
          <div class="col-md-4">
            <h5>Contact Information</h5>
            <address>
              Government Arts and Science College<br />
              Karambakkudi, Pudukkottai District<br />
              Tamil Nadu - 622505<br />
              Phone: +91 1234567890<br />
              Email: info@kgasc.edu
            </address>
          </div>
          <div class="col-md-4">
            <h5>Follow Us</h5>
            <a href="#" class="text-white mr-2"
              ><i class="fab fa-facebook-f"></i
            ></a>
            <a href="#" class="text-white mr-2"
              ><i class="fab fa-twitter"></i
            ></a>
            <a href="#" class="text-white mr-2"
              ><i class="fab fa-instagram"></i
            ></a>
            <a href="#" class="text-white"><i class="fab fa-youtube"></i></a>
          </div>
        </div>
        <hr class="bg-light" />
        <p class="mb-0">
          &copy; 2023 KGASC - Government Arts and Science College Karambakkudi.
          All Rights Reserved.
        </p>
      </div>
    </footer>

    <!-- Scripts -->
    <script
      src="https://code.jquery.com/jquery-3.5.1.slim.min.js"
      integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj"
      crossorigin="anonymous"
    ></script>
    <script
      src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"
      integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN"
      crossorigin="anonymous"
    ></script>
    <script
      src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"
      integrity="sha384-B4gt1jrGC7Jh4AgTPSdUtOBvfO8shuf57BaghqFfPlYxofvL8/KUEfYiJOMMV+rV"
      crossorigin="anonymous"
    ></script>
    <script
      src="https://kit.fontawesome.com/a076d05399.js"
      crossorigin="anonymous"
    ></script>
  </body>
</html>
