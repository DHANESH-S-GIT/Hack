<?php
$roomType = $_POST['room_type'];
$extras = $_POST['extras'] ?? [];
$nights = (strtotime($_POST['checkout']) - strtotime($_POST['checkin'])) / (60*60*24);
$rooms = $_POST['rooms'] ?? 1;

$roomPrices = [
  "single" => 1000,
  "double" => 1800,
  "ac"     => 2500,
  "deluxe" => 3500
];

$extraPrices = [
  "wifi" => 100,
  "breakfast" => 200,
  "parking" => 150
];

$roomCostPerNight = $roomPrices[$roomType] ?? 0;
$extraTotal = 0;
foreach ($extras as $extra) {
  $extraTotal += $extraPrices[$extra] ?? 0;
}

$total = ($roomCostPerNight + $extraTotal) * $rooms * $nights;
?>
<!DOCTYPE html>
<html>
<head>
  <title>Payment Page | FlexiStay</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
  <div class="max-w-xl mx-auto mt-10 bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold text-green-600 mb-4">Booking Summary</h2>
    <p><strong>Room Type:</strong> <?= ucfirst($roomType) ?></p>
    <p><strong>Extras:</strong> <?= implode(", ", $extras) ?: 'None' ?></p>
    <p><strong>Nights:</strong> <?= $nights ?></p>
    <p><strong>Rooms:</strong> <?= $rooms ?></p>
    <p class="text-xl mt-4"><strong>Total to Pay:</strong> ₹<?= $total ?></p>

    <form action="confirm_booking.php" method="POST">
      <!-- Hidden fields to pass all values -->
      <?php foreach ($_POST as $key => $val): ?>
        <?php
          if (is_array($val)) {
            foreach ($val as $v) {
              echo "<input type='hidden' name='{$key}[]' value='{$v}'>";
            }
          } else {
            echo "<input type='hidden' name='$key' value='$val'>";
          }
        ?>
      <?php endforeach; ?>
      <input type="hidden" name="total_amount" value="<?= $total ?>">
      <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded mt-4">Confirm Payment</button>
    </form>
  </div>
</body>
</html>
