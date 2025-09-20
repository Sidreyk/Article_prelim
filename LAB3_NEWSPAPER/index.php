<?php require_once 'writer/classloader.php'; ?>
<!doctype html>
  <html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" 
    integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2&family=Fredoka:wght@400;600&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <style>
      body {
        font-family: "Baloo 2";
        background-color: #f8f9fa;
        background-image: url("https://images.unsplash.com/photo-1521911528923-9c3838123490?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8M3x8Y2FydG9vbnMlMjBwYXR0ZXJufGVufDB8fDB8fHww");
      }
      h1 {
        font-family: "Fredoka";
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
      <nav class="navbar navbar-expand-lg navbar-dark p-2" 
        style="background: linear-gradient(to right, #000000, #555555);">
      <a class="navbar-brand mx-auto">School Publication Homepage</a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
    </nav>
    <div class="page-wrapper">
      <h2 class="h3 text-center mb-4">Hello there and welcome to the main homepage!</h2>
      <div class="row mt-3">
        <div class="col-md-6 mb-4">
          <div class="card shadow">
            <div class="card-body">
              <h1 class="h4 mb-3">Writer</h1>
              <img src="https://images.unsplash.com/photo-1434030216411-0b793f4b4173?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8OXx8d3JpdGVyfGVufDB8fDB8fHww" class="img-fluid rounded mb-3">
              <p class="text-muted">Content writers craft engaging and informative material that helps businesses showcase their products or services, strengthen brand authority, attract and retain customers, and increase website traffic while boosting conversions.</p>

              <p class="mb-0">Don't have an account yet? <a href="writer/register.php">Register here!</a></p>
            </div>
          </div>
        </div>
        <div class="col-md-6 mb-4">
          <div class="card shadow">
            <div class="card-body">
              <h1 class="h4 mb-3">Admin</h1>
              <img src="https://plus.unsplash.com/premium_photo-1674586421941-da5144495376?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTV8fHdyaXRlcnxlbnwwfHwwfHx8MA%3D%3D" class="img-fluid rounded mb-3">
              <p class="text-muted">Admin writers hold a crucial role in shaping content teams. They serve as the top editorial authority, overseeing the entire editorial workflow while ensuring that all published content aligns with the publication’s vision and strategic goals.</p>

              <p class="mb-0">Don't have an account yet? <a href="admin/register.php">Register here!</a></p>
            </div>
          </div>
        </div>
      </div>
        <h3 class="h4 text-center mt-4 mb-3">All articles</h3>
        <div class="row">
        <?php $articles = $articleObj->getActiveArticles(); ?>
        <?php foreach ($articles as $article) { ?>
            <div class="col-md-6 mb-4">
            <div class="card shadow">
                <div class="card-body">
                <h1 class="h4 mb-2"><?php echo $article['title']; ?></h1> 
                <?php if (!empty($article['image_url'])) { ?>
                  <img src="./<?php echo $article['image_url']; ?>" class="img-fluid rounded mb-2" alt="Article image">
                <?php } ?>
                <?php if ($article['is_admin'] == 1) { ?>
                    <p class="mb-1"><span class="badge badge-dark">Message From Admin</span></p>
                <?php } ?>
                <?php if (!empty($article['category_name'])) { ?>
                    <p class="mb-1"><span class="badge badge-primary"><?php echo htmlspecialchars($article['category_name']); ?></span></p>
                <?php } ?>
                <small class="d-block text-muted mb-2">
                    <strong><?php echo $article['username'] ?></strong> - 
                    <?php echo $article['created_at']; ?> 
                </small>
                <p class="mb-0"><?php echo $article['content']; ?></p>
                </div>
            </div>  
            </div>
        <?php } ?>   
        </div>
  </body>
  </html>