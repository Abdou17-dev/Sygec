<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// require_once 'libs/fpdf/fpdf.php';
require_once 'model.php';


$db = new Database();

    // Création des commandes
    if (isset($_POST['action']) && $_POST['action'] == 'create') {
        var_dump($_POST); // Affiche les données reçues pour débogage

        // Vérifiez que toutes les données nécessaires sont présentes
        if (isset($_POST['custumer'], $_POST['cashier'], $_POST['amount'], $_POST['received'], $_POST['state'])) {
            $custumer = $_POST['custumer'];
            $cashier = $_POST['cashier'];
            $amount = (float)$_POST['amount'];
            $received = (float)$_POST['received'];
            $state = $_POST['state'];
            $returned = $received - $amount; // Calcul du montant retourné

            // Insérez les données dans la base de données
            if ($db->create($custumer, $cashier, $amount, $received, $returned, $state)) {
                echo 'perfect';
            } else {
                echo 'Erreur lors de l\'insertion dans la base de données.';
                var_dump([$custumer, $cashier, $amount, $received, $returned, $state]); // Log des données
            }
        } else {
            echo 'Erreur : Données manquantes.';
        }
    }


    // Recuperation des commandes
    if (isset($_POST['action']) && $_POST['action'] == 'fetch') {
        $output= '';
        if($db->countBills() > 0){
            $bills = $db->read(); // Récupère toutes les commandes
            $output .='
            
                <table id="facturesTable" class="table table-striped">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Client</th>
                            <th scope="col">Caissier</th>
                            <th scope="col">Montant</th>
                            <th scope="col">Perçu</th>
                            <th scope="col">Retouné</th>
                            <th scope="col">Etat</th>
                            <th scope="col">action</th>
                        </tr>
                    </thead>
                    <tbody>

                ';
            foreach($bills as $bill){
                $output .='
                    <tr>
                        <td>'.$bill->id.'</td>
                        <td>'.$bill->custumer.'</td>
                        <td>'.$bill->cashier.'</td>
                        <td>'.$bill->amount.'</td>
                        <td>'.$bill->received.'</td>
                        <td>'.$bill->returned.'</td>
                        <td>'.$bill->state.'</td>
                        <td>
                            <a href="#" class="text-info me-2 infoBtn" title="Voir details" data-id="'.$bill->id.'">
                                <i class="fas fa-info-circle"></i></a>
                            <a href="#" class="text-primary me-2 editBtn" title="Mettre à jour" data-id="'.$bill->id.'">
                                <i class="fas fa-edit" data-bs-toggle="modal" data-bs-target="#updateModal"></i></a>
                            <a href="#" class="text-success me-2 downloadBtn" title="facturee" data-id="'.$bill->id.'" >
                                <i class="fas fa-file-alt me-2"></i></a>
                            <a href="#" class="text-danger me-2 deleteBtn" title="Supprimer" data-id="'.$bill->id.'">
                                <i class="fas fa-trash-alt"></i></a>    
                        </td>
                    </tr>';
            }
            $output .='</tbody></table>';
            echo $output;    
            
        } else {
            echo"<h3>Aucune facture pour le moment</h3>";
        }

    } 


    //information detaillée de la commande pour la lecture
    if (isset($_POST['informationId'])) {
        $informationId = (int)$_POST['informationId'];
        echo json_encode($db->getSingleBill($informationId)); // Récupère les données de la facture
    }

    
    //information detaillée de la facture pour la modification
    if (isset($_POST['workingId'])) {
        $workingId = (int)$_POST['workingId'];
        echo json_encode($db->getSingleBill($workingId)); // Récupère les données de la facture
    }

    // modification de la facture
    if (isset($_POST['action']) && $_POST['action'] == 'update') {
        extract($_POST); // Extrait les données envoyées via POST
        // var_dump($_POST); // Affiche les données reçues pour débogage

        $id = (int)$_POST['id'];
        $custumer = $_POST['custumerUpdate'];
        $cashier = $_POST['cashierUpdate'];
        $amount = (int)$_POST['amountUpdate'];
        $received = (float)$_POST['receiveUpdate'];
        $state = $_POST['stateUpdate'];
    
        // Calcul du montant retourné
        $returned = (float)$received - (float)$amount;
    
        // Appel de la méthode update
        $result = $db->update((int)$id, $custumer, $cashier, (int)$amount, (float)$received, (float)$returned, $state);
    
        if ($result) {
            echo 'perfect'; // Réponse en cas de succès
        } else {
            echo 'Erreur lors de la mise à jour de la facture.'; // Réponse en cas d'échec
        }
    }

    // supprimer une facture
    if (isset($_POST['deleteId'])) {
        $deleteId = (int)$_POST['deleteId'];
        echo $db->delete($deleteId); // Appel de la méthode delete
    }

    // exportation 
    if (isset($_GET['action']) && $_GET['action'] == 'export') {
        $bills = $db->read(); // Récupère toutes les commandes
        $filename = "commandes_" . date('Y-m-d') . ".xls"; // Nom du fichier CSV
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=\"$filename\"");

        $columnName = ["ID", "Client", "Caissier", "Montant", "Perçu", "Retouné", "Etat"];

        $data = implode("\t", array_values($columnName)) . "\n"; // En-têtes du excel
        if ($db->countBills() > 0) {
            foreach ($bills as $bill) {
                $ExcelData =[
                    $bill->id,
                    $bill->custumer,
                    $bill->cashier,
                    $bill->amount,
                    $bill->received,
                    $bill->returned,
                    $bill->state
                ];
                $data .= implode("\t", array_values($ExcelData)) . "\n"; // Données du excel
            }
        } else {
            $data = "Aucune facture n'est trouvée pour le moment...";
        }

        echo $data; // Envoie les données au navigateur
        die(); // Termine le script
    }

    // Téléchargement de la facture
    if (isset($_GET['action']) && $_GET['action'] == 'download' && isset($_GET['id'])) {
        $id = (int)$_GET['id'];
    
        // Récupérer les données de la facture
        $bill = $db->getSingleBill($id);
    
        if ($bill) {
            // Inclure FPDF
            require_once 'libs/fpdf/fpdf.php';
    
            // Initialiser FPDF
            $pdf = new FPDF();
            $pdf->AddPage();
            $pdf->SetFont('Arial', 'B', 16);
    
            // Ajouter les informations de la facture
            $pdf->Cell(0, 10, "Facture N° {$bill->id}", 0, 1, 'C');
            $pdf->Ln(10);
            $pdf->SetFont('Arial', '', 12);
            $pdf->Cell(0, 10, "Client : {$bill->custumer}", 0, 1);
            $pdf->Cell(0, 10, "Caissier : {$bill->cashier}", 0, 1);
            $pdf->Cell(0, 10, "Montant : {$bill->amount} Fcfa", 0, 1);
            $pdf->Cell(0, 10, "Montant perçu : {$bill->received} Fcfa", 0, 1);
            $pdf->Cell(0, 10, "Montant retourné : {$bill->returned} Fcfa", 0, 1);
            $pdf->Cell(0, 10, "État : {$bill->state}", 0, 1);
    
            // Générer et télécharger le PDF
            $pdf->Output("facture_{$bill->id}.pdf", 'D'); // Téléchargement direct
            exit;
        } else {
            echo "Facture introuvable.";
        }
    }




    
        
   
    
