<?php
require_once __DIR__ . '/../config/config.php';

$restaurantId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

try {
    $pdo = getConnexion();

    $stmtR = $pdo->prepare('SELECT * FROM restaurants WHERE id = :id');
    $stmtR->execute([':id' => $restaurantId]);
    $restaurant = $stmtR->fetch();

    if (!$restaurant) {
        header('Location: /pages/restaurants.php');
        exit;
    }

    $stmtM = $pdo->prepare('SELECT * FROM menus WHERE restaurant_id = :id ORDER BY id ASC');
    $stmtM->execute([':id' => $restaurantId]);
    $plats = $stmtM->fetchAll();
} catch (Exception $e) {
    header('Location: /pages/restaurants.php');
    exit;
}

$pageTitle = $restaurant['nom'];
include __DIR__ . '/../includes/header.php';
?>

<section class="menu-header-banner">
  <div class="container">
    <span class="cat"><?= htmlspecialchars($restaurant['categorie']) ?></span>
    <h1><?= htmlspecialchars($restaurant['nom']) ?></h1>
    <p class="meta">
      <i class="fa-solid fa-star" style="color:#F5A623;"></i> <?= htmlspecialchars($restaurant['note']) ?>
      &nbsp;&bull;&nbsp;
      <i class="fa-regular fa-clock"></i> <?= htmlspecialchars($restaurant['temps_livraison']) ?>
    </p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="menu-grid">
      <?php if (empty($plats)): ?>
        <p style="color:var(--color-gray-600);">Aucun plat disponible pour ce restaurant.</p>
      <?php else: foreach ($plats as $p): ?>
        <div class="menu-item">
          <div class="thumb"><img src="/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['nom']) ?>"></div>
          <div class="info">
            <h4><?= htmlspecialchars($p['nom']) ?></h4>
            <p><?= htmlspecialchars($p['description']) ?></p>
            <div class="row">
              <span class="price"><?= number_format($p['prix'], 0, ',', ' ') ?> FCFA</span>
              <form method="post" action="/pages/panier.php">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="menu_id" value="<?= (int)$p['id'] ?>">
                <button type="submit" class="btn btn-primary btn-sm">
                  <i class="fa-solid fa-cart-plus"></i> Ajouter
                </button>
              </form>
            </div>
          </div>
        </div>
      <?php endforeach; endif; ?>
    </div>
  </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
