<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Order Details - Foodzee</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #fff0f5;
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

    .form-container {
      max-width: 600px;
      margin: 50px auto;
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      margin-bottom: 30px;
      color: crimson;
    }

    label {
      display: block;
      margin-bottom: 8px;
      font-weight: bold;
    }

    input, textarea, select {
      width: 100%;
      padding: 12px;
      margin-bottom: 20px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 16px;
    }

    .btn {
      background-color: crimson;
      color: white;
      padding: 12px 20px;
      border: none;
      border-radius: 8px;
      font-size: 18px;
      cursor: pointer;
      width: 100%;
    }

    .btn:hover {
      background-color: darkred;
    }

    .thank-you {
      margin-top: 30px;
      text-align: center;
      font-size: 22px;
      font-weight: bold;
      color: green;
    }
  </style>
</head>
<body>
  <div class="navbar">𝓕𝓸𝓸𝓭𝓩𝓮𝓮 - Order Details</div>

  <div class="form-container">
    <h2>Enter Your Delivery Details</h2>
    <form id="orderForm">
      <label for="name">Full Name:</label>
      <input type="text" id="name" required>

      <label for="phone">Phone Number:</label>
      <input type="tel" id="phone" required>

      <label for="address">Delivery Address:</label>
      <textarea id="address" rows="3" required></textarea>

      <label for="payment">Payment Method:</label>
      <select id="payment" required>
        <option value="">--Select Payment Method--</option>
        <option value="Cash on Delivery">Cash on Delivery</option>
        <option value="UPI">UPI</option>
        <option value="Credit/Debit Card">Credit/Debit Card</option>
      </select>

      <button type="submit" class="btn">Finalize Order</button>
    </form>

    <div class="thank-you" id="thankYouMessage" style="display:none;">
      ✅ Thank you for your order! 😊
    </div>
  </div>

  <script>
    const form = document.getElementById("orderForm");
    const thankYou = document.getElementById("thankYouMessage");

    form.addEventListener("submit", function(event) {
      event.preventDefault(); // Stop form from reloading the page
      form.style.display = "none"; // Hide form
      thankYou.style.display = "block"; // Show thank you message
    });
  </script>
</body>
</html>