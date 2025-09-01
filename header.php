<?php
SESSION_START();

if (isset($_SESSION['auth'])) {
    if ($_SESSION['auth'] != 1) {
        header("location:login.php");
    }
} else {
    header("location:login.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bersama Ponsel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .navbar-custom {
            background: linear-gradient(135deg, #74ABE2, #5563DE);
        }
        .navbar-brand, .nav-link {
            color: white !important;
            font-weight: 500;
        }
        .nav-link:hover {
            color: #FFD700 !important;
        }
        .nav-item .logout-link {
            color: #ff4d4d !important;
            font-weight: 600;
        }
        .navbar-toggler {
            border: none;
        }
        .navbar-toggler:focus {
            box-shadow: none;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-custom">
  <div class="container">
    <a class="navbar-brand" href="index.php">
        <i class="bi bi-box-seam"></i>Bersama Ponsel
    </a>
    <button class="navbar-toggler text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <i class="bi bi-list" style="font-size: 1.5rem;"></i>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link" href="index.php"><i class="bi bi-archive"></i> Stock</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="purchase.php"><i class="bi bi-cart-plus"></i> Purchase</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="sales.php"><i class="bi bi-cash-coin"></i> Sales</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="purchase_report.php"><i class="bi bi-file-earmark-text"></i> Purchase Report</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="sales_report.php"><i class="bi bi-file-earmark-bar-graph"></i> Sales Report</a>
        </li>
        <li class="nav-item">
          <a class="nav-link logout-link" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  document.addEventListener("DOMContentLoaded", function() {
    let navLinks = document.querySelectorAll(".nav-link");
    let navbarCollapse = document.getElementById("navbarNav");

    navLinks.forEach(function(link) {
      link.addEventListener("click", function() {
        let bsCollapse = new bootstrap.Collapse(navbarCollapse, {
          toggle: false
        });
        bsCollapse.hide();
      });
    });
  });
</script>
</body>
</html>