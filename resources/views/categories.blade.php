<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Arsenal Categories</title>
  <link rel="stylesheet" href="{{ asset('css/categories.css') }}">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap"
      rel="stylesheet"
    />
  </head>

  <body>
    <!-- Nav Bar -->
    <!-- Nav Left -->
    <header
      class="nav"
      style="
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 20px;
      "
    >
      <div class="nav-left" style="display: flex; align-items: center; flex: 1">
        <button
          class="hamburger-trigger"
          type="button"
          data-bs-toggle="offcanvas"
          data-bs-target="#sideMenu"
          style="margin-right: 15px"
        >
          &#9776;
        </button>
        <a class="logo" href=" home.php">
          <img
            src="../images/logo.svg"
            alt="Arsenal Logo"
            style="width: 80px; height: auto; display: block"
          />
        </a>
      </div>
      <!-- Side Menu -->
      <div class="offcanvas offcanvas-start" tabindex="-1" id="sideMenu">
        <div class="offcanvas-header">
          <h5 class="offcanvas-title">Menu</h5>
          <button
            type="button"
            class="btn-close btn-close-white"
            data-bs-dismiss="offcanvas"
          ></button>
        </div>
        <div class="offcanvas-body">
          <a href=" home.php" class="side-link">Home</a>
          <a href=" categories.php" class="side-link">Categories</a>
          <a href="#" class="side-link">Official Kits</a>
          <a href="#" class="side-link">Training Wear</a>
          <a href="#" class="side-link">About Us</a>
          <a href="#" class="side-link">Contact</a>
        </div>
      </div>
      <!-- Search Icon -->
      <div
        class="search-container"
        style="flex: 2; display: flex; justify-content: center"
      >
        <form
          action="search.php"
          method="GET"
          style="width: 100%; max-width: 400px; position: relative"
        >
          <input
            type="text"
            name="query"
            placeholder="Search"
            class="search-input"
          />
          <button type="submit" class="search-btn">
            <svg
              xmlns="http://www.w3.org/2000/svg"
              width="16"
              height="16"
              fill="currentColor"
              viewBox="0 0 16 16"
            >
              <path
                d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"
              />
            </svg>
          </button>
        </form>
      </div>

      <!-- Nav Right -->
      <div
        class="nav-right"
        style="flex: 1; display: flex; justify-content: flex-end"
      >
        <ul
          style="
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
            align-items: center;
          "
        >
          <a href=" home.php" style="margin-right: 15px">
            <li>Home</li>
          </a>
          <a href=" categories.php" style="margin-right: 15px">
            <li>Categories</li>
          </a>
          <?php if(!isset($_SESSION['user_id'])): ?>
          <a class="logbtn" href=" login.php">
            <li>Login</li>
          </a>
          <?php else:?>
          <a class="logbtn" href=" logout.php">
            <li>Logout</li>
          </a>
          <?php endif; ?>
        </ul>
      </div>
    </header>

    <!-- Category Section -->
    <section class="category-section">
      <h2 class="title">SHOP BY CATEGORY</h2>
      <div class="cards">
        <div class="card official-kit">
          <h5 class="card-title">Official Kits</h5>
          <a href="#" class="btn-primary">Explore Now</a>
        </div>

        <div class="card training-wear">
          <h5 class="card-title">Training Wear</h5>
          <a href="#" class="btn-primary">Explore Now</a>
        </div>

        <div class="card accessories">
          <h5 class="card-title">Accessories</h5>
          <a href="#" class="btn-primary">Explore Now</a>
        </div>
      </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
  </body>
</html>
