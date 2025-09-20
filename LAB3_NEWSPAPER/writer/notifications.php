<?php require_once 'classloader.php'; ?>

<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

if ($userObj->isAdmin()) {
  header("Location: ../admin/index.php");
}  
?>
<!doctype html>
  <html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <style>
      body {
        font-family: "Arial";
        background-color: #f8f9fa;
      }
      .page-wrapper {
        background-color: white;
        border-radius: 10px;
        max-width: 1200px;
        margin: 30px auto;
        padding: 30px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      }
    </style>
  </head>
  <body>
    <?php include 'includes/navbar.php'; ?>
    <div class="page-wrapper">
      <h2 class="h3 text-center mb-4">Your Notifications</h2>
      <?php 
      $notifications = $articleObj->getNotificationsByUser($_SESSION['user_id']);
      if (empty($notifications)) { ?>
        <div class="text-center text-muted">
          <p>No notifications yet.</p>
        </div>
      <?php } else { ?>
        <?php foreach ($notifications as $notification) { ?>
        <div class="card mt-3 shadow">
          <div class="card-body">
            <p class="mb-0"><?php echo $notification['message']; ?></p>
            <small class="text-muted"><?php echo $notification['created_at']; ?></small>
          </div>
        </div>
        <?php } ?>
      <?php } ?>
    </div>
  </body>
</html>