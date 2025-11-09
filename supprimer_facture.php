<?php
require_once 'model.php';

if (!isset($_GET['id'])) {
    die("Aucune facture sélectionnée.");
}

$id = intval($_GET['id']); // sécurisation de l'ID

try {
    $db = new Database();
    $conn = $db->getConnection();

    // 🔹 Suppression de la facture (les lignes seront supprimées automatiquement grâce à ON DELETE CASCADE)
    $sql = "DELETE FROM factures WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':id' => $id]);

    // 🔹 Redirection avec message de succès
    echo "<script>alert('Facture supprimée avec succès !'); window.location.href='factures.php';</script>";

} catch (PDOException $e) {
    echo "Erreur lors de la suppression : " . $e->getMessage();
}
?>
