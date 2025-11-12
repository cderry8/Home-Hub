<?php
session_start();
require '../php/config/config.php'; // Ensure PDO connection is available
require '../vendor/autoload.php'; // Cloudinary SDK

use Cloudinary\Configuration\Configuration;
use Cloudinary\Api\Upload\UploadApi;

// Configure Cloudinary
Configuration::instance([
    'cloud' => [
        'cloud_name' => 'dqpsf32th',
        'api_key' => '388696283476797',
        'api_secret' => 'yIl2vpTfj9lokqfSCakI-fF3DBE'
    ],
    'url' => [
        'secure' => true
    ]
]);

// Function to upload an image to Cloudinary
function uploadImageToCloudinary($file)
{
    try {
        $upload = (new UploadApi())->upload($file, ["folder" => "apartment_images"]);
        return $upload['secure_url'];
    } catch (Exception $e) {
        return false;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize inputs
    $name = htmlspecialchars($_POST['name']);
    $price = filter_var($_POST['price'], FILTER_VALIDATE_FLOAT);
    $available = $_POST['available'] === 'yes' ? 1 : 0;
    $location = htmlspecialchars($_POST['location']);
    $rooms = filter_var($_POST['rooms'], FILTER_VALIDATE_INT);
    $bathrooms = filter_var($_POST['bathrooms'], FILTER_VALIDATE_INT);
    $kitchens = filter_var($_POST['kitchens'], FILTER_VALIDATE_INT);

    // Validate required fields
    if (!$price || !$rooms || !$bathrooms || !$kitchens) {
        $_SESSION['message'] = "Invalid input data!";
        $_SESSION['message_type'] = "danger";
        header("Location: index.php");
        exit();
    }

    // Upload Main Image
    if ($_FILES['mainImage']['error'] === 0) {
        $mainImageUrl = uploadImageToCloudinary($_FILES['mainImage']['tmp_name']);
        if (!$mainImageUrl) {
            $_SESSION['message'] = "Error uploading main image!";
            $_SESSION['message_type'] = "danger";
            header("Location: index.php");
            exit();
        }
    } else {
        $_SESSION['message'] = "Main image is required!";
        $_SESSION['message_type'] = "danger";
        header("Location: index.php");
        exit();
    }

    // Upload Other Images
    $otherImages = [];
    if (!empty($_FILES['otherImages']['name'][0])) {
        foreach ($_FILES['otherImages']['tmp_name'] as $file) {
            $uploadedUrl = uploadImageToCloudinary($file);
            if ($uploadedUrl) {
                $otherImages[] = $uploadedUrl;
            }
        }
    }
    $otherImagesJson = json_encode($otherImages);

    // Insert Data into Database using PDO
    try {
        $stmt = $pdo->prepare("INSERT INTO houses (name, price, available, location, rooms, bathrooms, kitchens, main_image, other_images) 
                               VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $price, $available, $location, $rooms, $bathrooms, $kitchens, $mainImageUrl, $otherImagesJson]);

        $_SESSION['message'] = "Apartment added successfully!";
        $_SESSION['message_type'] = "success";
    } catch (PDOException $e) {
        $_SESSION['message'] = "Error saving to database!";
        $_SESSION['message_type'] = "danger";
        error_log("Database Error: " . $e->getMessage()); // Log error for debugging
    }

    header("Location: room.php");
    exit();
}

$messages = [];
$unreadCount = 0;

// Fetch the unread messages from the database
$sql = "SELECT id, name, message, created_at FROM feedback WHERE status = 'unread' LIMIT 3";
$stmt = $pdo->query($sql);
if ($stmt->rowCount() > 0) {
  $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
  $unreadCount = count($messages);
}

// Mark the messages as read after being viewed
if (isset($_GET['view_message'])) {
  $message_id = $_GET['view_message'];
  $updateSQL = "UPDATE feedback SET status = 'read' WHERE id = :id";
  $updateStmt = $pdo->prepare($updateSQL);
  $updateStmt->bindParam(':id', $message_id, PDO::PARAM_INT);
  $updateStmt->execute();
  header("Location: home.php"); // Redirect back to clear the URL
  exit;
}

if (isset($_GET['logout']) && $_GET['logout'] == 'true') {
  // Destroy the session and redirect to login page
  session_unset();
  session_destroy();
  header("Location: login.php"); // Adjust this as per your login page
  exit();
}

// Example code for checking if the user is logged in (adjust this based on your logic)
if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit();
}

$messages = [];
$unreadCount = 0;

// Fetch the unread messages from the database
$sql = "SELECT id, name, message, created_at FROM feedback WHERE status = 'unread' LIMIT 3";
$stmt = $pdo->query($sql);
if ($stmt->rowCount() > 0) {
  $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
  $unreadCount = count($messages);
}

// Mark the messages as read after being viewed
if (isset($_GET['view_message'])) {
  $message_id = $_GET['view_message'];
  $updateSQL = "UPDATE feedback SET status = 'read' WHERE id = :id";
  $updateStmt = $pdo->prepare($updateSQL);
  $updateStmt->bindParam(':id', $message_id, PDO::PARAM_INT);
  $updateStmt->execute();
  header("Location: uploadapartment.php"); // Redirect back to clear the URL
  exit();
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Ikaze Admin</title>
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="assets/vendor/simple-datatables/style.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
    rel="stylesheet" />

  <link rel="stylesheet" type="text/css" href="vendors/styles/icon-font.min.css" />

  <link rel="stylesheet" type="text/css" href="src/plugins/datatables/css/responsive.bootstrap4.min.css" />
  <link href="assets/css/style.css" rel="stylesheet">

  <style>
    .container {
      background-color: #ffffff;
      border-radius: 10px;
      box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
      padding: 30px;
    }

    .form-group {
      margin-bottom: 20px;
    }

    input[type="text"],
    input[type="number"],
    input[type="file"],
    select {
      width: 100%;
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 4px;
      box-sizing: border-box;
      font-size: 16px;
    }

    .preview-img {
      width: 80px;
      height: 80px;
      object-fit: cover;
      margin-right: 10px;
      margin-bottom: 10px;
      border: 1px dashed #ddd;
      border-radius: 4px;
    }

    #dynamicInputs div {
      display: flex;
      flex-wrap: wrap;
      margin-top: 10px;
      padding: 10px;
      border: 1px dashed #ccc;
      border-radius: 4px;
      background-color: #f9f9f9;
      min-height: 100px;
    }

    #dynamicInputs img {
      height: 100%;
      width: 45%;
      object-fit: cover;
    }

    #mainImagePreview {
      width: 100%;
      height: 200px;
      margin-top: 10px;
      border: 1px solid #ccc;
      border-radius: 4px;
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
      background-color: #f9f9f9;
    }

    #mainImagePreview img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    button {
      width: 100%;
      padding: 12px;
      background-color: #007bff;
      color: white;
      border: none;
      border-radius: 4px;
      font-size: 16px;
      cursor: pointer;
      transition: background-color 0.3s;
    }

    button:hover {
      background-color: #0056b3;
    }

    .remove-btn {
      margin-left: 10px;
      color: red;
      cursor: pointer;
    }
  </style>
</head>

<body>

<header id="header" class="header fixed-top d-flex align-items-center">

<div class="d-flex align-items-center justify-content-between">
  <a href="home.php" class="logo d-flex align-items-center">
    <img src="assets/img/logo.png" alt="">
    <span class="d-none d-lg-block">Home Hub Admin</span>
  </a>
  <i class="bi bi-list toggle-sidebar-btn"></i>
</div>


<nav class="header-nav ms-auto">
  <ul class="d-flex align-items-center">

    <li class="nav-item d-block d-lg-none">
      <a class="nav-link nav-icon search-bar-toggle " href="#">
        <i class="bi bi-search"></i>
      </a>
    </li>

    <li class="nav-item dropdown">
      <a class="nav-link nav-icon" href="#" data-bs-toggle="dropdown">
        <i class="bi bi-chat-left-text"></i>
        <!-- Display dynamic count of unread messages -->
        <span class="badge bg-success badge-number"><?php echo $unreadCount; ?></span>
      </a>

      <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow messages">
        <li class="dropdown-header">
          You have <?php echo $unreadCount; ?> new messages
        </li>
        <li>
          <hr class="dropdown-divider">
        </li>

        <!-- Dynamically display each message -->
        <?php if ($unreadCount > 0): ?>
          <?php foreach ($messages as $message): ?>
            <li class="message-item">
              <a href="?view_message=<?php echo $message['id']; ?>">
                <img src="assets/img/messages-1.jpg" alt="" class="rounded-circle">
                <div>
                  <h4><?php echo htmlspecialchars($message['name']); ?></h4>
                  <p><?php echo substr(htmlspecialchars($message['message']), 0, 50) . '...'; ?></p>
                  <p><?php echo date('F j, Y, g:i a', strtotime($message['created_at'])); ?></p>
                </div>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>
          <?php endforeach; ?>
        <?php else: ?>
          <li class="message-item">
            <p>No new messages.</p>
          </li>
        <?php endif; ?>


      </ul>
    </li>

    <li class="nav-item dropdown pe-3">
          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <img src="assets/img/profile-img.jpg" alt="Profile" class="rounded-circle">
          </a>
          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            <li class="dropdown-header">
              <h6>Admin</h6>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>
            <!-- Logout Option -->
            <li>
              <a class="dropdown-item d-flex align-items-center" href="?logout=true">
                <i class="bi bi-box-arrow-right"></i> Logout
              </a>
            </li>
          </ul>
        </li>

  </ul>
</nav>

</header>
  <aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">




      <li class="nav-item">
        <a class="" href="home.php">
          <i class="bi bi-person"></i>
          <span>Apartment</span>
        </a>
      </li>


    </ul>

  </aside>
  <main id="main" class="main">
    <div class="pagetitle">
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.html">Home</a></li>
          <li class="breadcrumb-item active">Apartment</li>
          <li class="breadcrumb-item active">Edit Apartment</li>
        </ol>
      </nav>
    </div>

    <section class="section">
      <div class="container">
        <h2 class="mb-4">Upload Apartment Details</h2>
        <?php if (isset($_SESSION['message'])): ?>
          <div class="alert <?= $_SESSION['message_type'] ?>">
            <?= $_SESSION['message'] ?>
          </div>
          <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
        <?php endif; ?>
        <form id="rentalForm" action="uploadroom.php" method="post" enctype="multipart/form-data">
          <div class="form-group">
            <input type="file" id="mainImage" name="mainImage" accept="image/*" required>
            <div id="mainImagePreview"></div>
          </div>
          <div class="form-group">
            <input type="text" id="name" name="name" required placeholder="Property Name">
          </div>
          <div class="form-group">
            <input type="number" id="price" name="price" required placeholder="Price">
          </div>
          <div class="form-group">
            <select id="available" name="available">
              <option value="yes">Available</option>
              <option value="no">Not Available</option>
            </select>
          </div>
          <div class="form-group">
            <input type="text" id="location" name="location" required placeholder="Location">
          </div>
          <div class="form-group">
            <input type="number" id="rooms" name="rooms" min="0" required placeholder="Number of Rooms">
          </div>
          <div class="form-group">
            <input type="number" id="bathrooms" name="bathrooms" min="0" required placeholder="Number of Bathrooms">
          </div>
          <div class="form-group">
            <input type="number" id="kitchens" name="kitchens" min="0" required placeholder="Number of Kitchens">
          </div>
          <div class="form-group">
            <label for="numImages">Number of Other Images:</label>
            <input type="number" id="numImages" name="numImages" min="1" required style="margin-bottom:10px;">
            <button type="button" id="generateInputs">Generate Image Inputs</button>
          </div>
          <div id="dynamicInputs"></div>
          <button type="submit">Submit</button>
        </form>
      </div>
    </section>
  </main>

  <footer id="footer" class="footer">
    <div class="copyright">
      &copy; Copyright <strong><span>Ikaze</span></strong>. All Rights Reserved
    </div>
  </footer>

  <script>

    document.getElementById('mainImage').addEventListener('change', function (event) {
      const files = event.target.files;
      const imgPreviewContainer = document.getElementById('mainImagePreview');
      imgPreviewContainer.innerHTML = '';

      Array.from(files).forEach(file => {
        const reader = new FileReader();
        reader.onload = function (e) {
          const img = document.createElement('img');
          img.src = e.target.result;
          img.classList.add('preview-img');
          imgPreviewContainer.appendChild(img);
        };
        reader.readAsDataURL(file);
      });
    });


    document.getElementById('generateInputs').addEventListener('click', function () {
      const numImages = parseInt(document.getElementById('numImages').value);
      const dynamicInputsContainer = document.getElementById('dynamicInputs');
      dynamicInputsContainer.innerHTML = '';

      for (let i = 0; i < numImages; i++) {
        const inputDiv = document.createElement('div');
        const input = document.createElement('input');
        input.type = 'file';
        input.name = 'otherImages[]';
        input.accept = 'image/*';
        input.required = true;

        const preview = document.createElement('div');
        preview.id = `imagePreview${i}`;

        const removeBtn = document.createElement('span');
        removeBtn.classList.add('remove-btn');
        removeBtn.textContent = 'Remove';
        removeBtn.onclick = function () {
          inputDiv.remove();
        };

        input.addEventListener('change', function (event) {
          const files = event.target.files;
          const imgPreviewContainer = document.getElementById(`imagePreview${i}`);
          imgPreviewContainer.innerHTML = '';

          Array.from(files).forEach(file => {
            const reader = new FileReader();
            reader.onload = function (e) {
              const img = document.createElement('img');
              img.src = e.target.result;
              img.classList.add('preview-img');
              imgPreviewContainer.appendChild(img);
            };
            reader.readAsDataURL(file);
          });
        });

        inputDiv.appendChild(input);
        inputDiv.appendChild(preview);
        inputDiv.appendChild(removeBtn);
        dynamicInputsContainer.appendChild(inputDiv);
      }
    });
  </script>

  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/main.js"></script>

</body>

</html>