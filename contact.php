<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact Us - Travel Booking Website</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
    /* Background and color styling */
    body {
      background: linear-gradient(to right, darkblue, purple);
      color: white;
    }
    header, nav, footer {
      background: linear-gradient(to right, rgba(0, 0, 139, 0.9), rgba(128, 0, 128, 0.9));
    }
    /* Contact form styling */
    .contact-form {
      background: rgba(0, 0, 0, 0.3);
      padding: 20px;
      border-radius: 5px;
    }
    .contact-form input,
    .contact-form textarea {
      background-color: rgba(255,255,255,0.1);
      border: 1px solid rgba(255,255,255,0.3);
      color: white;
    }
    .contact-form label {
      font-weight: bold;
    }
    /* Default translucent button style */
button, .btn {
    background-color: rgba(255, 255, 255, 0.2); /* Light translucent background */
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease, border-color 0.3s ease, transform 0.2s ease; /* Smooth transition */
}

/* Hover effect */
button:hover, .btn:hover {
    background-color: rgba(255, 255, 255, 0.4); /* Slightly more opaque */
    border-color: white;
    transform: scale(1.05); /* Slight zoom effect */
}

/* Active effect when clicked */
button:active, .btn:active {
    background-color: rgba(255, 255, 255, 0.3); /* Slightly more opaque */
    border-color: white;
    transform: scale(1); /* Reset scale */
}

  </style>
</head>
<body>
  <!-- Header and Navigation -->
  <header class="text-center py-4">
    <h1>Contact Us</h1>
    <nav class="navbar navbar-expand-lg navbar-dark">
      <div class="container">
        <a class="navbar-brand" href="travel.html">Home</a>
        <a class="navbar-brand" href="searches.html">Search Results</a>
        <a class="navbar-brand active" href="contact.html">Contact</a>
      </div>
    </nav>
  </header>
  
  <!-- Main Content -->
  <main class="container my-5">
    <section class="contact-form">
      <h2 class="text-center">Get in Touch</h2>
      <form id="contactForm" method="post" action="#">
        <div class="form-group">
          <label for="name">Your Name:</label>
          <input type="text" class="form-control" id="name" placeholder="Enter your name" required>
        </div>
        <div class="form-group">
          <label for="email">Your Email:</label>
          <input type="email" class="form-control" id="email" placeholder="Enter your email" required>
        </div>
        <div class="form-group">
          <label for="subject">Subject:</label>
          <input type="text" class="form-control" id="subject" placeholder="Subject" required>
        </div>
        <div class="form-group">
          <label for="message">Your Message:</label>
          <textarea class="form-control" id="message" rows="5" placeholder="Type your message here..." required></textarea>
        </div>
        <button type="submit" class=".btn">Send Message</button>
      </form>
    </section>
    
    <section class="mt-5">
      <h3 class="text-center">Our Contact Information</h3>
      <p class="text-center">Email: support@travelbooking.com | Phone: +1 234 567 890</p>
      <p class="text-center">Address: 123 Travel Street, Wanderlust City, Dreamland</p>
    </section>
  </main>
  
  <!-- Footer -->
  <footer class="text-center py-4">
    <p>&copy; 2025 Travel Booking Website</p>
  </footer>
  
  <!-- jQuery and Bootstrap Scripts -->
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  
  <script>
    // Simple simulation for form submission; later, you can implement AJAX.
    document.getElementById('contactForm').addEventListener('submit', function(e) {
      e.preventDefault();
      alert('Thank you for contacting us! We will get back to you soon.');
    });
  </script>
</body>
</html>
