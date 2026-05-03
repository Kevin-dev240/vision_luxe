<?php
// ============================================
//  pages/commande.php — Finaliser la commande
// ============================================
session_start();
require_once '../includes/connexion.php';
require_once '../includes/fonctions.php';

if (!clientConnecte()) redirect('connexion.php?redirect=commande');

$panier = getPanier();
if (empty($panier)) { setFlash('error', 'Votre panier est vide.'); redirect('boutique.php'); }

// Infos client
$client = $pdo->prepare("SELECT * FROM clients WHERE id = ?");
$client->execute([$_SESSION['client_id']]);
$client = $client->fetch();

$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom       = trim($_POST['nom'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $adresse   = trim($_POST['adresse'] ?? '');
    $paiement  = $_POST['mode_paiement'] ?? 'especes';

    if (!$nom)     $erreurs[] = "Nom requis.";
    if (!$email)   $erreurs[] = "Email requis.";
    if (!$adresse) $erreurs[] = "Adresse de livraison requise.";

    if (empty($erreurs)) {
        $total  = totalPanier();
        $numero = genererNumeroCommande();

        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare("
                INSERT INTO commandes (numero, id_client, nom_client, email_client, telephone_client, adresse_livraison, total, mode_paiement)
                VALUES (?,?,?,?,?,?,?,?)
            ");
            $stmt->execute([$numero, $_SESSION['client_id'], $nom, $email, $telephone, $adresse, $total, $paiement]);
            $idCommande = $pdo->lastInsertId();

            foreach ($panier as $item) {
                $d = $pdo->prepare("INSERT INTO commandes_details (id_commande, id_produit, nom_produit, quantite, prix_unitaire, sous_total) VALUES (?,?,?,?,?,?)");
                $d->execute([$idCommande, $item['id'], $item['nom'], $item['quantite'], $item['prix'], $item['prix'] * $item['quantite']]);
                // Décrémenter le stock
                $pdo->prepare("UPDATE produits SET stock = stock - ? WHERE id = ?")->execute([$item['quantite'], $item['id']]);
            }
            $pdo->commit();
            $_SESSION['panier'] = [];
            setFlash('success', "Commande {$numero} passée avec succès !");
            redirect('mon-compte.php');
        } catch (Exception $ex) {
            $pdo->rollBack();
            $erreurs[] = "Erreur lors de la commande. Veuillez réessayer.";
        }
    }
}

$total = totalPanier();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Commande — VisionLux</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav>
  <a href="../index.php" class="nav-logo">Vision<span>Lux</span></a>
  <div class="nav-actions"><a href="panier.php" class="nav-lien">← Retour au panier</a></div>
</nav>

<div class="page-header">
  <h1>Finaliser la <em>commande</em></h1>
</div>

<div class="commande-layout">
  <div class="commande-form-zone">
    <?php if (!empty($erreurs)): ?>
      <div class="alert alert-error"><?php foreach ($erreurs as $e): ?><p>• <?= e($e) ?></p><?php endforeach; ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="form-section">
        <h3>Informations de livraison</h3>
        <div class="form-row">
          <div class="form-group">
            <label>Nom complet *</label>
            <input type="text" name="nom" value="<?= e($client['prenom'] . ' ' . $client['nom']) ?>" required>
          </div>
          <div class="form-group">
            <label>Email *</label>
            <input type="email" name="email" value="<?= e($client['email']) ?>" required>
          </div>
        </div>
        <div class="form-group">
          <label>Téléphone</label>
          <input type="tel" name="telephone" value="<?= e($client['telephone']) ?>" placeholder="+229 XX XX XX XX">
        </div>
        <div class="form-group">
          <label>Adresse de livraison *</label>
          <textarea name="adresse" rows="3" required placeholder="Quartier, rue, ville…"><?= e($client['adresse']) ?></textarea>
        </div>
      </div>

      <div class="form-section">
        <h3>Mode de paiement</h3>
        <div class="paiement-options">
          <label class="paiement-option">
            <input type="radio" name="mode_paiement" value="mtn_momo" checked>
            <span>📱 MTN MoMo</span>
          </label>
          <label class="paiement-option">
            <input type="radio" name="mode_paiement" value="moov_money">
            <span>📱 Moov Money</span>
          </label>
          <label class="paiement-option">
            <input type="radio" name="mode_paiement" value="visa">
            <span>💳 Visa</span>
          </label>
          <label class="paiement-option">
            <input type="radio" name="mode_paiement" value="especes">
            <span>💵 Espèces à la livraison</span>
          </label>
        </div>
      </div>

      <button type="submit" class="btn-primary" style="width:100%;font-size:1rem;padding:1.1rem;">
        ✓ Confirmer ma commande — <?= prix($total) ?>
      </button>
    </form>
  </div>

  <!-- RÉCAP COMMANDE -->
  <div class="commande-recap">
    <h3 style="font-family:'Cormorant Garamond',serif;margin-bottom:1.5rem;">Votre commande</h3>
    <?php foreach ($panier as $item): ?>
    <div class="recap-item">
      <span><?= e($item['nom']) ?> × <?= $item['quantite'] ?></span>
      <span><?= prix($item['prix'] * $item['quantite']) ?></span>
    </div>
    <?php endforeach; ?>
    <div class="recap-total">
      <span>Total</span><span><?= prix($total) ?></span>
    </div>
    <div style="font-size:0.78rem;color:var(--muted);margin-top:1rem;text-align:center;">🚚 Livraison gratuite incluse</div>
  </div>
</div>
</body>
</html>