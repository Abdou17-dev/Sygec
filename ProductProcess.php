<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// require_once 'libs/fpdf/fpdf.php';
require_once 'model.php';

$db = new Database();
$products = $db->getAllProducts();

    //.....Partie des produits...//

    
    // Création des produits (accepte name ou nom, et cas sans action)
    if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
        (
            (isset($_POST['action']) && $_POST['action'] === 'createProduct')
            || isset($_POST['name'])
            || isset($_POST['nom'])
        )
    ) {
        error_log("CREATE PRODUCT POST: " . print_r($_POST, true));
        error_log("CREATE PRODUCT FILES: " . print_r($_FILES, true));

        // Accepter 'nom' ou 'name'
        $nom = isset($_POST['nom']) ? trim($_POST['nom']) : (isset($_POST['name']) ? trim($_POST['name']) : '');
        $price = isset($_POST['price']) ? $_POST['price'] : null;
        $quantity = isset($_POST['quantity']) ? $_POST['quantity'] : null;
        $category = isset($_POST['category']) ? trim($_POST['category']) : '';

        // Validation stricte
        if ($nom === '' || $price === null || $price === '' || $quantity === null || $quantity === '' || $category === '') {
            echo 'Erreur : Données manquantes (nom/price/quantity/category).';
            exit;
        }

        $nom = trim($nom);
        $price = (float) $price;
        $quantity = (int) $quantity;
        $imagePath = null;

        // Upload image si présent
        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = __DIR__ . '/uploads/';
                if (!is_dir($uploadDir) && !mkdir($uploadDir, 0777, true)) {
                    error_log("Impossible de créer uploads/");
                    echo 'Erreur serveur: impossible de préparer le dossier uploads.';
                    exit;
                }
                $safeName = uniqid() . '_' . basename($_FILES['image']['name']);
                $target = $uploadDir . $safeName;
                if (!move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                    error_log("move_uploaded_file failed: " . print_r($_FILES['image'], true));
                    echo 'Erreur lors de l\'upload de l\'image.';
                    exit;
                }
                $imagePath = 'uploads/' . $safeName;
            } else {
                error_log("Erreur upload file code: " . ($_FILES['image']['error'] ?? 'unknown'));
                echo 'Erreur lors de l\'upload de l\'image.';
                exit;
            }
        }

        // Appel DB
        $res = $db->addProduct($imagePath, $nom, $price, $quantity, $category);
        if ($res) {
            echo 'perfect';
        } else {
            error_log("Échec addProduct: " . print_r([$imagePath, $nom, $price, $quantity, $category], true));
            echo 'Erreur lors de l\'insertion dans la base de données.';
        }
        exit;
    }

    // Recuperation des produits
    if (isset($_POST['action']) && $_POST['action'] == 'fetchProducts') {
        error_log("fetchProducts action received"); // Log pour vérifier l'appel
        $output= '';
        if($db->countProducts() > 0){
            $products = $db->getAllProducts(); // Récupère tous les produits
            error_log(print_r($products, true)); // log des produits 
            $output .='

                <table id="productsTable" class="table table-striped">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Image</th>
                            <th scope="col">Nom</th>
                            <th scope="col">Prix Unitaire</th>
                            <th scope="col">Quantité</th>
                            <th scope="col">Catégorie</th>
                            <th scope="col">action</th>
                        </tr>
                    </thead>
                    <tbody>

                ';
            foreach($products as $product){
                $output .='
                    <tr>
                        <td>'.$product['id'].'</td>
                        <td><img src="'.$product['image'].'" alt="'.$product['name'].'" width="50"></td>
                        <td>'.$product['name'].'</td>
                        <td>'.$product['price'].'&nbsp;<label class="text-success fw-bold mb-0">Fcfa</label></td>
                        <td>'.$product['quantity'].'</td>
                        <td>'.$product['category'].'</td>
                        <td>
                            <a href="#" class="text-info me-2 infoBtnProduct" title="Voir details" data-id="'.$product['id'].'">
                                <i class="fas fa-info-circle"></i></a>
                            <a href="#" class="text-primary me-2 editBtnProduct" title="Mettre à jour" data-id="'.$product['id'].'"
                                data-name="'.htmlspecialchars($product['name']).'" data-price="'.$product['price'].'" data-quantity="'.$product['quantity'].'" data-category="'.htmlspecialchars($product['category']).'" data-image="'.$product['image'].'">
                                <i class="fas fa-edit" data-bs-toggle="modal" data-bs-target="#updateModalProduct"></i></a>
                            <a href="#" class="text-danger me-2 deleteBtnProduct" title="Supprimer" data-id="'.$product['id'].'">
                                <i class="fas fa-trash-alt"></i></a>
                        </td>
                    </tr>';
            }
            $output .='</tbody></table>';
            echo $output;    
            
        } else {
            echo"<h3>Aucun produit pour le moment</h3>";
        }

    } 

    //information detaillée du produit pour la lecture
    if (isset($_POST['choiceId'])) {
        $choiceId = (int)$_POST['choiceId'];
        echo json_encode($db->getProductById($choiceId)); // Récupère les données du produit
    }

    //information detaillée du produit pour la modification
    if (isset($_POST['workId'])) {
        $workId = (int)$_POST['workId'];
        echo json_encode($db->getProductById($workId)); // Récupère les données de la facture
    }


    // modification du produit
    if (isset($_POST['action']) && $_POST['action'] === 'updateProduct') {

        // Nettoyage de base
        $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
        $name = trim($_POST['nameUpdate'] ?? '');
        $price = (float) ($_POST['priceUpdate'] ?? 0);
        $quantity = (int) ($_POST['quantityUpdate'] ?? 0);
        $category = trim($_POST['categoryUpdate'] ?? '');
        $image = null;

        if ($id <= 0 || $name === '') {
            echo 'Données invalides';
            exit;
        }

        // Upload image si présente
        if (!empty($_FILES['imageUpdate']['name']) && $_FILES['imageUpdate']['error'] === UPLOAD_ERR_OK) {
            $tmpName = $_FILES['imageUpdate']['tmp_name'];
            $imageName = basename($_FILES['imageUpdate']['name']);
            $ext = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','gif'];
            if (!in_array($ext, $allowed)) {
                echo 'Type de fichier non autorisé.';
                exit;
            }

            $targetDir = __DIR__ . '/uploads/';
            if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);
            $target = $targetDir . $imageName;

            if (move_uploaded_file($tmpName, $target)) {
                $image = 'uploads/' . $imageName; // chemin relatif pour affichage
            } else {
                echo 'Erreur lors du téléversement de l\'image.';
                exit;
            }
        }

        // Appel de la méthode de mise à jour
        $result = $db->updateProduct($id, $image, $name, $price, $quantity, $category);
        echo $result ? 'perfect' : 'Erreur lors de la mise à jour du produit.';
        exit;
    }

    
    // supprimer un produit
    if (isset($_POST['deleteProductId'])) {
        $deleteProductId = (int)$_POST['deleteProductId'];
        $result = $db->deleteProduct($deleteProductId);
        echo $result; // 1 si supprimé, 0 sinon
    }


    //Exportation des produits sous fichier excel
    if (isset($_GET['action']) && $_GET['action'] == 'export') {
        $products = $db->getAllProducts(); // Récupère tous les produits
        $filename = "produits_" . date('Y-m-d') . ".xls"; // Nom du fichier CSV
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=\"$filename\"");

        $columnName = ["ID", "Image", "Nom", "Prix", "Quantité", "Catégorie"];

        $data = implode("\t", array_values($columnName)) . "\n"; // En-têtes du excel
        if ($db->countProducts() > 0) {
            foreach ($products as $product) {
                $ExcelData =[
                    $product['id'],
                    $product['image'],
                    $product['name'],
                    $product['price'],
                    $product['quantity'],
                    $product['category']
                ];
                $data .= implode("\t", array_values($ExcelData)) . "\n"; // Données du excel
            }
        } else {
            $data = "Aucun produit n'est trouvée pour le moment...";
        }

        echo $data; // Envoie les données au navigateur
        die(); // Termine le script
    }

    //...fin de la partie des produits...//