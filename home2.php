<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Hotel Search | FlexiStay</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-r from-blue-900 to-blue-600 text-white font-sans">

  <header class="bg-blue-800 shadow-lg p-6 rounded-lg">
    <h1 class="text-3xl font-bold text-center">🌟 Find Your Perfect Stay</h1>
  </header>

  <section class="max-w-4xl mx-auto mt-10 bg-white text-gray-800 rounded-lg shadow-xl p-8">
    <form id="hotelSearchForm" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <div>
        <label class="block text-sm font-semibold">Location</label>
        <input type="text" name="location" id="location" required placeholder="City or Hotel name" class="w-full mt-2 p-3 border rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500" />
      </div>
      <div>
        <label class="block text-sm font-semibold">Check-In</label>
        <input type="date" name="checkin" required class="w-full mt-2 p-3 border rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500" />
      </div>
      <div>
        <label class="block text-sm font-semibold">Check-Out</label>
        <input type="date" name="checkout" required class="w-full mt-2 p-3 border rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500" />
      </div>
      <div>
        <label class="block text-sm font-semibold">Guests</label>
        <input type="number" name="guests" min="1" value="1" class="w-full mt-2 p-3 border rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500" />
      </div>
      <div class="md:col-span-2 lg:col-span-3 text-center mt-6">
        <button type="submit" class="bg-blue-700 hover:bg-blue-900 text-white px-8 py-3 rounded-lg font-bold text-lg transition shadow-md">🔍 Search Hotels</button>
      </div>
    </form>
  </section>

  <!-- Results Section -->
  <section id="results" class="max-w-4xl mx-auto mt-10 hidden">
    <h2 class="text-2xl font-semibold mb-6 text-center">🏨 Available Hotels</h2>
    <div id="hotelResults" class="space-y-6"></div>
  </section>

</body>
</html>



  <!-- Results Section -->
  <section id="results" class="max-w-4xl mx-auto mt-8 hidden">
    <h2 class="text-xl font-semibold mb-4">Available Hotels</h2>
    <div id="hotelResults" class="space-y-4"></div>
  </section>

  <script>
    const apiKey = "8f9ba3d6ab304c77a5e4684ddd9cd73c"; 

    document.getElementById("hotelSearchForm").addEventListener("submit", async function(e) {
      e.preventDefault();
      const location = document.getElementById("location").value.trim();
      if (!location) return;

      try {
        
        const geocodeUrl = `https://api.geoapify.com/v1/geocode/search?text=${encodeURIComponent(location)}&limit=1&apiKey=${apiKey}`;
        const geoRes = await fetch(geocodeUrl);
        const geoData = await geoRes.json();

        if (!geoData.features.length) {
          alert("Location not found. Please enter a valid place.");
          return;
        }

        const lat = geoData.features[0].properties.lat;
        const lon = geoData.features[0].properties.lon;

        // Step 2: Fetch hotels near that location
        const radius = 5000; // in meters
        const hotelUrl = `https://api.geoapify.com/v2/places?categories=accommodation.hotel&filter=circle:${lon},${lat},${radius}&limit=10&apiKey=${apiKey}`;
        const hotelRes = await fetch(hotelUrl);
        const hotelData = await hotelRes.json();

        displayHotels(hotelData.features);
      } catch (error) {
        console.error("Error:", error);
        alert("Something went wrong while fetching hotels.");
      }
    });

    function displayHotels(hotels) {
  const resultsSection = document.getElementById("results");
  const hotelResults = document.getElementById("hotelResults");
  hotelResults.innerHTML = "";
  resultsSection.classList.remove("hidden");

  if (!hotels.length) {
    hotelResults.innerHTML = "<p class='text-gray-500'>No hotels found in this area.</p>";
    return;
  }

  hotels.forEach(hotel => {
    const props = hotel.properties;
    const div = document.createElement("div");
    div.className = "bg-white p-4 rounded shadow";

    // You may pass these values to the booking page later
    const hotelName = props.name || "Unnamed Hotel";
    const address1 = props.address_line1 || "";
    const address2 = props.address_line2 || "";
    const lat = props.lat;
    const lon = props.lon;

    div.innerHTML = `
      <h3 class="text-lg font-semibold">${hotelName}</h3>
      <p class="text-gray-600">${address1}</p>
      <p class="text-gray-500 text-sm">${address2}</p>
      <button class="mt-4 bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 book-btn">
        Book Now
      </button>
    `;

    // Add event listener for booking
    div.querySelector(".book-btn").addEventListener("click", () => {
      // Redirect or post data to booking page
      const params = new URLSearchParams({
        name: hotelName,
        address: `${address1}, ${address2}`,
        lat,
        lon
      });
      window.location.href = `booking.php?${params.toString()}`;
    });

    hotelResults.appendChild(div);
  });
}

  </script>
</body>
</html>