<?php 
    session_start();
    require __DIR__ . "/utils.php";
    require __DIR__ . "/database.php";
    //check if any user is logged in, if true, then go to homepage
    $session_user_data = check_login_status($conn);
    $userID = 0;
    $hall_name = "";
    if (isset($_SESSION['UID'])){
        $userID = $session_user_data['UID'];
        $user_firstname = $session_user_data['first_name'];
        $user_lastname = $session_user_data['last_name'];
        $user_phone = $session_user_data['phone_number'];
        $user_email = $session_user_data['email'];
        $user_address = $session_user_data['address'];
        $user_about = $session_user_data['about'];
        $admin_status = $session_user_data['isAdmin'];
    }
?>

<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="author" content="David O. Ezeani, Lola Memunat">
    <meta name="description" content="An online management and booking platform for the event/lecture halls in the University of Lagos. For Booking and advert placement contact us today">
    <meta name="keywords" content="Main Auditorium, University of Lagos, event, lecture theatre, Event planning, Booking, Unilag, Unilag Halls Management System, UHMS, J. F. Ade Ajayi, Tayo Aderinokun, Afe Babalola, venue manager">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="icon" href="UVM_ICON.png"/>
    <link rel="stylesheet" href="assets/index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <title>UVM - Unilag Venue Manager </title>
</head>
<body id="applications-body">
    <nav>
        <div class="side-panel-base" id="side-panel">
            <div class="side-panel">   
            <div>
                    <div class="side-panel-top"><img src="UVM_LOGO.png" class="logo"/><div className="close" id="cancel">&times;</div></div>
                    <div class="opt-segment">User<div class="hr-cont"><hr/></div></div>
                     <a href="bookhalls.php"><p class="side-panel-option">Book Hall</p></a>
                     <a href="viewbookings.php"><p class="side-panel-option">View bookings</p></a>
                     <!-- <p class="side-panel-option" onclick="openRecommendationModal()">Get Hall Recommendation </p> -->
                     <?php
                    if (isset($_SESSION['UID']) && $admin_status == true){
                    echo "
                    <div class='opt-segment'>Admin<div class='hr-cont'><hr/></div></div>
                     <a href='managebookings.php'><p class='side-panel-option'>Manage bookings</p></a>
                     <a href='managehalls.php'><p class='side-panel-option'>Manage Halls</p></a>
                    "; 
                    }
                    ?>
                </div>
            </div>
        </div>
        <div class="nav-section op1" ><div id="side-panel-bars"><i class="fa fa-bars" aria-hidden="true"></i></div></div> 
        <div class="nav-section op2"><a href="./"><img src="UVM_LOGO.png" class="logo"/></a></div>
        <div class="options nav-section">
            <div class="nav-options op"><a href="events.php">Events</a></div>
            <div class="nav-options op"><a href="halls.php"> Halls</a></div>
            <div class="nav-options profile-option"><i class="fa fa-user-circle-o" aria-hidden="true"></i>
                <div class="profile-dropdown" align="center">
                    <span><i class="fa fa-user-circle-o" aria-hidden="true"></i></span><br/><br/>
                    <?php
                    if (isset($_SESSION['UID'])){
                    echo "<a href='userprofile.php'>".$user_firstname." ".$user_lastname ."</a>". "<br/><br/><hr/>"; 
                    echo "<a href='functions/logout.php'><span>Logout</span></a>";
                    }else{
                    echo "<a href='login.php'><span>Login</span></a><br/><br/><hr/>";
                    }
                    ?>
                </div>
            </div>
        </div>
    </nav>