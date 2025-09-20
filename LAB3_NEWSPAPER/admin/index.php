<?php require_once 'classloader.php'; ?>

<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

if (!$userObj->isAdmin()) {
  header("Location: ../writer/index.php");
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
      <h2 class="h3 text-center mb-4">Welcome, <span class="text-success"><?php echo $_SESSION['username']; ?></span></h2>
          <form action="core/handleForms.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
              <input type="text" class="form-control mt-4" name="title" placeholder="Input title here">
            </div>
            <div class="form-group">
              <select name="category_id" class="form-control">
                <option value="">Select Category (Optional)</option>
                <?php 
                $categories = $categoryObj->getCategories();
                foreach($categories as $category) {
                    echo '<option value="'.$category['category_id'].'">'.htmlspecialchars($category['category_name']).'</option>';
                }
                ?>
              </select>
            </div>
            <div class="form-group">
              <textarea name="description" class="form-control mt-4" placeholder="Message as admin"></textarea>
            </div>
            <div class="form-group">
              <input type="file" class="form-control-file" name="image" accept="image/*">
            </div>
            <input type="submit" class="btn btn-dark form-control float-right mt-4 mb-4" name="insertAdminArticleBtn">
          </form>
          <?php $articles = $articleObj->getActiveArticles(); ?>
          <div class="mt-4">
            <h3 class="h4 text-center mb-3">All Articles</h3>
            <div class="row">
          <?php foreach ($articles as $article) { ?>
          <div class="card mt-4 shadow">
            <div class="card-body">
              <h1 class="h5 mb-2"><?php echo $article['title']; ?></h1> 
               <?php if (!empty($article['image_url'])) { ?>
                 <img src="../<?php echo $article['image_url']; ?>" class="img-fluid rounded mb-2" alt="Article image">
               <?php } ?>
              <?php if ($article['is_admin'] == 1) { ?>
                <p class="mb-1"><span class="badge badge-dark">Message From Admin</span></p>
              <?php } ?>
              <?php if (!empty($article['category_name'])) { ?>
                <p class="mb-1"><span class="badge badge-primary"><?php echo htmlspecialchars($article['category_name']); ?></span></p>
              <?php } ?>
              <small class="d-block text-muted mb-2"><strong><?php echo $article['username'] ?></strong> - <?php echo $article['created_at']; ?> </small>
              <p class="mb-0"><?php echo $article['content']; ?> </p>
              <div class="mt-2">
                <?php if ($article['author_id'] != $_SESSION['user_id']) { ?>
                <form action="core/handleForms.php" method="POST" class="d-inline">
                  <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>">
                  <button type="submit" class="btn btn-sm btn-outline-dark" name="requestEditAccess">Request edit access</button>
                </form>
                <?php } ?>
                <form action="core/handleForms.php" method="POST" class="d-inline ml-2">
                  <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>">
                  <button type="submit" class="btn btn-sm btn-danger" name="deleteArticleBtn" onclick="return confirm('Are you sure you want to delete this article?')">Delete Article</button>
                </form>
              </div>
            </div>
          </div>  
          <?php } ?> 
    </div>
  </body>
</html>