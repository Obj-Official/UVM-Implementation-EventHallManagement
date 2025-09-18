<?php require __DIR__ . "/header.php"; ?>
<?php
$edit_mode = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["profile-edit-btn"]) && $_POST["profile-edit-btn"]==="Edit Details"){
        $edit_mode = true;
    }elseif(isset($_POST["submit"]) && $_POST["submit"]==="Save Changes"){
        $UID = $userID;
        $firstname = $conn->real_escape_string($_POST['firstname']);
        $lastname = $conn->real_escape_string($_POST['lastname']);
        $phone = $conn->real_escape_string($_POST['phone']);
        $email = $conn->real_escape_string($_POST['email']);
        $address = $conn->real_escape_string($_POST['address']);
        $description = $conn->real_escape_string($_POST['description']);
        
        $sql = "UPDATE  users SET first_name='$firstname', last_name='$lastname', phone_number='$phone', 
        email='$email', address='$address', about='$description' WHERE UID ='$UID'";

        if ($conn->query($sql) === TRUE) {
            $registeration_info = "Changes have been Saved!";
            header("location: /userprofile.php");

        } else {
            $registeration_info = "Error encountered in updating user Details!";
        }
    }
}
if(!$edit_mode){
    echo "<h3 class='profile-name'>".  $user_firstname . " " .$user_lastname ."</h3>";
    if ($admin_status){
        echo "<div class='profile-status-wrapper'><div class='profile-status'>Admin</div><div class='space-buff'>.</div></div>";
    }else{
        echo "<div class='profile-status-wrapper'><div class='profile-status'>User</div><div class='space-buff'>.</div></div>";
    }
    echo "<div class='profile-edit-btn-wrapper'><form method='POST' action='userprofile.php'><input type='submit' name='profile-edit-btn' class='profile-edit-btn' value='Edit Details'/></form></div>";
    echo "<h3 class='small-descriptions'><i class='fa fa-envelope aria-hidden='true'></i> ".  $user_email . " <br/><i class='fa fa-phone aria-hidden='true'></i> " .$user_phone ."</h3>";
    echo "<h3 class='small-descriptions'><i class='fa fa-map-marker aria-hidden='true'></i> ".  $user_address . " <br/> </h3> <hr/>";
    echo "<h4 class='profile-about-txt'> About  </h4>";
    echo "<p class='profile-about'>".  $user_about . " <br/> </p>";
}else{
    echo '
    <h3 class="profile-name">Edit Your Details</h3>
    <form method="POST" action="userprofile.php">
    <hr width="97%"/>
    <p> Fields marked with asteriks (<span  class="red-asteriks">*</span>) are required
    
    <div class="item-container">
        <label for="firstname">First Name <span  class="red-asteriks">*</span></label><br/>
        <input type="text" name="firstname" id="firstname" class="entries" value="'.  $user_firstname .'" placeholder="Enter your first name" required/>
    </div>
    <div class="item-container">
        <label for="lastname">Last Name <span  class="red-asteriks">*</span></label><br/>
        <input type="text" name="lastname" id="lastname" class="entries" value="'.  $user_lastname .'"  placeholder="Enter your last name" required/>
    </div>
    <div class="item-container">
        <label for="phone">Phone Number<span  class="red-asteriks">*</span></label><br/>
        <input type="number" name="phone" id="phone" class="entries" value="'.  $user_phone .'"  placeholder="Enter Phone Number" required/>
    </div>
    <div class="item-container">
        <label for="email"> Email Address<span  class="red-asteriks">*</span></label><br/>
        <input type="email" name="email" id="email" class="entries" value="'.  $user_email .'"  placeholder="Enter Your Email address" required/>
    </div>
    <div class="item-container">
        <label for="address">Address<span  class="red-asteriks">*</span></label><br/>
        <input type="text" name="address" id="address" class="entries" value="'.  $user_address .'"  placeholder="Enter Your Address" required/>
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
        <textarea type="text" name="description" id="description" class="entries big" placeholder="Tell us about you">'.  $user_about .'</textarea>
    </div>
    <center><input type="submit" name="submit" id="submit" value="Save Changes" class="book-hall" /></center>
</form>
    ';
}

?>

<div class="space-div"></div>
<?php require __DIR__ . "/footer.php"; ?>