<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="style.css"> 
    <title>Foodzee Menu</title>
    <style>
        button {
            background-color: crimson;
            color: white;
            padding: 8px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }
        #image img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <div id="Menu">
        <h1 id="section">Menu</h1>

        <div id="menu_row">
            <div id="menu_col">
                <h2>Healthy foods</h2>
                <div class="box">
                    <div id="image">
                        <img src="images.jpeg">
                    </div>
                    <div>
                        <h3>Fruit Salad</h3>
                        <h4>$10</h4>
                        <button onclick="buyNow('Fruit Salad', '$10', 'images.jpeg')">Buy Now</button>
                    </div>
                </div>

                <hr>             
                <div class="box">
                    <div id="image">
                        <img src="greens.jpeg">
                    </div>
                    <div>
                        <h3>Greens</h3>
                        <h4>$20</h4>
                        <button onclick="buyNow('Greens', '$20', 'greens.jpeg')">Buy Now</button>
                    </div>
                </div>

                <hr> 
                <div class="box">
                    <div id="image">
                        <img src="breakfast3.jpeg">
                    </div>
                    <div>
                        <h3>Healthy Dish</h3>
                        <h4>$20</h4>
                        <button onclick="buyNow('Healthy Dish', '$20', 'breakfast3.jpeg')">Buy Now</button>
                    </div>
                </div>
            </div>

            <div id="menu_col">
                <h2>Non-veg items</h2>
                <div class="box">
                    <div id="image">
                        <img src="lunch1.jpg">
                    </div>
                    <div>
                        <h3>Chicken Biriyani</h3>
                        <h4>$20</h4>
                        <button onclick="buyNow('Chicken Biriyani', '$20', 'lunch1.jpg')">Buy Now</button>
                    </div>
                </div>

                <hr> 
                <div class="box">
                    <div id="image">
                        <img src="dinner2.jpg">
                    </div>
                    <div>
                        <h3>Barotta</h3>
                        <h4>$20</h4>
                        <button onclick="buyNow('Barotta', '$20', 'dinner2.jpg')">Buy Now</button>
                    </div>
                </div>

                <hr> 
                <div class="box">
                    <div id="image">
                        <img src="dinner3.webp">
                    </div>
                    <div>
                        <h3>Fish</h3>
                        <h4>$20</h4>
                        <button onclick="buyNow('Fish', '$20', 'dinner3.webp')">Buy Now</button>
                    </div>
                </div>
            </div>

            <div id="menu_col">
                <h2>Veg items</h2>
                <div class="box">
                    <div id="image">
                        <img src="image1.jpg">
                    </div>
                    <div>
                        <h3>Idli Vadai</h3>
                        <h4>$20</h4>
                        <button onclick="buyNow('Idli Vadai', '$20', 'image1.jpg')">Buy Now</button>
                    </div>
                </div>

                <hr> 
                <div class="box">
                    <div id="image">
                        <img src="puri.jpg">
                    </div>
                    <div>
                        <h3>Puri</h3>
                        <h4>$20</h4>
                        <button onclick="buyNow('Puri', '$20', 'puri.jpg')">Buy Now</button>
                    </div>
                </div>

                <hr> 
                <div class="box">
                    <div id="image">
                        <img src="chap.webp">
                    </div>
                    <div>
                        <h3>Non</h3>
                        <h4>$20</h4>
                        <button onclick="buyNow('Non', '$20', 'chap.webp')">Buy Now</button>
                    </div>
                </div>
            </div>

            <div id="menu_col">
                <h2>Fast Foods</h2>
                <div class="box">
                    <div id="image">
                        <img src="burger.webp">
                    </div>
                    <div>
                        <h3>Burger</h3>
                        <h4>$20</h4>
                        <button onclick="buyNow('Burger', '$20', 'burger.webp')">Buy Now</button>
                    </div>
                </div>

                <hr> 
                <div class="box">
                    <div id="image">
                        <img src="sandwich.jpeg">
                    </div>
                    <div>
                        <h3>Sandwich</h3>
                        <h4>$20</h4>
                        <button onclick="buyNow('Sandwich', '$20', 'sandwich.jpeg')">Buy Now</button>
                    </div>
                </div>

                <hr>
                <div class="box">
                    <div id="image">
                        <img src="lunch3.jpg">
                    </div>
                    <div>
                        <h3>Pizza</h3>
                        <h4>$20</h4>
                        <button onclick="buyNow('Pizza', '$20', 'lunch3.jpg')">Buy Now</button>
                    </div>
                </div>
            </div>

            <div id="menu_col">
                <h2>Dessert</h2>
                <div class="box">
                    <div id="image">
                        <img src="cake.avif">
                    </div>
                    <div>
                        <h3>Cake</h3>
                        <h4>$20</h4>
                        <button onclick="buyNow('Cake', '$20', 'cake.avif')">Buy Now</button>
                    </div>
                </div>

                <hr> 
                <div class="box">
                    <div id="image">
                        <img src="ice cream.jpeg">
                    </div>
                    <div>
                        <h3>Ice Cream</h3>
                        <h4>$20</h4>
                        <button onclick="buyNow('Ice Cream', '$20', 'ice cream.jpeg')">Buy Now</button>
                    </div>
                </div>

                <hr> 
                <div class="box">
                    <div id="image">
                        <img src="jamun.jpeg">
                    </div>
                    <div>
                        <h3>Jamun</h3>
                        <h4>$20</h4>
                        <button onclick="buyNow('Jamun', '$20', 'jamun.jpeg')">Buy Now</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <hr>
    <h1 id="p"> Get the Swiggy App now!</h1>
    <center><img src="qrcode.jpg" width="200" height="223"></center>

    <!-- JavaScript function -->
    <script>
        function buyNow(name, price, image) {
            const item = { name, price, image, quantity: 1 };
            localStorage.setItem("cart", JSON.stringify([item]));
            window.location.href = "checkoutforfood.php";
        }
    </script>
</body>
</html>
