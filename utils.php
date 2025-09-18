<?php 
//checking login status
function check_login_status($conn){
    if (isset($_SESSION['UID'])){
        $id = $_SESSION['UID'];
        $query = "SELECT * FROM users WHERE UID = '$id'";
        $user = mysqli_query($conn, $query);

        if ($user && mysqli_num_rows($user)>0){
            $user_data = mysqli_fetch_assoc($user);
            return $user_data;
        }
    }
}

//get halls
function gethalls($conn){
    $query = "SELECT * FROM halls";
    $halls = mysqli_query($conn, $query);

    if ($halls && mysqli_num_rows($halls)>0){
        $all_halls = [];
        while ($row = mysqli_fetch_assoc($halls)){
            $all_halls[] = $row; // Add each row to the array
        }
        return $all_halls;
    }
    return [];
}

// get bookings
function getBookings($conn){
    $query = "SELECT bookings.*, halls.hall_name FROM bookings JOIN halls ON bookings.HID = halls.HID";
    $bookings = mysqli_query($conn, $query);

    if ($bookings && mysqli_num_rows($bookings)>0){
        $all_bookings = [];
        while ($row = mysqli_fetch_assoc($bookings)){
            $all_bookings[] = $row; // Add each row to the array
        }
        return $all_bookings;
    }
    return [];
}

function getUserBookings($conn, $uid){
    $query = "SELECT bookings.*, halls.hall_name FROM bookings JOIN halls ON bookings.HID = halls.HID where UID = '$uid'";
    $bookings = mysqli_query($conn, $query);

    if ($bookings && mysqli_num_rows($bookings)>0){
        $all_bookings = [];
        while ($row = mysqli_fetch_assoc($bookings)){
            $all_bookings[] = $row; // Add each row to the array
        }
        return $all_bookings;
    }
    return [];
}

function getSpecificBooking($conn, $booking_id){
    $query = "SELECT bookings.*, halls.hall_name FROM bookings JOIN halls ON bookings.HID = halls.HID where bookings.booking_id = '$booking_id'";
    $booking = mysqli_query($conn, $query);
    if ($booking && mysqli_num_rows($booking)>0){
        $booking = $booking->fetch_assoc();
        return $booking;
    }
    return [];
}

function getHallDetails($conn, $HID){
    $query = "SELECT * from halls where HID = '$HID'";
    $hall_details = mysqli_query($conn, $query);
    if ($hall_details && mysqli_num_rows($hall_details)>0){
        $hall_details = $hall_details->fetch_assoc();
        return $hall_details;
    }
}

//send email
function sendEmailWithAttachment($booking_data, $bookingID) {
    // Brevo API URL
    $url = "https://api.brevo.com/v3/smtp/email";

    // Payload
    $data = [
        "sender" => [
            "name" => "Unilag Halls Management System - UHMS",
            "email" => "info@uhms.com"
        ],
        "to" => [
            [
                "email" => $booking_data['email'],
                "name" => $booking_data['booker_name']
            ]
        ],
        "subject" => "Booked Hall Approved",
        "htmlContent" => 'Your booking <i>(Booking ID: '
        . $bookingID . ')</i> of <b>'. $booking_data['hall_name'].' hall</b> for <b>'
        . $booking_data['event_name'].'</b> scheduled for <i>'. $booking_data['start_date']. 
        '</i> has been approved. You may proceed to payment. Thank You.<br/> The Management,<br/> <b>UMHS</b>',
    ];

    // cURL setup
    $ch = curl_init($url);

    // API Key (replace with your actual API key)
    $apiKey = "API-Keys-go-here";

    // cURL options
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Accept: application/json",
        "api-key: $apiKey",
        "Content-Type: application/json"
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

    // Execute the request
    $response = curl_exec($ch);

    // Check for errors
    if (curl_errno($ch)) {
        echo "cURL Error: " . curl_error($ch);
    } else {
        // Decode response
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        if ($httpCode == 201) {
            echo "Email sent successfully!";
        } else {
            echo "Error sending email. Response: " . $response;
        }
    }

    // Close cURL session
    curl_close($ch);
}


?>
