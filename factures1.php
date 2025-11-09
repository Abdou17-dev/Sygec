<?php
require_once 'model.php';

$db = new Database();
$conn = $db->getConnection();

// Récupérer toutes les factures
$sql = "SELECT * FROM factures ORDER BY date_facture DESC";
$stmt = $conn->prepare($sql);
$stmt->execute();
$factures = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" 
    crossorigin="anonymous" referrerpolicy="no-referrer" />
  <title>Liste des Factures</title>
  <style>
    * { box-sizing: border-box; font-family: "Segoe UI", sans-serif; }
    body { background: #f8f9fa; padding: 20px; }
    h1 { text-align: center; margin-bottom: 20px; }
    table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 2px 8px rgba(0,0,0,0.1); border-radius: 10px; overflow: hidden; }
    th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: center; }
    th { background-color: #007bff; color: white; }
    tr:hover { background-color: #f1f1f1; }
    a, button { text-decoration: none; color: white; background: #007bff; padding: 6px 12px; border-radius: 5px; border: none; cursor: pointer; }
    a:hover, button:hover { background: #0056b3; }
    .btn-danger { background: #dc3545; }
    .btn-danger:hover { background: #b02a37; }
    .btn-view { background: #17a2b8; }
    .btn-view:hover { background: #117a8b; }
    .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
    .top-bar a { background: #28a745; }
    .top-bar a:hover { background: #1e7e34; }
      footer {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            color: #777;
        }
  </style>
</head>
<body>

  <div class="top-bar">
    <h1>Liste des Factures</h1>
    <a href="factures.php">+ Nouvelle facture</a>
  </div>

  <table>
    <thead>
      <tr>
        <th>Numéro</th>
        <th>Client</th>
        <th>Date</th>
        <th>Total HT</th>
        <th>TVA (%)</th>
        <th>Total TTC</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if (count($factures) > 0): ?>
        <?php foreach ($factures as $facture): ?>
          <tr>
            <td><?= htmlspecialchars($facture['numero_facture']) ?></td>
            <td><?= htmlspecialchars($facture['client_nom']) ?></td>
            <td><?= htmlspecialchars($facture['date_facture']) ?></td>
            <td><?= number_format($facture['total_ht'], 2, ',', ' ') ?> Fcfa</td>
            <td><?= htmlspecialchars($facture['tva']) ?></td>
            <td><strong><?= number_format($facture['total_ttc'], 2, ',', ' ') ?> Fcfa</strong></td>
            <td>
              <a class="btn-view" title="voir les infos" href="voir_facture.php?id=<?= $facture['id'] ?>"><i class="fas fa-info-circle"></i></a>
              <a class="btn-danger" title="supprimer la facture" href="supprimer_facture.php?id=<?= $facture['id'] ?>" onclick="return confirm('Supprimer cette facture ?')"> <i class="fas fa-trash-alt"></i></a>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="7">Aucune facture enregistrée.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>

    <div style="text-align:center; margin-top:30px;">
      <a href="welcome.php" class="btn btn-back">⬅ Retour a l'acceuil</a>
    </div>
     <footer>© 2025 AbdMama — Tous droits réservés</footer>
</body>
</html>
