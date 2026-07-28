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
    <div class="cloud-dashboard">
      <div class="section-header" style="margin-bottom:0;">
        <span class="eyebrow" style="color:var(--color-primary);">Coulisses techniques</span>
        <h2 style="color:#fff;">Tableau de bord Cloud</h2>
        <p style="color:var(--color-gray-300);">Infrastructure AWS Free Tier - vue purement informative.</p>
      </div>
      <div class="cloud-dashboard-grid">
        <div class="cloud-stat">
          <i class="fa-solid fa-server"></i>
          <div class="label">EC2</div>
          <div class="value"><span class="status-dot"></span>Running</div>
        </div>
        <div class="cloud-stat">
          <i class="fa-solid fa-database"></i>
          <div class="label">RDS</div>
          <div class="value"><span class="status-dot"></span>Connected</div>
        </div>
        <div class="cloud-stat">
          <i class="fa-solid fa-layer-group"></i>
          <div class="label">Architecture</div>
          <div class="value">Free Tier</div>
        </div>
        <div class="cloud-stat">
          <i class="fa-solid fa-bolt"></i>
          <div class="label">Automatisation</div>
          <div class="value">Lambda + EventBridge</div>
        </div>
        <div class="cloud-stat">
          <i class="fa-solid fa-chart-line"></i>
          <div class="label">Statut</div>
          <div class="value">Optimise FinOps</div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
