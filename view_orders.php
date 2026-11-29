<?php 
// 1. الحماية والاتصال
include 'admin_check.php'; 
include 'db.php';

// 2. تحديث حالة الطلب (Update Status)
if (isset($_POST['update_status'])) {
    $id = $_POST['id_commande']; // استعملنا id_commande كيفما عندك ف الداتابيز
    $new_etat = $_POST['etat'];
    // تأكدي أن العمود سميتو etat ف الداتابيز، وإلا بدليه بـ status مثلاً
    $req = $pdo->prepare("UPDATE commandes SET etat = ? WHERE id_commande = ?"); 
    $req->execute([$new_etat, $id]);
    header("Location: view_orders.php");
    exit();
}

// 3. جلب الطلبات من الداتابيز
// استعملنا commandes (بالـ s) و total_prix كيفما ف الصورة ديالك
$orders = $pdo->query("SELECT * FROM commandes ORDER BY date_commande DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Commandes</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; padding: 20px; }
        .container { max-width: 1000px; margin: auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #2c3e50; color: white; padding: 15px; text-align: left; }
        td { padding: 15px; border-bottom: 1px solid #eee; }
        .status-label { font-weight: bold; color: #e67e22; }
        select { padding: 5px; border-radius: 4px; border: 1px solid #ccc; }
        .btn-back { text-decoration: none; color: #3498db; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <a href="admin.php" class="btn-back">← Retour Dashboard</a>
    <h1>إدارة الطلبات (Gestion des Commandes)</h1>

    <table>
        <thead>
            <tr>
                <th>ID Commande</th>
                <th>ID User</th>
                <th>Prix Total</th>
                <th>Date</th>
                <th>État</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $o): ?>
            <tr>
                <td>#<?php echo $o['id_commande']; ?></td>
                <td>Client ID: <?php echo $o['id_user']; ?></td>
                <td><strong><?php echo number_format($o['total_prix'], 2); ?> DH</strong></td>
                <td><?php echo $o['date_commande']; ?></td>
                <td>
                    <span class="status-label"><?php echo isset($o['etat']) ? $o['etat'] : 'En cours'; ?></span>
                </td>
                <td>
                    <form method="POST">
                        <input type="hidden" name="id_commande" value="<?php echo $o['id_commande']; ?>">
                        <select name="etat" onchange="this.form.submit()">
                            <option value="En cours" <?php if(isset($o['etat']) && $o['etat']=='En cours') echo 'selected'; ?>>En cours</option>
                            <option value="Livrée" <?php if(isset($o['etat']) && $o['etat']=='Livrée') echo 'selected'; ?>>Livrée</option>
                            <option value="Annulée" <?php if(isset($o['etat']) && $o['etat']=='Annulée') echo 'selected'; ?>>Annulée</option>
                        </select>
                        <input type="hidden" name="update_status">
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
            
            <?php if (empty($orders)): ?>
            <tr>
                <td colspan="6" style="text-align:center; padding:20px; color:#999;">لا توجد طلبات حالياً (Aucune commande)</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>