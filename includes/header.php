<?php
/**
 * En-tete HTML commun a toutes les pages.
 * Attend une variable $pageTitle definie avant l'inclusion.
 */
if (!isset($pageTitle)) {
    $pageTitle = 'FoodExpress';
}
$cartCount = isset($_SESSION['panier']) ? array_sum(array_column($_SESSION['panier'], 'quantite')) : 0;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($pageTitle) ?> | FoodExpress</title>
<meta name="description" content="FoodExpress - Commandez vos plats preferes en quelques clics.">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="/assets/css/style.css">
</head>
<?php
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
?>
<body<?= $flash ? ' data-flash="' . htmlspecialchars($flash) . '"' : '' ?>>
<?php include __DIR__ . '/navbar.php'; ?>
