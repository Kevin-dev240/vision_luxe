<?php
// ============================================
//  pages/boutique.php — Boutique complète
// ============================================
session_start();
require_once '../includes/connexion.php';
require_once '../includes/fonctions.php';

$categorie = $_GET['categorie'] ?? '';
$recherche  = $_GET['q'] ?? '';
$tri        = $_GET['tri'] ?? 'recent';

// Construction de la requête dynamique
$where = ["p.actif = 1"];
$params = [];

if ($categorie) {
    $where[] = "c.slug = ?";
    $params[] = $categorie;
}
if ($recherche) {
    $where[] = "(p.nom LIKE ? OR p.description LIKE ? OR m.nom LIKE ?)";
    $params[] = "%$recherche%";
    $params[] = "%$recherche%";
    $params[] = "%$recherche%";
}

$whereSQL = implode(' AND ', $where);

$orderBy = match($tri) {
    'prix_asc'  => 'COALESCE(p.prix_promo, p.prix) ASC',
    'prix_desc' => 'COALESCE(p.prix_promo, p.prix) DESC',
    'nom'       => 'p.nom ASC',
    default     => 'p.created_at DESC',
};

$stmt = $pdo->prepare("
    SELECT p.*, c.nom AS categorie, m.nom AS marque
    FROM produits p
    LEFT JOIN categories c ON p.id_categorie = c.id
    LEFT JOIN marques m ON p.id_marque = m.id
    WHERE $whereSQL
    ORDER BY $orderBy
");
$stmt->execute($params);
$produits = $stmt->fetchAll();

$categories = $pdo->query("SELECT * FROM categories WHERE actif = 1")->fetchAll();
$flash = getFlash();
$nbPanier = nombreArticlesPanier();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Boutique — VisionLux</title>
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
    <li><a href="../index.php#categories">Collections</a></li>
    <li><a href="boutique.php" class="active">Boutique</a></li>
    <li><a href="../index.php#services">Services</a></li>
    <li><a href="contact.php">Contact</a></li>
  </ul>
  <div class="nav-actions">
    <?php if (clientConnecte()): ?>
      <a href="mon-compte.php" class="nav-lien">Mon compte</a>
    <?php else: ?>
      <a href="connexion.php" class="nav-lien">Connexion</a>
    <?php endif; ?>
    <a href="panier.php" class="cart-icon">🛒<span class="cart-badge"><?= $nbPanier ?></span></a>
  </div>
</nav>

<div class="page-header">
  <h1>Notre <em>boutique</em></h1>
  <p><?= count($produits) ?> produit(s) trouvé(s)</p>
</div>

<div class="boutique-layout">
  <!-- SIDEBAR FILTRES -->
  <aside class="sidebar">
    <form method="GET">
      <div class="sidebar-section">
        <h3>Recherche</h3>
        <input type="text" name="q" value="<?= e($recherche) ?>" placeholder="Nom, marque…" class="search-input">
      </div>
      <div class="sidebar-section">
        <h3>Catégories</h3>
        <label class="radio-label">
          <input type="radio" name="categorie" value="" <?= !$categorie ? 'checked' : '' ?>> Toutes
        </label>
        <?php foreach ($categories as $cat): ?>
        <label class="radio-label">
          <input type="radio" name="categorie" value="<?= e($cat['slug']) ?>" <?= $categorie === $cat['slug'] ? 'checked' : '' ?>>
          <?= e($cat['nom']) ?>
        </label>
        <?php endforeach; ?>
      </div>
      <div class="sidebar-section">
        <h3>Trier par</h3>
        <select name="tri" class="select-input">
          <option value="recent" <?= $tri === 'recent' ? 'selected' : '' ?>>Plus récents</option>
          <option value="prix_asc" <?= $tri === 'prix_asc' ? 'selected' : '' ?>>Prix croissant</option>
          <option value="prix_desc" <?= $tri === 'prix_desc' ? 'selected' : '' ?>>Prix décroissant</option>
          <option value="nom" <?= $tri === 'nom' ? 'selected' : '' ?>>Nom A–Z</option>
        </select>
      </div>
      <button type="submit" class="btn-primary" style="width:100%;">Filtrer</button>
      <a href="boutique.php" class="btn-ghost" style="text-align:center;margin-top:0.8rem;display:block;">Réinitialiser</a>
    </form>
  </aside>

  <!-- GRILLE PRODUITS -->
  <main>
    <?php if (empty($produits)): ?>
      <div style="text-align:center;padding:5rem 0;color:var(--muted);">
        <p style="font-size:3rem;margin-bottom:1rem;">🔍</p>
        <p>Aucun produit trouvé pour cette recherche.</p>
        <a href="boutique.php" class="btn-primary" style="margin-top:1.5rem;display:inline-block;">Voir tous les produits</a>
      </div>
    <?php else: ?>
    <div class="product-grid">
      <?php foreach ($produits as $p): ?>
      <div class="product-card">
        <div class="product-img">
          <?php if ($p['badge']): ?>
            <span class="product-label label-<?= e($p['badge']) ?>">
              <?= $p['badge'] === 'new' ? 'Nouveau' : ($p['badge'] === 'sale' ? 'Promo' : 'Best-seller') ?>
            </span>
          <?php endif; ?>
          <?php if ($p['image_principale']): ?>
            <img src="../assets/img/<?= e($p['image_principale']) ?>" alt="<?= e($p['nom']) ?>">
          <?php else: ?>
            <span style="font-size:4rem;">👓</span>
          <?php endif; ?>
        </div>
        <div class="product-info">
          <div class="product-brand"><?= e($p['marque']) ?></div>
          <div class="product-name"><?= e($p['nom']) ?></div>
          <div class="product-desc"><?= e(substr($p['description'], 0, 75)) ?>…</div>
          <div class="product-footer">
            <div>
              <span class="product-price"><?= prix($p['prix_promo'] ?? $p['prix']) ?></span>
              <?php if ($p['prix_promo']): ?>
                <span class="price-old"><?= prix($p['prix']) ?></span>
              <?php endif; ?>
            </div>
            <form method="POST" action="panier.php" style="margin:0;">
              <input type="hidden" name="action" value="ajouter">
              <input type="hidden" name="id_produit" value="<?= $p['id'] ?>">
              <input type="hidden" name="redirect" value="boutique">
              <?php if ($p['stock'] > 0): ?>
                <button type="submit" class="add-to-cart">+ Ajouter</button>
              <?php else: ?>
                <span style="font-size:0.75rem;color:var(--muted);">Rupture</span>
              <?php endif; ?>
            </form>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </main>
</div>

<footer style="background:#080807;padding:2rem 5rem;text-align:center;">
  <p style="color:var(--muted);font-size:0.85rem;">© <?= date('Y') ?> VisionLux. Tous droits réservés.</p>
</footer>
<script src="../assets/js/main.js"></script>
</body>
</html>