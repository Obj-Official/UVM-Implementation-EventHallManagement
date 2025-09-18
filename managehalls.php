<?php 
    require __DIR__ . "/header.php";
    $halls = gethalls($conn);
    if (isset($_SESSION['UID']) && $admin_status == true){
        echo "";
    }else{
        header("location: index.php");
    } 
    $registeration_info = "";
    // Check if the form was submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (isset($_POST["submit"]) && $_POST["submit"]==="Register Hall"){
        // Retrieve and sanitize form data
            $name = $conn->real_escape_string($_POST['name']);
            $description = $conn->real_escape_string($_POST['description']);
            $capacity = $conn->real_escape_string($_POST['capacity']);
            $cost = $conn->real_escape_string($_POST['cost']);
            $obligatory = $conn->real_escape_string($_POST['obligatory']);
            $caution = $conn->real_escape_string($_POST['caution']);

            // Insert the data into the hall table
            $sql = "INSERT INTO halls (hall_name, about_hall, seat_capacity, cost_of_hall, obligatory_fee, caution_fee)
                    VALUES ('$name', '$description', '$capacity', '$cost', '$obligatory', '$caution')";

            if ($conn->query($sql) === TRUE) {
                $registeration_info = "Hall succesfully registered!";
            } else {
                $registeration_info = "Error encountered in registering hall!";
            }
        }elseif(isset($_POST["edit-submit"]) && $_POST["edit-submit"]==="Save Changes"){
            $HID = $conn->real_escape_string($_POST['edit-HID']);
            $name = $conn->real_escape_string($_POST['edit-name']);
            $description = $conn->real_escape_string($_POST['edit-description']);
            $capacity = $conn->real_escape_string($_POST['edit-capacity']);
            $cost = $conn->real_escape_string($_POST['edit-cost']);
            $obligatory = $conn->real_escape_string($_POST['edit-obligatory']);
            $caution = $conn->real_escape_string($_POST['edit-caution']);
            
            $sql = "UPDATE  halls SET hall_name='$name', about_hall='$description', seat_capacity='$capacity', 
            cost_of_hall='$cost', obligatory_fee='$obligatory', caution_fee='$caution' WHERE HID ='$HID'";

            if ($conn->query($sql) === TRUE) {
                $registeration_info = "Hall Details succesfully Updated!";
            } else {
                $registeration_info = "Error encountered in updating hall Details!";
            }
        }
    }
    
    // Close connection
    $conn->close();
?>

<h3 class="big-headings">MANAGE HALLS</h3>
<h4 class="small-descriptions">
<?php
    if (isset($_SESSION['UID'])){
    echo $user_firstname." ".$user_lastname ; 
    }
?>
</h4>
<p class="small-descriptions">Admin</p>
<hr width="97%"/>
<span class="small-descriptions" style="color:green;"><b><?php echo $registeration_info;?></b></span>
<div class="body-cont" align="center">
<div class="manage-bg" align="left">
    <h4 class="small-descriptions" id="register-hall">Register New Hall <i class="fa fa-chevron-circle-down" aria-hidden="true"></i>
    </h4>
    <div id="register-hall-cont">
        <form method="POST" action="managehalls.php">
            <div class="item-container">
                <label for="name">Name of Hall<span  class="red-asteriks">*</span></label><br/>
                <input type="text" name="name" id="name" class="entries long" placeholder="Enter hall name" required/>
            </div>
            <div class=" item-container">
                <label for="description">About Hall<span  class="red-asteriks">*</span></label><br/>
                <textarea type="text" name="description" id="description" class="entries big" placeholder="What is notable about the hall?" required></textarea>
            </div>
            <div class="item-container">
                <label for="capacity">Seater Capacity<span  class="red-asteriks">*</span></label><br/>
                <input type="number" name="capacity" id="capacity" class="entries long" placeholder="Enter hall capacity" required/>
            </div>
            <p class="small-descriptions">Hall Price</p>
            <div class="item-container">
                <label for="cost">Cost of Hall<span  class="red-asteriks">*</span></label><br/>
                <input type="number" name="cost" id="cost" class="entries" placeholder="Enter hall cost" required/>
            </div>
            <div class="item-container">
                <label for="obligatory">Obligatory fees<span  class="red-asteriks">*</span></label><br/>
                <input type="number" name="obligatory" id="obligatory" class="entries" placeholder="Enter obligatory fee" required/>
            </div>
            <div class="item-container">
                <label for="caution">Caution fee<span  class="red-asteriks">*</span></label><br/>
                <input type="number" name="caution" id="caution" class="entries" placeholder="Enter caution fee" required/>
            </div>
            <center><input type="submit" name="submit" id="submit" value="Register Hall" class="book-hall manage-book-hall" /></center>
        </form>
    </div>
</div>
<hr width="97%"/>
<div class="manage-bg" align="left">
    <h4 class="small-descriptions" id="edit-hall">Edit Hall Details <i class="fa fa-chevron-circle-down" aria-hidden="true"></i>
    </h4>
    <div id="edit-hall-cont">
        <form method="POST" action="managehalls.php">
            <div class="item-container">
                <label for="name">Select a Hall<span  class="red-asteriks">*</span></label><br/>
                <select name="hall" class="list long" id="hall-edit" onchange="fillDetails()" required>
                    <option value="">--Select hall to edit--</option>
                    <?php
                        if (!empty($halls)) {
                            foreach ($halls as $hall) {
                                echo "<option value='".$hall['HID']."' " 
                                ."data-HID='".$hall["HID"]."' "
                                ."data-hall-name='".$hall["hall_name"]."' "
                                ."data-about-hall='".$hall["about_hall"]."' "
                                ."data-seat-capacity='".$hall["seat_capacity"]."' "
                                ."data-cost-of-hall='".$hall["cost_of_hall"]."' "
                                ."data-obligatory-fee='".$hall["obligatory_fee"]."' "
                                ."data-caution-fee='".$hall["caution_fee"]."'>"
                                .$hall['hall_name'] ."</option>";
                            }
                        } else {
                            echo "<option value=''>No halls found</option>";
                        }
                    ?>
                </select>
            </div>
            <input type="number" name="edit-HID" id="HID-edit" style="display:none;" required/>
            
            <div class="item-container">
                <label for="edit-anme">Hall Name<span  class="red-asteriks">*</span></label><br/>
                <input type="text" name="edit-name" id="name-edit" class="entries long" placeholder="Enter hall name" required/>
            </div>
            <div class=" item-container">
                <label for="edit-description">About Hall<span  class="red-asteriks">*</span></label><br/>
                <textarea type="text" name="edit-description" id="description-edit" class="entries big" placeholder="What is notable about the hall?" required></textarea>
            </div>
            <div class="item-container">
                <label for="edit-capacity">Seater Capacity<span  class="red-asteriks">*</span></label><br/>
                <input type="number" name="edit-capacity" id="capacity-edit" class="entries long" placeholder="Enter hall capacity" required/>
            </div>
            <p class="small-descriptions">Hall Price</p>
            <div class="item-container">
                <label for="edit-cost">Cost of Hall<span  class="red-asteriks">*</span></label><br/>
                <input type="number" name="edit-cost" id="cost-edit" class="entries" placeholder="Enter hall cost" required/>
            </div>
            <div class="item-container">
                <label for="edit-obligatory">Obligatory fees<span  class="red-asteriks">*</span></label><br/>
                <input type="number" name="edit-obligatory" id="obligatory-edit" class="entries" placeholder="Enter obligatory fee" required/>
            </div>
            <div class="item-container">
                <label for="edit-caution">Caution fee<span  class="red-asteriks">*</span></label><br/>
                <input type="number" name="edit-caution" id="caution-edit" class="entries" placeholder="Enter caution fee" required/>
            </div>
            <center><input type="submit" name="edit-submit" id="edit-submit" value="Save Changes" class="book-hall manage-book-hall" /></center>
        </form>
    </div>
</div>
<hr width="97%"/>
<div class="manage-bg" align="left">
    <h4 class="small-descriptions"  id="delete-hall">Delete Hall <i class="fa fa-chevron-circle-down" aria-hidden="true"></i>
    </h4>
    <form  id="delete-hall-cont">
    <div class="item-container">              
        <label for="hall">Select Hall<span  class="red-asteriks">*</span></label><br/>
        <select name="hall" class="list long" required>
            <option value="">--Select hall to delete--</option>
            <?php
                if (!empty($halls)) {
                    foreach ($halls as $hall) {
                        echo "<option value='".$hall['HID'] ."'>".$hall['hall_name'] ."</option>";
                    }
                } else {
                    echo "<option value=''>No halls found</option>";
                }
            ?>
        </select><br/>
    </div>
    <center><input type="submit" name="submit" id="submit" value="Delete Hall" class="book-hall manage-book-hall" /></center>
    </form>
</div>
</div>
<?php require __DIR__ . "/footer.php"; ?>