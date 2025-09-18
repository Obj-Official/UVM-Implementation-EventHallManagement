<?php 
    require __DIR__ . "/header.php"; 
    if (isset($_SESSION['UID']) && $admin_status == true){
            echo "";
        }else{
            header("location: index.php");
        }
    $bookings = getBookings($conn);
?>

<h3 class="big-headings">MANAGE BOOKINGS</h3>
<h4 class="small-descriptions">
<?php
    if (isset($_SESSION['UID'])){
    echo $user_firstname." ".$user_lastname ; 
    }
?>
</h4>
<p class="small-descriptions">Admin</p>

<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $bookingID = $conn->real_escape_string($_POST['BookingID']);
    
        if (isset($_POST['approve'])) {
            // Approve booking: Set approval_status to true
            $query = "UPDATE bookings SET approval_status = true WHERE booking_id = '$bookingID'";
            if (mysqli_query($conn, $query)) {
                echo "<span class='small-descriptions' style='color:green;'><b>Booking approved successfully.</b></span>";
                $query2 = "SELECT bookings.*, halls.hall_name FROM bookings JOIN halls ON bookings.HID = halls.HID WHERE booking_id = '$bookingID'";
                $book_fetch = mysqli_query($conn, $query2);
                $booking_data = mysqli_fetch_assoc($book_fetch);
                // sendEmailWithAttachment($booking_data, $bookingID);
                header("location: managebookings.php");
            } else {
                echo "Error approving booking: " . mysqli_error($conn);
            }
        } elseif (isset($_POST['delete'])) {
            // Delete booking
            $query = "DELETE FROM bookings WHERE booking_id = '$bookingID'";
            if (mysqli_query($conn, $query)) {
                echo "<span class='small-descriptions' style='color:red;'><b>Booking deleted successfully.</b></span>";
                header("location: managebookings.php");
            } else {
                echo "Error deleting booking: " . mysqli_error($conn);
            }
        }
    }
?>

<div align="center" class="table-cont">
<table>
        <thead>
            <tr>
                <th>Event</th>
                <th>Hall</th>
                <th>Date</th>
                <th>Time</th>
                <th>Booking ID</th>
                <th>Approve/ Delete</th>
            </tr>
        </thead>
        <tbody>
                <?php
                     if (!empty($bookings)) {
                        foreach ($bookings as $booking) {
                            echo "<tr>";
                            echo "<td>".$booking['event_name']."</td>";
                            echo "<td>".$booking['hall_name']."</td>";
                            echo "<td>".$booking['start_date']."</td>";
                            echo "<td>".$booking['time_of_event']."</td>";
                            echo "<form method='POST' action='managebookings.php'>";
                            echo "<td><input type='hidden' name='BookingID' value='".$booking['booking_id']."'/>".$booking['booking_id']."</td>";
                            if($booking['approval_status']==false){
                            echo "<td><button type='submit' name='approve' class = 'mini-btn-green apprdel-small'>Approve</button> <button type='submit' name='delete' class = 'mini-btn-red apprdel-small'>Delete</button></td>";
                            }else {echo "<td><span class='small-descriptions' style='margin:0px;'><i>Booking has been approved</i></span></td>";}
                            echo "</form>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<option value=''>No Bookings found</option>";
                    }
                ?>
            
        </tbody>
    </table>
    </div>
    <div class="space-div"></div>
<?php require __DIR__ . "/footer.php"; ?>