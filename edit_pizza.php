<?php
include 'db.php';

// 1. جلب معلومات البيتزا باش تبان ف الـ Form
if (isset($_GET['id_pizza'])) {
    $id = $_GET['id_pizza'];
    $stmt = $pdo->prepare("SELECT * FROM produit WHERE id_pizza = ?");
    $stmt->execute([$id]);
    $pizza = $stmt->fetch();
}

// 2. تحديث المعلومات فاش تبركي على Enregistrer
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = $_POST['nom'];
    $prix = $_POST['prix'];
    $id = $_POST['id_pizza'];

    $sql = "UPDATE produit SET nom = ?, prix = ? WHERE id_pizza = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nom, $prix, $id]);

    header("Location: manage_pizzas.php"); // رجعي للأدمين فاش تسالي
    exit();
}
?>

<!-- Form ديال التعديل -->
<form method="POST">
    <input type="hidden" name="id_pizza" value="<?php echo $pizza['id_pizza']; ?>">
    <label>Nom de la Pizza:</label>
    <input type="text" name="nom" value="<?php echo $pizza['nom']; ?>">
    
    <label>Prix (DH):</label>
    <input type="number" name="prix" value="<?php echo $pizza['prix']; ?>">
    
    <button type="submit">Enregistrer les modifications</button>
</form>