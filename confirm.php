<?php
session_start();
require 'config.php'; // ✅ Ensure config.php defines the keys

// ✅ Define credentials from config
$client_id = AMADEUS_API_KEY;
$client_secret = AMADEUS_API_SECRET;

// Step 1: Validate session
if (!isset($_SESSION['selectedFlight'], $_SESSION['passenger'])) {
  die("Session expired. Please restart the booking process.");
}

// Step 2: Extract flight & passenger
$flight = $_SESSION['selectedFlight'];
$passenger = $_SESSION['passenger'];

// Step 3: Get access token
$token_url = 'https://test.api.amadeus.com/v1/security/oauth2/token';
$token_response = file_get_contents($token_url, false, stream_context_create([
  'http' => [
    'method' => 'POST',
    'header' => "Content-Type: application/x-www-form-urlencoded",
    'content' => http_build_query([
      'grant_type' => 'client_credentials',
      'client_id' => $client_id,
      'client_secret' => $client_secret,
    ])
  ]
]));

$token_data = json_decode($token_response, true);
$access_token = $token_data['access_token'] ?? null;

if (!$access_token) {
  die("❌ Authentication failed. Check API key/secret.");
}

// Step 4: Build booking payload
$bookingPayload = [
  'data' => [
    'type' => 'flight-order',
    'flightOffers' => [ $flight ],
    'travelers' => [[
      'id' => "1",
      'dateOfBirth' => $passenger['dob'],
      'name' => [
        'firstName' => $passenger['firstName'],
        'lastName' => $passenger['lastName']
      ],
      'gender' => strtoupper($passenger['gender']),
      'contact' => [
        'emailAddress' => $passenger['email'],
        'phones' => [[
          'deviceType' => 'MOBILE',
          'countryCallingCode' => '91',
          'number' => $passenger['phone']
        ]]
      ],
      'documents' => [[
        'documentType' => 'PASSPORT',
        'number' => '00000000', // Dummy data
        'expiryDate' => '2030-12-31',
        'issuanceCountry' => 'IN',
        'nationality' => 'IN',
        'holder' => true
      ]]
    ]]
  ]
];

// Step 5: Send booking request
$booking_url = 'https://test.api.amadeus.com/v1/booking/flight-orders';
$response = file_get_contents($booking_url, false, stream_context_create([
  'http' => [
    'method' => 'POST',
    'header' => "Authorization: Bearer $access_token\r\nContent-Type: application/json\r\n",
    'content' => json_encode($bookingPayload)
  ]
]));

$result = json_decode($response, true);

// Step 6: Show confirmation
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Booking Confirmed</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-green-50 p-8 font-sans">
  <div class="max-w-2xl mx-auto bg-white p-8 rounded-2xl shadow text-center">
    <?php if (isset($result['data'])): ?>
      <h1 class="text-3xl font-bold text-green-700 mb-4">✅ Booking Successful!</h1>
      <p class="text-lg mb-2">Thank you, <strong><?= htmlspecialchars($passenger['firstName']) ?></strong></p>
      <p class="text-lg">Booking Reference (PNR): 
        <span class="font-bold text-blue-600"><?= $result['data']['id'] ?></span></p>
      
      <div class="mt-6 text-left">
        <h2 class="text-xl font-semibold mb-2">Itinerary</h2>
        <?php
          foreach ($result['data']['flightOffers'][0]['itineraries'] as $itin):
            foreach ($itin['segments'] as $seg):
        ?>
          <div class="border-l-4 border-blue-500 pl-4 mb-2">
            <?= $seg['departure']['iataCode'] ?> (<?= $seg['departure']['at'] ?>) → 
            <?= $seg['arrival']['iataCode'] ?> (<?= $seg['arrival']['at'] ?>) <br>
            Flight: <?= $seg['carrierCode'] ?>‑<?= $seg['number'] ?>
          </div>
        <?php endforeach; endforeach; ?>
      </div>

      <a href="ticket.php" class="inline-block mt-6 bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700">
        View E‑Ticket
      </a>

    <?php else: ?>
      <h1 class="text-2xl font-bold text-red-600">❌ Booking Failed</h1>
      <pre class="text-left bg-red-100 p-4 rounded mt-4"><?= json_encode($result, JSON_PRETTY_PRINT) ?></pre>
    <?php endif; ?>
  </div>
</body>
</html>
