<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ikaze</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.14.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Monoton&display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />
    <link rel="stylesheet" href="assets/style/style.css">
</head>

<body>
    <header>
            <nav class="navbar" style="padding-left: 30px; padding-right: 30px;">
                <a class="logo" href="home.php">HOME<span>HUB</span></a>
                <input type="checkbox" id="check">
                <label for="check">
                    <i class="fas fa-bars" id="open"></i>
                    <i class="fas fa-times" id="close"></i>
                </label>
                <ul class="nav-list">
                    <li class="nav-item"><a href="home.php" class="nav-link">Home</a></li>
                    
                    <li class="nav-item"><a href="about.php" class="nav-link">About</a></li>
                    <li class="nav-item"><a href="contact.php" class="nav-link">Contact</a></li>
                    <li class="nav-item"><a href="apartments.php" class="nav-link">Apartments</a></li>
                    <li class="nav-item"><a href="apartments.php" class="nav-link book-btn">Book Now</a></li>
                </ul>


            </nav>
        </div>
        <div id="hero" class="hero">
            <div class="container">
                <div class="hero__text-box">
                    <h1 class="hero__text">
                        <span class="hero__text-top">Luxury</span>
                        <span class="hero__text-bottom">Comfort</span>
                    </h1>
                    <button class="btn btn-green">Book an Apartment</button>
                </div>
            </div>
        </div>
    </header>


    <main>
        <!-- INFO SECTION -->
        <section class="info">
            <div class="container">
                <div class="row">
                    <div class="col padding-right">
                        <p class="info-text text-green">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Minima
                            quia ipsum
                            ratione numquam
                            amet. Reprehenderit ratione doloremque, repudiandae pariatur sed similique.</p>
                        <p class="info-text text-green">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Minima
                            quia ipsum
                            ratione numquam
                            amet. Reprehenderit ratione doloremque, repudiandae pariatur sed similique.</p>
                    </div>
                    <div class="col image-group">
                        <img src="assets/images/blog-list-img-1.jpg" alt="image">
                        <img src="assets/images/blog-list-img-2.jpg" alt="image">
                    </div>
                </div>
            </div>
        </section>

        <!-- ROOMS SECTION -->
        <section class="rooms">
            <div class="container">
                <div class="row">
                    <div class="col padding-right">
                        <img src="assets/images/rooms.jpg" alt="image">
                    </div>
                    <div class="col">
                        <div class="text-box">
                            <h2 class="headline">Apartment</h2>
                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit.
                                Architecto enim mollitia
                                dolorum
                                necessitatibus vero sunt deleniti minus vel, non quasi?</p>
                            <button class="btn btn-green">Explore Now</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- TESTIMONIAL SECTION -->
        <section class="testimonials">
            <div class="container">
                <h2 class="heading-text">Customers Reviews</h2>
                <div class="slider">
                    <div class="slider-box">
                        <i class="fas fa-quote-left text-green"></i>
                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum
                            has
                            been the industry's standard dummy text ever.</p>
                        <div class="rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <img src="assets/images/user-1.jpg" alt="user">
                        <h3>Cyubahiro Derrick</h3>
                    </div>
                    <div class="slider-box">
                        <i class="fas fa-quote-left text-green"></i>
                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum
                            has
                            been the industry's standard dummy text ever.</p>
                        <div class="rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <img src="assets/images/user-2.jpg" alt="user">
                        <h3>Galvin Boris</h3>
                    </div>
                    <div class="slider-box">
                        <i class="fas fa-quote-left text-green"></i>
                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum
                            has
                            been the industry's standard dummy text ever.</p>
                        <div class="rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <img src="assets/images/user-3.jpg" alt="user">
                        <h3>Kwizera Caleb</h3>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- FOOTER SECTION -->
    <footer>
        <div class="container">
            <div class="back-to-top">
                <a href="#hero"><i class="fas fa-chevron-up"></i></a>
            </div>
            <div class="footer__content row">
                <div class="col-3">
                    <h4> <b>About</b></h4>
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Magnam unde accusantium sit repudiandae
                        incidunt quod eius recusandae blanditiis voluptates consectetur?</p>
                </div>
                <div class="col-3">
                    <h4> <b>Payment Methods</b> </h4>
                    <p>Pay any way you choose, we support all payment options</p>
                    <ul class="payment-methods">
                        <li>
                            <a href="#">
                                <i class="fab fa-paypal"></i>
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <i class="fab fa-cc-visa"></i>
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <i class="fab fa-cc-mastercard"></i>
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <i class="fab fa-apple-pay"></i>
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="col-3">
                    <h4>Get Social</h4>
                    <p>Follow us on social media and keep in touch with La Hotel.</p>
                    <ul class="social-icons">
                        <li>
                            <a href="#">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <i class="fab fa-twitter"></i>
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <i class="fab fa-instagram"></i>
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <i class="fab fa-tripadvisor"></i>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>



    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script type="text/javascript" src="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
    <script src="js/app.js"></script>
</body>

</html>