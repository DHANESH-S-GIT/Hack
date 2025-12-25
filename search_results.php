<?php
// Include your config file with Amadeus credentials
include 'config.php';

// Step 1: Get access token
$ch = curl_init();

curl_setopt($ch, CURLOPT_URL, AMADEUS_BASE_URL . "/v1/security/oauth2/token");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POST, 1);

curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
    'grant_type' => 'client_credentials',
    'client_id' => AMADEUS_API_KEY,
    'client_secret' => AMADEUS_API_SECRET
]));

curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/x-www-form-urlencoded']);

$auth_response = curl_exec($ch);
curl_close($ch);

$auth_data = json_decode($auth_response, true);

if (!isset($auth_data['access_token'])) {
    echo "<strong>AUTH ERROR:</strong><br><pre>" . json_encode($auth_data, JSON_PRETTY_PRINT) . "</pre>";
    echo "<br>❌ Failed to authenticate with Amadeus API.";
    exit;
}

$access_token = $auth_data['access_token'];

// Step 2: Get input values from URL
$origin = $_GET['origin'] ?? 'DEL';
$destination = $_GET['destination'] ?? 'BOM';
$departureDate = $_GET['departureDate'] ?? '2025-06-30';
$adults = $_GET['adults'] ?? 1;

// Step 3: Build the API request
$params = [
    'originLocationCode' => $origin,
    'destinationLocationCode' => $destination,
    'departureDate' => $departureDate,
    'adults' => $adults,
    'max' => 5,
    'nonStop' => 'true',
    'currencyCode' => 'INR'
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, AMADEUS_BASE_URL . "/v2/shopping/flight-offers?" . http_build_query($params));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer $access_token",
    "Content-Type: application/json"
]);

$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Flight Results | FlexiWings</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      color: #000;
    }
  </style>
</head>
<body class="bg-blue-50 min-h-screen p-6">

  <div class="max-w-4xl mx-auto">
    <div class="text-center mb-8">
  <h1 class="text-3xl md:text-4xl font-extrabold text-blue-700 tracking-wide flex justify-center items-center gap-3">
    <img src="img/back1.jpg" alt="Flight" class="w-10 h-10"> 
    UNIFIEDGO: <span class="text-black"> <?= htmlspecialchars($origin) ?> → <?= htmlspecialchars($destination) ?> </span>
  </h1>
  <p class="text-gray-600 mt-2 text-sm md:text-base">Showing results for one-way flights on <?= date('d M Y', strtotime($departureDate)) ?></p>
</div>


    <?php if (isset($data['data']) && count($data['data']) > 0): ?>
      <?php foreach ($data['data'] as $idx => $offer): 
        $price    = $offer['price']['total'];
        $currency = $offer['price']['currency'];
        $segments = $offer['itineraries'][0]['segments'];
        $firstSeg = $segments[0];
        $lastSeg  = end($segments);
        $depAirport  = $firstSeg['departure']['iataCode'];
        $arrAirport  = $lastSeg['arrival']['iataCode'];
        $depDateTime = date('d M Y, H:i', strtotime($firstSeg['departure']['at']));
        $arrDateTime = date('d M Y, H:i', strtotime($lastSeg['arrival']['at']));
      ?>
        <div class="bg-white rounded-2xl shadow-lg p-6 mb-6 flex items-center gap-6">
          <!-- Placeholder image (replace with yours) -->
          <img src="img/p2.png" alt="Flight Image" class="w-32 h-32 object-cover rounded-lg shadow border">

          <div class="flex-1">
            <h2 class="text-xl font-semibold mb-2" style="font-family: 'Times New Roman', serif;">Option <?= $idx + 1 ?></h2>
            <p class="mb-1"><strong><?= $depAirport ?></strong> → <strong><?= $arrAirport ?></strong></p>
            <p class="text-sm mb-1"><?= $depDateTime ?> — <?= $arrDateTime ?></p>
            <p class="text-lg font-bold mt-2">₹<?= $price ?> <?= $currency ?></p>

            <!-- Book Form -->
            <form action="passenger_details.php" method="POST" class="mt-3">
              <input type="hidden" name="flightData" value="<?= base64_encode(json_encode($offer)) ?>">
              <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-md transition">Book</button>
            </form>

            <!-- Segment details -->
            <details class="mt-4 text-sm">
              <summary class="cursor-pointer text-blue-600">See segments</summary>
              <?php foreach ($segments as $s): ?>
                <div class="mt-2 border-l-4 border-blue-500 pl-3">
                  <?= $s['departure']['iataCode'] ?> (<?= substr($s['departure']['at'], 11, 5) ?>)
                  → <?= $s['arrival']['iataCode'] ?> (<?= substr($s['arrival']['at'], 11, 5) ?>)
                  | Flight <?= $s['carrierCode'] ?>‑<?= $s['number'] ?>
                </div>
              <?php endforeach; ?>
            </details>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p class="text-red-600 text-center" style="font-family: 'Times New Roman', serif;">🚫 No flights available for this search.</p>
    <?php endif; ?>
  </div>
</body>
</html>
