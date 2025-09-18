<?php 
    require __DIR__ . "/header.php"; 
    $user_bookings = getUserBookings($conn, $userID);
    $specific_booking = null;
    $bookingCount = 0;
    $search_active = 0;

    
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $specific_booking_id = $conn->real_escape_string($_POST['booking_id']);
        $search_active = 1;
        if (isset($_POST['check'])) {
            $specific_booking = getSpecificBooking($conn, $specific_booking_id);
        }
    }
?>
<div class="view-booking-head">
    <div>
        <h3 class="big-headings">VIEW BOOKINGS</h3>
        <h4 class="small-descriptions">Your Bookings</h4>
    </div>
    <div>
        <p class="check-booking">Check booking with ID</p>
        <form method='POST' action='viewbookings.php'>
            <input type="text" name="booking_id" class="check-booking-txt" placeholder="Enter Booking ID"/>
            <input type="submit" name="check" class="check-booking-btn" value="Check"/>
        </form>
    </div>
</div>
<div align="center" class="table-cont">
    <div>
<table>
        <thead>
            <tr>
                <th>Event</th>
                <th>Hall</th>
                <th>Date</th>
                <th>Time</th>
                <th>Booking ID</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (isset($_SESSION['UID']) && $search_active == 0){
                if (!empty($user_bookings)) {
                foreach ($user_bookings as $booking) {
                        echo "<tr>";
                        echo "<td>".$booking['event_name']."</td>";
                        echo "<td>".$booking['hall_name']."</td>";
                        echo "<td>".$booking['start_date']."</td>";
                        echo "<td>".$booking['time_of_event']."</td>";
                        echo "<td>".$booking['booking_id']."</td>";
                        echo "<td>"; 
                        if($booking['approval_status']==false){
                            echo "<span><i>Not Approved </i> </span>";
                            echo "<button class='msg-admin vbook'>Message Admin</button>";
                        }else{echo "<span><i> Approved  </i></span><br/>";
                            echo "<a href='payments.php?hid=".$booking['HID']."'> <button class='mini-btn-green vbook'>Make Payment</button></a>"
                        ;};
                        echo"</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<p class='small-descriptions'>No Bookings found for this user</p>";
                }
            }else if($search_active == 1){
                if (empty($specific_booking)) {
                    echo "<p class='small-descriptions'>No Booking found for this ID</p>";
                }else{
                    echo "<tr>";
                    echo "<td>".$specific_booking['event_name']."</td>";
                    echo "<td>".$specific_booking['hall_name']."</td>";
                    echo "<td>".$specific_booking['start_date']."</td>";
                    echo "<td>".$specific_booking['time_of_event']."</td>";
                    echo "<td>".$specific_booking['booking_id']."</td>";
                    echo "<td>"; 
                    if($specific_booking['approval_status']==false){
                        echo "<span><i>Not Approved </i> </span>";
                        echo "<button class='msg-admin vbook'>Message Admin</button>";
                    }else{echo "<span><i> Approved  </i></span><br/>";
                        echo "<a href='payments.php?hid=".$specific_booking['HID']."'> <button class='mini-btn-green vbook'>Make Payment</button></a>"
                    ;};
                    echo"</td>";
                    echo "</tr>";}
            }else{
                echo "<p class='small-descriptions'>You are not logged in</p>";
            }
            ?>
            
        </tbody>
    </table>
    </div>
    </div>
    <div class="space-div"></div>
<?php require __DIR__ . "/footer.php"; ?>