<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Flight Search | FlexiWings</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      font-family: 'Times New Roman', serif;
    }
  </style>
</head>

<body class="bg-blue-50">

  
  <header class="w-full h-64 sm:h-80 bg-cover bg-center" style="background-image: url('img/t1.jpg');">
    <div class="h-full w-full bg-white/60 flex flex-col items-center justify-center text-center px-4">
      <h1 class="text-3xl sm:text-5xl text-black-800 font-bold drop-shadow-md">Find Your Perfect Flight</h1>
      <p class="mt-2 sm:mt-4 text-lg sm:text-xl text-black-700">Book cheap flights easily with <span class="font-semibold">UNIFIED SERVICES</span></p>
    </div>
  </header>

  
  <main class="max-w-xl mx-auto mt-10 bg-white shadow-lg rounded-2xl p-8 border border-blue-100">
    <h2 class="text-2xl sm:text-3xl text-center font-bold text-black-700 mb-6">Search Flights</h2>

    <form action="search_results.php" method="GET" class="space-y-5">

      <div>
        <label class="block font-semibold text-blue-800 mb-1">Origin (IATA code)</label>
        <input type="text" name="origin" required placeholder="e.g. BLR"
               class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:ring-2 focus:ring-blue-300 outline-none" />
      </div>

      <div>
        <label class="block font-semibold text-blue-800 mb-1">Destination (IATA code)</label>
        <input type="text" name="destination" required placeholder="e.g. DEL"
               class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:ring-2 focus:ring-blue-300 outline-none" />
      </div>

      <div>
        <label class="block font-semibold text-blue-800 mb-1">Departure Date</label>
        <input type="date" name="departureDate" required
               class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:ring-2 focus:ring-blue-300 outline-none" />
      </div>

      <div class="grid sm:grid-cols-2 gap-4">
        <div>
          <label class="block font-semibold text-blue-800 mb-1">Adults</label>
          <input type="number" name="adults" min="1" value="1" required
                 class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:ring-2 focus:ring-blue-300 outline-none" />
        </div>

        <div>
          <label class="block font-semibold text-blue-800 mb-1">Travel Class</label>
          <select name="travelClass"
                  class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:ring-2 focus:ring-blue-300 outline-none">
            <option value="ECONOMY">Economy</option>
            <option value="BUSINESS">Business</option>
          </select>
        </div>
      </div>

      <button type="submit"
              class="w-full bg-blue-400 hover:bg-blue-500 text-white text-lg font-semibold py-3 rounded-lg shadow transition">
        🔍 Search Flights
      </button>
    </form>
  </main>

  
  <footer class="text-center text-gray-600 text-sm py-6 mt-12">
    &copy; <?php echo date('Y'); ?> UnifiedGo Services. All rights reserved.
  </footer>

</body>
</html>
