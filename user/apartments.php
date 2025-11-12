<?php
// Include the database connection
require_once('../php/config/config.php');

// Define sorting options
$valid_sort_options = ['default', 'price', 'spacing']; // valid options for sorting
$sort_by = 'default'; // default sorting

// Get sort option from the request
if (isset($_GET['sort']) && in_array($_GET['sort'], $valid_sort_options)) {
    $sort_by = $_GET['sort'];
}

// Prepare SQL based on the selected sort option
switch ($sort_by) {
    case 'price':
        $order_by = 'ORDER BY price ASC'; // Sorting by price in ascending order
        break;
    case 'spacing':
        $order_by = 'ORDER BY rooms DESC'; // Sorting by number of rooms (more space) in descending order
        break;
    case 'default':
    default:
        $order_by = ''; // Default (no sorting)
        break;
}

// Fetch houses from the database with dynamic sorting
$query = "SELECT * FROM houses $order_by";


// Prepare the SQL statement
$stmt = $pdo->prepare($query);

// Execute the query
$stmt->execute();

// Fetch all results
$houses = $stmt->fetchAll();

// Optionally, handle pagination
$per_page = 6; // Number of items per page
$total_houses = count($houses); // Total number of houses
$total_pages = ceil($total_houses / $per_page); // Total pages for pagination

// Get the current page
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$page = ($page <= 0) ? 1 : $page;
$start = ($page - 1) * $per_page; // Start index for the query

// Modify query to include pagination (limit results)
$query .= " LIMIT $start, $per_page";

// Prepare and execute the query again for pagination
$stmt = $pdo->prepare($query);
$stmt->execute();
$houses = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ikaze</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.14.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Monoton&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style/style.css">
</head>

<body>
    <style>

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

    <!-- ROOMS LIST -->
    <section id="rooms-list" class="rooms-list">
        <div class="container container-medium">
            <div class="row row-2">
                <h2>Apartments</h2>
                <select id="sort-filter">
                    <option value="default" <?= ($sort_by === 'default') ? 'selected' : '' ?>>Default</option>
                    <option value="price" <?= ($sort_by === 'price') ? 'selected' : '' ?>>Sort by Price</option>
                    <option value="spacing" <?= ($sort_by === 'spacing') ? 'selected' : '' ?>>Sort by Spacing</option>
                </select>

            </div>
            <?php if (count($houses) > 0): ?>
                <?php foreach (array_chunk($houses, 3) as $row): ?>
                    <div class="row">
                        <?php foreach ($row as $house): ?>
                            <div class="col-2" style="">
                                <div class="room-image">
                                    <img src="<?php echo htmlspecialchars($house['main_image']); ?>" alt="room">
                                </div>
                                <div class="room-info">
                                <h4><?= htmlspecialchars(html_entity_decode($house['name'])) ?></h4>

                                    <h5 style="color: <?= ((int) $house['available'] === 1) ? 'green' : 'red' ?>; font-size:12px;">
                                        <?= ((int) $house['available'] === 1) ? 'Available' : 'Not Available' ?>
                                    </h5>
                                    <p class="price"><span>$<?= htmlspecialchars($house['price']) ?></span> / night</p>
                                    <a href="details.php?id=<?= $house['id'] ?>" style="border: none;">
                                        <button class="btn btn-green book-now" style="background-color: green;">More
                                            Details</button>
                                    </a>


                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No houses available.</p>
            <?php endif; ?>


        </div>
    </section>

    <!-- Modal -->
    <div id="modal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <div class="modal-body">
                <section id="booking-form" class="booking-form">
                    <div class="container">
                        <h2>Book Your Stay</h2>
                        <form action="#" method="post">
                            <div class="form-group">
                                <label for="name">Full Name:</label>
                                <input type="text" id="name" name="name" required>
                            </div>
                            <div class="form-group">
                                <label for="phone">Phone Number:</label>
                                <input type="tel" id="phone" name="phone" required>
                            </div>
                            <div class="form-group">
                                <label for="check-in">Check-In Date:</label>
                                <input type="date" id="check-in" name="check-in" required>
                            </div>
                            <div class="form-group">
                                <label for="check-out">Check-Out Date:</label>
                                <input type="date" id="check-out" name="check-out" required>
                            </div>
                            <div class="form-group">
                                <label for="rooms">Number of Rooms:</label>
                                <input type="number" id="rooms" name="rooms" min="1" required>
                            </div>
                            <div class="form-group">
                                <label for="message">Message (Optional):</label>
                                <textarea id="message" name="message" rows="4"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </form>
                    </div>
                </section>
            </div>
        </div>
    </div>
    </div>

    </div>
    </div>
    <!-- FOOTER SECTION -->
    <footer>
        <div class="container">
            <div class="back-to-top">
                <a href="#rooms-list"><i class="fas fa-chevron-up"></i></a>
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.20.0/jquery.validate.min.js"
        integrity="sha512-WMEKGZ7L5LWgaPeJtw9MBM4i5w5OSBlSjTjCtSnvFJGSVD26gE5+Td12qN5pvWXhuWaWcVwF++F7aqu9cvqP0A=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>

    <script>
        document.getElementById("sort-filter").addEventListener("change", function () {
            let selectedValue = this.value;
            window.location.href = "rooms.php?sort=" + selectedValue; // Reload with selected sorting option
        });
    </script>




    <script src="js/app.js"></script>
    <script src="../user/js_client/main.js"></script>
</body>

</html>