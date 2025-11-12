<?php
require_once('../php/config/config.php');

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid house ID.");
}

$house_id = $_GET['id'];
$query = "SELECT * FROM houses WHERE id = :id";
$stmt = $pdo->prepare($query);
$stmt->execute(['id' => $house_id]);
$house = $stmt->fetch();

if (!$house) {
    die("House not found.");
}

// Decode JSON images properly
$other_images = json_decode($house['other_images'], true);

if (!is_array($other_images)) {
    $other_images = []; // Ensure it's always an array
}



?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home hub</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.14.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Monoton&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style/style.css">
    <style>
        /* Basic styles for the modal */
        .modal {
            display: none; /* Hidden by default */
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.7);
            padding-top: 60px;
            z-index: 50;
        }

        .modal-content {
            background-color: white;
            
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            max-width: 500px;
            border-radius: 8px;
        }

        .close {
            color: black;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }

        .close:hover,
        .close:focus {
            color: darkgreen;
            text-decoration: none;
            cursor: pointer;
        }

        .modal input,
        .modal button {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid darkgreen;
            border-radius: 5px;
        }

        .modal button {
            background-color: darkgreen;
            color: white;
            cursor: pointer;
        }

        .modal button:hover {
            background-color: black;
        }
    </style>
</head>

<body>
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

    <div class="containerr">
        <div class="slider-container" id="imageSlider" >
            <button class="control-button prev">&larr;</button>
            <button class="control-button next" style="z-index: 10px;">&rarr;</button>
            <div class="slides">
            <?php foreach ($other_images as $image): ?>
                    <div class="slide"><img src="<?= htmlspecialchars(trim($image)) ?>" alt="House Image"></div>
                    
                <?php endforeach; ?>
            </div>
        </div>
        <div class="map-container">
        <iframe src="https://maps.google.com/maps?q=<?= urlencode($house['location']) ?>&t=&z=15&ie=UTF8&i
            wloc=&output=embed" frameborder="0" scrolling="no"></iframe>
            <div class="details">
                <div class="card">
                    <div class="card-body">
                        <p class="detail"><?= htmlspecialchars($house['location']) ?></p>
                        <p style="color: grey;">For more information about the House of the above mentioned house,
                            message me: +250791568677, to know more</p>
                        <div class="detail-row">
                            <div class="detail-item">
                                <i class="fas fa-bed"></i>
                                <span><?= htmlspecialchars($house['rooms']) ?>Rooms</span>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-bath"></i>
                                <span><?= htmlspecialchars($house['bathrooms']) ?> Bathrooms</span>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-utensils"></i>
                                <span><?= htmlspecialchars($house['kitchens']) ?> kitchens</span>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-ruler-combined"></i>
                                <span>180 m²</span>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-couch"></i>
                                <span>2 Living room</span>
                            </div>
                        </div>
                        <div class="make-deal">
                            <button class="btn btn-green" id="bookNowBtn" style="background-color: darkgreen; z-index: 0;" id="bookNowBtn">Book It</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Structure -->
    <div id="bookingModal" class="modal">
        <div class="modal-content">
            <span class="close" id="closeModal">&times;</span>
            <h2>Book Your Stay</h2>
            <form id="bookingForm">
                <input type="text" placeholder="Your Name" required>
                <input type="email" placeholder="Your Email" required>
                <input type="text" placeholder="Phone Number" required>
                <input type="date" placeholder="Check-in Date" required>
                <input type="date" placeholder="Check-out Date" required>
                <button type="submit">Confirm Booking</button>
            </form>
        </div>
    </div>




    <script>
        const slides = document.querySelectorAll(".slides .slide");
        const nextButton = document.querySelector(".next");
        const prevButton = document.querySelector(".prev");

        let currentIndex = 0;

        function updateSlider() {
            const totalSlides = slides.length;
            const slideWidth = 100 / totalSlides;
            document.querySelector(".slides").style.transform = `translateX(-${currentIndex * slideWidth}%)`;
        }

        nextButton.addEventListener("click", () => {
            currentIndex = (currentIndex + 1) % slides.length;
            updateSlider();
        });

        prevButton.addEventListener("click", () => {
            currentIndex = (currentIndex - 1 + slides.length) % slides.length;
            updateSlider();
        });

        setInterval(() => {
            currentIndex = (currentIndex + 1) % slides.length;
            updateSlider();
        }, 5000);

        updateSlider();

        // Modal Logic
        const modal = document.getElementById("bookingModal");
    const bookNowBtn = document.getElementById("bookNowBtn");
    const closeModal = document.getElementById("closeModal");
    const bookingForm = document.getElementById("bookingForm");

    // Owner's WhatsApp Number (Replace with actual number including country code)
    const ownerPhone = "250788592146"; // Example: +250791568677

    bookNowBtn.onclick = function () {
        modal.style.display = "block";
    };

    closeModal.onclick = function () {
        modal.style.display = "none";
    };

    window.onclick = function (event) {
        if (event.target === modal) {
            modal.style.display = "none";
        }
    };

    // Handle form submission
    bookingForm.addEventListener("submit", function (event) {
        event.preventDefault(); // Prevent form submission

        // Get form values
        const name = bookingForm.querySelector("input[placeholder='Your Name']").value;
        const email = bookingForm.querySelector("input[placeholder='Your Email']").value;
        const phone = bookingForm.querySelector("input[placeholder='Phone Number']").value;
        const checkIn = bookingForm.querySelector("input[placeholder='Check-in Date']").value;
        const checkOut = bookingForm.querySelector("input[placeholder='Check-out Date']").value;

        // Construct WhatsApp message
        const whatsappMessage = `Hello, I would like to book a stay at your property:
🏠 *Booking Details*:
- 👤 *Name:* ${name}
- 📧 *Email:* ${email}
- 📞 *Phone:* ${phone}
- 📅 *Check-in:* ${checkIn}
- 📅 *Check-out:* ${checkOut}`;

        // Encode message for URL
        const encodedMessage = encodeURIComponent(whatsappMessage);

        // Redirect to WhatsApp
        window.open(`https://api.whatsapp.com/send?phone=${ownerPhone}&text=${encodedMessage}`, "_blank");

        // Close the modal after submission
        modal.style.display = "none";
    });

        
    </script>



</body>

</html>
