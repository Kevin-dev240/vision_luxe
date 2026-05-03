<?php
// ============================================
//  admin/login.php — Connexion administrateur
// ============================================
session_start();
require_once '../includes/connexion.php';

if (isset($_SESSION['admin_id'])) { header('Location: index.php'); exit; }

$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $mdp   = $_POST['mot_de_passe'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ?");
    $stmt->execute([$email]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($mdp, $admin['mot_de_passe'])) {
        $_SESSION['admin_id']  = $admin['id'];
        $_SESSION['admin_nom'] = $admin['nom'];
        $_SESSION['admin_role']= $admin['role'];
        header('Location: index.php');
        exit;
    } else {
        $erreur = 'Email ou mot de passe incorrect.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login — VisionLux</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="admin-body" style="justify-content:center;align-items:center;display:flex;min-height:100vh;">
<div style="background:#1C1A16;border:1px solid rgba(201,169,110,0.15);padding:3rem;width:100%;max-width:400px;">
  <div style="font-family:'Cormorant Garamond',serif;font-size:1.8rem;font-weight:300;color:#C9A96E;text-align:center;margin-bottom:2rem;">
    Vision<em>Lux</em><br><small style="font-size:0.7rem;color:#857E73;letter-spacing:0.15em;">ADMINISTRATION</small>
  </div>
  <?php if ($erreur): ?>
    <div class="alert-admin alert-danger" style="margin-bottom:1.5rem;"><?= htmlspecialchars($erreur) ?></div>
  <?php endif; ?>
  <form method="POST">
    <div class="form-group">
      <label>Email</label>
      <input type="email" name="email" required autofocus style="width:100%;background:#0F0E0C;border:1px solid rgba(201,169,110,0.2);color:#F8F4EE;padding:0.8rem 1rem;font-family:'DM Sans',sans-serif;">
    </div>
    <div class="form-group" style="margin-top:1rem;">
      <label>Mot de passe</label>
      <input type="password" name="mot_de_passe" required style="width:100%;background:#0F0E0C;border:1px solid rgba(201,169,110,0.2);color:#F8F4EE;padding:0.8rem 1rem;font-family:'DM Sans',sans-serif;">
    </div>
    <button type="submit" style="width:100%;margin-top:1.5rem;padding:0.9rem;background:#C9A96E;border:none;color:#0F0E0C;font-family:'DM Sans',sans-serif;font-size:0.85rem;font-weight:500;letter-spacing:0.1em;text-transform:uppercase;cursor:pointer;">
      Se connecter
    </button>
  </form>
  <p style="text-align:center;margin-top:1.5rem;font-size:0.78rem;color:#857E73;">
    Mot de passe par défaut : <code>admin123</code>
  </p>
</div>
</body>
</html>