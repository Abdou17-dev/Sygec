<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// require_once 'libs/fpdf/fpdf.php';
require_once 'model.php';


$db = new Database();

    // Création des users
    if (isset($_POST['action']) && $_POST['action'] == 'createUser') {
        var_dump($_POST); // Affiche les données reçues pour débogage

        // Vérifiez que toutes les données nécessaires sont présentes
        if (isset($_POST['username'], $_POST['password'], $_POST['role'])) {
            $username = $_POST['username'];
            $password = $_POST['password'];
            $role =$_POST['role'];

            // Insérez les données dans la base de données
            if ($db->createUser($username, $password, $role)) {
                echo 'perfect';
            } else {
                echo 'Erreur lors de l\'insertion dans la base de données.';
                var_dump([$username, $password, $role]); // Log des données
            }
        } else {
            echo 'Erreur : Données manquantes.';
        }
    }


    // Recuperation des users
    if (isset($_POST['action']) && $_POST['action'] == 'fetch') {
        $output= '';
        if($db->countUsers() > 0){
            $users = $db->readUser(); // Récupère toutes les factures
            $output .='
            
                <table id="usersTable" class="table table-striped">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">utilisateur</th>
                            <th scope="col">role</th>
                        </tr>
                    </thead>
                    <tbody>

                ';
            foreach($users as $user){
                $output .='
                    <tr>
                        <td>'.$user->id.'</td>
                        <td>'.$user->username.'</td>
                        <td>'.$user->role.'</td>
                        <td>
                            <a href="#" class="text-info me-2 infoBtnU" title="Voir details" data-id="'.$user->id.'">
                                <i class="fas fa-info-circle"></i></a>
                            <a href="#" class="text-primary me-2 editBtnU" title="Mettre à jour" data-id="'.$user->id.'">
                                <i class="fas fa-edit" data-bs-toggle="modal" data-bs-target="#updateModal"></i></a>
                            <a href="#" class="text-danger me-2 deleteBtnU" title="Supprimer" data-id="'.$user->id.'">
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


    //information detaillée du user pour la lecture
    if (isset($_POST['informationId'])) {
        $informationId = (int)$_POST['informationId'];
        echo json_encode($db->getSingleUser($informationId)); // Récupère les données de la facture
    }

    
    //information detaillée du user pour la modification
    if (isset($_POST['workingId'])) {
        $workingId = (int)$_POST['workingId'];
        echo json_encode($db->getSingleUser($workingId)); // Récupère les données de la facture
    }

    // modification d'un user
    if (isset($_POST['action']) && $_POST['action'] == 'updateUser') {
        extract($_POST); // Extrait les données envoyées via POST
        // var_dump($_POST); // Affiche les données reçues pour débogage

        $id = (int)$_POST['id'];
        $username = $_POST['Updateusername'];
        $password = $_POST['Updatepassword'];
        $role = $_POST['Updaterole'];
    
        // Appel de la méthode update
        $result = $db->updateUser((int)$id, $username, $password, $role);
    
        if ($result) {
            echo 'perfect'; // Réponse en cas de succès
        } else {
            echo 'Erreur lors de la mise à jour de la facture.'; // Réponse en cas d'échec
        }
    }

    // supprimer un user
    if (isset($_POST['deleteId'])) {
        $deleteId = (int)$_POST['deleteId'];
        echo $db->deleteUser($deleteId); // Appel de la méthode delete
    }

    // exportation 
    if (isset($_GET['action']) && $_GET['action'] == 'export') {
        $user = $db->readUser(); // Récupère toutes les users
        $filename = "Listes_" . date('Y-m-d') . ".xls"; // Nom du fichier CSV
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=\"$filename\"");

        $columnName = ["ID", "User", "PWD", "role"];

        $data = implode("\t", array_values($columnName)) . "\n"; // En-têtes du excel
        if ($db->countBills() > 0) {
            foreach ($users as $user) {
                $ExcelData =[
                    $bill->id,
                    $bill->username,
                    $bill->password,
                    $bill->role,
                    
                ];
                $data .= implode("\t", array_values($ExcelData)) . "\n"; // Données du excel
            }
        } else {
            $data = "Aucune facture n'est trouvée pour le moment...";
        }

        echo $data; // Envoie les données au navigateur
        die(); // Termine le script
    }

    




    
        
   
    
