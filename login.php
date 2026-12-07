<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

require("connect.php");

$errors = [];

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

//validation
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $email = trim($_POST['email'] ?? '');
  $password = trim($_POST['password'] ?? '');

  // email  
  if ($email === '') {
    $errors[] = "Email is required";
  } elseif (!preg_match("/^[a-zA-Z0-9_]+@(gmail\.com|hotmail\.com)$/", $email)) {
    $errors[] = "Invalid email format";
  } elseif (strlen($email) > 28) {
    $errors[] = "Email must be 28 characters or fewer";
  }

  // password
  if ($password === '') {
    $errors[] = "Password is required";
  } elseif (strlen($password) < 7) {
    $errors[] = "Password must be 7 or more characters";
  } elseif (strlen($password) > 12) {
    $errors[] = "Password must be 12 or less characters";
  }

  // if no errors, check database
  if (empty($errors)) {
    $stmt = $conn->prepare("SELECT `id`, `password` FROM info WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
      $stmt->bind_result($id, $db_password);
      $stmt->fetch();

      if (password_verify($password, $db_password)) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $id;
        header("Location: mainpage.php");
        exit;
      } else {
        $errors[] = "Incorrect password";
      }
    } else {
      $errors[] = "Email not found";
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link href="login.css" rel="stylesheet">
</head>

<script>
  // wait 5 seconds then remove the flash message
  setTimeout(() => {
    const disappear = document.querySelectorAll('.disappear');
    if (disappear) {
      disappear.forEach((item) => item.remove());
    }
  }, 5000);
</script>

<body>

  <div id="full">
    <div id="container">


      <div id="column1">
        <span class="par">Sign Up</span>
        <p class="para">Sign up with your simple details it will be cross checked by the adminstration</p>
        <br>

        <div id="div">
          <span class="par">Sign In </span>
          <p class="para">Sign in with your username and password</p>
        </div>
      </div>


      <div id="column2">

        <?php
        if ($flash) {
          echo "<div class='disappear' style='color:green; font-size: 20px;'><ul><li style='padding-bottom: 10px;'> $flash </li></ul></div> <hr class='disappear' style='height: 5px; background-color:rgb(126, 123, 123);'><br>";
        }

        if (!empty($errors)) {
          echo '<div class="errors" style="color: red;"><ul>';
          foreach ($errors as $e) {
            echo '<li style="padding-bottom: 10px;">' . htmlspecialchars($e) . '</li>';
          }
          echo '</ul></div> <hr style="height: 5px; background-color:rgb(126, 123, 123);"><br>';
        }

        ?>

        <form action="login.php" id="myform" method="post" novalidate>
          <label for="email" class="lb1">Email</label>
          <br> <input type="text" id="email" class="marg" placeholder="Email goes here" name="email"> <br>
          <label for="password" class="lb1">Password</label>
          <br> <input type="password" id="password" placeholder="Password goes here" name="password"> <br>
          <button type="button" id="return" onclick=" window.location.href ='registration.php' "> Return </button> <input type="submit" value="Sign in">
        </form>
      </div>


    </div>
  </div>
  <script src="login.js"> </script>
</body>

</html>