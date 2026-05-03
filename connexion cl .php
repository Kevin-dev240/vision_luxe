<?php
// ============================================
//  pages/connexion.php
// ============================================
session_start();
require_once '../includes/connexion.php';
require_once '../includes/fonctions.php';

if (clientConnecte()) redirect('mon-compte.php');

$erreur = '';
$redirectApres = $_GET['redirect'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $mdp   = $_POST['mot_de_passe'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM clients WHERE email = ? AND actif = 1");
    $stmt->execute([$email]);
    $client = $stmt->fetch();

    if ($client && password_verify($mdp, $client['mot_de_passe'])) {
        $_SESSION['client_id']  = $client['id'];
        $_SESSION['client_nom'] = $client['prenom'];
        setFlash('success', 'Bienvenue ' . $client['prenom'] . ' !');
        if ($redirectApres) redirect($redirectApres . '.php');
        redirect('mon-compte.php');
    } else {
        $erreur = 'Email ou mot de passe incorrect.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Connexion — VisionLux</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav>
  <a href="../index.php" class="nav-logo">Vision<span>Lux</span></a>
  <div class="nav-actions"><a href="inscription.php" class="nav-lien">Créer un compte</a></div>
</nav>

<div class="auth-container">
  <div class="auth-card">
    <h2 class="auth-title">Se <em>connecter</em></h2>

    <?php if ($erreur): ?>
      <div class="alert alert-error"><p><?= e($erreur) ?></p></div>
    <?php endif; ?>

    <form method="POST">
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" required autofocus>
      </div>
      <div class="form-group">
        <label>Mot de passe</label>
        <input type="password" name="mot_de_passe" required>
      </div>
      <button type="submit" class="btn-primary" style="width:100%;margin-top:1rem;">Se connecter</button>
    </form>
    <p style="text-align:center;margin-top:1.5rem;font-size:0.85rem;color:var(--muted);">
      Pas encore de compte ? <a href="inscription.php" style="color:var(--gold);">S'inscrire gratuitement</a>
    </p>
  </div>
</div>
</body>
</html>