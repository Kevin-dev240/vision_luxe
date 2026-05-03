<?php
// ============================================
//  pages/panier.php — Gestion du panier
// ============================================
session_start();
require_once '../includes/connexion.php';
require_once '../includes/fonctions.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';

// ---- ACTIONS ----
if ($action === 'ajouter') {
    $id = (int)($_POST['id_produit'] ?? 0);
    $qte = (int)($_POST['quantite'] ?? 1);

    $stmt = $pdo->prepare("SELECT * FROM produits WHERE id = ? AND actif = 1");
    $stmt->execute([$id]);
    $produit = $stmt->fetch();

    if ($produit && $produit['stock'] >= $qte) {
        $panier = getPanier();
        if (isset($panier[$id])) {
            $panier[$id]['quantite'] += $qte;
        } else {
            $panier[$id] = [
                'id'       => $id,
                'nom'      => $produit['nom'],
                'prix'     => $produit['prix_promo'] ?? $produit['prix'],
                'image'    => $produit['image_principale'],
                'quantite' => $qte,
                'stock'    => $produit['stock'],
            ];
        }
        $_SESSION['panier'] = $panier;
        setFlash('success', '"' . $produit['nom'] . '" ajouté au panier !');
    } else {
        setFlash('error', 'Produit indisponible ou stock insuffisant.');
    }

    $redirect = $_POST['redirect'] ?? '';
    if ($redirect === 'boutique') redirect('boutique.php');
    if ($redirect === '/') redirect('../index.php');
    redirect('panier.php');
}

if ($action === 'retirer') {
    $id = (int)($_GET['id'] ?? 0);
    $panier = getPanier();
    unset($panier[$id]);
    $_SESSION['panier'] = $panier;
    setFlash('success', 'Article retiré du panier.');
    redirect('panier.php');
}

if ($action === 'maj_quantite') {
    $id  = (int)($_POST['id_produit'] ?? 0);
    $qte = (int)($_POST['quantite'] ?? 1);
    $panier = getPanier();
    if (isset($panier[$id])) {
        if ($qte <= 0) unset($panier[$id]);
        else $panier[$id]['quantite'] = min($qte, $panier[$id]['stock']);
    }
    $_SESSION['panier'] = $panier;
    redirect('panier.php');
}

if ($action === 'vider') {
    $_SESSION['panier'] = [];
    setFlash('success', 'Panier vidé.');
    redirect('panier.php');
}

// ---- AFFICHAGE ----
$panier   = getPanier();
$total    = totalPanier();
$flash    = getFlash();
$nbPanier = nombreArticlesPanier();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mon Panier — VisionLux</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php if ($flash): ?>
<div class="flash flash-<?= $flash['type'] ?>"><?= e($flash['message']) ?></div>
<?php endif; ?>

<nav>
  <a href="../index.php" class="nav-logo">Vision<span>Lux</span></a>
  <ul class="nav-links">
    <li><a href="../index.php">Accueil</a></li>
    <li><a href="boutique.php">Boutique</a></li>
  </ul>
  <div class="nav-actions">
    <a href="panier.php" class="cart-icon">🛒<span class="cart-badge"><?= $nbPanier ?></span></a>
  </div>
</nav>

<div class="page-header">
  <h1>Mon <em>panier</em></h1>
  <p><?= $nbPanier ?> article(s)</p>
</div>

<div class="panier-layout">
  <?php if (empty($panier)): ?>
  <div style="grid-column:1/-1;text-align:center;padding:5rem 0;color:var(--muted);">
    <p style="font-size:4rem;margin-bottom:1rem;">🛒</p>
    <p style="font-size:1.1rem;margin-bottom:2rem;">Votre panier est vide.</p>
    <a href="boutique.php" class="btn-primary">Découvrir nos produits</a>
  </div>
  <?php else: ?>

  <!-- ARTICLES -->
  <div class="panier-items">
    <div class="panier-header-row">
      <span>Produit</span><span>Prix</span><span>Quantité</span><span>Sous-total</span><span></span>
    </div>
    <?php foreach ($panier as $item): ?>
    <div class="panier-item">
      <div class="panier-item-info">
        <div class="panier-item-img">
          <?php if ($item['image']): ?>
            <img src="../assets/img/<?= e($item['image']) ?>" alt="<?= e($item['nom']) ?>">
          <?php else: ?>
            <span style="font-size:2.5rem;">👓</span>
          <?php endif; ?>
        </div>
        <div class="panier-item-nom"><?= e($item['nom']) ?></div>
      </div>
      <div class="panier-item-prix"><?= prix($item['prix']) ?></div>
      <form method="POST" action="panier.php" class="panier-qte-form">
        <input type="hidden" name="action" value="maj_quantite">
        <input type="hidden" name="id_produit" value="<?= $item['id'] ?>">
        <input type="number" name="quantite" value="<?= $item['quantite'] ?>"
               min="1" max="<?= $item['stock'] ?>" class="qte-input"
               onchange="this.form.submit()">
      </form>
      <div class="panier-item-sous-total"><?= prix($item['prix'] * $item['quantite']) ?></div>
      <a href="panier.php?action=retirer&id=<?= $item['id'] ?>" class="panier-remove" title="Retirer">✕</a>
    </div>
    <?php endforeach; ?>
    <div style="margin-top:1rem;">
      <a href="panier.php?action=vider" class="btn-ghost" style="font-size:0.82rem;"
         onclick="return confirm('Vider le panier ?')">🗑 Vider le panier</a>
    </div>
  </div>

  <!-- RÉSUMÉ -->
  <div class="panier-resume">
    <h3 class="resume-titre">Récapitulatif</h3>
    <div class="resume-ligne"><span>Sous-total</span><span><?= prix($total) ?></span></div>
    <div class="resume-ligne"><span>Livraison</span><span style="color:var(--gold);">Gratuite</span></div>
    <div class="resume-ligne resume-total"><span>Total</span><span><?= prix($total) ?></span></div>

    <div class="promo-zone">
      <input type="text" id="code-promo" placeholder="Code promo (ex: VISION20)" class="search-input" style="margin-bottom:0.5rem;">
      <button onclick="appliquerPromo()" class="btn-ghost" style="width:100%;justify-content:center;">Appliquer</button>
    </div>

    <a href="<?= clientConnecte() ? 'commande.php' : 'connexion.php?redirect=commande' ?>" class="btn-primary" style="width:100%;text-align:center;display:block;margin-top:1.5rem;">
      Passer la commande →
    </a>
    <a href="boutique.php" class="btn-ghost" style="display:block;text-align:center;margin-top:0.8rem;">
      ← Continuer mes achats
    </a>
    <div style="margin-top:1.5rem;font-size:0.78rem;color:var(--muted);text-align:center;">
      🔒 Paiement 100% sécurisé<br>MTN MoMo · Moov Money · Visa · Mastercard
    </div>
  </div>
  <?php endif; ?>
</div>

<footer style="background:#080807;padding:2rem 5rem;text-align:center;">
  <p style="color:var(--muted);font-size:0.85rem;">© <?= date('Y') ?> VisionLux.</p>
</footer>
<script src="../assets/js/main.js"></script>
<script>
function appliquerPromo() {
  const code = document.getElementById('code-promo').value.toUpperCase();
  if (code === 'VISION20') { alert('Code appliqué ! -20% sur votre commande.'); }
  else { alert('Code promo invalide.'); }
}
</script>
</body>
</html>