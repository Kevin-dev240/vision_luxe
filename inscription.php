<?php
// ============================================
//  pages/inscription.php
// ============================================
session_start();
require_once '../includes/connexion.php';
require_once '../includes/fonctions.php';

if (clientConnecte()) redirect('mon-compte.php');

$erreurs = [];
$data = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['nom']     = trim($_POST['nom'] ?? '');
    $data['prenom']  = trim($_POST['prenom'] ?? '');
    $data['email']   = trim($_POST['email'] ?? '');
    $data['tel']     = trim($_POST['telephone'] ?? '');
    $mdp             = $_POST['mot_de_passe'] ?? '';
    $mdp2            = $_POST['mdp_confirm'] ?? '';

    if (!$data['nom'])    $erreurs[] = "Le nom est obligatoire.";
    if (!$data['prenom']) $erreurs[] = "Le prénom est obligatoire.";
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $erreurs[] = "Email invalide.";
    if (strlen($mdp) < 6) $erreurs[] = "Le mot de passe doit faire au moins 6 caractères.";
    if ($mdp !== $mdp2)   $erreurs[] = "Les mots de passe ne correspondent pas.";

    if (empty($erreurs)) {
        $check = $pdo->prepare("SELECT id FROM clients WHERE email = ?");
        $check->execute([$data['email']]);
        if ($check->fetch()) {
            $erreurs[] = "Cet email est déjà utilisé.";
        } else {
            $stmt = $pdo->prepare("INSERT INTO clients (nom, prenom, email, telephone, mot_de_passe) VALUES (?,?,?,?,?)");
            $stmt->execute([$data['nom'], $data['prenom'], $data['email'], $data['tel'], password_hash($mdp, PASSWORD_DEFAULT)]);
            $_SESSION['client_id']  = $pdo->lastInsertId();
            $_SESSION['client_nom'] = $data['prenom'];
            setFlash('success', 'Bienvenue ' . $data['prenom'] . ' ! Votre compte est créé.');
            redirect('mon-compte.php');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Inscription — VisionLux</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav>
  <a href="../index.php" class="nav-logo">Vision<span>Lux</span></a>
  <div class="nav-actions"><a href="connexion.php" class="nav-lien">Déjà inscrit ? Connexion</a></div>
</nav>

<div class="auth-container">
  <div class="auth-card">
    <h2 class="auth-title">Créer un <em>compte</em></h2>

    <?php if (!empty($erreurs)): ?>
      <div class="alert alert-error">
        <?php foreach ($erreurs as $e): ?><p>• <?= e($e) ?></p><?php endforeach; ?>
      </div>
    <?php endif; ?>

    <form method="POST">
      <div class="form-row">
        <div class="form-group">
          <label>Nom *</label>
          <input type="text" name="nom" value="<?= e($data['nom'] ?? '') ?>" required>
        </div>
        <div class="form-group">
          <label>Prénom *</label>
          <input type="text" name="prenom" value="<?= e($data['prenom'] ?? '') ?>" required>
        </div>
      </div>
      <div class="form-group">
        <label>Email *</label>
        <input type="email" name="email" value="<?= e($data['email'] ?? '') ?>" required>
      </div>
      <div class="form-group">
        <label>Téléphone</label>
        <input type="tel" name="telephone" value="<?= e($data['tel'] ?? '') ?>" placeholder="+229 XX XX XX XX">
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Mot de passe *</label>
          <input type="password" name="mot_de_passe" required minlength="6">
        </div>
        <div class="form-group">
          <label>Confirmer *</label>
          <input type="password" name="mdp_confirm" required>
        </div>
      </div>
      <button type="submit" class="btn-primary" style="width:100%;margin-top:1rem;">Créer mon compte</button>
    </form>
    <p style="text-align:center;margin-top:1.5rem;font-size:0.85rem;color:var(--muted);">
      Déjà un compte ? <a href="connexion.php" style="color:var(--gold);">Se connecter</a>
    </p>
  </div>
</div>
</body>
</html>