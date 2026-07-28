<?php $current = basename($_SERVER['PHP_SELF']); ?>
<header class="navbar">
  <div class="container">
    <a href="/pages/index.php" class="navbar-logo">
      <i class="fa-solid fa-utensils"></i>
      <span>Food<b>Express</b></span>
    </a>

    <nav class="navbar-links" id="navbarLinks">
      <a href="/pages/index.php" class="<?= $current === 'index.php' ? 'active' : '' ?>">Accueil</a>
      <a href="/pages/restaurants.php" class="<?= $current === 'restaurants.php' ? 'active' : '' ?>">Restaurants</a>
      <a href="/pages/panier.php" class="<?= $current === 'panier.php' ? 'active' : '' ?>">Panier</a>
    </nav>

    <a href="/pages/panier.php" class="navbar-cart">
      <i class="fa-solid fa-cart-shopping"></i>
      <?php if ($cartCount > 0): ?>
        <span class="cart-badge"><?= $cartCount ?></span>
      <?php endif; ?>
    </a>

    <button class="navbar-toggle" id="navbarToggle" aria-label="Ouvrir le menu">
      <i class="fa-solid fa-bars"></i>
    </button>
  </div>
</header>
