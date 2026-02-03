<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Document</title>
  <link rel="stylesheet" href="../css/style.css" />
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap"
    rel="stylesheet" />
</head>

<body>
  <!-- Welcome Message -->
  <div class="wel-container">
    <?php
    // التأكد أن المستخدم مسجل دخول
    if (isset($_SESSION['user_id']) && isset($_SESSION['userName'])):
    ?>

      <div class="welcome-banner">
        <span>
          Welcome back, <strong><?php echo $_SESSION['userName']; ?></strong>

          <?php
          // إذا كان أدمن، نضيف الرابط بجانب الاسم بنفس الاستايل
          if ($_SESSION['role'] === 'admin'): ?>
            | <a href="crud/read.php" class="admin-link">Go to Dashboard</a>
          <?php endif; ?>
        </span>
      </div>
    <?php endif; ?>
  </div>
  <!-- Nav Bar -->
  <!-- Nav Left -->
  <header class="nav" style=" flex: 1; display: flex; align-items:  center; justify-content: space-between; padding: 10px  20px;">
    <div class="nav-left" style="display: flex; align-items:  center; flex: 1;">
      <button class="hamburger-trigger" type="button" data-bs-toggle="offcanvas" data-bs-target="#sideMenu" style="margin-right: 15px;">&#9776;
      </button>
      <img src="../images/logo.svg" alt="Arsenal Logo" style="width: 80px; height: auto; display: block;">
      </a>
    </div>
    <!-- Side Menu -->
    <div class="offcanvas offcanvas-start" tabindex="-1" id="sideMenu">
      <div class="offcanvas-header">
        <h5 class="offcanvas-title">Menu</h5>
        <button
          type="button"
          class="btn-close btn-close-white"
          data-bs-dismiss="offcanvas"></button>
      </div>
      <div class="offcanvas-body">
        <a href="#" class="side-link">Home</a>
        <a href="{{ route('categories') }}" class="side-link">Categories</a>
        <a href="#" class="side-link">Official Kits</a>
        <a href="#" class="side-link">Training Wear</a>
        <a href="#" class="side-link">About Us</a>
        <a href="#" class="side-link">Contact</a>
      </div>
    </div>
    <!-- Search Icon -->
    <div class="search-container" style=" flex: 2; display: flex; justify-content: center;">
      <form action="search.php" method="GET" style="width: 100%; max-width: 400px; position: relative;">
        <input type="text" name="query" placeholder="Search" class="search-input">
        <button type="submit" class="search-btn">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
            <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z" />
          </svg>
        </button>
      </form>
    </div>

    <!-- Nav Right -->
    <div class="nav-right" style="flex: 1; display: flex; justify-content: flex-end;">
      <ul style="display: flex; list-style: none; margin: 0; padding: 0; align-items: center;">

        <li style="margin-right: 15px;">
          <a href="{{ url('/') }}">Home</a>
        </li>

        <li style="margin-right: 15px;">
          <a href="{{ route('categories') }}">Categories</a>
        </li>

        @guest
        <li>
          <a class="logbtn" href="{{ route('login') }}">Login</a>
        </li>
        @else
        <li>
          <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
          </form>
          <a class="logbtn" href="{{ route('logout') }}"
            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            Logout
          </a>
        </li>
        @endguest

      </ul>
    </div>
  </header>


  <!-- Home Section -->
  <section class="home">
    <div class="container">
      <img src="../images/home page kit.png" alt="" />
      <div class="text">
        <h1>new season</h1>
        <a href="{{ route('categories') }}">shop now</a>
      </div>
    </div>
  </section>

  <!-- Products Section -->
  <!-- <section class="products">
    <h2 class="title">OUR PRODUCTS</h2>
    <div class="product-list">
      // include 'config.php';
      $query = "SELECT * FROM homeProducts";
      // $result = mysqli_query($conn, $query);

      if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
      ?>
          <div class="product-item">
            <img src="" />

            <h3></h3>

            <p class="price">$</p>
          </div>
        }
      } else {
        echo "<p>No products found.</p>";
      }
      ?>
    </div>
  </section> -->

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/main.js"></script>
</body>

</html>