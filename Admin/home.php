<?php
session_start(); // Ensure session is started

include '../php/config/config.php';

$messages = [];
$unreadCount = 0;

// Check if the user is logged in, if not, redirect to login page
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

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
  exit();
}

// Handle logout
if (isset($_GET['logout']) && $_GET['logout'] == 'true') {
  // Destroy the session and redirect to login page
  session_unset();
  session_destroy();
  header("Location: login.php"); // Adjust this as per your login page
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


  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link
    href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i"
    rel="stylesheet">
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="assets/vendor/simple-datatables/style.css" rel="stylesheet">

  <link href="assets/css/style.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/main.css">

  <style>
    .dropdown-toggle::after {
      display: none;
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
        <a class="nav-link" href="home.php">
          <i class="bi bi-person"></i>
          <span>Home</span>
        </a>
      </li>


    </ul>

  </aside>

  <main id="main" class="main">

    <div class="pagetitle">
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="home.php">Home</a></li>

        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-6">

          <a href="uploadapartment.php" class="card">
            <div class="card-body">
              <h3>Upload Apartment</h3>
            </div>
          </a>

        </div>

        <div class="col-lg-6">


          <a href="manageapartment.php" class="card">
            <div class="card-body">
              <h3>Manage Apartment</h3>
            </div>
          </a>



        </div>
      </div>
    </section>

  </main>
  <footer id="footer" class="footer">
    <div class="copyright">
      &copy; Copyright <strong><span>Home Hub</span></strong>. All Rights Reserved
    </div>
  </footer>

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
      class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/apexcharts/apexcharts.min.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/chart.js/chart.umd.js"></script>
  <script src="assets/vendor/echarts/echarts.min.js"></script>
  <script src="assets/vendor/quill/quill.min.js"></script>
  <script src="assets/vendor/simple-datatables/simple-datatables.js"></script>
  <script src="assets/vendor/tinymce/tinymce.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/js/main.js"></script>

</body>

</html>