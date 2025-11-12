<?php
include '../php/config/config.php';
require '../php/config/config.php';
require '../vendor/autoload.php';

use Cloudinary\Configuration\Configuration;
use Cloudinary\Api\Upload\UploadApi;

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

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_id'])) {
  // Get the delete ID from the form submission
  $deleteId = $_POST['delete_id'];

  // Prepare and execute the delete query
  $stmt = $pdo->prepare("DELETE FROM houses WHERE id = ?");
  $stmt->execute([$deleteId]);

  // Optional: Set a session message to indicate successful deletion
  $_SESSION['message'] = "Apartment deleted successfully!";
  
  // Redirect back to the main page (you can change this to redirect to any page you want)
  header("Location: home.php"); // Redirect to the page that lists the houses
  exit();
}




$sql = "SELECT * FROM houses ORDER BY id DESC";
$stmt = $pdo->query($sql);
$houses = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
  header("Location: manageapartment.php"); // Redirect back to clear the URL
  exit();
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Ikaze Admin</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link
    href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i"
    rel="stylesheet">

  <!-- Vendor CSS Files -->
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
    .dropdown-toggle::after {
      display: none;
    }

    .main-img {
      width: 125px;
      height: 68px;
    }

    .main-img img {
      object-fit: cover;
      height: 100%;
      width: 100%;
    }

    textarea.form-control {
      height: auto;
      min-height: 100px;
    }

    .btn-primary {
      height: 50px;
      border-radius: 8px;
      font-size: 18px;
      padding: 10px 30px;
      margin-top: 20px;
    }

    .btn-primary:hover {
      background-color: #007bff;
    }

    input,
    textarea {
      margin-bottom: 40px;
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

    input[type="file"] {
      padding: 5px;
      margin-bottom: 10px;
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

    #mainImagePreview {
      width: 100%;
      height: 200px;
      margin-top: 10px;
      border: 1px solid #ccc;
      border-radius: 4px;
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

    #imagePreview {
      display: flex;
      flex-wrap: wrap;
      margin-top: 10px;
      padding: 10px;
      border: 1px dashed #ccc;
      border-radius: 4px;
      background-color: #f9f9f9;
      min-height: 100px;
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

    .modal-content {
      max-width: 600px;
      margin: auto;
      padding: 20px;
      border-radius: 10px;
    }

    .register-container {
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .register-content {
      width: 100%;
    }

    h2 {
      font-size: 24px;
      text-align: center;
      margin-bottom: 20px;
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
      <h1>Apartment Management</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="home.php">Home</a></li>
          <li class="breadcrumb-item">Apartment</li>
          <li class="breadcrumb-item active">Management</li>
        </ol>
      </nav>
    </div>

    <section class="user">
      <div class="container">
        <div class="row">
          <div class="col-lg-12">

            <div class="main-container">
              <div class="pd-ltr-20 xs-pd-20-10">
                <div class="min-height-200px">
                  <div class="card-box mb-30">
                    <div class="pd-20">


                      <div class="pb-20">
                        <table class="data-table table stripe hover nowrap">
                          <thead>
                            <tr>
                              <th class="table-plus datatable-nosort">Img</th>
                              <th>Name</th>
                              <th>Price</th>
                              <th>Available</th>
                              <th>Location</th>
                              <th>Rooms</th>
                              <th>Bathroom</th>
                              <th>Kitchen</th>
                              <th class="datatable-nosort">Action</th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php foreach ($houses as $house): ?>
                              <tr>
                                <td class="main-img"><img src="<?= htmlspecialchars($house['main_image']); ?>"
                                    alt="House"></td>
                                <td><?= htmlspecialchars(html_entity_decode($house['name'])) ?></td>
                                <td>$<?= htmlspecialchars($house['price']); ?></td>
                                <td style="color: <?= $house['available'] ? 'green' : 'red' ?>;">
                                  <?= $house['available'] ? 'Available' : 'Not Available'; ?>
                                </td>
                                <td><?= htmlspecialchars($house['location']); ?></td>
                                <td><?= htmlspecialchars($house['rooms']); ?></td>
                                <td><?= htmlspecialchars($house['bathrooms']); ?></td>
                                <td><?= htmlspecialchars($house['kitchens']); ?></td>
                                <td>
                                  <div class="dropdown">
                                    <a class="btn btn-link font-24 p-0 dropdown-toggle" href="#" role="button"
                                      data-toggle="dropdown">
                                      <i class="dw dw-more"></i>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-right">
                                    <a href="edit.php?id=<?php echo $house['id']; ?>" class="dropdown-item"><i class="bi bi-pencil"></i> Edit</a>

                                    <form method="post" style="display:inline;">
    <input type="hidden" name="delete_id" value="<?= $house['id']; ?>">
    <button type="submit" class="dropdown-item" onclick="return confirm('Are you sure you want to delete this apartment?')">
        <i class="dw dw-delete-3"></i> Delete
    </button>
</form>

                                    </div>
                                  </div>
                                </td>
                              </tr>
                            <?php endforeach; ?>
                          </tbody>

                        </table>
                      </div>
                    </div>


                  </div>
                </div>

              </div>
            </div>

            <script>

              var modal = document.getElementById('modal');
              var editLink = document.getElementById('edit-link');
              var span = document.getElementsByClassName("close")[0];
              function openModal() {
                modal.style.display = "block";
              }
              function closeModal() {
                modal.style.display = "none";
              }
              editLink.addEventListener('click', function (event) {
                event.preventDefault();
                openModal();
              });
              span.onclick = function () {
                closeModal();
              }
              window.onclick = function (event) {
                if (event.target == modal) {
                  closeModal();
                }
              }
              const imagePreviewContainer = document.getElementById('imagePreview');
              const mainImagePreviewContainer = document.getElementById('mainImagePreview');
              let allFiles = [];

              document.getElementById('mainImage').addEventListener('change', function (event) {
                const file = event.target.files[0];
                if (file) {
                  const reader = new FileReader();
                  reader.onload = function (e) {
                    mainImagePreviewContainer.innerHTML = '';
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    mainImagePreviewContainer.appendChild(img);
                  }
                  reader.readAsDataURL(file);
                }
              });

              document.getElementById('rentalForm').addEventListener('submit', function (event) {
                event.preventDefault();

                const mainImage = document.getElementById('mainImage').files.length;
                if (mainImage === 0) {
                  alert('Please upload a main image.');
                  return;
                }
                alert('Form submitted successfully!');
              });
              document.getElementById('otherImages').addEventListener('change', function (event) {
                const files = event.target.files;
                allFiles = [...allFiles, ...Array.from(files)];
                imagePreviewContainer.innerHTML = '';
                allFiles.forEach(file => {
                  const reader = new FileReader();
                  reader.onload = function (e) {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.classList.add('preview-img');
                    imagePreviewContainer.appendChild(img);
                  }
                  reader.readAsDataURL(file);
                });
              });

            </script>
            <footer id="footer" class="footer">
              <div class="copyright">
                &copy; Copyright <strong><span>Ikaze</span></strong>. All Rights Reserved
              </div>

            </footer>

            <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
                class="bi bi-arrow-up-short"></i></a>

            <script src="assets/vendor/apexcharts/apexcharts.min.js"></script>
            <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
            <script src="assets/vendor/chart.js/chart.umd.js"></script>
            <script src="assets/vendor/echarts/echarts.min.js"></script>
            <script src="assets/vendor/quill/quill.min.js"></script>
            <script src="assets/vendor/simple-datatables/simple-datatables.js"></script>
            <script src="assets/vendor/tinymce/tinymce.min.js"></script>
            <script src="assets/vendor/php-email-form/validate.js"></script>
            <script src="vendors/scripts/core.js"></script>
            <script src="assets/js/main.js"></script>

</body>

</html>