<?php
include '../php/config/config.php';

$message = ''; // Initialize message variable

// Check if the form is submitted
if (isset($_POST['send_btn'])) {
    // Get form data
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $messageContent = trim($_POST['message']); // Changed variable name to avoid conflict with message variable

    // Sanitize the inputs to remove unwanted characters (e.g., HTML tags)
    $name = filter_var($name, FILTER_SANITIZE_STRING);
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);
    $messageContent = filter_var($messageContent, FILTER_SANITIZE_STRING);

    // Validate the inputs
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = '<p class="error-msg">Invalid email format</p>';
    } else {
        // Prepare the SQL query to insert data
        $sql = "INSERT INTO feedback (name, email, message) VALUES (:name, :email, :message)";

        // Use prepared statements to insert data securely
        try {
            // Prepare the statement
            $stmt = $pdo->prepare($sql);

            // Bind parameters
            $stmt->bindParam(':name', $name, PDO::PARAM_STR);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->bindParam(':message', $messageContent, PDO::PARAM_STR);

            // Execute the statement
            if ($stmt->execute()) {
                $message = '<p class="success-msg">Message sent successfully!</p>';
            } else {
                $message = '<p class="error-msg">Error occurred while sending the message.</p>';
            }
        } catch (PDOException $e) {
            error_log("Database Error: " . $e->getMessage());
            $message = '<p class="error-msg">Error occurred while processing your request.</p>';
        }
    }
}
?>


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
    <style>
         <style>
        /* Add styles for the success and error messages */
        .success-msg {
            color: green;
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            padding: 10px;
            margin-top: 20px;
            border-radius: 5px;
            text-align: center;
        }

        .error-msg {
            color: red;
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            padding: 10px;
            margin-top: 20px;
            border-radius: 5px;
            text-align: center;
        }
    </style>
    </style>

    <!-- NAVBAR -->
    <div class="container">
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

    <!-- CONTACT SECTION -->
    <section id="contact" class="contact">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div>
                        <h3>How Can We Help?</h3>
                        <p>Maecenas consectetur, diam nec posuere aliquam, libero sapien aliquet lacus, tempus cursus
                            odio dolor ac magna. Nam condimentum nulla et tortor ultrices.</p>
                    </div>
                    <div>
                        <h3>Address</h3>
                        <p>50, Balogun St,</p>
                        <p>Ikeja,</p>
                        <p>Lagos</p>
                    </div>
                    <div>
                        <h3>Reservations</h3>
                        <p>5050 5050 5050</p>
                        <p>5050 5050 5050</p>
                        <p>book@ikaze.com</p>
                    </div>
                </div>
                <div class="col">
                    <form action="contact.php" method="POST">
                        <input type="text" placeholder="Name" name="name" required>
                        <input type="email" placeholder="Email Address" name="email" required>
                        <textarea rows="4" cols="50" placeholder="Your Message" name="message" required></textarea>
                        <button type="submit" class="btn btn-white" name="send_btn">Send</button>
                    </form>

                    <!-- Display the success/error message here -->
                    <?php if ($message): ?>
                        <div class="message-container">
                            <?php echo $message; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
    <!-- FOOTER SECTION -->
    <footer>
        <div class="container">
            <div class="back-to-top">
                <a href="#contact"><i class="fas fa-chevron-up"></i></a>
            </div>
            <div class="footer__content row">
                <div class="col-3">
                    <h4>About</h4>
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Magnam unde accusantium sit repudiandae
                        incidunt quod eius recusandae blanditiis voluptates consectetur?</p>
                </div>
                <div class="col-3">
                    <h4>Payment Methods</h4>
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

    <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.20.0/jquery.validate.min.js" integrity="sha512-WMEKGZ7L5LWgaPeJtw9MBM4i5w5OSBlSjTjCtSnvFJGSVD26gE5+Td12qN5pvWXhuWaWcVwF++F7aqu9cvqP0A==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>

    <script src="js_client/main.js"></script>
</body>

</html>