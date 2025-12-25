<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Travel Essentials</title>
  <link rel="stylesheet" href="styles.css"/>
  <style>
   body {
      font-family: 'Segoe UI', sans-serif;
      background-image: url('travelback.jpg');
      background-size: contain;
      background-repeat: no-repeat;
      color: #111;
      margin: 0;
      padding: 0;
    } 

    .navbar {
      background: #333;
      padding: 15px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .logo {
      font-size: 24px;
      color: white;
      font-weight: bold;
    }

    .navbar ul {
      list-style: none;
      display: flex;
      margin: 0;
      padding: 0;
    }

    .navbar ul li {
      margin: 0 15px;
    }

    .navbar ul li button {
      background: none;
      border: none;
      color: white;
      font-weight: bold;
      cursor: pointer;
      font-size: 16px;
    }

    .hero {
      background: url('travel_banner.jpg') no-repeat center center/cover;
      height: 400px;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
    }

    .hero-text h1 {
      font-size: 48px;
      color: #111;
    }

    .hero-text button {
      background-color: #2e77d0;
      color: #fff;
      padding: 15px 30px;
      border-radius: 5px;
      cursor: pointer;
      border: none;
    }

    .featured {
      padding: 40px;
      background-color: rgba(255,255,255,0.95);
    }

    .product-list {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 20px;
    }

    .product {
      background: white;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0px 4px 8px rgba(0,0,0,0.2);
      width: 200px;
      text-align: center;
    }

    .product img {
      width: 100%;
      border-radius: 5px;
    }

    .buy-btn, .cart-btn {
      padding: 10px;
      margin-top: 10px;
      border: none;
      cursor: pointer;
      width: 100%;
      border-radius: 5px;
    }

    .buy-btn {
      background-color: #579dee;
      color: white;
    }

    .cart-btn {
      background-color: #0f056b;
      color: white;
    }

    .carousel {
      padding: 60px 30px;
       background-color: white ;
       background-size: contain;
      background-repeat: no-repeat;
      text-align: center;
      
    }

    .carousel h2 {
      font-size: 28px;
      margin-bottom: 20px;
    }

    .carousel-container {
      position: relative;
      max-width: 800px;
      margin: 0 auto;
      overflow: hidden;
      border-radius: 10px;
      box-shadow: 0px 4px 12px rgba(0,0,0,0.2);
    }

    .carousel-images {
      display: flex;
      transition: transform 7s ease-in-out;
      width: 400%; 
    }

    .carousel-images img {
  width: 100%;
  height: 300px;
  object-fit: contain;
  padding: 20px;
  background-color: #85dce6;
  flex:0 0 100%;
}
    .carousel-btn {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      font-size: 30px;
      background: rgba(0,0,0,0.5);
      color: white;
      border: none;
      cursor: pointer;
      padding: 10px;
      z-index: 10;
    }

    .carousel-btn.left {
      left: 10px;
    }

    .carousel-btn.right {
      right: 10px;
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
</head>

<body>

  <nav class="navbar">
    <div class="logo">UNIFIED MART</div>
    <ul>
      <li><button onclick="location.href='mainpage.php'">Home</button></li>
      <li><button onclick="location.href='cart2.php'">Cart</button></li>
      <li><button onclick="location.href='about.html'">Contact</button></li>
    </ul>
  </nav>


  <section class="hero">
    <div class="hero-text">
      <h1>TRAVEL ESSENTIALS</h1>
      <button onclick="location.href='shopnow.php'">Shop Now</button>
    </div>
  </section>


  <section class="featured">
    <h2>FEATURED PRODUCTS</h2>
    <div class="product-list">
      <div class="product">
        <img src="suitcase.jpg" alt="Suitcase">
        <h3>Hard-shell Suitcase</h3>
        <p>$129.00</p>
        <button class="buy-btn">Buy Now</button>
        <button class="cart-btn">Add to Cart</button>
      </div>
      <div class="product">
        <img src="bagpack.jpg" alt="Backpack">
        <h3>Travel Backpack</h3>
        <p>$89.00</p>
        <button class="buy-btn">Buy Now</button>
        <button class="cart-btn">Add to Cart</button>
      </div>
      <div class="product">
        <img src="neckpillow.jpg" alt="Neck Pillow">
        <h3>Neck Pillow</h3>
        <p>$24.00</p>
        <button class="buy-btn">Buy Now</button>
        <button class="cart-btn">Add to Cart</button>
      </div>
      <div class="product">
        <img src="packingcubes.jpg" alt="Packing Cubes">
        <h3>Packing Cubes Set</h3>
        <p>$39.00</p>
        <button class="buy-btn">Buy Now</button>
        <button class="cart-btn">Add to Cart</button>
      </div>
    </div>
  </section>


  <section class="carousel">
    <h2>EXPLORE OUR COLLECTION</h2>
    <div class="carousel-container">
      <button class="carousel-btn left" onclick="prevSlide()">&#10094;</button>
      <div class="carousel-images" id="carousel-images">
        <img src="r1.jpg" alt="Luggage">
        <img src="r2.jpg" alt="Backpacks">
        <img src="r3.jpg" alt="Accessories">
        <img src="r4.jpg" alt="Clothing">
      </div>
      <button class="carousel-btn right" onclick="nextSlide()">&#10095;</button>
    </div>
  </section>
  <div id="popup-left"  class="popup bottom-left">
  <button class="close-btn" onclick="closePopup('popup-left')">&times;</button>
  <img src="popleft.jpg" alt="Left Promo">
  <p>Check out our latest deals!</p>
  <a href="shopnow.php" class="link-btn">Browse Deals</a>
</div>

<div id="popup-right" class="popup bottom-right">
  <button class="close-btn" onclick="closePopup('popup-right')">&times;</button>
  <img src="popright.jpg" alt="Right Promo">
  <p>Taste of chennai foods now at erode.</p>
  <a href="food.php" class="link-btn">Order Now</a>
</div>
  <script>
    let cart = JSON.parse(localStorage.getItem('cart')) || [];

    document.querySelectorAll('.cart-btn').forEach(button => {
      button.addEventListener('click', () => {
        const product = button.parentElement;
        const title = product.querySelector('h3').innerText;
        const price = product.querySelector('p').innerText;
        const imgSrc = product.querySelector('img').getAttribute('src');

        const existingItem = cart.find(item => item.title === title);
        if (existingItem) {
          existingItem.quantity += 1;
        } else {
          cart.push({ title, price, imgSrc, quantity: 1 });
        }

        localStorage.setItem('cart', JSON.stringify(cart));
        alert(`${title} added to cart!`);
      });
    });

    document.querySelectorAll('.buy-btn').forEach(button => {
      button.addEventListener('click', () => {
        const product = button.closest('.product');
        const title = product.querySelector('h3').innerText;
        const price = product.querySelector('p').innerText;
        const imgSrc = product.querySelector('img').getAttribute('src');

        const buyNowItem = [{
          title: title,
          price: price,
          imgSrc: imgSrc,
          quantity: 1
        }];

        localStorage.setItem('cart', JSON.stringify(buyNowItem));
        window.location.href = 'proceedtocheckout.php';
      });
    });

    let slideIndex = 0;
    const slides = document.getElementById("carousel-images");

    function showSlide(index) {
      const totalSlides = slides.children.length;
      if (index >= totalSlides) slideIndex = 0;
      if (index < 0) slideIndex = totalSlides - 1;
      slides.style.transform = `translateX(-${slideIndex * 100}%)`;
    }

    function nextSlide() {
      slideIndex++;
      showSlide(slideIndex);
    }

    function prevSlide() {
      slideIndex--;
      showSlide(slideIndex);
    }

    setInterval(nextSlide, 4000); 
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
