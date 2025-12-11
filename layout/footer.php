    <!-- Bottom Navigation -->
    <footer class="bottom-nav">
      <nav class="navbar" aria-label="Main navigation">
        <ul class="nav-links">
          <li class="nav-item <?php if (basename($_SERVER['PHP_SELF']) == 'view-restaurant.php') echo 'active'; ?>">
            <a href="view-restaurant.php">
              <i class="fa fa-home"></i>
              <span>Home</span>
            </a>
          </li>
          <li class="nav-item <?php if (basename($_SERVER['PHP_SELF']) == 'restaurant-branches.php') echo 'active'; ?>">
            <a href="restaurant-branches.php">
              <i class="fa fa-search"></i>
              <span>Branches</span>
            </a>
          </li>
          <li class="nav-item <?php if (basename($_SERVER['PHP_SELF']) == 'cart.php') echo 'active'; ?>">
            <a href="cart.php">
              <i class="fa-solid fa-shopping-cart"></i>
              <span>Cart</span>
            </a>
          </li>
          <li class="nav-item <?php if (basename($_SERVER['PHP_SELF']) == 'profile.php') echo 'active'; ?>">
            <a href="profile.php">
              <i class="far fa-user"></i>
              <span>Account</span>
            </a>
          </li>
        </ul>
      </nav>
    </footer>

  </body>
</html>