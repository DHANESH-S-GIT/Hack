<?php
session_start();
if (!isset($_SESSION['selectedFlight'], $_SESSION['passenger'])) {
  die("Session expired. Please go back and book again.");
}

$flight = $_SESSION['selectedFlight'];
$passenger = $_SESSION['passenger'];
$segments = $flight['itineraries'][0]['segments'];
$price = $flight['price']['total'];
$currency = $flight['price']['currency'];
$pnr = $_SESSION['bookingReference'] ?? 'TEMP123';
?>
<!DOCTYPE html>
<html>
<head>
  <title>Flight e-Ticket</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
  @media print {
    button, a {
      display: none;
    }
  }
</style>

</head>
<body class="bg-gray-100 p-6">
  <div class="max-w-2xl mx-auto bg-white shadow-lg rounded-2xl p-6 text-gray-800">
    <div class="flex justify-between items-center border-b pb-4 mb-4">
      <h1 class="text-2xl font-bold text-blue-700">✈ Unifiedgo e‑Ticket</h1>
      <div class="text-right">
        <p class="text-sm">PNR:</p>
        <p class="text-lg font-bold text-gray-700"><?= $pnr ?></p>
      </div>
    </div>

    <div class="mb-4">
      <h2 class="font-semibold text-xl mb-2">Passenger</h2>
      <p><?= $passenger['firstName'] . ' ' . $passenger['lastName'] ?> (<?= ucfirst($passenger['gender']) ?>)</p>
      <p>Email: <?= $passenger['email'] ?></p>
      <p>Phone: +91 <?= $passenger['phone'] ?></p>
      <p>DOB: <?= $passenger['dob'] ?></p>
    </div>

    <div class="mb-4">
      <h2 class="font-semibold text-xl mb-2">Flight Details</h2>
      <?php foreach ($segments as $seg): ?>
        <div class="bg-blue-50 p-3 rounded mb-2">
          <p><strong><?= $seg['departure']['iataCode'] ?></strong> → <strong><?= $seg['arrival']['iataCode'] ?></strong></p>
          <p>Departure: <?= date("d M Y, H:i", strtotime($seg['departure']['at'])) ?></p>
          <p>Arrival: <?= date("d M Y, H:i", strtotime($seg['arrival']['at'])) ?></p>
          <p>Flight: <?= $seg['carrierCode'] ?>‑<?= $seg['number'] ?></p>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="mb-4">
      <h2 class="font-semibold text-xl mb-2">Fare Summary</h2>
      <div class="text-center mt-6">
  <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=PNR:<?= $pnr ?>" 
       alt="QR Code" class="mx-auto border p-2">
  <p class="text-sm text-gray-500 mt-2">Scan this at airport check-in</p>
</div>

      <p class="text-lg">Total Paid: ₹<?= $price ?> <?= $currency ?></p>
    </div>

    <div class="flex justify-between mt-6">
      <button onclick="window.print()" class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700">
        🖨️ Print Ticket
      </button>
      <a href="index.php" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
        🔙 Book Another
      </a>
    </div>
  </div>
</body>
</html>
