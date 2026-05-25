<?php
session_start();
include("config.php");

// Check login
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// Get user details
$name = $_SESSION['user'];

$query = mysqli_query($conn, "SELECT * FROM users WHERE name='$name'");
$user = mysqli_fetch_assoc($query);

$firstLetter = strtoupper(substr($user['name'], 0, 1));
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlyRoute - Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <style>
        /* Profile Avatar */
        .profile {
            position: relative;
            display: inline-block;
            cursor: pointer;
        }

        .avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: linear-gradient(135deg, #ff8c00, #ff3c00);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 18px;
        }

        /* Dropdown */


        .profile:hover .dropdown {
            display: block;
        }

        .dropdown p {
            font-size: 14px;
            margin: 5px 0;
            color: #333;
        }

        .dropdown hr {
            margin: 10px 0;
        }

        /* Dropdown buttons */
        .dropdown a {
            display: block;
            padding: 8px;
            text-decoration: none;
            color: #333;
            border-radius: 5px;
            transition: 0.3s;
        }

        .dropdown a:hover {
            background: #f2f2f2;
        }

        /* Logout red */
        .logout {
            color: red;
        }

        .nav__right {
            display: flex;
            align-items: flex-end;
            justify-content: flex-end;
            flex: 1;
            position: relative;
            right: -200px;
        }

        /* Ensure nav is above everything */
        nav {
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 999999;
        }

        .profile {
            position: relative;
            left: 30px;
        }

        /* Dropdown */
        .dropdown {
            position: absolute;
            top: 60px;
            right: 0;
            width: 260px;

            /* Glass Effect */
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);

            border-radius: 15px;
            padding: 18px;

            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);

            display: none;
            z-index: 999999;

            /* Animation */
            opacity: 0;
            transform: translateY(15px) scale(0.95);
            transition: all 0.3s ease;
        }

        /* Show dropdown with animation */
        .profile:hover .dropdown {
            display: block;
            opacity: 1;
            transform: translateY(0) scale(1);
        }

        .dropdown p {
            margin: 5px 0;
            font-size: 14px;
            color: #333;
        }

        .dropdown p:first-child {
            font-size: 16px;
            font-weight: bold;
            color: #111;
        }

        .dropdown hr {
            margin: 12px 0;
            border: none;
            height: 1px;
            background: linear-gradient(to right, transparent, #ccc, transparent);
        }

        .dropdown a {
            display: flex;
            align-items: center;
            gap: 10px;

            padding: 10px;
            border-radius: 8px;

            text-decoration: none;
            color: #333;
            font-size: 14px;

            transition: all 0.3s ease;
        }

        /* Hover effect */
        .dropdown a:hover {
            background: linear-gradient(135deg, #ff8c00, #ff3c00);
            color: white;
            transform: translateX(5px);
        }

        .logout {
            color: #ff3c00;
            font-weight: 600;
        }

        .logout:hover {
            background: #ff3c00;
            color: white;
        }
    </style>
    <link rel="stylesheet" href="profileStyle.css" />
</head>

<body>

    <!-- NAVIGATION -->
    <nav>
        <div class="nav__header">
            <div class="nav__logo">
                <a href="userProfile.php" class="logo">FlyRoute</a>
            </div>
        </div>

        <ul class="nav__links">
            <li><a href="#home">HOME</a></li>
            <li><a href="#about">ABOUT</a></li>
            <li><a href="#tour">TOUR</a></li>
            <li><a href="#package">PACKAGE</a></li>
            <li><a href="contact.php">CONTACT</a></li>
            <li><a href="book.php">BOOK TRIP</a></li>
        </ul>
        
        <div class="nav__right">
            <div class="nav__btns">
            <a href="search.php" class="btn">🔍 Search Flights</a>
        </div>
            <div class="profile">
                <div class="avatar"><?php echo $firstLetter; ?></div>

                <div class="dropdown">
                    <p><strong><?php echo $user['name']; ?></strong></p>
                    <p><?php echo $user['email']; ?></p>
                    <p><?php echo $user['phone']; ?></p>

                    <hr>

                    <a href="myBookings.php">📄 Booking Details</a>
                    <a href="logout.php" class="logout">🚪 Logout</a>
                </div>
            </div>
        </div>
        
    </nav>

    <!-- HEADER -->
    <header id="home">
        <div class="header__container">
            <div class="header__content">
                <p>ELEVATE YOUR TRAVEL JOURNEY</p>
                <h1>Experience The Magic Of Flight!</h1>
                <div class="header__btns">
                    <a href="book.php" class="btn" style="color: white;">Book A Trip Now</a>
                    <a href="book.php">
                        <span><i class="ri-play-circle-fill"></i></span>
                    </a>
                </div>
            </div>
            <div class="header__image">
                <img src="assets/header.png" alt="header" style="z-index: 1;" />
            </div>
        </div>
    </header>

    <!-- POPULAR DESTINATIONS -->
    <section class="section__container destination__container" id="about">
        <h2 class="section__header">Popular Destination</h2>
        <p class="section__description">
            Discover the Most Loved Destinations Around the Globe
        </p>
        <div class="destination__grid">
            <div class="destination__card">
                <img src="assets/destination-1.jpg" alt="destination" />
                <div class="destination__card__details">
                    <div>
                        <h4>Tradition and Futurism</h4>
                        <p>New York City, USA</p>
                    </div>
                    <div class="destination__rating">
                        <span><i class="ri-star-fill"></i></span> 4.7
                    </div>
                </div>
            </div>
            <div class="destination__card">
                <img src="assets/destination-2.jpg" alt="destination" />
                <div class="destination__card__details">
                    <div>
                        <h4>The City of Lights</h4>
                        <p>Paris, France</p>
                    </div>
                    <div class="destination__rating">
                        <span><i class="ri-star-fill"></i></span> 4.5
                    </div>
                </div>
            </div>
            <div class="destination__card">
                <img src="assets/destination-3.jpg" alt="destination" />
                <div class="destination__card__details">
                    <div>
                        <h4>Island of the Gods</h4>
                        <p>Bali, Indonesia</p>
                    </div>
                    <div class="destination__rating">
                        <span><i class="ri-star-fill"></i></span> 4.8
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- JOURNEY SECTION -->
    <section class="section__container journey__container" id="tour">
        <h2 class="section__header">Journey To The Sky Made Simple!</h2>
        <p class="section__description">
            Effortless Planning for Your Next Adventure
        </p>
        <div class="journey__grid">
            <div class="journey__card">
                <div class="journey__card__bg">
                    <span><i class="ri-bookmark-3-line"></i></span>
                    <h4>Seamless Booking Process</h4>
                </div>
                <div class="journey__card__content">
                    <span><i class="ri-bookmark-3-line"></i></span>
                    <h4>Easy Reservations, One Click Away</h4>
                    <p>
                        From flights and accommodations to activities and transfers, everything you need is available at your fingertips, making travel planning effortless.
                    </p>
                </div>
            </div>
            <div class="journey__card">
                <div class="journey__card__bg">
                    <span><i class="ri-landscape-fill"></i></span>
                    <h4>Tailored Itineraries</h4>
                </div>
                <div class="journey__card__content">
                    <span><i class="ri-landscape-fill"></i></span>
                    <h4>Customized Plans Just for You</h4>
                    <p>
                        Enjoy personalized travel plans designed to match your preferences and interests. Whether you seek adventure or cultural immersion, our tailored itineraries ensure your journey is uniquely yours.
                    </p>
                </div>
            </div>
            <div class="journey__card">
                <div class="journey__card__bg">
                    <span><i class="ri-map-2-line"></i></span>
                    <h4>Expert Local Insights</h4>
                </div>
                <div class="journey__card__content">
                    <span><i class="ri-map-2-line"></i></span>
                    <h4>Insider Tips and Recommendations</h4>
                    <p>
                        We provide curated recommendations for dining, sightseeing, and hidden gems, so you can experience each destination like a local.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- SHOWCASE/PACKAGE -->
    <section class="section__container showcase__container" id="package">
        <div class="showcase__image">
            <img src="assets/showcase.jpg" alt="showcase" />
        </div>
        <div class="showcase__content">
            <h4>UNLEASH WANDERLUST WITH SKYWINGS</h4>
            <p>
                Embark on a journey like no other with Skywings, where your travel dreams come to life. Our mission is to inspire and facilitate your adventures, whether you seek the vibrant energy of bustling cityscapes, the serene beauty of pristine beaches, or the
                captivating history of ancient landmarks. At Skywings, we provide expertly curated destinations and personalized itineraries, ensuring that every trip is tailored to your unique preferences. Discover hidden gems, immerse yourself in diverse
                cultures, and create unforgettable memories that will last a lifetime.
            </p>
            <p>
                With Skywings as your ultimate travel companion, exploring the wonders of the world has never been easier. Our insider tips and local insights give you the tools to navigate new places with confidence and excitement. From the moment you start planning
                to the day you return home, we are dedicated to making your travel experience seamless and enriching.
            </p>
            <div class="showcase__btn">
                <a href="book.php" class="btn">
                    Book A Flight Now
                    <span><i class="ri-arrow-right-line"></i></span>
                </a>
            </div>
        </div>
    </section>

    <!-- BANNER STATS -->
    <section class="section__container banner__container">
        <div class="banner__card">
            <h4>10+</h4>
            <p>Years Experience</p>
        </div>
        <div class="banner__card">
            <h4>12K</h4>
            <p>Happy Clients</p>
        </div>
        <div class="banner__card">
            <h4>4.8</h4>
            <p>Overall Ratings</p>
        </div>
    </section>

    <!-- DISCOVER SECTION -->
    <section class="section__container discover__container">
        <h2 class="section__header">Discover The World From Above</h2>
        <p class="section__description">
            Experience Breathtaking Views and Unique Perspectives
        </p>
        <div class="discover__grid">
            <div class="discover__card">
                <span><i class="ri-camera-lens-line"></i></span>
                <h4>Aerial Cityscapes</h4>
                <p>
                    Witness the architectural marvels and bustling streets from bird's-eye view, offering a unique perspective.
                </p>
            </div>
            <div class="discover__card">
                <span><i class="ri-ship-line"></i></span>
                <h4>Coastal Wonders</h4>
                <p>
                    Fly over pristine coastlines and turquoise waters, revealing hidden coves and vibrant coral reefs.
                </p>
            </div>
            <div class="discover__card">
                <span><i class="ri-landscape-line"></i></span>
                <h4>Historic Landmarks</h4>
                <p>
                    Observe the grandeur of ancient castles and other significant sites in a way that ground tours can't offer.
                </p>
            </div>
        </div>
    </section>

    <!-- CLIENT TESTIMONIALS -->
    <section class="section__container client__container">
        <h2 class="section__header">Loved By Over Thousand Travelers</h2>
        <p class="section__description">
            Discover the stories of wanderlust and cherished memories through the eyes of our valued clients.
        </p>
        <!-- Slider main container -->
        <div class="swiper">
            <!-- Additional required wrapper -->
            <div class="swiper-wrapper">
                <!-- Slides -->
                <div class="swiper-slide">
                    <div class="client__card">
                        <div class="client__content">
                            <div class="client__rating">
                                <span><i class="ri-star-fill"></i></span>
                                <span><i class="ri-star-fill"></i></span>
                                <span><i class="ri-star-fill"></i></span>
                                <span><i class="ri-star-fill"></i></span>
                                <span><i class="ri-star-fill"></i></span>
                            </div>
                            <p>
                                Skywings has completely transformed my travel experience. From finding hidden gems in bustling cities to discovering serene retreats off the beaten path, every detail was thoughtfully arranged. I can't recommend Skywings enough for anyone looking to elevate
                                their travel experience!
                            </p>
                        </div>
                        <div class="client__details">
                            <img src="assets/client-1.jpg" alt="client" />
                            <div>
                                <h4>John Adams</h4>
                                <h5>Travel Blogger</h5>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="client__card">
                        <div class="client__content">
                            <div class="client__rating">
                                <span><i class="ri-star-fill"></i></span>
                                <span><i class="ri-star-fill"></i></span>
                                <span><i class="ri-star-fill"></i></span>
                                <span><i class="ri-star-fill"></i></span>
                                <span><i class="ri-star-fill"></i></span>
                            </div>
                            <p>
                                My recent adventure with Skywings was nothing short of spectacular. The personalized itineraries and recommendations they provided led me to extraordinary locations that I would never have found on my own. I'm already planning my next adventure with them!
                            </p>
                        </div>
                        <div class="client__details">
                            <img src="assets/client-2.jpg" alt="client" />
                            <div>
                                <h4>Emily Thompson</h4>
                                <h5>Adventure Enthusiast</h5>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="client__card">
                        <div class="client__content">
                            <div class="client__rating">
                                <span><i class="ri-star-fill"></i></span>
                                <span><i class="ri-star-fill"></i></span>
                                <span><i class="ri-star-fill"></i></span>
                                <span><i class="ri-star-fill"></i></span>
                                <span><i class="ri-star-fill"></i></span>
                            </div>
                            <p>
                                Skywings offered a transformative experience for my research into historical landmarks. The unique aerial perspectives provided a new level of appreciation and insight into the sites I studied. I highly recommend their services to fellow historians and
                                cultural enthusiasts.
                            </p>
                        </div>
                        <div class="client__details">
                            <img src="assets/client-3.jpg" alt="client" />
                            <div>
                                <h4>Sarah Lee</h4>
                                <h5>Cultural Historian</h5>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="client__card">
                        <div class="client__content">
                            <div class="client__rating">
                                <span><i class="ri-star-fill"></i></span>
                                <span><i class="ri-star-fill"></i></span>
                                <span><i class="ri-star-fill"></i></span>
                                <span><i class="ri-star-fill"></i></span>
                                <span><i class="ri-star-fill"></i></span>
                            </div>
                            <p>
                                Finding a balance between work and travel can be challenging, but Skywings made it effortless. Their efficient planning and excellent recommendations helped me maximize my downtime and enjoy every moment of my trip. I look forward to working with them
                                again on future travels.
                            </p>
                        </div>
                        <div class="client__details">
                            <img src="assets/client-4.jpg" alt="client" />
                            <div>
                                <h4>David Patel</h4>
                                <h5>Business Executive</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer id="contact">
        <div class="section__container footer__container">
            <div class="footer__col">
                <div class="footer__logo">
                    <a href="index.html" class="logo">FlyRoute</a>
                </div>
                <p>
                    Explore the world with ease and excitement through our comprehensive travel platform. Your journey begins here, where seamless planning meets unforgettable experiences.
                </p>
                <ul class="footer__socials">
                    <li><a href="#"><i class="ri-facebook-fill"></i></a></li>
                    <li><a href="#"><i class="ri-instagram-line"></i></a></li>
                    <li><a href="#"><i class="ri-youtube-line"></i></a></li>
                </ul>
            </div>
            <div class="footer__col">
                <h4>Quick Links</h4>
                <ul class="footer__links">
                    <li><a href="index.html">Home</a></li>
                    <li><a href="book.php">Book Trip</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </div>
            <div class="footer__col">
                <h4>Contact Us</h4>
                <ul class="footer__links">
                    <li>
                        <a href="tel:+918521121111">
                            <span><i class="ri-phone-fill"></i></span> +91 1234567890
                        </a>
                    </li>
                    <li>
                        <a href="mailto:info@skywings.com">
                            <span><i class="ri-record-mail-line"></i></span> flight@gmail.com
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <span><i class="ri-map-pin-2-fill"></i></span> Jalgaon, India
                        </a>
                    </li>
                </ul>
            </div>
            <div class="footer__col">
                <h4>Subscribe</h4>
                <form action="subscribe.php" method="POST">
                    <input type="email" name="email" placeholder="Enter your email" required />
                    <button type="submit" class="btn">Subscribe</button>
                </form>
            </div>
        </div>
        <div class="footer__bar">
            Copyright © 2026 Skywings. All rights reserved.
        </div>
    </footer>

    <!-- SCRIPTS -->
    <script src="https://unpkg.com/scrollreveal"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="main.js"></script>

</body>

</html>