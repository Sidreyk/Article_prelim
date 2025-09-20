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
    <div class="container-fluid page-wrapper">
      <div class="row justify-content-center">
        <div class="col-md-12">
          <form action="core/handleForms.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
              <input type="text" class="form-control mt-4" name="title" placeholder="Input title here">
            </div>
            <div class="form-group">
              <textarea name="description" class="form-control mt-4" placeholder="Submit an article!"></textarea>
            </div>
            <div class="form-group">
              <input type="file" class="form-control-file" name="image" accept="image/*">
            </div>
            <input type="submit" class="btn btn-dark form-control float-right mt-4 mb-4" name="insertAdminArticleBtn">
          </form>

          <div class="display-4">Pending Articles</div>
          <div class="row">
          <?php $articles = $articleObj->getArticles(); ?>
          <?php foreach ($articles as $article) { ?>
          <div class="col-md-6 mb-3">
          <div class="card h-100 mt-1 shadow articleCard">
            <div class="card-body">
              <h1 class="h5 mb-2"><?php echo $article['title']; ?></h1> 
              <?php if (!empty($article['image_url'])) { ?>
                <img src="../<?php echo $article['image_url']; ?>" class="img-fluid rounded mb-2" alt="Article image">
              <?php } ?>
              <small class="d-block text-muted mb-2"><?php echo $article['username'] ?> - <?php echo $article['created_at']; ?> </small>
              <?php if ($article['is_active'] == 0) { ?>
                <p class="text-danger">Status: PENDING</p>
              <?php } ?>
              <?php if ($article['is_active'] == 1) { ?>
                <p class="text-success">Status: ACTIVE</p>
              <?php } ?>
              <p><?php echo $article['content']; ?> </p>
              <form class="updateArticleStatus">
                <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>" class="article_id">
                <select name="is_active" class="form-control is_active_select" article_id="<?php echo $article['article_id']; ?>">
                  <option value="">Select an option</option>
                  <option value="0">Pending</option>
                  <option value="1">Active</option>
                </select>
              </form>
              <div class="mt-3">
                <form class="deleteArticleForm d-inline" action="core/handleForms.php" method="POST">
                  <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>" class="article_id">
                  <input type="submit" class="btn btn-danger" name="deleteArticleBtn" value="Delete Article" onclick="return confirm('Are you sure you want to delete this article?')">
                </form>
              </div>
              <div class="updateArticleForm d-none">
                <h4>Edit the article</h4>
                <form action="core/handleForms.php" method="POST" enctype="multipart/form-data">
                  <div class="form-group mt-4">
                    <input type="text" class="form-control" name="title" value="<?php echo $article['title']; ?>">
                  </div>
                  <div class="form-group">
                    <textarea name="description" id="" class="form-control"><?php echo $article['content']; ?></textarea>
                    <div class="form-group mt-2">
                      <input type="file" class="form-control-file" name="image" accept="image/*">
                    </div>
                    <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>">
                    <input type="submit" class="btn btn-primary float-right mt-4" name="editArticleBtn">
                  </div>
                </form>
              </div>
            </div>
          </div>
          </div>
          <?php } ?> 
          </div>
        </div>
      </div>
    </div>
    <script>
      // $('.articleCard').on('dblclick', function (event) {
      //   var updateArticleForm = $(this).find('.updateArticleForm');
      //   updateArticleForm.toggleClass('d-none');
      // });

      // $('.deleteArticleForm').on('submit', function (event) {
      //   event.preventDefault();
      //   var formData = {
      //     article_id: $(this).find('.article_id').val(),
      //     deleteArticleBtn: 1
      //   }
      //   if (confirm("Are you sure you want to delete this article?")) {
      //     $.ajax({
      //       type:"POST",
      //       url: "core/handleForms.php",
      //       data:formData,
      //       success: function (data) {
      //         if (data) {
      //           location.reload();
      //         }
      //         else{
      //           alert("Deletion failed");
      //         }
      //       }
      //     })
      //   }
      // })

      $('.is_active_select').on('change', function (event) {
        event.preventDefault();
        var formData = {
          article_id: $(this).attr('article_id'),
          status: $(this).val(),
          updateArticleVisibility:1
        }

        if (formData.article_id != "" && formData.status != "") {
          $.ajax({
            type:"POST",
            url: "core/handleForms.php",
            data:formData,
            success: function (data) {
              if (data) {
                location.reload();
              }
              else{
                alert("Visibility update failed");
              }
            }
          })
        }
      })
    </script>
  </body>
</html>