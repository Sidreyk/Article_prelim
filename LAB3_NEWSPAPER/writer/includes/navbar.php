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

      body { font-family: 'Baloo 2', Arial, sans-serif; }
      h1,h2,h3,h4,h5 { font-family: 'Fredoka', Arial, sans-serif; }

      .offcanvas{
        width: 220px !important;
      }
      .offcanvas ,.offcanvas-body{
        padding: 0.5rem 1rem;
      }
      .offcanvas .nav-link{
        padding: 0.5rem 0;
        font-size: 1.1rem;
      }

      .custom-nav{
        background: linear-gradient(90deg, black, gray);
      }
      body{
        background-image: url("https://images.unsplash.com/photo-1706615737134-a7778e037715?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NXx8Y296eSUyMHdyaXRpbmclMjBkZXNrJTIwdmliZXxlbnwwfHwwfHx8MA%3D%3D"),
        url("https://images.unsplash.com/photo-1646054791640-62e00f540457?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTB8fGNvenklMjB3cml0aW5nJTIwZGVzayUyMHZpYmV8ZW58MHx8MHx8fDA%3D");

        background-position: center, center;
        background-attachment: fixed, fixed; 
      }
  </style>
</head>
<body>

<?php $current = basename($_SERVER['PHP_SELF']); ?>

<nav class="navbar navbar-dark custom-nav p-3">
  <a class="navbar-brand" href="index.php">Writer Panel</a>

  <!-- Burger button -->
  <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasMenu" aria-controls="offcanvasMenu">
    <span class="navbar-toggler-icon"></span>
  </button>
</nav>

<!-- Offcanvas menu -->
<div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="offcanvasMenu">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title">Menu</h5>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
  </div>
  <div class="offcanvas-body">
    <ul class="navbar-nav"> 
      <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
      <li class="nav-item"><a class="nav-link" href="articles_submitted.php">Articles Submitted</a></li>
      <li class="nav-item"><a class="nav-link" href="shared_articles.php">Shared Articles</a></li>
      <li class="nav-item"><a class="nav-link" href="notifications.php">Notifications</a></li>
      <li class="nav-item"><a class="nav-link" href="core/handleForms.php?logoutUserBtn=1">Logout</a></li>
    </ul>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
