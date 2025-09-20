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
      <h2 class="h3 text-center mb-4">Shared Articles</h2>
          <?php $articles = $articleObj->getSharedArticlesForUser($_SESSION['user_id']); ?>
          <?php foreach ($articles as $article) { ?>
          <div class="card mt-4 shadow">
            <div class="card-body">
              <h1 class="h5 mb-2"><?php echo $article['title']; ?></h1> 
              <?php if (!empty($article['image_url'])) { ?>
                <img src="../<?php echo $article['image_url']; ?>" class="img-fluid rounded mb-2" alt="Article image">
              <?php } ?>
              <?php if (!empty($article['category_name'])) { ?>
                <p class="mb-1"><span class="badge badge-primary"><?php echo htmlspecialchars($article['category_name']); ?></span></p>
              <?php } ?>
              <small class="d-block text-muted mb-2"><strong><?php echo $article['author_name'] ?></strong> - <?php echo $article['created_at']; ?> </small>
              <p class="mb-0"><?php echo $article['content']; ?> </p>
              <hr>
              <h3 class="h6">Edit this article</h3>
              <form action="core/handleForms.php" method="POST" enctype="multipart/form-data">
                <div class="form-group mt-2">
                  <input type="text" class="form-control" name="title" value="<?php echo htmlspecialchars($article['title']); ?>">
                </div>
                <div class="form-group">
                  <select name="category_id" class="form-control">
                    <option value="">Select Category (Optional)</option>
                    <?php 
                    $categories = $categoryObj->getCategories();
                    foreach($categories as $category) {
                        $selected = ($category['category_id'] == $article['category_id']) ? 'selected' : '';
                        echo '<option value="'.$category['category_id'].'" '.$selected.'>'.htmlspecialchars($category['category_name']).'</option>';
                    }
                    ?>
                  </select>
                </div>
                <div class="form-group">
                  <textarea name="description" class="form-control" rows="4"><?php echo htmlspecialchars($article['content']); ?></textarea>
                </div>
                <div class="form-group">
                  <input type="file" class="form-control-file" name="image" accept="image/*">
                </div>
                <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>">
                <input type="submit" class="btn btn-dark" name="editArticleBtn" value="Save changes">
              </form>
            </div>
          </div>  
          <?php } ?> 
    </div>
  </body>
 </html>


