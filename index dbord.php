<?php
// ============================================
//  admin/index.php — Tableau de bord admin
// ============================================
session_start();
require_once '../includes/connexion.php';
require_once '../includes/fonctions.php';

// Vérification connexion admin
if (!adminConnecte()) {
    header('Location: login.php');
    exit;
}

// Stats globales
$stats = [
    'commandes'    => $pdo->query("SELECT COUNT(*) FROM commandes")->fetchColumn(),
    'clients'      => $pdo->query("SELECT COUNT(*) FROM clients")->fetchColumn(),
    'produits'     => $pdo->query("SELECT COUNT(*) FROM produits WHERE actif=1")->fetchColumn(),
    'revenue'      => $pdo->query("SELECT COALESCE(SUM(total),0) FROM commandes WHERE statut NOT IN ('annulee')")->fetchColumn(),
    'en_attente'   => $pdo->query("SELECT COUNT(*) FROM commandes WHERE statut='en_attente'")->fetchColumn(),
    'stock_faible' => $pdo->query("SELECT COUNT(*) FROM produits WHERE stock < 5 AND actif=1")->fetchColumn(),
];

// Dernières commandes
$dernieres = $pdo->query("
    SELECT c.*, cl.nom AS client_nom, cl.prenom AS client_prenom
    FROM commandes c
    LEFT JOIN clients cl ON c.id_client = cl.id
    ORDER BY c.created_at DESC LIMIT 8
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin — VisionLux</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="admin-body">

<aside class="admin-sidebar">
  <div class="admin-logo">Vision<em>Lux</em><br><small>Admin</small></div>
  <nav class="admin-nav">
    <a href="index.php" class="active">📊 Tableau de bord</a>
    <a href="commandes.php">📦 Commandes <?php if ($stats['en_attente'] > 0): ?><span class="badge"><?= $stats['en_attente'] ?></span><?php endif; ?></a>
    <a href="produits.php">👓 Produits <?php if ($stats['stock_faible'] > 0): ?><span class="badge badge-warn"><?= $stats['stock_faible'] ?></span><?php endif; ?></a>
    <a href="clients.php">👥 Clients</a>
    <a href="categories.php">📂 Catégories</a>
    <a href="newsletter.php">✉️ Newsletter</a>
    <a href="logout.php" style="margin-top:auto;color:#ef4444;">🚪 Déconnexion</a>
  </nav>
</aside>

<main class="admin-main">
  <div class="admin-topbar">
    <h1>Tableau de bord</h1>
    <span style="color:var(--muted);font-size:0.85rem;"><?= date('d/m/Y H:i') ?> — Bonjour, <?= e($_SESSION['admin_nom']) ?></span>
  </div>

  <!-- STATS CARDS -->
  <div class="stats-grid">
    <div class="stat-card">
      <div class="stat-icon">📦</div>
      <div class="stat-info">
        <div class="stat-number"><?= $stats['commandes'] ?></div>
        <div class="stat-label">Commandes totales</div>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon">💰</div>
      <div class="stat-info">
        <div class="stat-number"><?= prix($stats['revenue']) ?></div>
        <div class="stat-label">Chiffre d'affaires</div>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon">👥</div>
      <div class="stat-info">
        <div class="stat-number"><?= $stats['clients'] ?></div>
        <div class="stat-label">Clients inscrits</div>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon">👓</div>
      <div class="stat-info">
        <div class="stat-number"><?= $stats['produits'] ?></div>
        <div class="stat-label">Produits actifs</div>
      </div>
    </div>
  </div>

  <?php if ($stats['en_attente'] > 0 || $stats['stock_faible'] > 0): ?>
  <div class="admin-alerts">
    <?php if ($stats['en_attente'] > 0): ?>
      <div class="alert-admin alert-warn">
        ⚠️ <strong><?= $stats['en_attente'] ?> commande(s)</strong> en attente de traitement.
        <a href="commandes.php?statut=en_attente">Voir →</a>
      </div>
    <?php endif; ?>
    <?php if ($stats['stock_faible'] > 0): ?>
      <div class="alert-admin alert-danger">
        📉 <strong><?= $stats['stock_faible'] ?> produit(s)</strong> avec un stock inférieur à 5.
        <a href="produits.php?stock_faible=1">Voir →</a>
      </div>
    <?php endif; ?>
  </div>
  <?php endif; ?>

  <!-- DERNIÈRES COMMANDES -->
  <div class="admin-section">
    <div class="section-head">
      <h2>Dernières commandes</h2>
      <a href="commandes.php" class="btn-sm">Voir toutes</a>
    </div>
    <table class="admin-table">
      <thead>
        <tr><th>N°</th><th>Client</th><th>Total</th><th>Paiement</th><th>Statut</th><th>Date</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php foreach ($dernieres as $c): ?>
        <tr>
          <td><strong><?= e($c['numero']) ?></strong></td>
          <td><?= e($c['client_prenom'] . ' ' . $c['client_nom']) ?></td>
          <td><?= prix($c['total']) ?></td>
          <td style="font-size:0.8rem;"><?= e(str_replace('_',' ',$c['mode_paiement'])) ?></td>
          <td><?= badgeStatut($c['statut']) ?></td>
          <td style="font-size:0.8rem;color:var(--muted);"><?= date('d/m/Y H:i', strtotime($c['created_at'])) ?></td>
          <td><a href="commandes.php?id=<?= $c['id'] ?>" class="btn-sm">Détail</a></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</main>
</body>
</html>