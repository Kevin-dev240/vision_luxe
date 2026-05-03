<?php
// ============================================
//  index.php — Page d'accueil VisionLux
// ============================================
session_start();
require_once 'includes/connexion.php';
require_once 'includes/fonctions.php';

// Images en ligne pour les produits (Unsplash - gratuites)
$images_produits = [
    1 => 'https://images.unsplash.com/photo-1574258495973-f010dfbb5371?w=400&q=80',
    2 => 'https://images.unsplash.com/photo-1508296695146-257a814070b4?w=400&q=80',
    3 => 'https://images.unsplash.com/photo-1556306535-0f09a537f0a3?w=400&q=80',
    4 => 'https://images.unsplash.com/photo-1577803645773-f96470509666?w=400&q=80',
    5 => 'https://images.unsplash.com/photo-1604446871775-185b09dd3ed4?w=400&q=80',
    6 => 'https://images.unsplash.com/photo-1591076482161-42ce6da69f67?w=400&q=80',
    7 => 'https://images.unsplash.com/photo-1572635196237-14b3f281503f?w=400&q=80',
    8 => 'https://images.unsplash.com/photo-1511499767150-a48a237f0083?w=400&q=80',
    9 => 'https://images.unsplash.com/photo-1618354691373-d851c5c3a990?w=400&q=80',
];

// Récupérer les produits vedettes
$stmt = $pdo->query("
    SELECT p.*, c.nom AS categorie, m.nom AS marque
    FROM produits p
    LEFT JOIN categories c ON p.id_categorie = c.id
    LEFT JOIN marques m ON p.id_marque = m.id
    WHERE p.actif = 1
    ORDER BY p.created_at DESC
    LIMIT 9
");
$produits = $stmt->fetchAll();

// Récupérer les catégories
$categories = $pdo->query("SELECT * FROM categories WHERE actif = 1")->fetchAll();

// Images catégories
$images_cat = [
    'homme'  => 'https://images.unsplash.com/photo-1574258495973-f010dfbb5371?w=600&q=80',
    'femme'  => 'https://images.unsplash.com/photo-1508296695146-257a814070b4?w=600&q=80',
    'enfant' => 'https://images.unsplash.com/photo-1591076482161-42ce6da69f67?w=600&q=80',
    'sport'  => 'https://images.unsplash.com/photo-1556306535-0f09a537f0a3?w=600&q=80',
];

// Récupérer les avis approuvés
$avis = $pdo->query("
    SELECT a.*, p.nom AS produit
    FROM avis a
    LEFT JOIN produits p ON a.id_produit = p.id
    WHERE a.approuve = 1
    ORDER BY a.created_at DESC
    LIMIT 3
")->fetchAll();

$flash = getFlash();
$nbPanier = nombreArticlesPanier();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>VisionLux — Lunettes Optiques Premium</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
<style>
  .cat-card {
    position: relative;
    overflow: hidden;
    height: 220px;
  }
  .cat-bg {
    position: absolute; inset: 0;
    background-size: cover;
    background-position: center;
    transition: transform 0.5s ease;
    filter: brightness(0.45);
  }
  .cat-card:hover .cat-bg { transform: scale(1.07); filter: brightness(0.35); }
  .cat-content {
    position: relative; z-index: 2;
    display: flex; flex-direction: column;
    align-items: center; justify-content: center;
    height: 100%;
  }
  .product-img img {
    width: 100%; height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
  }
  .product-card:hover .product-img img { transform: scale(1.05); }
  .hero-img-bg {
    position: absolute; inset: 0;
    background: url('https://images.unsplash.com/photo-1574258495973-f010dfbb5371?w=800&q=80') center/cover no-repeat;
    filter: brightness(0.18);
  }
</style>
</head>
<body>

<?php if ($flash): ?>
<div class="flash flash-<?= $flash['type'] ?>"><?= e($flash['message']) ?></div>
<?php endif; ?>

<!-- NAVIGATION -->
<nav>
  <div class="nav-logo">Vision<span>Lux</span></div>
  <ul class="nav-links">
    <li><a href="#categories">Collections</a></li>
    <li><a href="pages/boutique.php">Boutique</a></li>
    <li><a href="#services">Services</a></li>
    <li><a href="pages/contact.php">Contact</a></li>
  </ul>
  <div class="nav-actions">
    <?php if (clientConnecte()): ?>
      <a href="pages/mon-compte.php" class="nav-lien">Mon compte</a>
    <?php else: ?>
      <a href="pages/connexion.php" class="nav-lien">Connexion</a>
    <?php endif; ?>
    <a href="pages/panier.php" class="cart-icon">
      🛒<span class="cart-badge"><?= $nbPanier ?></span>
    </a>
  </div>
</nav>

<!-- HERO -->
<section class="hero" style="position:relative;">
  <div class="hero-img-bg"></div>
  <div class="hero-left" style="position:relative;z-index:2;">
    <p class="hero-tag">✦ Collection 2026</p>
    <h1 class="hero-title">L'art de<br><em>voir</em> avec<br>élégance</h1>
    <p class="hero-subtitle">
      Découvrez notre sélection exclusive de lunettes optiques premium —
      alliant précision optique et design avant-gardiste.
    </p>
    <div class="hero-ctas">
      <a href="pages/boutique.php" class="btn-primary">Explorer la collection</a>
      <a href="#services" class="btn-ghost">→ Nos services</a>
    </div>
    <div class="hero-stats">
      <div><div class="stat-val">500+</div><div class="stat-label">Modèles</div></div>
      <div><div class="stat-val">98%</div><div class="stat-label">Satisfaits</div></div>
      <div><div class="stat-val">10 ans</div><div class="stat-label">D'expertise</div></div>
    </div>
  </div>
  <div class="hero-right" style="position:relative;z-index:2;">
    <div class="hero-visual" style="overflow:hidden;border:none;">
      <img src="https://images.unsplash.com/photo-1574258495973-f010dfbb5371?w=700&q=85"
           alt="Lunettes premium"
           style="width:100%;height:100%;object-fit:cover;opacity:0.9;">
      <div class="floating-badge badge-new">Nouveau</div>
      <div class="floating-badge badge-price">Dès <?= prix(28000) ?></div>
    </div>
  </div>
</section>

<!-- CATEGORIES -->
<section class="categories" id="categories">
  <div class="section-header">
    <span class="section-tag">Nos univers</span>
    <h2 class="section-title">Explorez nos <em>collections</em></h2>
  </div>
  <div class="cat-grid">
    <?php foreach ($categories as $cat):
      $img = $images_cat[$cat['slug']] ?? 'https://images.unsplash.com/photo-1574258495973-f010dfbb5371?w=600&q=80';
    ?>
    <a href="pages/boutique.php?categorie=<?= e($cat['slug']) ?>" class="cat-card">
      <div class="cat-bg" style="background-image:url('<?= $img ?>')"></div>
      <div class="cat-content">
        <span class="cat-icon">👓</span>
        <div class="cat-name"><?= e($cat['nom']) ?></div>
      </div>
    </a>
    <?php endforeach; ?>
  </div>
</section>

<!-- PRODUITS VEDETTES -->
<section class="products" id="produits">
  <div class="section-header">
    <span class="section-tag">Notre sélection</span>
    <h2 class="section-title">Produits <em>vedettes</em></h2>
  </div>
  <div class="product-grid">
    <?php foreach ($produits as $p):
      $img_url = $images_produits[$p['id']] ?? 'https://images.unsplash.com/photo-1574258495973-f010dfbb5371?w=400&q=80';
    ?>
    <div class="product-card">
      <div class="product-img" style="overflow:hidden;">
        <?php if ($p['badge']): ?>
          <span class="product-label label-<?= e($p['badge']) ?>">
            <?= $p['badge'] === 'new' ? 'Nouveau' : ($p['badge'] === 'sale' ? 'Promo' : 'Best-seller') ?>
          </span>
        <?php endif; ?>
        <img src="<?= $img_url ?>" alt="<?= e($p['nom']) ?>" loading="lazy">
      </div>
      <div class="product-info">
        <div class="product-brand"><?= e($p['marque']) ?></div>
        <div class="product-name"><?= e($p['nom']) ?></div>
        <div class="product-desc"><?= e(substr($p['description'], 0, 80)) ?>...</div>
        <div class="product-footer">
          <div>
            <span class="product-price"><?= prix($p['prix_promo'] ?? $p['prix']) ?></span>
            <?php if ($p['prix_promo']): ?>
              <span class="price-old"><?= prix($p['prix']) ?></span>
            <?php endif; ?>
          </div>
          <form method="POST" action="pages/panier.php" style="margin:0;">
            <input type="hidden" name="action" value="ajouter">
            <input type="hidden" name="id_produit" value="<?= $p['id'] ?>">
            <input type="hidden" name="redirect" value="/">
            <button type="submit" class="add-to-cart">+ Ajouter</button>
          </form>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <div style="text-align:center;margin-top:3rem;">
    <a href="pages/boutique.php" class="btn-primary">Voir tous les produits</a>
  </div>
</section>

<!-- BANNIÈRE PROMO -->
<div style="background:var(--gold);color:var(--dark);padding:3rem 5rem;display:flex;justify-content:space-between;align-items:center;gap:2rem;flex-wrap:wrap;">
  <div style="font-family:'Cormorant Garamond',serif;font-size:2rem;font-weight:300;">
    Bénéficiez de <em>-20%</em> sur votre première commande avec le code <strong>VISION20</strong>
  </div>
  <a href="pages/boutique.php" style="padding:0.9rem 2rem;background:var(--dark);color:var(--gold);text-decoration:none;font-size:0.82rem;font-weight:500;letter-spacing:0.1em;text-transform:uppercase;">
    Profiter maintenant
  </a>
</div>

<!-- SERVICES -->
<section class="services" id="services">
  <div class="section-header">
    <span class="section-tag">Notre engagement</span>
    <h2 class="section-title">Des services <em>d'exception</em></h2>
  </div>
  <div class="services-grid">
    <div class="service-card">
      <div class="service-icon">🚚</div>
      <div class="service-title">Livraison rapide</div>
      <div class="service-desc">Livraison en 24–48h dans tout le Bénin.</div>
    </div>
    <div class="service-card">
      <div class="service-icon">🔬</div>
      <div class="service-title">Examen de vue gratuit</div>
      <div class="service-desc">Offert pour tout achat de monture.</div>
    </div>
    <div class="service-card">
      <div class="service-icon">🔄</div>
      <div class="service-title">Retour 30 jours</div>
      <div class="service-desc">Retour sans question sous 30 jours.</div>
    </div>
    <div class="service-card">
      <div class="service-icon">🛡️</div>
      <div class="service-title">Garantie 2 ans</div>
      <div class="service-desc">Toutes nos montures garanties 2 ans.</div>
    </div>
  </div>
</section>

<!-- AVIS CLIENTS -->
<?php if (!empty($avis)): ?>
<section class="testimonials">
  <div class="section-header">
    <span class="section-tag">Avis clients</span>
    <h2 class="section-title">Ce que disent nos <em>clients</em></h2>
  </div>
  <div class="testi-grid">
    <?php foreach ($avis as $a): ?>
    <div class="testi-card">
      <div class="testi-stars"><?= str_repeat('★', $a['note']) . str_repeat('☆', 5 - $a['note']) ?></div>
      <p class="testi-text"><?= e($a['commentaire']) ?></p>
      <div class="testi-author">
        <div class="testi-avatar"><?= strtoupper(substr($a['nom'], 0, 2)) ?></div>
        <div><div class="testi-name"><?= e($a['nom']) ?></div></div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>
<?php else: ?>
<!-- Avis par défaut si aucun en base -->
<section class="testimonials">
  <div class="section-header">
    <span class="section-tag">Avis clients</span>
    <h2 class="section-title">Ce que disent nos <em>clients</em></h2>
  </div>
  <div class="testi-grid">
    <div class="testi-card">
      <div class="testi-stars">★★★★★</div>
      <p class="testi-text">Qualité impeccable, service exceptionnel. Je recommande vivement VisionLux !</p>
      <div class="testi-author">
        <div class="testi-avatar">AM</div>
        <div><div class="testi-name">Amadou M.</div><div style="font-size:0.75rem;color:var(--muted);">Cotonou, Bénin</div></div>
      </div>
    </div>
    <div class="testi-card">
      <div class="testi-stars">★★★★★</div>
      <p class="testi-text">Excellent choix et rapport qualité-prix imbattable. Bravo à l'équipe !</p>
      <div class="testi-author">
        <div class="testi-avatar">FA</div>
        <div><div class="testi-name">Fatoumata A.</div><div style="font-size:0.75rem;color:var(--muted);">Porto-Novo, Bénin</div></div>
      </div>
    </div>
    <div class="testi-card">
      <div class="testi-stars">★★★★☆</div>
      <p class="testi-text">L'équipe m'a aidé à choisir la monture parfaite pour ma morphologie. Merci !</p>
      <div class="testi-author">
        <div class="testi-avatar">KD</div>
        <div><div class="testi-name">Koffi D.</div><div style="font-size:0.75rem;color:var(--muted);">Parakou, Bénin</div></div>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- NEWSLETTER -->
<div class="newsletter">
  <div class="section-tag">Restez informé</div>
  <h2 class="newsletter-title">Newsletter VisionLux</h2>
  <p class="newsletter-sub">Recevez nos offres exclusives directement dans votre boîte mail.</p>
  <form method="POST" action="pages/newsletter.php" class="newsletter-form">
    <input class="newsletter-input" type="email" name="email" placeholder="Votre adresse e-mail" required>
    <button type="submit" class="newsletter-btn">S'inscrire</button>
  </form>
</div>

<!-- FOOTER -->
<footer>
  <div class="footer-grid">
    <div>
      <div class="footer-logo">Vision<em>Lux</em></div>
      <p class="footer-tagline">Votre spécialiste en lunettes optiques premium depuis 2014.</p>
    </div>
    <div class="footer-col">
      <h4>Collections</h4>
      <ul>
        <?php foreach ($categories as $cat): ?>
        <li><a href="pages/boutique.php?categorie=<?= e($cat['slug']) ?>"><?= e($cat['nom']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Mon compte</h4>
      <ul>
        <li><a href="pages/connexion.php">Connexion</a></li>
        <li><a href="pages/inscription.php">Inscription</a></li>
        <li><a href="pages/mon-compte.php">Mes commandes</a></li>
        <li><a href="pages/panier.php">Mon panier</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Contact</h4>
      <ul>
        <li><a href="#">📍 Cotonou, Bénin</a></li>
        <li><a href="#">📞 +229 XX XX XX XX</a></li>
        <li><a href="#">✉️ info@visionlux.bj</a></li>
        <li><a href="#">⏰ Lun–Sam : 8h–19h</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <p class="footer-copy">© <?= date('Y') ?> VisionLux. Tous droits réservés.</p>
    <div class="footer-pay">
      <span class="pay-badge">MTN MoMo</span>
      <span class="pay-badge">Moov Money</span>
      <span class="pay-badge">Visa</span>
      <span class="pay-badge">Mastercard</span>
    </div>
  </div>
</footer>

<script src="assets/js/main.js"></script>
</body>
</html>