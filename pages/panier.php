<?php
require_once __DIR__ . '/../config/config.php';

if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = []; // [menu_id => ['nom','prix','image','quantite']]
}

/* ---------------------------------------------------------
   Traitement des actions du panier (ajout / mise a jour / suppression)
   Pattern Post/Redirect/Get pour eviter les re-soumissions
--------------------------------------------------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add' && !empty($_POST['menu_id'])) {
        $menuId = (int)$_POST['menu_id'];
        try {
            $stmt = getConnexion()->prepare('SELECT * FROM menus WHERE id = :id');
            $stmt->execute([':id' => $menuId]);
            $plat = $stmt->fetch();

            if ($plat) {
                if (isset($_SESSION['panier'][$menuId])) {
                    $_SESSION['panier'][$menuId]['quantite']++;
                } else {
                    $_SESSION['panier'][$menuId] = [
                        'nom'      => $plat['nom'],
                        'prix'     => (float)$plat['prix'],
                        'image'    => $plat['image'],
                        'quantite' => 1,
                    ];
                }
                $_SESSION['flash'] = $plat['nom'] . ' ajoute au panier';
            }
        } catch (Exception $e) {
            $_SESSION['flash'] = "Impossible d'ajouter l'article";
        }
    }

    if ($action === 'update' && !empty($_POST['menu_id'])) {
        $menuId = (int)$_POST['menu_id'];
        $qty = max(1, (int)($_POST['quantite'] ?? 1));
        if (isset($_SESSION['panier'][$menuId])) {
            $_SESSION['panier'][$menuId]['quantite'] = $qty;
        }
    }

    if ($action === 'remove' && !empty($_POST['menu_id'])) {
        $menuId = (int)$_POST['menu_id'];
        unset($_SESSION['panier'][$menuId]);
        $_SESSION['flash'] = 'Article retire du panier';
    }

    if ($action === 'clear') {
        $_SESSION['panier'] = [];
        $_SESSION['flash'] = 'Panier vide';
    }

    header('Location: /pages/panier.php');
    exit;
}

$panier = $_SESSION['panier'];
$total = 0;
foreach ($panier as $item) {
    $total += $item['prix'] * $item['quantite'];
}
$fraisLivraison = $total > 0 ? 1000 : 0;

$pageTitle = 'Mon panier';
include __DIR__ . '/../includes/header.php';
?>

<section class="section">
  <div class="container">
    <div class="section-header" style="text-align:left;max-width:none;margin-bottom:30px;">
      <span class="eyebrow">Etape 1/2</span>
      <h2>Mon panier</h2>
    </div>

    <?php if (empty($panier)): ?>
      <div class="empty-cart">
        <i class="fa-solid fa-cart-shopping"></i>
        <p>Votre panier est vide pour le moment.</p>
        <a href="/pages/restaurants.php" class="btn btn-primary">Parcourir les restaurants</a>
      </div>
    <?php else: ?>
      <div class="cart-layout">
        <div class="cart-list">
          <?php foreach ($panier as $menuId => $item): ?>
            <div class="cart-row">
              <div class="thumb"><img src="/<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['nom']) ?>"></div>
              <div class="info">
                <h4><?= htmlspecialchars($item['nom']) ?></h4>
                <div class="unit"><?= number_format($item['prix'], 0, ',', ' ') ?> FCFA / unite</div>
              </div>

              <form method="post" action="/pages/panier.php">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="menu_id" value="<?= (int)$menuId ?>">
                <div class="qty-control">
                  <button type="button" class="qty-minus" aria-label="Diminuer">-</button>
                  <input type="number" name="quantite" value="<?= (int)$item['quantite'] ?>" min="1" readonly>
                  <button type="button" class="qty-plus" aria-label="Augmenter">+</button>
                </div>
              </form>

              <div class="line-total"><?= number_format($item['prix'] * $item['quantite'], 0, ',', ' ') ?> FCFA</div>

              <form method="post" action="/pages/panier.php">
                <input type="hidden" name="action" value="remove">
                <input type="hidden" name="menu_id" value="<?= (int)$menuId ?>">
                <button type="submit" class="cart-remove js-confirm-remove" aria-label="Retirer">
                  <i class="fa-solid fa-trash"></i>
                </button>
              </form>
            </div>
          <?php endforeach; ?>

          <form method="post" action="/pages/panier.php" style="margin-top:8px;">
            <input type="hidden" name="action" value="clear">
            <button type="submit" class="btn btn-outline btn-sm js-confirm-clear">
              <i class="fa-solid fa-broom"></i> Vider le panier
            </button>
          </form>
        </div>

        <div class="summary-card">
          <h3>Recapitulatif</h3>
          <div class="summary-row"><span>Sous-total</span><span><?= number_format($total, 0, ',', ' ') ?> FCFA</span></div>
          <div class="summary-row"><span>Frais de livraison</span><span><?= number_format($fraisLivraison, 0, ',', ' ') ?> FCFA</span></div>
          <div class="summary-row total"><span>Total</span><span><?= number_format($total + $fraisLivraison, 0, ',', ' ') ?> FCFA</span></div>
          <a href="/pages/commande.php" class="btn btn-primary btn-block" style="margin-top:20px;">
            Passer la commande <i class="fa-solid fa-arrow-right"></i>
          </a>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
