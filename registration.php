<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

require("connect.php");

$errors = [];

//validation
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $zip_code = trim($_POST['zip_code'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $sex = $_POST['sex'] ?? '';
    $conditions = $_POST['conditions'] ?? '';

    // name
    if ($name === '') {
        $errors[] = "Name is required";
    } elseif (!preg_match("/^[a-zA-Z]+$/", $name)) {
        $errors[] = "Name must contain only letters";
    } elseif (strlen($name) < 5) {
        $errors[] = "Name must be 5 or more characters";
    } elseif (strlen($name) > 12) {
        $errors[] = "Name must be 12 or less characters";
    }

    // password
    if ($password === '') {
        $errors[] = "Password is required";
    } elseif (strlen($password) < 7) {
        $errors[] = "Password must be 7 or more characters";
    } elseif (strlen($password) > 12) {
        $errors[] = "Password must be 12 or less characters";
    }

    // zip code
    if ($zip_code === '') {
        $errors[] = "ZIP code is required";
    } elseif (!preg_match("/^[0-9]+$/", $zip_code)) {
        $errors[] = "ZIP code must contain only numbers";
    } elseif (strlen($zip_code) !== 5) {
        $errors[] = "ZIP code must be 5 digits";
    }

    // email  
    if ($email === '') {
        $errors[] = "Email is required";
    } elseif (!preg_match("/^[a-zA-Z0-9_]+@(gmail\.com|hotmail\.com)$/", $email)) {
        $errors[] = "Invalid email format";
    } elseif (strlen($email) > 28) {
        $errors[] = "Email must be 28 characters or fewer";
    }

    // sex
    if ($sex === '') {
        $errors[] = "Please select a sex";
    }

    // conditions
    if ($conditions === '') {
        $errors[] = "Terms and conditions not accepted";
    }

    // if no errors, insert into database
    if (empty($errors)) {
        // check for existing email
        $stmt = $conn->prepare("SELECT id FROM info WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();


        if ($stmt->num_rows > 0) {
            $errors[] = "Email already registered ";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO info (`name`, `password`, `zip`, `email`, `sex`) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $name, $hash, $zip_code, $email, $sex);
            $stmt->execute();
            $_SESSION['flash'] = "Account created. Please log in.";
            header("Location: login.php");
            exit;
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
    <link href="registration.css" rel="stylesheet">
</head>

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
                if (!empty($errors)) {
                    echo '<div class="errors" style="color: red;"><ul>';
                    foreach ($errors as $e) {
                        echo '<li style="padding-bottom: 10px;">' . htmlspecialchars($e) . '</li>';
                    }
                    echo '</ul></div> <hr style="height: 5px; background-color:rgb(126, 123, 123);"><br>';
                }
                ?>

                <form action="registration.php" id="myform" method="post" novalidate>
                    <label for="name" class="lb1">Name</label>
                    <br> <input type="text" id="name" placeholder="Alphabates only between 5-12 characters" name="name"> <br>
                    <label for="password" class="lb1">Password</label>
                    <br> <input type="password" id="password" placeholder="Between 7-12 characters" name="password"> <br>

                    <label for="zip_code" class="lb1">ZIP Code</label>
                    <br> <input type="text" id="zip_code" placeholder="5 Digits only" name="zip_code"> <br>
                    <label for="email" class="lb1">Email</label>
                    <br> <input type="text" id="email" class="marg" placeholder="@gmail or @hotmail only" name="email"> <br>

                    <label class="lb1">Sex</label> <br>
                    <input type="radio" id="male" name="sex" class="sex" value="M">
                    <label class="lb" for="male">Male</label>
                    <input type="radio" id="female" name="sex" class="sex" value="F">
                    <label class="lb" for="female">Female</label> <br>
                    <input type="checkbox" name="conditions" id="conditions">
                    <label class="lb" for="conditions" class="size">I agree with the terms and conditions</label>
                    <br>
                    <input type="submit" value="Sign up">
                </form>
            </div>


        </div>
    </div>

    <script src="registration.js"> </script>
</body>

</html>