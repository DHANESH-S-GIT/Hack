<?php
// Retrieve POST data
$hotelName = $_POST['hotel_name'] ?? 'Unknown Hotel';
$hotelAddress = $_POST['hotel_address'] ?? 'No address';
$lat = $_POST['lat'] ?? '';
$lon = $_POST['lon'] ?? '';

$customerName = $_POST['customer_name'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';

$checkin = $_POST['checkin'] ?? '';
$checkout = $_POST['checkout'] ?? '';
$guests = $_POST['guests'] ?? '';
$rooms = $_POST['rooms'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Booking Confirmation | FlexiStay</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans p-6">

  <div class="max-w-2xl mx-auto bg-white rounded shadow p-6">
    <h1 class="text-2xl font-bold text-green-600 mb-4">Booking Confirmed!</h1>

    <p class="mb-2"><strong>Hotel:</strong> <?php echo htmlspecialchars($hotelName); ?></p>
    <p class="mb-2"><strong>Address:</strong> <?php echo htmlspecialchars($hotelAddress); ?></p>

    <hr class="my-4">

    <h2 class="text-lg font-semibold text-gray-700 mb-2">Guest Details</h2>
    <p><strong>Name:</strong> <?php echo htmlspecialchars($customerName); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
    <p><strong>Phone:</strong> <?php echo htmlspecialchars($phone); ?></p>

    <hr class="my-4">

    <h2 class="text-lg font-semibold text-gray-700 mb-2">Stay Info</h2>
    <p><strong>Check-in:</strong> <?php echo htmlspecialchars($checkin); ?></p>
    <p><strong>Check-out:</strong> <?php echo htmlspecialchars($checkout); ?></p>
    <p><strong>Guests:</strong> <?php echo htmlspecialchars($guests); ?></p>
    <p><strong>Rooms:</strong> <?php echo htmlspecialchars($rooms); ?></p>
    <p><strong>Total Amount Paid:</strong> ₹<?= $_POST['total_amount'] ?? '0' ?></p>


    <div class="mt-6 text-center">
      <a href="travel.php" class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Back to Home</a>
    </div>
  </div>

</body>
</html>
