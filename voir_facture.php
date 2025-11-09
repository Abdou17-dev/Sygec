<?php
require_once 'model.php';

if (!isset($_GET['id'])) {
    die("Aucune facture sélectionnée.");
}

$id = intval($_GET['id']);

$db = new Database();
$conn = $db->getConnection();

// 🔹 Récupérer les infos de la facture
$sql = "SELECT * FROM factures WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->execute([':id' => $id]);
$facture = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$facture) {
    die("Facture introuvable.");
}

// 🔹 Récupérer les détails de la facture
$sql2 = "SELECT * FROM facture_details WHERE facture_id = :id";
$stmt2 = $conn->prepare($sql2);
$stmt2->execute([':id' => $id]);
$details = $stmt2->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Détails de la facture <?= htmlspecialchars($facture['numero_facture']) ?></title>
  <style>
    * { box-sizing: border-box; font-family: "Segoe UI", sans-serif; }
    body { background: #f8f9fa; padding: 20px; }
    .container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); max-width: 800px; margin: auto; }
    h1, h2, h3 { text-align: center; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
    th { background-color: #007bff; color: white; }
    .btn { display: inline-block; padding: 8px 14px; border-radius: 5px; color: white; text-decoration: none; margin: 5px; }
    .btn-back { background: #6c757d; }
    .btn-back:hover { background: #5a6268; }
    .btn-pdf { background: #28a745; }
    .btn-pdf:hover { background: #1e7e34; }
    .info { margin-top: 20px; }
    .info p { margin: 5px 0; }
    .total { text-align: right; margin-top: 20px; }
    .total p { font-size: 18px; margin: 5px 0; }
      footer {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            color: #777;
        }
  </style>
</head>
<body>

<div class="container">
  <h1>Facture <?= htmlspecialchars($facture['numero_facture']) ?></h1>

  <div class="info">
    <h3>Informations Client</h3>
    <p><strong>Nom :</strong> <?= htmlspecialchars($facture['client_nom']) ?></p>
    <p><strong>Email :</strong> <?= htmlspecialchars($facture['client_email']) ?></p>
    <p><strong>Date :</strong> <?= htmlspecialchars($facture['date_facture']) ?></p>
  </div>

  <h3>Produits</h3>
  <table>
    <thead>
      <tr>
        <th>Produit</th>
        <th>Quantité</th>
        <th>Prix Unitaire (Fcfa)</th>
        <th>Sous-total (Fcfa)</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($details as $d): ?>
        <tr>
          <td><?= htmlspecialchars($d['produit_nom']) ?></td>
          <td><?= htmlspecialchars($d['quantite']) ?></td>
          <td><?= number_format($d['prix_unitaire'], 2, ',', ' ') ?></td>
          <td><?= number_format($d['sous_total'], 2, ',', ' ') ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <div class="total">
    <p><strong>Total HT :</strong> <?= number_format($facture['total_ht'], 2, ',', ' ') ?> Fcfa</p>
    <p><strong>TVA (<?= $facture['tva'] ?>%) :</strong> <?= number_format(($facture['total_ht'] * $facture['tva'] / 100), 2, ',', ' ') ?> Fcfa</p>
    <p><strong>Total TTC :</strong> <?= number_format($facture['total_ttc'], 2, ',', ' ') ?> Fcfa</p>
  </div>

  <div style="text-align:center; margin-top:30px;">
    <a href="factures1.php" class="btn btn-back">⬅ Retour</a>
    <a href="facture_pdf.php?id=<?= $facture['id'] ?>" class="btn btn-pdf">🧾 Télécharger PDF</a>
  </div>
</div>

 <footer>©2025 AbdMama — Tous droits réservés</footer>
        
</body>
</html>
