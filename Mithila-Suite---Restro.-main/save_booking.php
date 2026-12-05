<?php
$host = "localhost";
$user = "root";   
$pass = "";
$dbname = "hotel_db";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("X Connection failed: " . $conn->connect_error);
}

$fullname    = $conn->real_escape_string($_POST['fullname']);
$contact     = $conn->real_escape_string($_POST['contact']);
$citizenship = $conn->real_escape_string($_POST['citizenship']);
$address     = $conn->real_escape_string($_POST['address']);
$message     = $conn->real_escape_string($_POST['message']);

$sql = "INSERT INTO bookings (fullname, contact, citizenship, address, message) 
        VALUES ('$fullname', '$contact', '$citizenship', '$address', '$message')";

if ($conn->query($sql) === TRUE) {
    $booking_id = $conn->insert_id;

    // --- ROOMS DETAILS --- //
    foreach($_POST['room_type'] as $i => $roomType){
        $adults    = intval($_POST['adults'][$i]);
        $children  = intval($_POST['children'][$i]);

        // Dates in B.S.
        $checkin_bs  = $conn->real_escape_string($_POST['checkin_bs'][$i]);
        $checkout_bs = $conn->real_escape_string($_POST['checkout_bs'][$i]);

        // Converted A.D. dates
        $checkin_ad  = $conn->real_escape_string($_POST['checkin_ad'][$i]);
        $checkout_ad = $conn->real_escape_string($_POST['checkout_ad'][$i]);

        $sqlRoom = "INSERT INTO booking_rooms 
            (booking_id, room_type, adults, children, checkin_bs, checkout_bs, checkin_ad, checkout_ad)
            VALUES ('$booking_id','$roomType','$adults','$children',
                    '$checkin_bs','$checkout_bs','$checkin_ad','$checkout_ad')";
        $conn->query($sqlRoom);
    }

    echo "<h2 style='color:green;text-align:center'> Booking Successful!</h2>";
    echo "<p style='text-align:center'><a href='index.php'>Back to Home</a></p>";

} else {
    echo "X Error: " . $conn->error;
}

$conn->close();
?>
