<?php
session_start();                                // (optional) keep data across pages
include 'config.php';

if (!isset($_POST['flightData'])) {
  die('No flight data received.');
}

// decode the offer for display / later use
$flight = json_decode(base64_decode($_POST['flightData']), true);
$_SESSION['selectedFlight'] = $flight;          // store for payment step

$price = $flight['price']['total'];
$currency = $flight['price']['currency'];
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Passenger Details</title>
  <script src="https://cdn.tailwindcss.com"></script>
  
</head>
<body class="bg-gray-100 p-8" class="font-sans text-black bg-cover bg-center bg-no-repeat min-h-screen" style="background-image: url('img/back2.jpg');">
>
  <div class="max-w-3xl mx-auto bg-white p-8 rounded-2xl shadow">
    <h2 class="text-2xl font-bold mb-6">Passenger Information</h2>

    <!-- flight summary -->
    <div class="bg-blue-50 p-4 rounded mb-6">
      <p class="font-semibold">Total Price: ₹<?= $price ?> <?= $currency ?></p>
      <p>Seats / cabin baggage will be allocated at airline discretion in sandbox.</p>
    </div>

    <!-- passenger form -->
    <form action="pay.php" method="POST" class="space-y-4">
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block mb-1">First Name</label>
          <input type="text" name="firstName" required class="w-full border p-2 rounded">
        </div>
        <div>
          <label class="block mb-1">Last Name</label>
          <input type="text" name="lastName" required class="w-full border p-2 rounded">
        </div>
        <div>
          <label class="block mb-1">Email</label>
          <input type="email" name="email" required class="w-full border p-2 rounded">
        </div>
        <div>
          <label class="block mb-1">Phone</label>
          <input type="tel" name="phone" required class="w-full border p-2 rounded">
        </div>
        <div>
          <label class="block mb-1">Gender</label>
          <select name="gender" class="w-full border p-2 rounded">
            <option value="MALE">Male</option>
            <option value="FEMALE">Female</option>
          </select>
        </div>
        <div>
          <label class="block mb-1">Date of Birth</label>
          <input type="date" name="dob" required class="w-full border p-2 rounded">
        </div>
      </div>

      <button
        type="submit"
        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg">
        Continue to Payment
      </button>
    </form>
  </div>
</body>
</html>
