<?php

    require_once 'db.php';

    $error_msg = "";
    $success_msg = "";

    if ($_SERVER['REQUEST_METHOD'] == "POST") {
        $fullname = trim($_POST['fullname']);
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone']);
        $password = trim($_POST['password']);
        $confirm_password = trim($_POST['confirm_password']);

        if ($password !== $confirm_password) {
            $error_msg = "The passwords do not match";
        } else {
            try {
                $stmt = $conn->prepare("SELECT id FROM users WHERE email = :email");
                $stmt->execute(['email' => $email]);
                    
                if ($stmt->rowCount() > 0) {
                    $error_msg = "This email address is already registered !!!";
                    } else {
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    $insert_stmt = $conn->prepare("INSERT INTO users (fullname, email, phone, password) VALUE (:fullname , :email, :phone, :password)");
                    $insert_stmt->execute([
                        'fullname' => $fullname,
                        'email' => $email,
                        'phone' => $phone,
                        'password' => $hashed_password
                    ]);
                    $success_msg = "Your account has been successfully Created! You Can now proceed to the Login page.";
                    }
            } catch(PDOException $e) {
                $error_msg = "An unexpected Error occurred" . $e->getMessage();
            }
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
    <title>Create a New Account.</title>
</head>

<body>
    <!-- رسالة الخطاء -->
    <?php if (!empty($error_msg)): ?>
        <div class="alert alert-danger text-center">
            <?php echo $error_msg; ?>
        </div>
    <?php endif; ?>
    <!-- رسالة تم انشاء حساب -->
    <?php if (!empty($success_msg)): ?>
        <div class="alert alert-success text-center">
            <?php echo $success_msg; ?>
        </div>
    <?php endif; ?>

    <main class="form-signin w-100 m-auto">
        <form style="margin-top: 10px;" method="post" action="">

            <h1 class="h3 mb-3 fw-normal" style="text-align: center;">Create a New Account</h1>

            <div class="form-floating" style="top: 3px;">
                <input type="text" class="form-control" id="floatingName" placeholder="First name Last name" name="fullname"
                    required />
                <label for="floatingName">Write your full Name</label>
            </div>

            <div class="form-floating" style="top: 3px;">
                <input type="email" style="border-radius: 10px;" class="form-control" id="floatingEmail"
                    placeholder="name@example.com" name="email" required />
                <label for="floatingEmail">Write your Email</label>
            </div>

            <div class="form-floating" style="top: 3px;">
                <input type="tel" style="border-radius: 10px;" class="form-control" id="floatingPhone"
                    placeholder="77777777" name="phone" required />
                <label for="floatingPhone">Write your Phone</label>
            </div>

            <div class="form-floating" style="top: 4px;">
                <input type="password" style="border-radius: 10px;" class="form-control" id="floatingPassword"
                    placeholder="password" name="password" required />
                <label for="floatingPassword">Write your Password</label>
            </div>

            <div class="form-floating" style="bottom: 5px;">
                <input type="password" style="border-radius: 10px;" class="form-control" id="floatingConfirmPassword"
                    placeholder="Confirm Password" name="confirm_password" required />
                <label for="floatingConfirmPassword">Confirm Password</label>
            </div>

            <button class="btn btn-primary w-100 py-2" type="submit">
                Create an Account
            </button>
            <p style="text-align: center; margin-top: 20px;">
                You already have an account ? <a href="login.php">Log In</a>
            </p>
        </form>
        <p style="width: 300px; text-align: center;">
            &copy; Copyright © 2026. All Rights Reserved.
        </p>
    </main>
</body>

</html>