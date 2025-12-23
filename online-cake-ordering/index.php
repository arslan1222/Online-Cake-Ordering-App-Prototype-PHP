
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Online Cake Ordering</title>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Custom Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(120deg, #fce4ec, #f8bbd0);
      min-height: 100vh;
    }

    .main-heading {
        color: white;
        padding: 10px;
        background: #610505;
        border-radius: 5px;
    }

    .hero-section {
      padding: 80px 20px;
    }
    .hero-section h1 {
      font-weight: 600;
      color: #610505;
    }
    .btn-custom {
      background: #610505;
      border: none;
      margin-right: 10px;
      border-radius: 5pxpx;
      padding: 10px 30px;
      font-weight: 500;
      transition: 0.3s ease;
    }
    .btn-custom:hover {
      transform: scale(1.05);
      background: #610505;
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-light bg-black shadow-sm sticky-top">
    <div class="container">
      <h1><a class="navbar-brand fw-bold text-white" href="#">Online Cake Ordering</a></h1>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link btn btn-custom text-white fw-semibold" href="user/register.php">Register</a></li>
          <li class="nav-item"><a class="nav-link btn btn-custom text-white fw-semibold" href="user/login.php">User Login</a></li>
          <li class="nav-item"><a class="nav-link btn btn-custom text-white fw-semibold" href="admin/admin_login.php">Admin Login</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <div class="container hero-section text-center">
    <h1 class="text-center text-white mb-5 fw-bold main-heading">Welcome to Online Cake Ordering</h1>
    <p class="lead text-secondary mt-3">
      Order your favorite cakes online with just a few clicks!
    </p>
    <div class="mt-4">
      <a href="user/register.php" class="btn btn-danger btn-custom">User Register</a>
      <a href="user/login.php" class="btn btn-success btn-custom">User Login</a>
      <a href="admin/admin_login.php" class="btn btn-dark btn-custom">Admin Login</a>
    </div>
  </div>


  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <?php include $_SERVER['DOCUMENT_ROOT'] . '/online-cake-ordering/includes/footer.php'; ?>

</body>
</html>




