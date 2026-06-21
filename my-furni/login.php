<?php
  session_start();

  require_once 'db.php';

  $error_msg = "";

  if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    try {

      $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email");
      $stmt->execute(['email' => $email]);
      $user = $stmt->fetch(PDO::FETCH_ASSOC);

      if ($user && password_verify($password, $user['password'])) {

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['fullname'];

        if (isset($_POST['remember_me'])) {
          $token = bin2hex(random_bytes(20));
          setcookie("user_login_token", $token, time() + (60 * 60 * 30 * 24), "/");
        }


        header("Location: index.php"); 
        exit();

      } else {
        $error_msg = "Incorrect email address or password";
      }
    } catch (PDOException $e) {
      $error_msg = "An error occurred" . $e->getMessage();
    }
  }


?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="author" content="Untree.co">
  <link rel="shortcut icon" href="favicon.png">

  <meta name="description" content="" />
  <meta name="keywords" content="bootstrap, bootstrap4" />

  <!-- Bootstrap CSS -->
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
  <link href="css/tiny-slider.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <link href="css/sign-in.css" rel="stylesheet">
  <title>Sing-In</title>
</head>

<body> 
  <main class="form-signin w-100 m-auto">
    <!-- رسالة الخطاء -->
    <?php if (!empty($error_msg)): ?>
        <div class="alert alert-danger text-center">
            <?php echo $error_msg; ?>
        </div>
    <?php endif; ?>
    <form style="margin-top: 50px;" method="POST" action="login.php">
      <h1 class="h3 mb-3 fw-normal" style="text-align: center;">Sing-In.</h1>
      <div class="form-floating">
        <input type="email" class="form-control" id="floatingInput" placeholder="name@example.com"  
        name="email" required />
        <label for="floatingInput">Email address</label>
      </div>
      <div class="form-floating">
        <input type="password" class="form-control" id="floatingPassword" placeholder="Password" 
        name="password" required />
        <label for="floatingPassword">Password</label>
      </div>
      <div class="form-check text-start my-3">
        <input class="form-check-input" type="checkbox" value="remember-me" id="remember_me" name="remember_me" />
        <label class="form-check-label" for="remember_me">
          Remember me
        </label>
      </div>
      <button class="btn btn-primary w-100 py-2" type="submit">
        Sign in
      </button>
      <p style="text-align: center; margin-top: 20px;">
        Don't have an Account ? <a href="register.php">Create a New Account</a>
      </p>
    </form>
    <p style="width: 300px; text-align: center;">
      &copy; Copyright © 2026. All Rights Reserved.
    </p>
  </main>
</body>

</html>