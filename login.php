<?php 
    require __DIR__ . "/header.php";
    
    //check if any user is logged in, if true, then go to homepage
    $session_user_data = check_login_status($conn);
    $login_info = "";
    if ($session_user_data){
        header("location: index.php");
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Retrieve form inputs
        $email = $conn->real_escape_string($_POST['email']);
        $password = $_POST['password']; // User-entered password
    
        // Query to retrieve the hashed password from the database
        $sql = "SELECT password, UID FROM users WHERE email = '$email'";
        $result = $conn->query($sql);
    
        if ($result->num_rows > 0) {
            // Fetch the stored hashed password
            $user_data = $result->fetch_assoc();
            $stored_hash = $user_data['password'];
    
            // Hash the entered password and compare
            if (md5($password) === $stored_hash) {
                $_SESSION['UID'] = $user_data['UID'];
                header("location: index.php");
                die;
            } else {
                $login_info = "Invalid Password!";
            }
        } else {
            $login_info =  "No user found with that email!";
        }
    }
?>

<!DOCTYPE html>
<html lang="en-US">
<head>
 <meta charset="UTF-8">
    <meta name="author" content="David O. Ezeani, Lola Memunat">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="icon" href="UMFB-LOGO-MAIN-SMALL.png" />
    <link rel="stylesheet" href="assets/index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <title>Login - UHMS</title>
</head>
<body>
<div align='center' >
        <form method="POST"class="loginwrapper" >
            <h3>Login</h3>
            <span class="login-error"><?php echo $login_info;?></span><br/><br/>
            <label for="email" class="login-label">Email</label>
            <input type='email' name='email'   placeholder='Enter Email' class="entries" required/><br/><br/>
            <label for="password" class="login-label">Password</label>
            <input type="password" name="password"  placeholder='Enter Password' class="entries" required/><br/>
            <input type="submit"  id="loginbtn" class="book-hall" value="Login"></input><br/>
            <b><p class="alternates">Don't have an account? <a href='register.php' class="register-link">Register</a></p></b>
        </form>
    </div>
    </body>
    <script src="assets/index.js"></script>
    </html>