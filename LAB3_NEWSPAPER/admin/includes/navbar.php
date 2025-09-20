<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Writer Panel</title>
  <link href="https://fonts.googleapis.com/css2?family=Baloo+2&family=Fredoka:wght@400;600&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <style>
    body {
      font-family: 'Baloo 2', Arial, sans-serif;
      background-image: url('https://t4.ftcdn.net/jpg/03/08/31/83/360_F_308318330_HOVrVSjCQ9mSOtmQSo2QrNuxWyKVn3Qu.jpg');
      background-position: center;
      background-repeat: repeat;
      background-attachment: fixed;
    }
    h1,h2,h3,h4,h5 { font-family: 'Fredoka', Arial, sans-serif; }
    .offcanvas {
      width: 220px !important;
    }
    .offcanvas .offcanvas-body {
      padding: 0.5rem 1rem;
    }
    .offcanvas .nav-link {
      padding: 0.5rem 0;
      font-size: 1.1rem;
    }
    .custom-nav{
      background: linear-gradient(90deg, black, gray);
    }
  </style>
</head>
<body>

<?php $current = basename($_SERVER['PHP_SELF']); ?>

<nav class="navbar navbar-dark custom-nav p-3">
  <a class="navbar-brand" href="index.php">Admin Panel</a>

  <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas"
    data-bs-target="#offcanvasMenu" aria-controls="offcanvasMenu">
    <span class="navbar-toggler-icon"></span>
  </button>
</nav>

<!-- Offcanvas -->
<div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="offcanvasMenu">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title">Menu</h5>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
  </div>
  <div class="offcanvas-body">
    <ul class="navbar-nav">
      <li class="nav-item"><a class="nav-link <?php echo $current==='index.php' ? 'active' : ''; ?>" href="index.php"><i class="fa-solid fa-house me-1"></i> Home</a></li>
      <li class="nav-item"><a class="nav-link <?php echo $current==='articles_from_students.php' ? 'active' : ''; ?>" href="articles_from_students.php"><i class="fa-solid fa-hourglass-half me-1"></i> Pending Articles</a></li>
      <li class="nav-item"><a class="nav-link <?php echo $current==='articles_submitted.php' ? 'active' : ''; ?>" href="articles_submitted.php"><i class="fa-solid fa-file-lines me-1"></i> Articles Submitted</a></li>
      <li class="nav-item"><a class="nav-link <?php echo $current==='categories.php' ? 'active' : ''; ?>" href="categories.php"><i class="fa-solid fa-file-lines me-1"></i> Categories</a></li>
      <li class="nav-item mt-3"><a class="nav-link" href="core/handleForms.php?logoutUserBtn=1"><i class="fa-solid fa-right-from-bracket me-1"></i> Log out</a></li>
    </ul>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
