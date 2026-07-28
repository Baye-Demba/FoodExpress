<?php
require_once __DIR__ . '/../config/config.php';

$panier = $_SESSION['panier'] ?? [];
$errors = [];
$success = isset($_GET['success']) && isset($_SESSION['derniere_commande']);

/* ---------------------------------------------------------
   Traitement de la validation de commande
--------------------------------------------------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (empty($panier)) {
        $errors[] = 'Votre panier est vide.';
    }

    $client       = trim($_POST['client'] ?? '');
    $telephone    = trim($_POST['telephone'] ?? '');
    $email        = trim($_POST['email'] ?? '');
    $adresse      = trim($_POST['adresse'] ?? '');
    $commentaires = trim($_POST['commentaires'] ?? '');

    if (mb_strlen($client) < 3) {
        $errors[] = 'Le nom doit contenir au moins 3 caracteres.';
    }
    if (!preg_match('/^[0-9+ ]{8,15}$/', $telephone)) {
        $errors[] = 'Numero de telephone invalide.';
    }
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Adresse email invalide.';
    }
    if (mb_strlen($adresse) < 5) {
        $errors[] = "Merci de preciser une adresse de livraison complete.";
    }

    if (empty($errors)) {
        $total = 0;
        $details = [];
        foreach ($panier as $menuId => $item) {
            $ligneTotal = $item['prix'] * $item['quantite'];
            $total += $ligneTotal;
            $details[] = [
                'menu_id'  => $menuId,
                'nom'      => $item['nom'],
                'prix'     => $item['prix'],
                'quantite' => $item['quantite'],
            ];
        }
        $fraisLivraison = 1000;
        $total += $fraisLivraison;

        try {
            $pdo = getConnexion();
            $stmt = $pdo->prepare(
                'INSERT INTO commandes (client, telephone, email, adresse, commentaires, total, details_commande)
                 VALUES (:client, :telephone, :email, :adresse, :commentaires, :total, :details)'
            );
            $stmt->execute([
                ':client'       => $client,
                ':telephone'    => $telephone,
                ':email'        => $email,
                ':adresse'      => $adresse,
                ':commentaires' => $commentaires,
                ':total'        => $total,
                ':details'      => json_encode($details, JSON_UNESCAPED_UNICODE),
            ]);

            $_SESSION['derniere_commande'] = [
                'id'    => $pdo->lastInsertId(),
                'total' => $total,
            ];
            $_SESSION['panier'] = [];

            header('Location: /pages/commande.php?success=1');
            exit;
        } catch (Exception $e) {
            error_log('Erreur insertion commande : ' . $e->getMessage());
            $errors[] = "Une erreur est survenue lors de l'enregistrement de la commande. Veuillez reessayer.";
        }
    }
}

$pageTitle = 'Valider la commande';
include __DIR__ . '/../includes/header.php';
?>

<section class="section">
  <div class="container">

    <?php if ($success): ?>
      <?php $derniere = $_SESSION['derniere_commande']; unset($_SESSION['derniere_commande']); ?>
      <div class="success-box">
        <div class="success-icon"><i class="fa-solid fa-check"></i></div>
        <h2>Commande enregistree avec succes.</h2>
        <p>Merci pour votre confiance ! Votre repas est en cours de preparation et sera livre dans les plus brefs delais.</p>
        <span class="order-ref">Commande #<?= (int)$derniere['id'] ?> &bull; <?= number_format($derniere['total'], 0, ',', ' ') ?> FCFA</span>
        <div style="margin-top:30px;">
          <a href="/pages/restaurants.php" class="btn btn-primary">Commander a nouveau</a>
        </div>
      </div>

    <?php elseif (empty($panier)): ?>
      <div class="empty-cart">
        <i class="fa-solid fa-cart-shopping"></i>
        <p>Votre panier est vide. Ajoutez des plats avant de passer commande.</p>
        <a href="/pages/restaurants.php" class="btn btn-primary">Parcourir les restaurants</a>
      </div>

    <?php else: ?>
      <div class="section-header" style="text-align:left;max-width:none;margin-bottom:30px;">
        <span class="eyebrow">Etape 2/2</span>
        <h2>Vos informations de livraison</h2>
      </div>

      <?php if (!empty($errors)): ?>
        <div class="form-card" style="border-color:#C0392B;margin-bottom:20px;">
          <strong style="color:#C0392B;">Merci de corriger les points suivants :</strong>
          <ul style="margin:10px 0 0 18px;color:#C0392B;">
            <?php foreach ($errors as $err): ?><li><?= htmlspecialchars($err) ?></li><?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form method="post" action="/pages/commande.php" id="orderForm" class="form-card">
        <div class="form-group">
          <label for="client">Nom complet</label>
          <input type="text" id="client" name="client" value="<?= htmlspecialchars($_POST['client'] ?? '') ?>" required>
          <span class="form-error" id="err-client"></span>
        </div>
        <div class="form-group">
          <label for="telephone">Telephone</label>
          <input type="text" id="telephone" name="telephone" placeholder="+221 77 000 00 00" value="<?= htmlspecialchars($_POST['telephone'] ?? '') ?>" required>
          <span class="form-error" id="err-telephone"></span>
        </div>
        <div class="form-group">
          <label for="email">Email (optionnel)</label>
          <input type="email" id="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
          <span class="form-error" id="err-email"></span>
        </div>
        <div class="form-group">
          <label for="adresse">Adresse de livraison</label>
          <input type="text" id="adresse" name="adresse" value="<?= htmlspecialchars($_POST['adresse'] ?? '') ?>" required>
          <span class="form-error" id="err-adresse"></span>
        </div>
        <div class="form-group">
          <label for="commentaires">Commentaires (optionnel)</label>
          <textarea id="commentaires" name="commentaires" rows="3" placeholder="Etage, code d'entree, allergie, etc."><?= htmlspecialchars($_POST['commentaires'] ?? '') ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary btn-block">
          <i class="fa-solid fa-check"></i> Valider la commande
        </button>
      </form>
    <?php endif; ?>

  </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
