<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2&family=Fredoka:wght@400;600&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <style>
      body { font-family: 'Baloo 2', Arial, sans-serif; background-image: url("https://images.unsplash.com/photo-1593953443285-bf7335acbca0?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mjl8fGNhcnRvb24lMjB3YWxscGFwZXJ8ZW58MHx8MHx8fDA%3D"); }
      h1,h2,h3,h4,h5 { font-family: 'Fredoka', Arial, sans-serif; }
      .custom-nav{ background: linear-gradient(90deg, black, gray); }
    </style>
    <title>Login Page | Writer</title>
  </head>
  <body>

    <nav class="navbar navbar-expand-xl navbar-dark custom-nav">
        <div class="container-fluid">
      <a class="navbar-brand mx-auto"" href="../index.php">Homepage</a>
        </div>
    </nav>
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-8 p-5">
          <div class="card shadow">
            <div class="card-header">
              <h2>Welcome to Writers dashboard, Login Now!</h2>
            </div>
            <form action="core/handleForms.php" method="POST">
              <div class="card-body">
                <?php  
                if (isset($_SESSION['message']) && isset($_SESSION['status'])) {

                  if ($_SESSION['status'] == "200") {
                    echo "<h1 style='color: green;'>{$_SESSION['message']}</h1>";
                  }

                  else {
                    echo "<h1 style='color: red;'>{$_SESSION['message']}</h1>"; 
                  }

                }
                unset($_SESSION['message']);
                unset($_SESSION['status']);
                ?>
                <div class="form-group">
                  <label for="exampleInputEmail1">Email</label>
                  <input type="email" class="form-control" name="email" required>
                </div>
                <div class="form-group">
                  <label for="exampleInputEmail1">Password</label>
                  <input type="password" class="form-control" name="password" required>
                  <input type="submit" class="btn btn-dark float-right mt-4" name="loginUserBtn">
                </div>
                <p>Don't have an account yet? You may <a href="register.php"> register here!</a></p>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>