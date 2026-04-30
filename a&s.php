<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travel</title>
    <script>
        alert("Welcome to Travel! Explore the world in its finest form.");
    </script>
    <style>
        /* 1. Global Styles */
        body {
            font-family: 'Georgia', serif;
            margin: 0;
            padding: 0;
            line-height: 1.6;
            color: #2c3e50;
            background-color: #b8c6db;
        }

        /* 2. Professional Fixed Navbar */
        header {
            background: #1a2a6c;
            padding: 10px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            border-bottom: 3px solid #b8860b;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }

        .logo-design {
            display: flex;
            align-items: center;
            text-decoration: none;
        }

        .logo-circle {
            background: #f1c40f;
            color: #1a2a6c;
            width: 45px;
            height: 45px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 50%;
            font-weight: 900;
            font-size: 24px;
            margin-right: 12px;
            box-shadow: 0 0 15px rgba(241, 196, 15, 0.4);
            border: 2px solid #fff;
        }

        .logo-text {
            color: #fff;
            font-size: 26px;
            font-weight: bold;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .logo-text span {
            color: #f1c40f;
        }

        nav ul {
            list-style: none;
            display: flex;
        }

        nav ul li {
            margin-left: 25px;
        }

        nav ul li a {
            text-decoration: none;
            color: #fff;
            font-weight: 500;
            font-size: 13px;
            text-transform: uppercase;
        }

        nav ul li a:hover {
            color: #f1c40f;
        }

        .content-wrapper {
            padding-top: 100px;
        }

        /* 3. Slider Gallery */
        .slider-container {
            width: 90%;
            height: 500px;
            margin: 0 auto;
            overflow: hidden;
            border-radius: 25px;
            border: 6px solid #fff;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            position: relative; /* مهم لتموضع الأزرار */
        }

        .slider-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: none;
        }

        .prev, .next {
            cursor: pointer;
            position: absolute;
            top: 50%;
            width: auto;
            padding: 16px;
            margin-top: -22px;
            color: white;
            font-weight: bold;
            font-size: 20px;
            transition: 0.6s ease;
            border-radius: 5px;
            background-color: rgba(26, 42, 108, 0.6);
            border: none;
        }

        .next { right: 10px; }
        .prev { left: 10px; }

        .prev:hover, .next:hover {
            background-color: #b8860b;
        }

        /* 4. Sections Layout */
        section {
            padding: 50px 8%;
            margin: 20px auto;
            width: 80%;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 30px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.05);
            border-left: 8px solid #1a2a6c;
        }

        .section-title {
            text-align: center;
            margin-bottom: 40px;
            font-size: 2.5rem;
            color: #1a2a6c;
            padding-bottom: 10px;
        }
        /* تنسيقات الفقرات العامة داخل السكاشن */
        .section-intro-text {
            text-align: center;
            font-size: 1.2rem;
            font-style: italic;
            max-width: 800px;
            margin: 0 auto;
        }

        .essay-content {
            font-size: 1.15rem;
            color: #444;
            text-align: justify;
            max-width: 850px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .essay-paragraph {
            margin-bottom: 25px;
        }

        /* 5. Grid for Cards */
        .grid-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            width: 90%;
            margin: 0 auto;
        }

        .card {
            flex: 1 1 300px;
            max-width: 350px;
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            border: 1px solid #eee;
            text-align: center;
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .card h3 {
            color: #b8860b;
        }

        /* 6. Product Section Special Box */
        .product-box {
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            text-align: justify;
            border-left: 5px solid #b8860b;
        }

        /* 7. Testimonials */
        #testimonials-list {
            display: none;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            width: 100%;
            margin-top: 20px;
        }

        .btn-toggle {
            display: block;
            margin: 0 auto 30px;
            padding: 15px 45px;
            background: #1a2a6c;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-toggle:hover {
            background: #b8860b;
        }

        /* 8. Contact & Map */
        .contact-info {
            text-align: center;
            font-size: 1.2rem;
        }

        .map-container iframe {
            width: 100%;
            height: 450px;
            border: 0;
            border-radius: 20px;
        }

        /* 9. Footer */
        footer {
            background: #1a2a6c;
            color: white;
            text-align: center;
            padding: 50px;
            margin-top: 50px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            header { flex-direction: column; }
            nav ul { margin-top: 20px; }
            section { width: 90%; }
        }
    </style>
</head>

<body>

    <header>
        <div class="logo-design">
            <div class="logo-circle">T</div>
            <div class="logo-text">Tra<span>v</span>el</div>
        </div>
        <nav>
            <ul>
                <li><a href="login.php" onclick=" return confirmLogout(event)">Log out</a></li>
                <li><a href="a&s.php">home</a></li>
                <li><a href="proudect.php">product</a></li>
            </ul>
        </nav>
    </header>

    <div class="content-wrapper">

        <div id="gallery" class="slider-container">
            <img src="photo/photo1.jpg" class="slider-img" style="display: block;">
            <img src="photo/photo2.jpg" class="slider-img">
            <img src="photo/photo3.jpg" class="slider-img">
            <img src="photo/photo-1501785888041-af3ef285b470.jpeg" class="slider-img">

            <button class="prev" onclick="changeSlide(-1)">❮</button>
            <button class="next" onclick="changeSlide(1)">❯</button>
        </div>

        <section id="about">
            <h2 class="section-title">About Company</h2>
            <p class="section-intro-text">
                Travel is a world-leading organization dedicated to curating luxury journeys. We believe in excellence,
                privacy, and creating unforgettable memories for our exclusive clients.
            </p>
        </section>

        <section id="essay">
            <h2 class="section-title">The Art of Luxury Travel</h2>
            <div class="essay-content">
                <p class="essay-paragraph">
                    In an era where travel has become a common commodity, the true essence of a "journey" often gets
                    lost in the noise of standardized hotels. At <strong>Travel</strong>, we believe that luxury is not
                    just about expensive destinations; it is about the meticulous curation of experiences that resonate
                    with the soul.
                </p>
                <p class="essay-paragraph">
                    Our philosophy revolves around "The Seamless Passage." This means every step of your journey is
                    anticipated and crafted before you even think of it. From private aviation to heritage suites, our
                    products are designed for those who seek silence, privacy, and perfection.
                </p>
                <p>
                    The future of luxury travel lies in personalization. It is the ability to have a private dinner in a
                    hidden valley or a gallery viewing in Florence. We don't just provide a service; we create a legacy
                    of memories that stay with our clients forever.
                </p>
            </div>
        </section>

        <section id="news">
            <h2 class="section-title">Last News</h2>
            <div class="grid-container">
                <div class="card">
                    <h3>Summer 2026 Collection</h3>
                    <p>Our new Mediterranean cruise packages are now officially open for VIP members.</p>
                </div>
                <div class="card">
                    <h3>Global Award</h3>
                    <p>We are proud to be named "The Most Innovative Travel Agency of 2026".</p>
                </div>
            </div>
        </section>

        <section id="product">
            <h2 class="section-title">Our Product</h2>
            <div class="product-box">
                <p>Our flagship product is the "Elite Passage Membership." It is a comprehensive travel management
                    system that provides travelers with a dedicated 24/7 personal concierge, priority bookings at
                    five-star hotels worldwide, and access to private aviation services. We don't just sell travel; we
                    sell the luxury of time and the perfection of a seamless experience.</p>
            </div>
        </section>

        <section id="testimonials">
            <h2 class="section-title">Testimonials</h2>
            <button class="btn-toggle" onclick="toggleReviews()">View Customer Reviews</button>
            <div id="testimonials-list" class="grid-container">
                <div class="card"><p>"A flawless experience from start to finish."</p><strong>- Mark S.</strong></div>
                <div class="card"><p>"The most professional agency I've ever dealt with."</p><strong>- Elena R.</strong></div>
                <div class="card"><p>"Simply outstanding service and locations."</p><strong>- Sarah J.</strong></div>
                <div class="card"><p>"They turned our dream into a reality."</p><strong>- David W.</strong></div>
                <div class="card"><p>"Five stars are not enough for this team."</p><strong>- Sophia L.</strong></div>
            </div>
        </section>

        <section id="contact">
            <h2 class="section-title">Call Us</h2>
            <div class="contact-info">
                <p>📍 <strong>Main Headquarters:</strong> Royal Business Plaza, Floor 12, Zurich</p>
                <p>📞 <strong>Phone:</strong> +1 800 LUXURY TRAVEL</p>
                <p>✉️ <strong>Email:</strong> info@travel.com</p>
            </div>
        </section>

        <section id="map-section">
            <h2 class="section-title">Our Location</h2>
            <div class="map-container">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2624.9916256937595!2d2.292292615673894!3d48.85837007928746!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47e66e2964e34e2d%3A0x8ddca97ef0528D!2sEiffel%20Tower!5e0!3m2!1sen!2sfr!4v1713100000000!5m2!1sen!2sfr"
                    loading="lazy">
                </iframe>
            </div>
        </section>

        <footer>
            <p>&copy; 2026 Travel Organization | Redefining Luxury Travel</p>
        </footer>
    </div>

    <script>
        var sliderImages = document.querySelectorAll('.slider-img');
        var currentImageIndex = 0;

        function changeSlide(n) {
            currentImageIndex += n;
            if (currentImageIndex < 0) { currentImageIndex = sliderImages.length - 1; }
            else if (currentImageIndex >= sliderImages.length) { currentImageIndex = 0; }
            for (var i = 0; i < sliderImages.length; i++) {
                sliderImages[i].style.display = 'none';
            }
            sliderImages[currentImageIndex].style.display = 'block';
        }

        function startSlider() {
            setInterval(function () { changeSlide(1); }, 3500);
        }
        startSlider();

        function toggleReviews() {
            var list = document.getElementById('testimonials-list');
            var btn = document.querySelector('.btn-toggle');
            if (list.style.display === "none" || list.style.display === "") {
                list.style.display = "flex";
                btn.innerText = "Hide Customer Reviews";
            } else {
                list.style.display = "none";
                btn.innerText = "View Customer Reviews";
            }
        }
        function confirmLogout(event) {
    // إظهار نافذة التأكيد (الـ Window الثالثة)
    var response = confirm("Are you sure you want Logout?");

    if (response) {
        // إذا ضغط OK، بيكمل وبيروح لصفحة logout.php
        return true; 
    } else {
        // إذا ضغط Cancel، بيلغي الحدث وبيضل بالصفحة
        event.preventDefault();
        return false;
    }
}

    </script>
</body>
</html>