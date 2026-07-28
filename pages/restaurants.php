<?php
require_once __DIR__ . '/../config/config.php';

$pageTitle = 'Restaurants';

try {
    $restaurants = getConnexion()->query('SELECT * FROM restaurants ORDER BY nom ASC')->fetchAll();
} catch (Exception $e) {
    $restaurants = [];
}

include __DIR__ . '/../includes/header.php';
?>

<section class="menu-header-banner">
  <div class="container">
    <span class="cat">Decouvrir</span>
    <h1>Tous nos restaurants partenaires</h1>
    <p class="meta"><?= count($restaurants) ?> restaurants disponibles pres de chez vous</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="restaurants-grid">
      <?php if (empty($restaurants)): ?>
        <p style="text-align:center;color:var(--color-gray-600);grid-column:1/-1;">Aucun restaurant trouve.</p>
      <?php else: foreach ($restaurants as $r): ?>
        <a href="/pages/menu.php?id=<?= (int)$r['id'] ?>" class="restaurant-card">
          <div class="thumb"><img src="/<?= htmlspecialchars($r['image']) ?>" alt="<?= htmlspecialchars($r['nom']) ?>"></div>
          <div class="body">
            <span class="cat"><?= htmlspecialchars($r['categorie']) ?></span>
            <h3><?= htmlspecialchars($r['nom']) ?></h3>
            <div class="meta">
              <span class="rating"><i class="fa-solid fa-star"></i> <?= htmlspecialchars($r['note']) ?></span>
              <span><i class="fa-regular fa-clock"></i> <?= htmlspecialchars($r['temps_livraison']) ?></span>
            </div>
            <span class="btn btn-outline btn-block btn-sm">Voir le menu</span>
          </div>
        </a>
      <?php endforeach; endif; ?>
    </div>
  </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
