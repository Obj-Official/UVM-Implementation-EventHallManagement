<?php 
    require __DIR__ . "/header.php"; 
    
 //check if any user is logged in, if true, then go to homepage
    $User_registeration_info = "";
    $session_user_data = check_login_status($conn);
    if ($session_user_data){
        header("location: index.php");
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $firstname = $conn->real_escape_string($_POST['firstname']);
        $lastname = $conn->real_escape_string($_POST['lastname']);
        $phone = $conn->real_escape_string($_POST['phone']);
        $email = $conn->real_escape_string($_POST['email']);
        $address = $conn->real_escape_string($_POST['address']);
        // $entity = $conn->real_escape_string($_POST['entity']);
        $description = $conn->real_escape_string($_POST['description']);
        $password = $conn->real_escape_string($_POST['password']);

        $sql = "INSERT INTO users (
            first_name, last_name, email, phone_number, address, about, password
        ) VALUES (
            '$firstname',
            '$lastname',
            '$email',
            '$phone',
            '$address',
            '$description',
            MD5('$password') 
         )";

        if ($conn->query($sql) === TRUE) {
            $User_registeration_info =  "Registeration successful!";
        } else {
            $User_registeration_info =  "Error in registration:  . $sql . $conn->error";
        }
    }
?>

<h3 class="big-headings">USER REGISTRATION</h3>
<h4 class="small-descriptions">Register with UHMS</h4>
<span class="small-descriptions" style="color:green;"><b><?php echo $User_registeration_info;?></b></span>
<form method="POST" action="register.php">
    <hr width="97%"/>
    <p> Fields marked with asteriks (<span  class="red-asteriks">*</span>) are required
    
    <div class="item-container">
        <label for="firstname">First Name <span  class="red-asteriks">*</span></label><br/>
        <input type="text" name="firstname" id="firstname" class="entries" placeholder="Enter your first name" required/>
    </div>
    <div class="item-container">
        <label for="lastname">Last Name <span  class="red-asteriks">*</span></label><br/>
        <input type="text" name="lastname" id="lastname" class="entries" placeholder="Enter your last name" required/>
    </div>
    <div class="item-container">
        <label for="phone">Phone Number<span  class="red-asteriks">*</span></label><br/>
        <input type="number" name="phone" id="phone" class="entries" placeholder="Enter Phone Number" required/>
    </div>
    <div class="item-container">
        <label for="email"> Email Address<span  class="red-asteriks">*</span></label><br/>
        <input type="email" name="email" id="email" class="entries" placeholder="Enter Your Email address" required/>
    </div>
    <div class="item-container">
        <label for="address">Address<span  class="red-asteriks">*</span></label><br/>
        <input type="text" name="address" id="address" class="entries" placeholder="Enter Your Address" required/>
    </div>
    <div class="item-container">              
        <label for="entity">Company or Individual<span  class="red-asteriks"></span></label><br/>
        <select name="entity" class="list" >
            <option value="">--Select--</option>
            <option value="Individual">Individual</option>
            <option value="Company">Company</option>
        </select><br/>
    </div>
    <div class="item-container event-cont">
        <label for="description">About You</label><br/>
        <textarea type="text" name="description" id="description" class="entries big" placeholder="Tell us about you"></textarea>
    </div>
    <div class="item-container">
        <label for="password">Password<span  class="red-asteriks">*</span></label><br/>
        <input type="password" name="password" id="password" class="entries" placeholder="Enter Password" required/>
    </div>
    <div class="item-container">
        <label for="repassword">Re-enter Password<span  class="red-asteriks">*</span></label><br/>
        <input type="password" name="repassword" id="repassword" class="entries" placeholder="Re-enter Password" required/>
    </div>
    <center><input type="submit" name="submit" id="submit" value="Register" class="book-hall" /></center>
</form>
</body>
</html>