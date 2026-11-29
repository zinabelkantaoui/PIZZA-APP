<?php 
include 'admin_check.php'; 
include 'db.php';

if (isset($_GET['delete_id'])) {
    $id_a_supprimer = $_GET['delete_id'];
    
    // كود المسح من الداتابيز
    $sql = "DELETE FROM produit WHERE id_pizza = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id_a_supprimer]);
    
    // كيرجعك للصفحة باش تبان النتيجة
    header("Location: manage_pizzas.php");
    exit();
}
// تفعيل تقرير الأخطاء باش إلا كاين مشكل ف الداتابيز يعلمنا
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if (isset($_POST['ajouter'])) {
    try {
        $nom = $_POST['nom'];
        $prix = $_POST['prix']; // تأكدي بلي هادي هي السمية ف الفورم

        // معالجة الصورة
        if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] == 0) {
            $image_name = $_FILES['image_file']['name'];
            $tmp_name = $_FILES['image_file']['tmp_name'];
            $folder = "images/" . $image_name;

            // 1. كنحطو الصورة ف المجلد أولاً
            if (move_uploaded_file($tmp_name, $folder)) {
                // 2. إلا نجحات، كنسجلو ف الداتابيز
                $req = $pdo->prepare("INSERT INTO produit (nom, prix, image) VALUES (?, ?, ?)");
                $req->execute([$nom, $prix, $image_name]);
                
                header("Location: manage_pizzas.php?success=1");
                exit();
            } else {
                echo "خطأ: مكنش نحطو الصورة ف المجلد. تأكدي بلي المجلد سميتو images";
            }
        } else {
            echo "خطأ: كاين مشكل ف ملف الصورة أو ما اختاريتي حتى صورة.";
        }
    } catch (Exception $e) {
        // هاد السطر غيقول ليك شنو المشكل ف الداتابيز بالظبط
        echo "خطأ ف الداتابيز: " . $e->getMessage();
    }
}

$pizzas = $pdo->query("SELECT * FROM produit")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion du Menu - Administration</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --primary: #e74c3c; --dark: #2c3e50; --light: #f4f7f6; --success: #27ae60; }
        body { font-family: 'Segoe UI', sans-serif; background-color: var(--light); margin: 0; padding: 20px; }
        .container { max-width: 1000px; margin: auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        
        h1, h2 { color: var(--dark); border-left: 5px solid var(--primary); padding-left: 15px; }
        
        .nav-link { text-decoration: none; color: #3498db; font-weight: bold; display: inline-block; margin-bottom: 20px; }
        
        /* Style du Formulaire */
        .form-container { background: #f9f9f9; padding: 20px; border-radius: 8px; margin-bottom: 40px; border: 1px solid #ddd; }
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; }
        input { padding: 12px; border: 1px solid #ccc; border-radius: 5px; font-size: 14px; }
        .btn-submit { background: var(--success); color: white; border: none; padding: 12px 25px; border-radius: 5px; cursor: pointer; font-weight: bold; transition: 0.3s; }
        .btn-submit:hover { background: #219150; }

        /* Style du Tableau */
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background-color: var(--dark); color: white; text-transform: uppercase; font-size: 13px; }
        tr:hover { background-color: #f1f1f1; }
        .img-preview { width: 60px; height: 60px; object-fit: cover; border-radius: 5px; }
        .badge-price { background: #e8f5e9; color: #2e7d32; padding: 5px 10px; border-radius: 20px; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <a href="admin.php" class="nav-link"><i class="fas fa-arrow-left"></i> Retour au Dashboard</a>
    
    <h1>Gestion des Pizzas</h1>
    <p>Utilisez le formulaire ci-dessous pour ajouter de nouveaux produits au menu de la pizzeria.</p>

    <!-- Section Ajout -->
    <div class="form-container">
        <h2>Ajouter un Produit</h2>
        <form method="POST" enctype="multipart/form-data" class="form-grid">
            <input type="text" name="nom" placeholder="Nom de la pizza (ex: Margherita)" required>
            <input type="number" step="0.01" name="prix" placeholder="Prix en DH (ex: 55.00)" required>
            <input type="file" name="image_file" accept="image/*" required>
            <button type="submit" name="ajouter" class="btn-submit">
                <i class="fas fa-plus"></i> Enregistrer
            </button>
        </form>
    </div>

    <!-- Section Liste -->
    <h2>Menu Actuel</h2>
    <table>
        <thead>
            <tr>
                <th>Aperçu</th>
                <th>Désignation</th>
                <th>Prix Unitaire</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
                  <?php foreach ($pizzas as $pizza): ?>
                  <tr>
                       <td><img src="images/<?php echo $pizza['image']; ?>" class="img-preview" alt="Pizza"></td>
                       <td><strong><?php echo $pizza['nom']; ?></strong></td>
                       <td><span class="badge-price"><?php echo $pizza['prix']; ?> DH</span></td>
                       <td>
                               <!-- رابط التعديل : ضروري يكون فيه id_pizza -->
                               <a href="edit_pizza.php?id_pizza=<?php echo $pizza['id_pizza']; ?>" style="color: #3498db; text-decoration: none; margin-right: 15px;">
                                 <i class="fas fa-edit"></i> Modifier
                               </a>

                               <!-- زر المسح -->
                               <a href="manage_pizzas.php?delete_id=<?php echo $pizza['id_pizza']; ?>"
                                 style="color: #e74c3c; text-decoration: none;"
                                 onclick="return confirm('si vrai tu peut supprimer cette pizza')">
                                 <i class="fas fa-trash"></i> Supprimer
                               </a>
                        </td>
                  </tr>
                  <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>