<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Checkout | FoodZee</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      background: linear-gradient(135deg, #f6f9fc, #e0f7fa);
      font-family: 'Segoe UI', sans-serif;
      display: flex;
      justify-content: center;
      align-items: flex-start;
      min-height: 100vh;
      padding: 40px 20px;
    }

    .checkout-box {
      background-color: #ffffff;
      padding: 30px;
      border-radius: 20px;
      box-shadow: 0 15px 25px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 600px;
    }

    h1, h2 {
      text-align: center;
      color: #00796b;
      margin-bottom: 20px;
    }

    .summary {
      background-color: #f0f4f8;
      padding: 20px;
      border-radius: 15px;
      margin-bottom: 25px;
    }

    .summary ul {
      list-style: none;
      padding: 0;
      margin: 0 0 10px 0;
    }

    .summary li {
      padding: 8px 0;
      border-bottom: 1px dashed #ccc;
    }

    .summary p {
      font-weight: bold;
      font-size: 18px;
      margin-top: 10px;
      color: #333;
    }

    input, textarea {
      width: 100%;
      padding: 14px 15px;
      margin-top: 10px;
      margin-bottom: 20px;
      border: none;
      border-radius: 10px;
      background: #f3f3f3;
      box-shadow: inset 3px 3px 6px #d1d1d1, inset -3px -3px 6px #ffffff;
      font-size: 16px;
    }

    input:focus, textarea:focus {
      outline: none;
      background: #e0f2f1;
    }

    button {
      width: 100%;
      padding: 15px;
      background: #00796b;
      color: white;
      font-size: 18px;
      font-weight: bold;
      border: none;
      border-radius: 12px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    button:hover {
      background: #004d40;
    }

    @media (max-width: 600px) {
      .checkout-box {
        padding: 20px;
      }

      input, textarea {
        font-size: 15px;
      }

      button {
        font-size: 16px;
      }
    }
  </style>
</head>
<body>

<div class="checkout-box">
  <h1>Checkout</h1>

  <div class="summary" id="order-summary">
    <h2>Order Summary</h2>
    <ul id="summary-list"></ul>
    <p id="total-checkout">Total: $0.00</p>
  </div>

  <h2>Shipping Info</h2>
  <input type="text" placeholder="Full Name" id="name" required />
  <input type="text" placeholder="Delivery Address" id="address" required />
  <input type="tel" placeholder="Phone Number" id="phone" required />
  <button onclick="placeOrder()">Place Order</button>
</div>

<script>
  const cart = JSON.parse(localStorage.getItem('cart')) || [];
  const summaryList = document.getElementById("summary-list");
  const totalDisplay = document.getElementById("total-checkout");
  let total = 0;

  cart.forEach(item => {
    const priceNum = parseFloat(item.price.replace('$', '')) * (item.quantity || 1);
    total += priceNum;
    const li = document.createElement("li");
    li.innerText = `${item.title} (x${item.quantity || 1}) - $${priceNum.toFixed(2)}`;
    summaryList.appendChild(li);
  });

  totalDisplay.innerText = `Total: $${total.toFixed(2)}`;

  function placeOrder() {
    const name = document.getElementById("name").value.trim();
    const address = document.getElementById("address").value.trim();
    const phone = document.getElementById("phone").value.trim();

    if (!name || !address || !phone) {
      alert("Please fill in all the fields.");
      return;
    }

    // Optionally save order to server here

    localStorage.removeItem("cart");
    alert(`Thanks, ${name}! Your order has been placed successfully.`);
    window.location.href = "shopping.php";
  }
</script>

</body>
</html>
