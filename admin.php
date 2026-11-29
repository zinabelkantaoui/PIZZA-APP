<?php 
// أول حاجة كنعيطو على العساس باش يحمي لينا هاد الصفحة
include 'admin_check.php';
include 'db.php'; // ضروري نزيدو هاد السطر باش يتصل بالداتابيز

// كود باش نحسبو شحال من commande كاينا في جدول commandes
$stmt = $pdo->query("SELECT COUNT(*) FROM commandes");
$total_orders = $stmt->fetchColumn();
// Récupérer le total des revenus (Chiffre d'affaires)
$stmt2 = $pdo->query("SELECT SUM(total_prix) FROM commandes");
$total_revenue = $stmt2->fetchColumn() ?: 0; // إذا كانت الداتابيز خاوية كيعطي 0
// Récupérer les 3 pizzas les plus vendues
$stmt3 = $pdo->query("SELECT nom_pizza, COUNT(*) as nb_ventes 
                      FROM commandes 
                      GROUP BY nom_pizza 
                      ORDER BY nb_ventes DESC 
                      LIMIT 3");
$top_pizzas = $stmt3->fetchAll();
// جلب تطور الأرباح اليومية
$stmt4 = $pdo->query("SELECT date_commande, SUM(total_prix) as daily_total 
                      FROM commandes 
                      GROUP BY date_commande 
                      ORDER BY date_commande ASC");
$chart_data = $stmt4->fetchAll();

// تحضير البيانات للمبيان (Dates et Montants)
$dates = [];
$amounts = [];
foreach ($chart_data as $row) {
    $dates[] = $row['date_commande'];
    $amounts[] = $row['daily_total'];
}
?> 

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de Bord - Pizzeria Royale</title>
    <style>
        body { font-family: Arial; background-color: #f4f4f4; text-align: center; padding: 50px; }
        .container { background: white; padding: 30px; border-radius: 10px; display: inline-block; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h1 { color: #e74c3c; }
        .menu-admin { margin-top: 20px; }
        .menu-admin a { display: block; margin: 10px; padding: 10px; background: #3498db; color: white; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Bienvenue dans l'espace Administration 🍕</h1>
        <div style="display: flex; justify-content: center; gap: 20px; margin-bottom: 30px;">
            <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 220px; text-align: center; border-top: 4px solid #3498db;">
                 <h3 style="color: #333; margin-top: 0; font-size: 16px;">Total Commandes</h3>
                 <p style="font-size: 28px; font-weight: bold; color: #3498db; margin: 10px 0;"><?php echo $total_orders; ?></p>
                 <span style="color: #888; font-size: 13px;">Commandes</span>
            </div>

            <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 220px; text-align: center; border-top: 4px solid #2ecc71;">
                <h3 style="color: #333; margin-top: 0; font-size: 16px;">Chiffre d'Affaires</h3>
                <p style="font-size: 28px; font-weight: bold; color: #2ecc71; margin: 10px 0;"><?php echo $total_revenue; ?> <small>DH</small></p>
                <span style="color: #888; font-size: 13px;">Revenus totaux</span>
            </div>
        </div>
        <div class="admin-actions" style="text-align: center; margin-top: 40px;">
            <h2 style="color: #333; font-family: Arial, sans-serif;">Gestion du Magasin</h2>
    
            <div style="display: flex; flex-direction: column; align-items: center; gap: 15px; margin-top: 20px;">
        
               <a href="manage_pizzas.php" style="text-decoration: none; background-color: #3498db; color: white; padding: 15px 30px; border-radius: 8px; width: 300px; font-weight: bold; transition: 0.3s;">
                    <i class="fas fa-pizza-slice"></i> Gérer les Pizzas
               </a>

               <a href="view_orders.php" style="text-decoration: none; background-color: #27ae60; color: white; padding: 15px 30px; border-radius: 8px; width: 300px; font-weight: bold; transition: 0.3s;">
                   <i class="fas fa-shopping-cart"></i> Voir les Commandes
               </a>
  
               <a href="logout.php" style="text-decoration: none; background-color: #e74c3c; color: white; padding: 15px 30px; border-radius: 8px; width: 300px; font-weight: bold; transition: 0.3s;">
                     <i class="fas fa-sign-out-alt"></i> Déconnexion
               </a>
        
            </div>
        </div>
        <div style="max-width: 500px; margin: 20px auto; background: white; padding: 15px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
            <h3 style="text-align: center; color: #333; font-family: Arial, sans-serif; margin-bottom: 15px;">
               <i class="fas fa-star" style="color: #f1c40f;"></i> Top 3 Pizzas les plus vendues
            </h3>
            <table style="width: 100%; border-collapse: collapse; font-family: Arial, sans-serif;">
               <tr style="background-color: #f8f9fa; text-align: left;">
                  <th style="padding: 10px; border-bottom: 2px solid #ddd;">Nom Pizza</th>
                  <th style="padding: 10px; border-bottom: 2px solid #ddd; text-align: center;">Ventes</th>
               </tr>
               <?php foreach ($top_pizzas as $pizza): ?>
               <tr>
                   <td style="padding: 10px; border-bottom: 1px solid #eee;"><?php echo $pizza['nom_pizza']; ?></td>
                   <td style="padding: 10px; border-bottom: 1px solid #eee; text-align: center;">
                       <span style="background: #e1f5fe; color: #03a9f4; padding: 2px 10px; border-radius: 12px; font-weight: bold;">
                          <?php echo $pizza['nb_ventes']; ?>
                       </span>
                   </td>
               </tr>
               <?php endforeach; ?>
            </table>
        </div>
    </div>
    <div style="max-width: 700px; margin: 30px auto; background: white; padding: 20px; border-radius: 15px; box-shadow: 0 8px 20px rgba(0,0,0,0.1);">
       <h3 style="text-align: center; color: #2c3e50; font-family: Arial, sans-serif;">Évolution du Chiffre d'Affaires</h3>
       <canvas id="myChart"></canvas>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
    const ctx = document.getElementById('myChart').getContext('2d');
    const myChart = new Chart(ctx, {
         type: 'line', // مبيان على شكل خط
         data: {
             labels: <?php echo json_encode($dates); ?>, // التواريخ
             datasets: [{
                label: 'Revenus (DH)',
                data: <?php echo json_encode($amounts); ?>, // المبالغ
                borderColor: '#3498db',
                backgroundColor: 'rgba(52, 152, 219, 0.2)',
                borderWidth: 3,
                fill: true,
                tension: 0.4 // باش يجي الخط مائل وشوية منحني (Style moderne)
             }]
         },
         options: {
            scales: {
                  y: { beginAtZero: true }
            }
         }
    });
    </script>
</body>

</html>