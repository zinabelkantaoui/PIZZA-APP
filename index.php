<?php
session_start();

// Vérification de l'authentification
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include 'db.php'; 

// Récupération des pizzas depuis la base de données
$stmt = $pdo->query("SELECT * FROM produit");
$pizzas = $stmt->fetchAll();
?>
<?php
// 1. Spécifier l'utilisateur connecté (hamza ID = 1) pour la simulation
$id_user_actuel = 1; 

try {
    // 2. Récupérer la dernière pizza commandée depuis la base de données
    $stmt_ia = $pdo->query("SELECT nom_pizza FROM commandes WHERE id_user = $id_user_actuel ORDER BY id_commande DESC LIMIT 1");
    $row_pizza = $stmt_ia->fetch();

    $pizza_favorite = "Pizza Fruits de mer"; // Valeur par défaut
    if ($row_pizza && !empty($row_pizza['nom_pizza']) && $row_pizza['nom_pizza'] != 'NaN') {
        $pizza_favorite = $row_pizza['nom_pizza'];
    }

    // 3. Logique de l'algorithme de recommandation (Smart Suggestion)
    if (strpos($pizza_favorite, "Fruits de mer") !== false || strpos($pizza_favorite, "Thon") !== false) {
        $boisson = "Coca-Cola Zéro 🥤 (Idéal avec le poisson)";
        $supplement = "Sauce Mayo-Ail 🥫";
    } elseif (strpos($pizza_favorite, "Quatre Fromages") !== false || strpos($pizza_favorite, "Margherita") !== false) {
        $boisson = "Jus d'Orange Frais 🍊 (Léger et fruité)";
        $supplement = "Supplément Fromage Fondu 🧀";
    } else {
        $boisson = "Coca-Cola Standard 🥤";
        $supplement = "Sauce Algérienne 🥫";
    }
} catch (Exception $e) {
    // Masquer les erreurs pour garantir la continuité du site
}
?>

<div style="background-color: #fff3cd; border: 2px dashed #ffc107; padding: 20px; margin: 20px auto; border-radius: 10px; font-family: 'Poppins', sans-serif; max-width: 1200px; text-align: left; direction: ltr; position: relative; z-index: 999;">
    <h3 style="color: #856404; margin-top: 0; display: flex; align-items: center; gap: 8px;">
        💡 Smart Recommandation (IA System)
    </h3>
    <p style="color: #533f03; font-size: 16px;">
        Puisque vous aimez commander la <strong><span style="color: #d9381e;"><?php echo htmlspecialchars($pizza_favorite); ?></span></strong>, notre système intelligent vous suggère cette combinaison idéale aujourd'hui :
    </p>
    <ul style="padding-left: 20px; color: #333; font-size: 15px; list-style-type: square; line-height: 1.8;">
        <li><strong>Boisson suggérée :</strong> <?php echo $boisson; ?></li>
        <li><strong>Supplément recommandé :</strong> <?php echo $supplement; ?></li>
    </ul>
     <button onclick="alert('L\'offre intelligente a été ajoutée au panier !'); document.getElementById('panier-count').innerText = ' (2)';" style="background-color: #ffc107; border: none; padding: 10px 18px; border-radius: 5px; cursor: pointer; font-weight: bold;" type="button">
        Ajouter l'offre intelligente au panier 🛒
     </button>
</div>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pizzeria Royale - Menu</title>
    <style>
        :root { --primary: #e74c3c; --dark: #2c3e50; --light: #ecf0f1; }
        body { font-family: 'Poppins', sans-serif; background: var(--light); margin: 0; padding: 0; }
        
        /* Navigation */
        nav { background: var(--dark); color: white; padding: 15px 50px; display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 24px; font-weight: bold; color: var(--primary); }
        .nav-links a { color: white; text-decoration: none; margin-left: 20px; }
        .logout { background: var(--primary); padding: 8px 15px; border-radius: 5px; transition: 0.3s; }
        .logout:hover { background: #c0392b; }

        /* En-tête (Hero) */
        .hero { background: #34495e; color: white; padding: 60px 20px; text-align: center; }
        
        /* Grille des Produits */
        .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
        .pizza-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px; }
        
        /* Style des Cartes Pizza */
        .pizza-card { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 20px rgba(0,0,0,0.1); transition: transform 0.3s; }
        .pizza-card:hover { transform: translateY(-10px); }
        .pizza-img { width: 100%; height: 200px; object-fit: cover; background: #ddd; }
        .pizza-info { padding: 20px; }
        .pizza-info h3 { margin: 0; color: var(--dark); font-size: 22px; }
        .pizza-info .cat { color: #7f8c8d; font-size: 14px; text-transform: uppercase; margin-bottom: 10px; display: block; }
        .pizza-price { font-size: 20px; font-weight: bold; color: var(--primary); margin: 10px 0; }
        
        /* Bouton Ajouter au Panier */
        .btn-order { display: block; width: 100%; text-align: center; background: var(--dark); color: white; padding: 12px; text-decoration: none; border-radius: 5px; font-weight: bold; transition: 0.3s; box-sizing: border-box; }
        .btn-order:hover { background: #1a252f; border-left: 5px solid var(--primary); }
    </style>
</head>
<body>

<nav>
    <div class="logo">🍕 PIZZERIA ROYALE</div>
    <div class="nav-links">
        <span>Bienvenue, <strong><?php echo $_SESSION['user']; ?></strong></span>
        <a href="panier.php" style="color: #f1c40f;">🛒 Mon Panier<span id="panier-count"></span></a>
        <a href="logout.php" class="logout">Déconnexion</a>
    </div>
</nav>

<div class="hero">
    <h1>Découvrez nos meilleures Pizzas</h1>
    <p>Des ingrédients frais pour un goût inoubliable</p>
</div>
<div class="container">
    <div class="pizza-grid">
        <?php foreach($pizzas as $p): ?>
        <div class="pizza-card">
             <img src="images/<?php echo $p['image']; ?>" alt="<?php echo htmlspecialchars($p['nom']); ?>" class="pizza-img" style="width: 100%; height: 180px; object-fit: cover; border-radius: 8px;">
        <div class="pizza-info">
                <span class="cat"><?php echo $p['categorie']; ?></span>
                <h3><?php echo $p['nom']; ?></h3>
                <div class="pizza-price"><?php echo $p['prix']; ?> DH</div>
                
                <a href='panier.php?action=add&id_pizza=<?php echo $p['id_pizza']; ?>' class='btn-order'>🛒 Ajouter au Panier</a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>
