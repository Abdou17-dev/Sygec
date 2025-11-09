<?php
require_once 'model.php';
require_once 'libs/fpdf186/fpdf.php';

if (!isset($_GET['id'])) {
    die("Aucune facture sélectionnée.");
}

$id = intval($_GET['id']);

$db = new Database();
$conn = $db->getConnection();

// Récupération de la facture
$sql = "SELECT * FROM factures WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->execute([':id' => $id]);
$facture = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$facture) {
    die("Facture introuvable.");
}

// Récupération des produits
$sql2 = "SELECT * FROM facture_details WHERE facture_id = :id";
$stmt2 = $conn->prepare($sql2);
$stmt2->execute([':id' => $id]);
$details = $stmt2->fetchAll(PDO::FETCH_ASSOC);

// Création du PDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);

// En-tête
$pdf->Cell(0, 10, utf8_decode("Facture N° " . $facture['numero_facture']), 0, 1, 'C');
$pdf->Ln(5);

// Informations client
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(100, 8, utf8_decode("Client : " . $facture['client_nom']), 0, 1);
$pdf->Cell(100, 8, utf8_decode("Email : " . $facture['client_email']), 0, 1);
$pdf->Cell(100, 8, utf8_decode("Date : " . $facture['date_facture']), 0, 1);
$pdf->Ln(10);

// Tableau des produits
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(80, 10, 'Produit', 1);
$pdf->Cell(30, 10, 'Quantite', 1, 0, 'C');
$pdf->Cell(40, 10, 'Prix Unitaire', 1, 0, 'C');
$pdf->Cell(40, 10, 'Sous-total', 1, 1, 'C');

$pdf->SetFont('Arial', '', 12);
foreach ($details as $d) {
    $pdf->Cell(80, 10, utf8_decode($d['produit_nom']), 1);
    $pdf->Cell(30, 10, $d['quantite'], 1, 0, 'C');
    $pdf->Cell(40, 10, number_format($d['prix_unitaire'], 2, ',', ' ') . ' Fcfa', 1, 0, 'R');
    $pdf->Cell(40, 10, number_format($d['sous_total'], 2, ',', ' ') . ' Fcfa', 1, 1, 'R');
}

$pdf->Ln(10);

// Totaux
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(150, 8, 'Total HT', 1);
$pdf->Cell(40, 8, number_format($facture['total_ht'], 2, ',', ' ') . ' Fcfa', 1, 1, 'R');

$pdf->Cell(150, 8, 'TVA (' . $facture['tva'] . '%)', 1);
$pdf->Cell(40, 8, number_format($facture['total_ht'] * $facture['tva'] / 100, 2, ',', ' ') . ' Fcfa', 1, 1, 'R');

$pdf->Cell(150, 8, 'Total TTC', 1);
$pdf->Cell(40, 8, number_format($facture['total_ttc'], 2, ',', ' ') . ' Fcfa', 1, 1, 'R');

$pdf->Ln(15);
$pdf->SetFont('Arial', 'I', 10);
$pdf->Cell(0, 10, utf8_decode("Merci pour votre confiance et fidelité."), 0, 1, 'C');

// Sortie du PDF
$pdf->Output('D', 'Facture_' . $facture['numero_facture'] . '.pdf');
exit;
?>
