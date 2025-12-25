<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Contact Us - Foodzee</title>
  <link rel="stylesheet" href="styles.css" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
  <style>
    
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background-color: #fffaf0;
      color: #333;
      line-height: 1.6;
    }


    .navbar {
      position: sticky;
      top: 0;
      z-index: 999;
      background: linear-gradient(90deg, #f77f00, #d62828);
      padding: 1rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .logo {
      color: #fff;
      font-size: 1.8rem;
      font-weight: bold;
    }

    .nav-links {
      list-style: none;
      display: flex;
      gap: 1.5rem;
    }

    .nav-links a {
      color: white;
      text-decoration: none;
      font-weight: 500;
      transition: color 0.3s ease;
    }

    .nav-links a:hover,
    .nav-links .active {
      color: #ffe066;
    }

    .contact-hero {
      background: url('https://images.unsplash.com/photo-1586190848861-99aa4a171e90?auto=format&fit=crop&w=1470&q=80') center/cover no-repeat;
      height: 60vh;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      text-align: center;
      padding: 20px;
    }

    .hero-content h1 {
      font-size: 3rem;
      margin-bottom: 10px;
    }

    .hero-content p {
      font-size: 1.2rem;
    }

    .contact-section {
      padding: 60px 20px;
      max-width: 1200px;
      margin: auto;
    }

    .contact-box {
      display: flex;
      flex-wrap: wrap;
      gap: 40px;
      background: #fff;
      border-radius: 16px;
      padding: 40px;
      box-shadow: 0 12px 25px rgba(0, 0, 0, 0.1);
    }

    .contact-form {
      flex: 1 1 500px;
    }

    .contact-form h2 {
      color: #d62828;
      margin-bottom: 20px;
    }

    .form-group {
      margin-bottom: 15px;
    }

    .form-group label {
      display: block;
      margin-bottom: 6px;
      font-weight: 500;
    }

    .form-group input,
    .form-group textarea {
      width: 100%;
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-family: inherit;
      font-size: 1rem;
    }

    .btn {
      background-color: #f77f00;
      color: white;
      padding: 12px 25px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-weight: bold;
      transition: background-color 0.3s ease;
    }

    .btn:hover {
      background-color: #d62828;
    }

    .contact-info {
      flex: 1 1 300px;
    }

    .contact-info h3 {
      margin-bottom: 10px;
      color: #f77f00;
    }

    .contact-info p {
      font-size: 0.95rem;
      margin-bottom: 8px;
    }


    footer {
      text-align: center;
      padding: 20px;
      background-color: #222;
      color: #fff;
      font-size: 0.9rem;
    }

    @media (max-width: 768px) {
      .contact-box {
        flex-direction: column;
      }

      .nav-links {
        flex-direction: column;
        gap: 10px;
        align-items: flex-end;
      }
    }
  </style>
</head>
<body>

  <nav class="navbar">
    <div class="logo">Foodzee</div>
    <ul class="nav-links">
      <li><a href="mainpage.php">Home</a></li>
      <li><a href="menu.php">Menu</a></li
    </ul>
  </nav>


  <section class="contact-hero">
    <div class="hero-content">
      <h1>Contact Foodzee</h1>
      <p>We’re happy to assist you with your orders and more!</p>
    </div>
  </section>


  <section class="contact-section">
    <div class="contact-box">
      <form class="contact-form">
        <h2>Get in Touch</h2>
        <div class="form-group">
          <label for="name">Your Name</label>
          <input type="text" id="name" name="name" placeholder="e.g. Arjun Mehta" required>
        </div>
        <div class="form-group">
          <label for="email">Your Email</label>
          <input type="email" id="email" name="email" placeholder="arjun@example.com" required>
        </div>
        <div class="form-group">
          <label for="message">Message</label>
          <textarea id="message" name="message" rows="5" placeholder="How can we help?" required></textarea>
        </div>
        <button type="submit" class="btn">Send Message</button>
      </form>

      <div class="contact-info">
        <h3>Customer Support</h3>
        <p><strong>Email:</strong> support@foodzee.com</p>
        <p><strong>Phone:</strong> +91-98765-43210</p>
        <p><strong>Address:</strong> 123 Food Street, Hyderabad, India</p>
      </div>
    </div>
  </section>


  <footer>
    <p>&copy; 2025 Foodzee. All rights reserved.</p>
  </footer>

</body>
</html>