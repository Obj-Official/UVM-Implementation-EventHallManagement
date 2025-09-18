<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $data = array(
        'event_type' => $_POST['event_type'],
        'guest_count' => (int)$_POST['guest_count'],
        'cost_of_hall' => (int)$_POST['cost_of_hall'],
        'rating' => (int)$_POST['rating'],
        'amenities' => isset($_POST['facilities']) ? implode(",", $_POST['facilities']) : ""
    );

    $options = array(
        'http' => array(
            'method'  => 'POST',
            'header'  => "Content-Type: application/json",
            'content' => json_encode($data)
        )
    );

    $context  = stream_context_create($options);
    $result = file_get_contents('http://localhost:5000/predict', false, $context);
    $response = json_decode($result, true);

    echo 
    '<div id="recommendation-modal" style="display: block">
    <div id="recommendation-modal-inner" style="height: 45%">
    <div className="modal-top" class="close">
        <span onclick="closeRecommendationModal(); history.back();" id="close-recommend" >&times;</span>
    </div> 
    <h3 class="rec-hall-t">Recommended Hall: </h3> 
    <div class="rec-hall">' . $response['recommended_hall']. 
    '</div>
    <center><a href="bookhalls.php"><button class="book-hall-modal">Book Hall Now</button></a></center>
    </div>
    </div>';
}
?>
<head>
<link rel="stylesheet" href="assets/index.css">
</head>

<img src="hall_recommend.png" id="recommendation-btn" onclick="openRecommendationModal()"/>


<div id="recommendation-modal">
<div id="recommendation-modal-inner">
    <form method="POST" action="hallrecommendation.php">
    <div className="modal-top" class="close">
        <span onclick="closeRecommendationModal()" id="close-recommend" >&times;</span>
    </div>
    <h2 class="small-descriptions">Get a hall Recommendation</h2>
    <div class="modal-item-container"> 
        <label for="event_type">Event type<span  class="red-asteriks">*</span></label><br/>
        <select name="event_type" class="modal-list" required>
            <option value="">--Select type of event--</option>
            <option value="Seminar">Seminar</option>
            <option value="Workshop">Workshop</option>
            <option value="Concert">Concert</option>
            <option value="Religious Event">Religious Event</option>
            <option value="Stage Play">Stage Play</option>
            <option value="Tech Talk">Tech Talk</option>
            <option value="Conference">Conference</option>
            <option value="Birthday">Birthday</option>
        </select>
    </div>
       
    <div class="modal-item-container"> 
        <label for="rating">Rating<span  class="red-asteriks">*</span></label><br/>
        <select name="rating" class="modal-list" required>
            <option value="">--Select rating--</option>
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="5">5</option>
        </select>
    </div>
        
    <div class="modal-item-container"> 
        <label for="guest_count">Expected number of guests<span class="red-asteriks">*</span></label><br/>
        <input type="number" name="guest_count" class="modal-entries" min="100" max="3000" placeholder="Enter Guest Count" required/>
    </div>
        
    <div class="modal-item-container"> 
        <label for="cost_of_hall">Hall Budget<span  class="red-asteriks">*</span></label><br/>
        <input type="number" name="cost_of_hall" class="modal-entries" min="90000" max="220000" placeholder="90,000 to 220,000" required/>
    </div>
        
        <section>
            <h2 class="small-descriptions">Facility Required</h2>
            <input type="checkbox" name="facilities[]" value="Generator"></input><label>Generator</label>
            <input type="checkbox" name="facilities[]" value=" AC"></input><label>AC</label>
            <input type="checkbox" name="facilities[]" value=" WiFi"></input><label>Internet</label>
            <input type="checkbox" name="facilities[]" value="Lighting"></input><label>Lighting</label>
            <input type="checkbox" name="facilities[]" value=" Projector"></input><label>Projector</label>
            <input type="checkbox" name="facilities[]" value=" Sound System"></input><label>Sound System</label>
            <input type="checkbox" name="facilities[]" value=" Parking"></input><label>Parking</label>
            <input type="checkbox" name="facilities[]" value=" Stage"></input><label>Stage</label>
        </section>
        <center><input type="submit" name="submit" id="submit" value="View Recommended Hall" class="book-hall" /></center>
        
    </form>
</div>
</div>
<script src="assets/index.js"></script>