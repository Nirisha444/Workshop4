<?php
$name = $email = "";
$nameErr = $emailErr = $passwordErr = $confirmErr = "";

if (isset($_POST['submit'])) {

    if (empty($_POST['name'])) {
        $nameErr = "Name is required.";
    } else {
        $name = $_POST['name'];
    }

    if (empty($_POST['email'])) {
        $emailErr = "Email is required.";
    } else {
        $email = $_POST['email'];
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Invalid email format.";
        }
    }

    if (empty($_POST['password'])) {
        $passwordErr = "Password is required.";
    } else {
        $password = $_POST['password'];

        if (!preg_match("/^(?=.*[!@#$%^&*]).{8,}$/", $password)) {
            $passwordErr = "Password must be at least 8 characters and contain at least one special character.";
        }
    }

    if (empty($_POST['confirm_password'])) {
        $confirmErr = "Please confirm your password.";
    } else {
        $confirm_password = $_POST['confirm_password'];

        if ($password !== $confirm_password) {
            $confirmErr = "Passwords do not match.";
        }
    }

    if (empty($nameErr) && empty($emailErr) && empty($passwordErr) && empty($confirmErr)) {
    
    $jsonData = file_get_contents("json.file");
        $users = json_decode($jsonData, true); // convert JSON to PHP array

        // Create new user
        $newUser = [
            "name" => $name,
            "email" => $email,
            "password" => password_hash($password, PASSWORD_DEFAULT) 
        ];

        $users[] = $newUser;
        file_put_contents("json.file", json_encode($users, JSON_PRETTY_PRINT));

        $successMsg = "Registration successful!";

        $name = $email = "";

}
    }

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>User Regsitration</title>
</head>
<body>
    
     <h2>User Registration Form</h2>

    <form action="registration.php" method="POST">

    <label for="name">Full Name:</label><br>
    <input type="text" id="name" name="name" value="<?php echo $name; ?>" required>
    <span style="color:red"><?php echo $nameErr; ?></span>
    <br><br>

    <label for="email">Email Address:</label><br>
    <input type="text" id="email" name="email" value="<?php echo $email; ?>" required>
    <span style="color:red"><?php echo $emailErr; ?></span>
    <br><br>

    <label for="password">Password:</label><br>
    <input type="password" id="password" name="password" required>
    <span style="color:red"><?php echo $passwordErr; ?></span>
    <br><br>

    <label for="confirm_password">Confirm Password:</label><br>
    <input type="password" id="confirm_password" name="confirm_password" required>
    <span style="color:red"><?php echo $confirmErr; ?></span>
    <br><br>

    <input type="submit" name="submit" value="Register">
    <br><br>
    
    <?php if (!empty($fileError)): ?>
    <div style="color: red; margin-top: 10px;">
        <?php echo $fileError; ?>
    </div>
    <?php endif; ?>

    <?php if (!empty($successMsg)): ?>
        <div style="color: green; font-weight: bold; margin-top: 10px;">
            <?php echo $successMsg; ?>
        </div>
    <?php endif; ?>

</form>
</body>
</html>


