<?php
// ============================================
//  includes/connexion.php
//  Connexion à la base de données MySQL (WAMP)
// ============================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // utilisateur WAMP par défaut
define('DB_PASS', '');            // mot de passe vide par défaut sur WAMP
define('DB_NAME', 'vision_luxe'); // ← nom exact de votre base de données
define('DB_CHARSET', 'utf8mb4');

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET,
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die("<div style='font-family:sans-serif;background:#1a0000;color:#ff6b6b;padding:2rem;margin:2rem;border:1px solid #ff0000;'>
        <h2>❌ Erreur de connexion à la base de données</h2>
        <p>" . $e->getMessage() . "</p>
        <hr style='border-color:#ff0000;margin:1rem 0;'>
        <p style='color:#aaa;font-size:0.85rem;'>Vérifiez que WAMP est bien démarré (icône verte)</p>
    </div>");
}