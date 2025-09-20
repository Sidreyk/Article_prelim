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
    <div class="container py-4">
        <div class="page-wrapper">
            <h2 class="h3 text-center mb-4">Welcome, <span class="text-success"><?php echo $_SESSION['username']; ?></span></h2>
            <div class="row justify-content-center">
                <div class="col-md-12">
                    <form action="core/handleForms.php" method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <input type="text" class="form-control mt-4" name="title" placeholder="Input title here" required>
                        </div>
                        <div class="form-group mt-3">
                            <select name="category_id" class="form-control" required>
                                <option value="">Select Category</option>
                                <?php 
                                $categories = $categoryObj->getCategories();
                                foreach($categories as $category) {
                                    echo '<option value="'.$category['category_id'].'">'.htmlspecialchars($category['category_name']).'</option>';
                                }
                                ?>
                            </select>
                        </div>
                        <div class="form-group mt-3">
                            <textarea name="description" class="form-control" rows="5" placeholder="Submit an article!" required></textarea>
                        </div>
                        <div class="form-group mt-3">
                            <input type="file" class="form-control-file" name="image" accept="image/*">
                        </div>
                        <button type="submit" class="btn btn-dark w-100" name="insertArticleBtn">Submit Article</button>
                    </form>

                    <!-- Existing pending requests section -->
                    <?php $pendingRequests = $articleObj->getEditRequestsForAuthor($_SESSION['user_id']); ?>
          <?php if (!empty($pendingRequests)) { ?>
          <div class="card mt-4 shadow">
            <div class="card-body">
              <h3 class="h5 mb-3">Pending edit requests</h3>
              <?php foreach ($pendingRequests as $req) { ?>
                <div class="border rounded p-3 mb-2">
                  <div class="mb-2"><strong><?php echo $req['requester_name']; ?></strong> requests edit access to "<?php echo $req['title']; ?>"</div>
                  <form action="core/handleForms.php" method="POST" class="d-inline">
                    <input type="hidden" name="request_id" value="<?php echo $req['request_id']; ?>">
                    <input type="hidden" name="accept" value="1">
                    <button type="submit" name="decideEditRequest" class="btn btn-sm btn-success">Accept</button>
                  </form>
                  <form action="core/handleForms.php" method="POST" class="d-inline ml-2">
                    <input type="hidden" name="request_id" value="<?php echo $req['request_id']; ?>">
                    <input type="hidden" name="accept" value="0">
                    <button type="submit" name="decideEditRequest" class="btn btn-sm btn-danger">Reject</button>
                  </form>
                </div>
              <?php } ?>
            </div>
          </div>
          <?php } ?>
          <?php $articles = $articleObj->getActiveArticles(); ?>
          <div class="mt-4">
            <h3 class="h4 text-center mb-3">All Articles</h3>
            <div class="row">
              <?php foreach ($articles as $article) { ?>
                <div class="col-md-6 mb-3">
                  <div class="card h-100 shadow">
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
                      <small class="d-block text-muted mb-2">
                        <strong><?php echo $article['username'] ?></strong> - 
                        <?php echo $article['created_at']; ?>
                      </small>
                      <p class="mb-0"><?php echo $article['content']; ?></p>
                      <?php if ($article['author_id'] != $_SESSION['user_id']) { ?>
                      <form action="core/handleForms.php" method="POST" class="mt-2">
                        <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>">
                        <button type="submit" class="btn btn-sm btn-outline-dark" name="requestEditAccess">
                          Request edit access
                        </button>
                      </form>
                      <?php } ?>
                    </div>
                  </div>
                </div>
              <?php } ?>
            </div>
          </div>
                </div>
            </div>
        </div>
    </div>
  </body>
</html>