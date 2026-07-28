<?php
require_once __DIR__ . '/../config/config.php';

$pageTitle = 'Accueil';

// Recupere 3 restaurants a mettre en avant sur la page d'accueil
try {
    $stmt = getConnexion()->query('SELECT * FROM restaurants ORDER BY note DESC LIMIT 3');
    $restaurants = $stmt->fetchAll();
} catch (Exception $e) {
    $restaurants = [];
}

// Recupere quelques plats populaires (tous restaurants confondus) pour l'accueil
try {
    $stmtP = getConnexion()->query(
        'SELECT m.*, r.nom AS restaurant_nom FROM menus m
         JOIN restaurants r ON r.id = m.restaurant_id
         ORDER BY m.id ASC LIMIT 6'
    );
    $platsPopulaires = $stmtP->fetchAll();
} catch (Exception $e) {
    $platsPopulaires = [];
}

include __DIR__ . '/../includes/header.php';
?>

<section class="hero">
  <div class="container">
    <div class="hero-content">
      <span class="hero-eyebrow"><i class="fa-solid fa-bolt"></i> Livraison en 20-30 minutes</span>
      <h1>Commandez vos plats <span>preferes</span> en quelques clics.</h1>
      <p>FoodExpress connecte les meilleurs restaurants de votre ville a votre porte. Choisissez, commandez, degustez.</p>
      <a href="/pages/restaurants.php" class="btn btn-primary">
        <i class="fa-solid fa-utensils"></i> Commander maintenant
      </a>

      <div class="hero-stats">
        <div><strong>50+</strong><span>Restaurants partenaires</span></div>
        <div><strong>15k+</strong><span>Commandes livrees</span></div>
        <div><strong>4.8/5</strong><span>Satisfaction client</span></div>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Nos engagements</span>
      <h2>Pourquoi choisir FoodExpress ?</h2>
      <p>Une experience de commande pensee pour la simplicite et la rapidite.</p>
    </div>
    <div class="features-grid">
      <div class="feature-card">
        <div class="feature-icon"><i class="fa-solid fa-motorcycle"></i></div>
        <h3>Livraison rapide</h3>
        <p>Vos plats livres chauds en 20 a 30 minutes, ou vous etes.</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon"><i class="fa-solid fa-lock"></i></div>
        <h3>Paiement securise</h3>
        <p>Payez a la livraison ou en ligne en toute confiance.</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon"><i class="fa-solid fa-store"></i></div>
        <h3>Restaurants partenaires</h3>
        <p>Une selection soigneusement choisie des meilleures tables locales.</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon"><i class="fa-solid fa-heart"></i></div>
        <h3>Satisfaction client</h3>
        <p>Une note moyenne de 4.8/5 sur plus de 15 000 commandes.</p>
      </div>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Selection du moment</span>
      <h2>Restaurants les mieux notes</h2>
      <p>Decouvrez les restaurants preferes de nos clients cette semaine.</p>
    </div>

    <div class="restaurants-grid">
      <?php if (empty($restaurants)): ?>
        <p style="text-align:center;color:var(--color-gray-600);grid-column:1/-1;">
          Aucun restaurant disponible pour le moment. Verifiez la connexion a la base de donnees.
        </p>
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

    <div style="text-align:center;margin-top:36px;">
      <a href="/pages/restaurants.php" class="btn btn-outline">Voir tous les restaurants <i class="fa-solid fa-arrow-right"></i></a>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">A ne pas manquer</span>
      <h2>Plats populaires</h2>
      <p>Un apercu direct des plats les plus commandes, tous restaurants confondus.</p>
    </div>

    <div class="menu-grid">
      <?php if (empty($platsPopulaires)): ?>
        <p style="color:var(--color-gray-600);">Aucun plat disponible pour le moment.</p>
      <?php else: foreach ($platsPopulaires as $p): ?>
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