<?php
// Get hotel data from URL
$name = $_GET['name'] ?? 'Unnamed Hotel';
$address = $_GET['address'] ?? 'Not Available';
$lat = $_GET['lat'] ?? '';
$lon = $_GET['lon'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Book Hotel - FlexiStay</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6 font-sans">

  <div class="max-w-xl mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-4 text-blue-700">Book: <?php echo htmlspecialchars($name); ?></h2>

    <p class="text-gray-600 mb-2"><strong>Address:</strong> <?php echo htmlspecialchars($address); ?></p>

    <form action="payment.php" method="POST" class="space-y-4">
      <!-- Hidden hotel data -->
      <input type="hidden" name="hotel_name" value="<?php echo htmlspecialchars($name); ?>">
      <input type="hidden" name="hotel_address" value="<?php echo htmlspecialchars($address); ?>">
      <input type="hidden" name="lat" value="<?php echo htmlspecialchars($lat); ?>">
      <input type="hidden" name="lon" value="<?php echo htmlspecialchars($lon); ?>">

      <div>
        <label class="block text-sm font-medium text-gray-700">Your Full Name</label>
        <input type="text" name="customer_name" required class="w-full p-2 border rounded">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Email</label>
        <input type="email" name="email" required class="w-full p-2 border rounded">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Phone</label>
        <input type="tel" name="phone" required class="w-full p-2 border rounded">
      </div>
      <!-- Room Type -->
<label class="block text-sm font-medium text-gray-700 mt-4">Room Type</label>
<select name="room_type" required class="w-full mt-1 p-2 border rounded">
  <option value="single">Single Room - ₹1000</option>
  <option value="double">Double Room - ₹1800</option>
  <option value="ac">AC Room - ₹2500</option>
  <option value="deluxe">Deluxe Room - ₹3500</option>
</select>

<!-- Extras -->
<label class="block text-sm font-medium text-gray-700 mt-4">Extra Features</label>
<div class="mt-2 space-y-1">
  <label><input type="checkbox" name="extras[]" value="wifi"> Wi-Fi (₹100)</label><br>
  <label><input type="checkbox" name="extras[]" value="breakfast"> Breakfast (₹200)</label><br>
  <label><input type="checkbox" name="extras[]" value="parking"> Parking (₹150)</label>
</div>


      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700">Check-In</label>
          <input type="date" name="checkin" required class="w-full p-2 border rounded">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Check-Out</label>
          <input type="date" name="checkout" required class="w-full p-2 border rounded">
        </div>
      </div>

      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700">Guests</label>
          <input type="number" name="guests" min="1" value="1" required class="w-full p-2 border rounded">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Rooms</label>
          <input type="number" name="rooms" min="1" value="1" required class="w-full p-2 border rounded">
        </div>
      </div>

      <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded text-lg">
        Confirm Booking
      </button>
    </form>
  </div>

</body>
</html>
