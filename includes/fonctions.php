<?php
// ============================================
//  includes/fonctions.php
//  Fonctions utilitaires du site
// ============================================

// Sécuriser l'affichage des données
function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

// Formater un prix en FCFA
function prix($montant) {
    return number_format($montant, 0, ',', ' ') . ' FCFA';
}

// Générer un numéro de commande unique
function genererNumeroCommande() {
    return 'VL-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));
}

// Vérifier si un client est connecté
function clientConnecte() {
    return isset($_SESSION['client_id']);
}

// Vérifier si un admin est connecté
function adminConnecte() {
    return isset($_SESSION['admin_id']);
}

// Rediriger
function redirect($url) {
    header("Location: $url");
    exit;
}

// Récupérer le panier depuis la session
function getPanier() {
    return $_SESSION['panier'] ?? [];
}

// Total du panier
function totalPanier() {
    $panier = getPanier();
    return array_sum(array_map(fn($item) => $item['prix'] * $item['quantite'], $panier));
}

// Nombre d'articles dans le panier
function nombreArticlesPanier() {
    $panier = getPanier();
    return array_sum(array_column($panier, 'quantite'));
}

// Message flash (succès / erreur)
function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

// Afficher un badge de statut commande
function badgeStatut($statut) {
    $badges = [
        'en_attente'    => ['label' => 'En attente',    'color' => '#E8A000'],
        'confirmee'     => ['label' => 'Confirmée',     'color' => '#2563EB'],
        'en_preparation'=> ['label' => 'En préparation','color' => '#7C3AED'],
        'expediee'      => ['label' => 'Expédiée',      'color' => '#0891B2'],
        'livree'        => ['label' => 'Livrée',        'color' => '#16A34A'],
        'annulee'       => ['label' => 'Annulée',       'color' => '#DC2626'],
    ];
    $b = $badges[$statut] ?? ['label' => $statut, 'color' => '#6B7280'];
    return "<span style='background:{$b['color']};color:#fff;padding:3px 10px;border-radius:4px;font-size:0.78rem;'>{$b['label']}</span>";
}