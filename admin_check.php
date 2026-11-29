<?php
// On démarre la session si elle n'est pas déjà lancée
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Vérification : si l'utilisateur n'est pas connecté 
// ou si son rôle n'est pas 'admin'
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "<div style='font-family: Arial; text-align: center; margin-top: 50px;'>";
    echo "<h1 style='color: #e74c3c;'>Accès Refusé !</h1>";
    echo "<p style='color: #7f8c8d;'>Désolé, cette page est réservée exclusivement à l'administrateur du site.</p>";
    echo "<a href='index.php' style='text-decoration: none; color: #3498db; font-weight: bold;'>Retour à l'accueil</a>";
    echo "</div>";
    
    // On arrête l'exécution du reste de la page
    exit();
}
?>