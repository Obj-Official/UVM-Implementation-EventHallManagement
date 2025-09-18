<?php 
    require __DIR__ . "/header.php"; 
    // Check if the form was submitted
        $halls = gethalls($conn);
        $book_status = "";
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Retrieve and sanitize form data
        $name = $conn->real_escape_string($_POST['name']);
        $phone = $conn->real_escape_string($_POST['phone']);
        $email = $conn->real_escape_string($_POST['email']);
        $address = $conn->real_escape_string($_POST['address']);
        $theme = $conn->real_escape_string($_POST['theme']);
        $description = $conn->real_escape_string($_POST['description']);
        $hall = $conn->real_escape_string($_POST['hall']);
        $date = $conn->real_escape_string($_POST['date']);
        $time = $conn->real_escape_string($_POST['time']);
        $facilities = isset($_POST['facilities']) ? implode(",", $_POST['facilities']) : ""; // Facilities as comma-separated values
    
        // Generate a unique booking ID (8 characters long, alphanumeric)
        $bookingID = substr(str_shuffle("ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789"), 0, 8);
    
        // Insert the data into the booking table
        $sql = "INSERT INTO bookings (booking_id, UID, HID, booker_name, phone, email, address, event_name, event_description, start_date, time_of_event, facilities_required, approval_status, payment_status) 
                VALUES ('$bookingID', $userID, $hall,'$name', '$phone', '$email', '$address', '$theme', '$description', '$date', '$time', '$facilities', 0, 0)";
    
        if ($conn->query($sql) === TRUE) {
            $book_status = "Booking successful! Your booking ID is: ". $bookingID;
        } else {
            echo "alert(Error:  . $sql . $conn->error)";
        }
    }   
    // Close connection
    $conn->close();
?>

<?php require __DIR__ . "/hallrecommendation.php"; ?>
<h3 class="big-headings">BOOK HALL</h3>
<h4 class="small-descriptions">Make a New Reservation</h4>

<form method="POST" action="bookhalls.php">
    <hr width="97%"/>
    <span class="small-descriptions" style="color:green;"><b><?php echo $book_status;?></b></span>
    <p> Fields marked with asteriks (<span  class="red-asteriks">*</span>) are required
    <div class="item-container">
        <label for="name">Name of Event Planner<span  class="red-asteriks">*</span></label><br/>
        <input type="text" name="name" id="name" class="entries" placeholder="Enter your name" 
        <?php
        if(isset($_SESSION['UID'])){
            echo "value='".  $user_firstname . " " .$user_lastname."' readonly";
        }
        ?>
        required/>
    </div>
    <div class="item-container">
        <label for="phone">Phone Number<span  class="red-asteriks">*</span></label><br/>
        <input type="number" name="phone" id="phone" class="entries" placeholder="Enter Phone Number" 
        <?php
        if(isset($_SESSION['UID'])){
            echo "value='".  $user_phone . "' readonly";
        }
        ?>
        required/>
    </div>
    <div class="item-container">
        <label for="email"> Email Address<span  class="red-asteriks">*</span></label><br/>
        <input type="email" name="email" id="email" class="entries" placeholder="Enter Your Email address" 
        <?php
        if(isset($_SESSION['UID'])){
            echo "value='".  $user_email . "' readonly";
        }
        ?>
        required/>
    </div>
    <div class="item-container">
        <label for="address">Address<span  class="red-asteriks">*</span></label><br/>
        <input type="text" name="address" id="address" class="entries long" placeholder="Enter Your Address" 
        <?php
        if(isset($_SESSION['UID'])){
            echo "value='".  $user_address . "' readonly";
        }
        ?>
        required/>
    </div>
    <div class="item-container ">
        <div>
        <label for="theme">Event Theme<span  class="red-asteriks">*</span></label><br/>
        <input type="text" name="theme" id="theme" class="entries long" placeholder="Enter event Theme" required/>
        </div>
        <div class="event-cont">
        <label for="description">Event Descripton<span  class="red-asteriks">*</span></label><br/>
        <textarea type="text" name="description" id="description" class="entries big" placeholder="Describe your event" required></textarea>
        </div>
    </div>
    <br/><hr width="97%"/>
    <div class="item-container">              
        <label for="hall">Select Hall<span  class="red-asteriks">*</span></label><br/>
        <select name="hall" class="list" required>
            <option value=''>--Select hall--</option>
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
    <div class="item-container">
        <label for="date">Event Date<span  class="red-asteriks">*</span></label><br/>
        <input type="date" name="date" id="date" class="entries"  required></input>
    </div>
    
    <div class="item-container">
        <label for="time">Event Time<span  class="red-asteriks">*</span></label><br/>
        <input type="time" name="time" id="time" class="entries"  required></input>
    </div>
    <section>
        <h3>Facility Required</h3>
        <input type="checkbox" name="facilities[]" value="Generator"></input><label>Generator</label><br/>
        <input type="checkbox" name="facilities[]" value="AC"></input><label>AC</label><br/>
        <input type="checkbox" name="facilities[]" value="Internet"></input><label>Internet</label><br/>
        <input type="checkbox" name="facilities[]" value="Lighting"></input><label>Lighting</label><br/>
        <input type="checkbox" name="facilities[]" value="Projector"></input><label>Projector</label><br/>
        <input type="checkbox" name="facilities[]" value="Sound System"></input><label>Sound System</label><br/>
        <input type="checkbox" name="facilities[]" value="Stage"></input><label>Stage</label><br/>
        <input type="checkbox" name="facilities[]" value="Parking"></input><label>Parking</label>
    </section>
    <center><input type="submit" name="submit" id="submit" value="Book Hall" class="book-hall" /></center>
</form>

<?php require __DIR__ . "/footer.php"; ?>