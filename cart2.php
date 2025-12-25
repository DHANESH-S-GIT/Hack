<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Your Cart | Travel Essentials</title>
  <link rel="stylesheet" href="styles.css" />
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f1f5f9;
      margin: 0;
      padding: 0;
    }

    .navbar {
      background: #0f172a;
      padding: 15px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .logo {
      font-size: 24px;
      color: #ffffff;
      font-weight: bold;
    }

    .navbar ul {
      list-style: none;
      display: flex;
      gap: 20px;
      margin: 0;
      padding: 0;
    }

    .navbar ul li button {
      background: none;
      border: none;
      color: #ffffff;
      font-weight: 500;
      cursor: pointer;
      font-size: 16px;
    }

    .cart {
      padding: 60px 20px;
      max-width: 1100px;
      margin: auto;
      text-align: center;
    }

    .cart h1 {
      font-size: 40px;
      font-weight: 700;
      color: #1e293b;
      margin-bottom: 40px;
    }

    .cart-items {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 30px;
    }

    .cart-item {
      background: #ffffff;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      display: flex;
      width: 420px;
      padding: 20px;
      align-items: center;
      transition: transform 0.3s ease;
    }

    .cart-item:hover {
      transform: scale(1.03);
    }

    .cart-item img {
      width: 120px;
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    .item-details {
      flex-grow: 1;
      margin-left: 20px;
      text-align: left;
    }

    .item-details h3 {
      font-size: 20px;
      margin: 0 0 10px;
      color: #1e293b;
    }

    .item-details p {
      font-size: 16px;
      color: #475569;
      margin: 0 0 10px;
    }

    .item-details input {
      width: 60px;
      padding: 6px;
      font-size: 16px;
      border: 1px solid #cbd5e1;
      border-radius: 6px;
      margin-bottom: 10px;
    }

    .remove-btn {
      background: #ef4444;
      color: white;
      border: none;
      padding: 10px 16px;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 500;
      transition: background 0.3s ease;
    }

    .remove-btn:hover {
      background: #dc2626;
    }

    .cart-total {
      margin-top: 50px;
      text-align: center;
    }

    .cart-total h2 {
      font-size: 28px;
      color: #0f172a;
      margin-bottom: 20px;
    }

    .checkout-btn {
      background: #3b82f6;
      color: white;
      padding: 15px 30px;
      font-size: 18px;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      font-weight: bold;
      transition: background 0.3s ease;
    }

    .checkout-btn:hover {
      background: #2563eb;
    }

    @media (max-width: 600px) {
      .cart-item {
        flex-direction: column;
        text-align: center;
        width: 90%;
      }

      .item-details {
        margin-left: 0;
        margin-top: 15px;
      }
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
  <div class="logo">TRAVEL ESSENTIALS</div>
  <ul>
    <li><button onclick="location.href='mainpage.php'">Home</button></li>
    <li><button onclick="location.href='shopping.php'">Shop</button></li>
    <li><button onclick="location.href='cart2.php'">Cart</button></li>
  </ul>
</nav>

<!-- Cart Section -->
<section class="cart">
  <h1>Your Cart</h1>
  <div class="cart-items" id="cart-items"></div>

  <!-- Cart Total -->
  <div class="cart-total">
    <h2 id="total-price">Total: $0.00</h2>
    <button class="checkout-btn" onclick="location.href='proceedtocheckout.php'">Proceed to Checkout</button>
  </div>
</section>

<script>
  let cart = JSON.parse(localStorage.getItem("cart")) || [];
  const cartContainer = document.getElementById("cart-items");
  const totalDisplay = document.getElementById("total-price");

  function renderCart() {
    cartContainer.innerHTML = "";
    let total = 0;

    cart.forEach((item, index) => {
      const priceNum = parseFloat(item.price.replace('$', '')) || 0;
      const quantity = item.quantity || 1;
      total += priceNum * quantity;

      const cartItem = document.createElement("div");
      cartItem.className = "cart-item";
      cartItem.innerHTML = `
        <img src="${item.imgSrc}" alt="${item.title}">
        <div class="item-details">
          <h3>${item.title}</h3>
          <p>$${priceNum.toFixed(2)}</p>
          <input type="number" min="1" value="${quantity}" onchange="updateQuantity(${index}, this.value)">
          <br>
          <button class="remove-btn" onclick="removeItem(${index})">Remove</button>
        </div>
      `;
      cartContainer.appendChild(cartItem);
    });

    totalDisplay.innerText = `Total: $${total.toFixed(2)}`;
  }

  function updateQuantity(index, newQty) {
    newQty = parseInt(newQty);
    if (newQty > 0) {
      cart[index].quantity = newQty;
      localStorage.setItem("cart", JSON.stringify(cart));
      renderCart();
    }
  }

  function removeItem(index) {
    cart.splice(index, 1);
    localStorage.setItem("cart", JSON.stringify(cart));
    renderCart();
  }

  renderCart();
</script>

</body>
</html>
