<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Explore & Enjoy</title>
  <style>
    /* --- Banner Styles --- */
    #geoBanner {
      position: fixed;
      top: -100px;
      left: 0;
      width: 100%;
      background: rgba(33, 150, 243, 0.95);
      color: #fff;
      padding: 1rem;
      box-shadow: 0 2px 8px rgba(0,0,0,0.2);
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-family: sans-serif;
      transition: top 0.4s ease;
      z-index: 9999;
    }
    #geoBanner.show {
      top: 0;
    }
    #geoBanner button {
      background: #fff;
      color: #2196F3;
      border: none;
      padding: 0.5rem 1rem;
      border-radius: 4px;
      cursor: pointer;
      font-weight: bold;
      transition: background 0.2s;
    }
    #geoBanner button:hover {
      background: #e0e0e0;
    }

    /* Push content down when banner’s visible */
    body.banner-open {
      padding-top: 4rem;
      transition: padding-top 0.4s ease;
    }
    body {
      background: url('mm.jpg') center/cover no-repeat;
      min-height: 100vh;
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      display: flex;
      flex-direction: column;
      align-items: center;
      backdrop-filter: blur(5px);
    }

    nav {
      width: 100%;
      height: 65px;
      background: linear-gradient(90deg, #00C9FF, #92FE9D);
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0 30px;
      box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.3);
    }

    .logo {
      font-size: 22px;
      font-weight: bold;
    }

    .nav-buttons button {
      background: linear-gradient(135deg, #1B98E0, #00C9FF);
      border: none;
      color: white;
      padding: 10px 24px;
      font-size: 16px;
      border-radius: 25px;
      font-weight: bold;
      cursor: pointer;
      transition: all 0.3s ease-in-out;
      margin-left: 10px;
    }

    .nav-buttons button:hover {
      transform: scale(1.05);
    }

    .container {
      display: flex;
      justify-content: center;
      align-items: stretch;
      flex-wrap: wrap;
      gap: 30px;
      padding: 60px 20px;
      max-width: 1200px;
      margin: 0 auto;
    }

    .section {
      flex: 1 1 300px;
      max-width: 350px;
      background: rgba(255, 255, 255, 0.2);
      padding: 30px;
      border-radius: 15px;
      text-align: center;
      box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.3);
      transition: transform 0.3s ease-in-out;
    }

    .section:hover {
      transform: translateY(-10px);
    }

    .section h2 {
      font-size: 26px;
      margin-bottom: 15px;
    }

    .section-img {
      width: 100%;
      height: 150px;
      object-fit: cover;
      border-radius: 8px;
      margin: 20px 0;
    }

    .section button {
      background: linear-gradient(to right, #004E64, #00C9FF);
      color: white;
      padding: 12px 30px;
      font-size: 18px;
      border: none;
      cursor: pointer;
      border-radius: 30px;
      transition: all 0.3s ease-in-out;
    }

    .section button:hover {
      transform: translateY(-4px);
    }

    footer {
      background: rgba(255, 255, 255, 0.2);
      padding: 20px;
      font-size: 18px;
      width: 100%;
      text-align: center;
      margin-top: 40px;
      box-shadow: 0px -3px 10px rgba(0, 0, 0, 0.2);
    }
  </style>
</head>
<body>
    <div id="geoBanner">
    <span>📍 We’d like to know your location for a better experience</span>
    <button id="geoAllowBtn">Allow</button>
  </div>
    <p id="coords">Your location will appear here.</p>
  <nav>
    <div class="logo">🌟 Unified Services</div>
    <div class="nav-buttons">
      <button onclick="location.href='login.php'">Login</button>
      <button onclick="location.href='signup.php'">Signup</button>
    </div>
  </nav>

  <div class="container">
    <div class="section">
      <h2>🛍 Travel Shopping</h2>
      <img src="sp.jpg" alt="Shopping" class="section-img">
      <button onclick="location.href='shopping.php'">Start Shopping</button>
    </div>

    <div class="section">
      <h2>🍔 Food Delivery</h2>
      <img src="sf.jpg" alt="Food Delivery" class="section-img">
      <button onclick="location.href='food.php'">Order Food</button>
    </div>

    <div class="section">
      <h2>✈ Travel Booking</h2>
      <img src="st.jpg" alt="Travel Booking" class="section-img">
      <button onclick="location.href='travel.php'">Explore Travel</button>
    </div>
  </div>

  <footer>🚀 Multitasking made seamless – Shop, eat, and travel with a single platform!</footer>
<script>
    document.addEventListener('DOMContentLoaded', () => {
      const banner = document.getElementById('geoBanner');
      const allowBtn = document.getElementById('geoAllowBtn');
      const coordsEl = document.getElementById('coords');

      // Slide banner in
      setTimeout(() => {
        banner.classList.add('show');
        document.body.classList.add('banner-open');
      }, 200);

      allowBtn.addEventListener('click', () => {
        // Hide banner immediately to avoid UI-blocking
        banner.classList.remove('show');
        document.body.classList.remove('banner-open');

        if (!navigator.geolocation) {
          coordsEl.textContent = 'Geolocation not supported.';
          return;
        }

        navigator.geolocation.getCurrentPosition(
          pos => {
            const { latitude, longitude } = pos.coords;
            coordsEl.textContent =
              `Lat: ${latitude.toFixed(5)}, Lon: ${longitude.toFixed(5)}`;
          },
          err => {
            coordsEl.textContent = 'Location access denied or unavailable.';
            console.error('Geolocation error:', err);
          },
          { enableHighAccuracy: true, timeout: 5000, maximumAge: 0 }
        );
      });
    });
    </script>
</body>

</html>