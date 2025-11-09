<?php
// FacturesProcess.php
require_once 'model.php'; // fichier de connexion à la base (PDO)

if (isset($_POST['action']) && $_POST['action'] === 'createFacture') {

    // 1️⃣ Récupération des données du formulaire
    $client_nom = $_POST['client_nom'] ?? '';
    $client_email = $_POST['client_email'] ?? '';
    $date_facture = $_POST['date_facture'] ?? '';
    $tva = floatval($_POST['tva'] ?? 0);

    $produit_noms = $_POST['produit_nom'] ?? [];
    $quantites = $_POST['quantite'] ?? [];
    $prix_unitaires = $_POST['prix_unitaire'] ?? [];

    // 2️⃣ Calcul du total HT et TTC
    $total_ht = 0;
    for ($i = 0; $i < count($produit_noms); $i++) {
        $qte = floatval($quantites[$i]);
        $prix = floatval($prix_unitaires[$i]);
        $total_ht += $qte * $prix;
    }

    $total_ttc = $total_ht + ($total_ht * $tva / 100);

    // 3️⃣ Génération d’un numéro de facture unique
    $numero_facture = 'FAC-' . date('Ymd-His');

    try {
        // Connexion à la base
        $db = new Database();
        $conn = $db->getConnection();

        // On commence une transaction
        $conn->beginTransaction();

        // 4️⃣ Enregistrement dans la table `factures`
        $sql = "INSERT INTO factures (numero_facture, client_nom, client_email, date_facture, total_ht, tva, total_ttc)
                VALUES (:numero_facture, :client_nom, :client_email, :date_facture, :total_ht, :tva, :total_ttc)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':numero_facture' => $numero_facture,
            ':client_nom' => $client_nom,
            ':client_email' => $client_email,
            ':date_facture' => $date_facture,
            ':total_ht' => $total_ht,
            ':tva' => $tva,
            ':total_ttc' => $total_ttc
        ]);

        // Récupération de l’ID
        $facture_id = $conn->lastInsertId();

        // 5️⃣ Enregistrement des produits
        $sql_detail = "INSERT INTO facture_details (facture_id, produit_nom, quantite, prix_unitaire, sous_total)
                       VALUES (:facture_id, :produit_nom, :quantite, :prix_unitaire, :sous_total)";
        $stmt_detail = $conn->prepare($sql_detail);

        for ($i = 0; $i < count($produit_noms); $i++) {
            $sous_total = floatval($quantites[$i]) * floatval($prix_unitaires[$i]);
            $stmt_detail->execute([
                ':facture_id' => $facture_id,
                ':produit_nom' => $produit_noms[$i],
                ':quantite' => $quantites[$i],
                ':prix_unitaire' => $prix_unitaires[$i],
                ':sous_total' => $sous_total
            ]);
        }

        // Validation de la transaction
        $conn->commit();

        // ✅ Réponse lisible pour AJAX
        echo "success";

    } catch (PDOException $e) {
        // En cas d’erreur, rollback
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }
        echo "Erreur lors de l'enregistrement : " . $e->getMessage();
    }
} else {
    echo "Action non reconnue.";
}
?>
