<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Foodzee🍔</title>
  <style>
    /* Global Reset */
    * {
      text-decoration: none;
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    body {
      font-family: Calibri, sans-serif;
      background-color: #fff;
      overflow-x: hidden;
    }

    /* Navbar */
    .navbar {
      background: crimson;
      padding: 15px;
    }
    .navdiv {
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .logo a {
      font-size: 35px;
      font-weight: 600;
      color: white;
    }
    ul {
      list-style: none;
    }
    li {
      display: inline-block;
      margin-right: 10px;
    }
    li a {
      color: white;
      font-size: 18px;
      font-weight: bold;
    }
    li button {
      background-color: black;
      border: none;
      border-radius: 10px;
      padding: 10px;
      width: 90px;
      cursor: pointer;
    }
    li button a {
      color: white;
      font-weight: bold;
      font-size: 15px;
    }

    /* Hero Image + Text */
    .bg-image {
      background-image: url('your-background-image.jpg'); /* replace with real path */
      background-size: cover;
      background-position: center;
      width: 100%;
      height: 500px;
      position: relative;
    }
    .bg-text {
      position: relative;
      top: -300px;
      text-align: center;
      color: white;
      background-color: rgba(0, 0, 0, 0.6);
      margin: 0 auto 10px;  /* fixed: added px unit */
      width: 60%;
      padding: 20px;
      border-radius: 10px;
    }

    /* Order Now button (just below .bg-text) */
    .order-container {
  margin: 0 auto 40px;
  text-align: center;
  transform: translateY(-200px);
  }

    
    .order-btn {
      background-color: #fff;
      color: #000;
      border: none;
      padding: 20px 50px;
      font-size: 1.5rem;
      min-width: 220px;
      border-radius: 8px;
      cursor: pointer;
      transition: background-color 0.3s ease, color 0.3s ease;
    }
    .order-btn:hover {
      background-color: red;
      color: #fff;
    }

    /* iframe */
    iframe {
      width: 100%;
      height: 800px;
      border: none;
    }
    .popup {
    position: fixed;
    bottom: 20px;
    width: 280px;
    background: #fff;
    color: #333;
    padding: 16px;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    opacity: 0;
    transform: translateY(20px);
    transition: opacity .3s ease, transform .3s ease;
    font-family: 'Poppins', sans-serif;
    z-index: 2000;
  }
  .popup.show {
    opacity: 1;
    transform: translateY(0);
  }
  .popup.bottom-left  { left: 20px;  }
  .popup.bottom-right { right: 20px; }

  .popup .close-btn {
    position: absolute;
    top: 8px; right: 8px;
    background: none;
    border: none;
    font-size: 1.2rem;
    cursor: pointer;
    color: #999;
  }
  .popup .close-btn:hover {
    color: #333;
  }
  .popup img {
    max-width: 100%;
    border-radius: 4px;
    margin-bottom: 12px;
  }
  .popup .link-btn {
    display: inline-block;
    background: #007BFF;
    color: #fff;
    padding: 8px 16px;
    border-radius: 4px;
    text-decoration: none;
    font-size: .9rem;
    margin-top: 8px;
  }
  .popup .link-btn:hover {
    background: #0056b3;
  }
  </style>
  <link rel="stylesheet" href="picblur.css">
</head>
<body>
  <nav class="navbar">
    <div class="navdiv">
      <div class="logo"><a href="#">𝓕𝓸𝓸𝓭𝓩𝓮𝓮</a></div>
      <ul>
        <li><button><a href="mainpage.php">Home</a></button></li>
        <li><button><a href="#">About</a></button></li>
        <li><button><a href="#">Contact</a></button></li>
      </ul>
    </div>
  </nav>

  <div class="bg-image"></div>

  <div class="bg-text">
    <h2>It's Foodzee time!</h2>
    <h1 style="font-size:50px">Where Every Ingredient Tells a Story</h1>
  </div>

  <div class="order-container">
    <a href="menu.php">
      <button class="order-btn">Order Now!</button>
    </a>
  </div>

  <iframe src="menu.php"></iframe>
  <div id="popup-left"  class="popup bottom-left">
  <button class="close-btn" onclick="closePopup('popup-left')">&times;</button>
  <img src="popleft1.jpg" alt="Left Promo">
  <p>Check out our latest deals!</p>
  <a href="shopnow.php" class="link-btn">Browse Deals</a>
</div>

<div id="popup-right" class="popup bottom-right">
  <button class="close-btn" onclick="closePopup('popup-right')">&times;</button>
  <img src="popright1.jpg" alt="Right Promo">
  <p>Don’t miss our food specials.</p>
  <a href="index.php" class="link-btn">Order Now</a>
</div>
<script> 
  function showPopup(id) {
    document.getElementById(id).classList.add('show');
  }
  function closePopup(id) {
    document.getElementById(id).classList.remove('show');
  }

  // Example: show both on page-load (staggered)
  window.addEventListener('DOMContentLoaded', () => {
    showPopup('popup-left');
    setTimeout(() => showPopup('popup-right'), 800);
  });
</script>
</body>
</html>