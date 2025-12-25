<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Checkout - Foodzee</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #fff5f7;
      margin: 0;
      padding: 0;
    }

    .navbar {
      background: crimson;
      padding: 15px;
      color: white;
      text-align: center;
      font-size: 28px;
      font-weight: bold;
    }

    .checkout-container {
      max-width: 800px;
      margin: 40px auto;
      background-color: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    .checkout-item {
      display: flex;
      gap: 20px;
      align-items: center;
      border-bottom: 1px solid #ccc;
      padding-bottom: 20px;
    }

    .checkout-item img {
      width: 180px;
      height: 150px;
      object-fit: cover;
      border-radius: 10px;
    }

    .checkout-details h2 {
      margin: 0 0 10px 0;
      font-size: 24px;
    }

    .checkout-details p {
      font-size: 18px;
      margin: 4px 0;
    }

    .btn {
      display: inline-block;
      padding: 12px 20px;
      background-color: crimson;
      color: white;
      text-decoration: none;
      font-weight: bold;
      border: none;
      border-radius: 8px;
      font-size: 18px;
      margin-top: 30px;
      cursor: pointer;
    }

    .btn:hover {
      background-color: darkred;
    }

    .total-section {
      font-size: 20px;
      margin-top: 20px;
    }
  </style>
</head>
<body>
  <div class="navbar">𝓕𝓸𝓸𝓭𝓩𝓮𝓮 - Checkout</div>

  <div class="checkout-container" id="checkout">
    <!-- Item details will be inserted here via JavaScript -->
  </div>

  <script>
    // Load cart data from localStorage
    const cart = JSON.parse(localStorage.getItem("cart"));
    const checkout = document.getElementById("checkout");

    if (cart && cart.length > 0) {
      const item = cart[0]; // Single item from Buy Now
      const html = `
        <div class="checkout-item">
          <img src="${item.image}" alt="${item.name}">
          <div class="checkout-details">
            <h2>${item.name}</h2>
            <p>Price: ${item.price}</p>
            <p>Quantity: ${item.quantity}</p>
          </div>
        </div>
        <div class="total-section">
          Total: ${item.price}
        </div>
        <button class="btn" onclick="placeOrder()">Place Order</button>
      `;
      checkout.innerHTML = html;
    } else {
      checkout.innerHTML = "<p>No items found for checkout.</p>";
    }

    function placeOrder() {
      localStorage.removeItem("cart");
      window.location.href = "orderfood.php"; // ✅ Redirect to orderfood page
    }
  </script>
</body>
</html>
