<?php
session_start();
include 'config.php';

// Check if previous data exists
if (!isset($_SESSION['selectedFlight']) || !isset($_POST['firstName'])) {
  die("Missing flight or passenger data.");
}

// Save passenger info in session
$_SESSION['passenger'] = [
  'firstName' => $_POST['firstName'],
  'lastName'  => $_POST['lastName'],
  'email'     => $_POST['email'],
  'phone'     => $_POST['phone'],
  'gender'    => $_POST['gender'],
  'dob'       => $_POST['dob']
];

// Load flight and passenger from session
$flight = $_SESSION['selectedFlight'];
$passenger = $_SESSION['passenger'];

$price = $flight['price']['total'];
$currency = $flight['price']['currency'];
$segments = $flight['itineraries'][0]['segments'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Payment | FlexiWings</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
  body {
    font-family: sans-serif;
  }
</style>

</head>
<body 
  class="bg-cover bg-center bg-no-repeat min-h-screen font-sans text-black flex items-center justify-center" 
  style="background-image: url('img/back1.jpg">
  <!-- Replace 'images/your-payment-bg.jpg' with your image path -->

  <div class="bg-white/90 backdrop-blur-xl p-10 rounded-3xl shadow-2xl w-full max-w-2xl">
    <div class="text-center mb-8">
      <h1 class="text-3xl font-bold text-blue-800 mb-2">💳 Secure Payment</h1>
      <p class="text-gray-700">Confirm your booking and fly with confidence</p>
    </div>

    <!-- Flight Summary -->
    <div class="bg-blue-50 p-4 rounded-xl mb-4 shadow">
      <h2 class="font-semibold text-lg text-blue-700 mb-2">Flight Summary</h2>
      <p style="font-family: 'Times New Roman', Times, serif;"><strong>Total Fare:</strong> ₹<?= $price ?> <?= $currency ?></p>
      <?php foreach ($segments as $s): ?>
        <p><?= $s['departure']['iataCode'] ?> → <?= $s['arrival']['iataCode'] ?> | Flight <?= $s['carrierCode'] ?>‑<?= $s['number'] ?></p>
      <?php endforeach; ?>
    </div>

    <!-- Passenger Summary -->
    <div class="bg-green-50 p-4 rounded-xl mb-4 shadow">
      <h2 class="font-semibold text-lg text-blue-700 mb-2" style="font-family: 'Times New Roman', Times, serif;">Passenger Details</h2>
      <p><strong style="font-family: 'Times New Roman', Times, serif;">Name:</strong> <?= $passenger['firstName'] . ' ' . $passenger['lastName'] ?></p>
      <p><strong style="font-family: 'Times New Roman', Times, serif;">Email:</strong> <?= $passenger['email'] ?></p>
      <p><strong style="font-family: 'Times New Roman', Times, serif;">Phone:</strong> <?= $passenger['phone'] ?></p>
    </div>

    <!-- Payment Form -->
    <form action="ticket.php" method="POST" class="space-y-4">
      <h3 class="font-semibold text-lg text-blue-700 mb-2" style="font-family: 'Times New Roman', Times, serif;">Choose Payment Method</h3>
      <select name="paymentMethod" required class="w-full border border-blue-300 p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">
        <option value="card">💳 Credit / Debit Card</option>
        <option value="upi">📱 UPI</option>
        <option value="cash">💵 Pay on Arrival</option>
      </select>

      <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl font-semibold transition duration-300">
        ✅ Pay Now & Confirm Booking
      </button>
    </form>
  </div>
</body>
</html>
