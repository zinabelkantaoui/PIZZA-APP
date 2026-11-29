<?php
session_start();
include 'db.php';

// --- LOGIQUE DU PANIER ---

// 1. Ajouter un produit au panier
if (isset($_GET['action']) && $_GET['action'] == "add") {
    $id = $_GET['id_pizza'];
    
    // Initialiser le panier s'il n'existe pas encore
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array();
    }
    
    // Ajouter l'identifiant du produit au tableau du panier
    $_SESSION['cart'][] = $id;
    
    // Rediriger vers la page d'accueil pour continuer les achats
    header("Location: index.php");
    exit();
}

// 2. Vider le panier
if (isset($_GET['action']) && $_GET['action'] == "clear") {
    unset($_SESSION['cart']);
    header("Location: panier.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Panier - Pizzeria Royale</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: #f4f7f6; margin: 0; padding: 40px; }
        .container { max-width: 900px; margin: auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        h2 { color: #2c3e50; border-bottom: 2px solid #e67e22; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background-color: #e67e22; color: white; border-radius: 4px 4px 0 0; }
        .total-section { text-align: right; margin-top: 30px; }
        .total-price { font-size: 28px; color: #2c3e50; font-weight: bold; }
        .actions { display: flex; justify-content: space-between; margin-top: 30px; }
        .btn { padding: 12px 25px; text-decoration: none; border-radius: 6px; font-weight: bold; transition: 0.3s; }
        .btn-back { background-color: #95a5a6; color: white; }
        .btn-clear { background-color: #e74c3c; color: white; }
        .btn-checkout { background-color: #27ae60; color: white; }
        .btn:hover { opacity: 0.8; }
        .empty-msg { text-align: center; color: #7f8c8d; font-size: 18px; }
    </style>
</head>
<body>

<div class="container">
    <h2>🛒 Récapitulatif de votre commande</h2>

    <?php if (empty($_SESSION['cart'])): ?>
        <div class="empty-msg">
            <p>Votre panier est actuellement vide.</p>
            <a href="index.php" class="btn btn-back">Retourner au menu</a>
        </div>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Prix Unitaire</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $total = 0;
                // Parcourir les IDs stockés dans la session
                foreach ($_SESSION['cart'] as $product_id) {
                    $query = $pdo->prepare("SELECT * FROM produit WHERE id_pizza = ?");
                    $query->execute([$product_id]);
                    $item = $query->fetch();
                    
                    if ($item) {
                        $total += $item['prix'];
                        echo "<tr>
                                <td><strong>{$item['nom']}</strong></td>
                                <td>{$item['prix']} DH</td>
                              </tr>";
                    }
                }
                ?>
            </tbody>
        </table>

        <div class="total-section">
            <span style="font-size: 18px; color: #7f8c8d;">Montant total à régler :</span><br>
            <span class="total-price"><?php echo number_format($total, 2); ?> DH</span>
        </div>

        <div class="actions">
            <a href="index.php" class="btn btn-back">⬅ Continuer mes achats</a>
            <a href="panier.php?action=clear" class="btn btn-clear">🗑 Vider le panier</a>
            <a href="#" class="btn btn-checkout" onclick="alert('Merci ! Votre commande est en cours de préparation.')">✅ Valider la commande</a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>