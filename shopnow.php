<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Travel Essentials - Shop</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      background-colour: #f4f4f4;
      color: #333;
      line-height: 1.6;
    }

    .container {
      width: 90%;
      max-width: 1200px;
      margin: auto;
    }

    header {
      background-color: #b4eaf5;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
      padding: 1.5rem 0;
      margin-bottom: 2rem;
    }

    .header-container {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .logo {
      font-size: 1.8rem;
      color: #333;
      font-weight: bold;
    }

    nav a {
      margin-left: 20px;
      text-decoration: none;
      color: #555;
      font-weight: 500;
      transition: color 0.3s ease;
    }

    nav a:hover {
      color: #000;
    }

    .breadcrumb {
      font-size: 0.9rem;
      color: #777;
      margin-bottom: 1rem;
    }

    .page-title {
      font-size: 2rem;
      margin-bottom: 2rem;
      color: #222;
    }

    .product-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
      gap: 2rem;
    }

    .product {
      background-color: #3bebf4;
      border: 1px solid #eee;
      border-radius: 10px;
      padding: 1rem;
      text-align: center;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .product:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
    }

    .product img {
      width: 100%;
      height: auto;
      border-radius: 6px;
      margin-bottom: 1rem;
    }

    .name {
      font-size: 1rem;
      font-weight: 600;
      color: #333;
      margin-bottom: 0.5rem;
    }

    .price {
      color: #444;
      font-size: 0.95rem;
      margin-bottom: 1rem;
    }

    .buttons {
      display: flex;
      justify-content: center;
      gap: 10px;
      flex-wrap: wrap;
    }

    .buttons button {
      padding: 0.5rem 1rem;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-weight: 600;
      transition: background-color 0.3s ease;
    }

    .buy-now {
      background-color: #2980B9;
      color: #fff;
    }

    .buy-now:hover {
      background-color: #2980B9;
    }

    .add-to-cart {
      background-color: #6DD5FA;
      color: #fff;
    }

    .add-to-cart:hover {
      background-color: #6DD5FA;
    }

    @media (max-width: 768px) {
      .header-container {
        flex-direction: column;
        align-items: flex-start;
      }

      nav {
        margin-top: 1rem;
      }

      nav a {
        display: inline-block;
        margin: 0.5rem 0;
      }
    }
  </style>
</head>
<body>

  <header>
    <div class="container header-container">
      <h1 class="logo">TRAVEL ESSENTIALS</h1>
      <nav>
        <a href="shopping.php">Home</a>
        <a href="shopnow.php">Shop</a>
        <a href="cart2.php">Carts</a>
        <a href="about.html">About</a>
      </nav>
    </div>
  </header>

  <main class="container">
    <div class="breadcrumb">Home / Travel Essentials</div>
    <h2 class="page-title">Travel Essentials</h2>
    <div class="product-grid" id="product-grid">
    </div>
  </main>

  <script>
    const products = [
      { name: "Hard-shell Suitcase", price: "$129.00", img: "suitcase.jpg" },
      { name: "Travel Backpack", price: "$89.00", img: "bagpack.jpg" },
      { name: "Neck Pillow", price: "$24.00", img: "neckpillow.jpg" },
      { name: "Packing Cubes Set", price: "$39.00", img: "packingcubes.jpg" },
      { name: "Passport Holder", price: "$19.00", img: "passportholder.jpg" },
      { name: "Sunglasses", price: "$29.00", img: "sunglass.jpg" },
      { name: "Straw Sun Hat", price: "$35.00", img: "hat.jpg" },
      { name: "Leather Wallet", price: "$49.00", img: "wallet.jpg" },
      { name: "Travel T-Shirt", price: "$22.00", img: "t-shirt.jpg" },
      { name: "Luggage Tag", price: "$12.00", img: "luggagetag.jpg" },
      { name: "Water Bottle", price: "$18.00", img: "waterbottle.jpg" },
      { name: "Travel Adapter", price: "$15.00", img: "traveladapter.jpg" },
      { name: "Power Bank", price: "$45.00", img: "powerbank.jpg" },
      { name: "First Aid Kit", price: "$25.00", img: "firstaid.jpg" }
    ];

    const grid = document.getElementById("product-grid");

    products.forEach(prod => {
      const div = document.createElement("div");
      div.className = "product";
      div.innerHTML = `
        <img src="${prod.img}" alt="${prod.name}">
        <p class="name">${prod.name}</p>
        <p class="price">${prod.price}</p>
        <div class="buttons">
          <button class="buy-now">Buy Now</button>
          <button class="add-to-cart">Add to Cart</button>
        </div>
      `;
      grid.appendChild(div);
    });

    let cart = JSON.parse(localStorage.getItem('cart')) || [];

    document.addEventListener("click", function (e) {
      if (e.target.classList.contains("add-to-cart")) {
        const productEl = e.target.closest(".product");
        const title = productEl.querySelector(".name").innerText;
        const price = productEl.querySelector(".price").innerText;
        const imgSrc = productEl.querySelector("img").src;

        const existing = cart.find(item => item.title === title);
        if (existing) {
          existing.quantity += 1;
        } else {
          cart.push({ title, price, imgSrc, quantity: 1 });
        }

        localStorage.setItem('cart', JSON.stringify(cart));
        alert(`${title} added to cart.`);
      }

      if (e.target.classList.contains("buy-now")) {
        const productEl = e.target.closest(".product");
        const title = productEl.querySelector(".name").innerText;
        const price = productEl.querySelector(".price").innerText;
        const imgSrc = productEl.querySelector("img").src;

        const buyNowItem = [{ title, price, imgSrc, quantity: 1 }];
        localStorage.setItem('cart', JSON.stringify(buyNowItem));
        window.location.href = 'proceedtocheckout.php';
      }
    });
  </script>

</body>
</html>
