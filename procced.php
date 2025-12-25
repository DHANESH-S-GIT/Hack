<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Checkout - ShopKart</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
      background-color: #f4f4f4;
      color: #333;
    }
    .container {
      max-width: 900px;
      margin: 40px auto;
      background-color: #fff;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      margin-bottom: 30px;
      color: #5b0e6e;
    }
    form {
      display: flex;
      flex-direction: column;
      gap: 20px;
    }
    label {
      font-weight: 600;
      margin-bottom: 5px;
    }
    input, select, textarea {
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 15px;
      width: 100%;
    }
    textarea {
      resize: vertical;
    }
    .section {
      margin-bottom: 30px;
    }
    .order-summary {
      background-color: #f9f9f9;
      padding: 15px;
      border: 1px solid #ddd;
      border-radius: 6px;
    }
    .order-summary h4 {
      margin-bottom: 10px;
      color: #333;
    }
    .order-summary p {
      margin: 8px 0;
    }
    .total {
      font-weight: bold;
      color: #000;
    }
    button {
      background-color: #5b0e6e;
      color: white;
      padding: 15px;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }
    button:hover {
      background-color: #3b074a;
    }
  </style>
</head>
<body>

  <div class="container">
    <h2>Proceed to Checkout</h2>

    <form>

      <!-- Shipping Details -->
      <div class="section">
        <h3>Shipping Address</h3>
        <label for="fullName">Full Name</label>
        <input type="text" id="fullName" required />

        <label for="address">Address</label>
        <textarea id="address" rows="3" required></textarea>

        <label for="city">City</label>
        <input type="text" id="city" required />

        <label for="zip">ZIP / Postal Code</label>
        <input type="text" id="zip" required />

        <label for="phone">Phone Number</label>
        <input type="tel" id="phone" required />
      </div>

      <!-- Payment Method -->
      <div class="section">
        <h3>Payment Method</h3>
        <select id="payment-method" required>
          <option value="">-- Select Payment Option --</option>
          <option value="cod">Cash on Delivery</option>
          <option value="credit">Credit/Debit Card</option>
          <option value="upi">UPI</option>
          <option value="netbanking">Net Banking</option>
        </select>
      </div>

      <!-- Order Summary -->
      <div class="section order-summary">
        <h4>Order Summary</h4>
        <p>Backpack - ₹1799</p>
        <p>Luggage - ₹2989</p>
        <p class="total">Total: ₹18,298</p>
      </div>

      <!-- Submit -->
      <button type="submit">Place Order</button>
    </form>
  </div>

</body>
</html>