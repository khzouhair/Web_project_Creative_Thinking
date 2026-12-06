<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login  Form</title>
  <!-- Link to CSS stylesheet for login form -->
  <link rel="stylesheet" type="text/css" href="../CSS/login.css">
  <!-- Link to Bootstrap stylesheet -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <link rel="stylesheet" href="css/bootstrap.css">
  

</head>
<body >
  <!-- Main container -->
  <div class="wrapper">
    <!-- Login form -->
    <div class="form-wrapper sign-in">
      <form action="login_db.php" method="post">
        <!-- Form title -->
        <h1>Login</h1>
        <!-- Username field -->
        <div class="input-group">
          <input type="email" name="email" required>
          <label for="">Email</label>
        </div>
        <!-- Password field -->
        <div class="input-group">
          <input type="password" name="password" required>
          <label for="" >Password</label>
        </div>
        <!-- Checkbox to remember user -->
        <div class="form-check mb-3" id="remember">
            <label class="form-check-label">
              <input class="form-check-input" type="checkbox" name="remember"> Remember me
            </label>
        </div>
        <!-- Form submit button -->
        <button type="submit" name ="login" class="btn btn-primary btn-lg btn-block">Login</button>
        <!-- Link to reset password -->
        <div class="forgot-password">
          <a href="#">Forgot password?</a>
        </div>
      </form>
    </div>
  </div>
  <!-- JavaScript scripts for Bootstrap -->
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
</body>
</html>