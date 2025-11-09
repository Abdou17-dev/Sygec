<?php
session_start(); // Démarrer la session

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['username'])) {
    // Rediriger vers la page de login si non connecté
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" 
        rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" 
        crossorigin="anonymous">
    
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" 
    crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>

        .navbar {
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-left: 250px; /* Correspond à la largeur de la sidebar */
            width: calc(100% - 250px); /* Réduire la largeur de l'entête en fonction de la sidebar */
            position: fixed; /* Fixer l'entête en haut */
            z-index: 1030;
        }

        .navbar-brand {
            font-size: 1.5rem;
        }

        .navbar .dropdown-menu {
            min-width: 150px;
        }

        .navbar .dropdown-item {
            font-size: 0.9rem;
        }

        #sidebar-wrapper {
            min-height: 100vh;
        }

        #main-content {
            width: 100%;
            transition: all 0.3s;
        }

        #sidebar-wrapper.toggled {
            margin-left: -250px;
        }

        #menu-toggle {
            cursor: pointer;
        }

        .lowercase {
            text-transform: lowercase;
        }

        footer {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            color: #777;
        }
    </style>
    
<title>Gestionnaire de produits</title>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
        <div class="container-fluid">
            <!-- Nom du système à gauche -->
            <a  class="navbar-brand fw-bold text-primary" href="#"></a>

            <!-- Section à droite -->
            <div class="d-flex align-items-center">
                <!-- Cloche de notification -->
                <a href="#" style="color: #F39C12;" class="text-dark me-3">
                    <i class="fas fa-bell"></i>
                </a>

                <!-- Slash -->
                <span class="text-muted">/</span>

                <!-- Icône utilisateur et rôle -->
                <div class="dropdown ms-3">
                    <a href="#" style="color:#00BFFF" class="text-dark dropdown-toggle" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-user me-2"></i>
                        <span><?php echo $_SESSION['role']; ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        <li><a class="dropdown-item" href="#" style="color:#00BFFF">Profil</a></li>
                        <li><a class="dropdown-item" href="logout.php">Déconnexion</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
    
    <div class="d-flex">

        <!-- Sidebar -->
        <div class="bg-light border-end" id="sidebar-wrapper" style="width: 250px;">
            
            <div class="sidebar-heading text-center py-4 primary-text fs-4 fw-bold text-uppercase border-bottom">
                <i class="fas fa-user-secret me-2"></i>SYGEC
            </div>
            
            <div class="list-group list-group-flush my-3">
                <a href="welcome.php" style="color: #020202ff;" class="list-group-item list-group-item-action bg-transparent second-text">
                    <i class="fas fa-home"></i> <span>Acceuil</span>
                </a>
                <a href="products.php" style="color: #020202ff;" class="list-group-item list-group-item-action bg-transparent second-text">
                    <i>📦</i> <span>stocks</span>
                </a>
                <a href="index.php" style="color: #090b0aff;" class="list-group-item list-group-item-action bg-transparent second-text ">
                    <i>🛒</i> <span> Achats</span>
                </a>
                <a href="factures1.php" style="color: #090c0aff;" class="list-group-item list-group-item-action bg-transparent second-text ">
                    <i>📁</i> <span> Facturation </span>
                </a>
                <a href="users.php" style="color: #0a0a0aff;" class="list-group-item list-group-item-action bg-transparent second-text ">
                    <i>👥</i> <span> Utilisateurs</span>
                </a>
                <a href="#" style="color: #0b0c0bff;" class="list-group-item list-group-item-action bg-transparent second-text ">
                    <i class="fas fa-cogs me-2"></i><span>Paramètres </span>
                </a>
                <a href="logout.php" style="color: #E74C3C;" class="list-group-item list-group-item-action bg-transparent second-text ">
                    <i class="fas fa-sign-out-alt me-2"></i> <span>Déconnexion</span>
                </a>
            </div>
        </div>

        
        <section class="container py-5">
            <div class="row">   
            </div>
            <div class="dropdown-divider border-warning"></div>
            <div class="row">
                <div class="col-md-6">
                    <h5 class="fw-bold mb-0">Liste des Produits</h5>
                </div>
                <div class="col-md-6">
                    <div class="d-flex justify-content-end">
                        <button class="btn btn-primary btn-sm me-3" data-bs-toggle="modal" data-bs-target="#createModalProduct"><i class="fas fa-folder-plus"> Nouveau </i></button>
                        <a href="ProductProcess.php?action=export" class="btn btn-success btn-sm me-3" id="exportProducts"><i class="fas fa-table"> Exporter </i></a>
                    </div>
                </div>
            </div>
            <div class="dropdown-divider border-warning"></div>
            <div class="row">
                <div class="table-responsive" id="productTable">
                    <h3 class="text-success text-center">Chargement des produits...</h3>
                </div>
            </div>
        </section>

        <!-- Modal -->
        <div class="modal fade" id="createModalProduct" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createModalLabel">Nouveau produit</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="ProductProcess.php" method="post" id="formProduct" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="createProduct">

                        <div class="form-floating mb-3">
                            <input type="file" class="form-control" id="image" name="image">
                            <label for="image">Image du produit</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" id="nom" name="nom" required>
                            <label for="nom">Nom du produit</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input type="number" class="form-control" id="price" name="price" step="0.01" required>
                            <label for="price">Prix unitaire</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input type="number" class="form-control" id="quantity" name="quantity" required>
                            <label for="quantity">Quantité</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" id="category" name="category" required>
                            <label for="category">Catégorie</label>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn btn-primary" id="createProduct">Ajouter <i class="fas fa-plus"></i></button>
                        </div>
                    </form>
                </div>
                </div>
            </div>
        </div>

        <!-- updateModal -->
        <div class="modal fade" id="updateModalProduct" tabindex="-1" aria-labelledby="updateModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="updateModalLabel">Modifier le produit</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="" method="post" id="updateFormProduct" enctype="multipart/form-data">
                            <input type="hidden" name="id" id="product_id">

                            <div class="form-floating mb-3">
                                <input type="file" class="form-control" id="imageUpdate" name="imageUpdate">
                                <label for="imageUpdate">Image du produit</label>
                                <!-- Optionnel : afficher le nom/aperçu de l'image actuelle -->
                                <small id="currentImageName" class="form-text text-muted"></small>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="productNameUpdate" name="nameUpdate" required>
                                <label for="productNameUpdate">Nom du produit</label>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="number" class="form-control" id="productPriceUpdate" name="priceUpdate" step="0.01" required>
                                <label for="productPriceUpdate">Prix du produit</label>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="number" class="form-control" id="quantityUpdate" name="quantityUpdate" required>
                                <label for="quantityUpdate">Quantité</label>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="categoryUpdate" name="categoryUpdate" required>
                                <label for="categoryUpdate">Catégorie</label>
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Annuler</button>
                                <!-- IMPORTANT : ajout d'un id pour le bouton utilisé par le JS -->
                                <button type="submit" class="btn btn-primary" id="updateProduct" name="updateProduct">
                                Mettre à jour <i class="fas fa-sync"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>


    </div>


    <footer>© 2025 AbdMama — Tous droits réservés</footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" 
            crossorigin="anonymous"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" 
        crossorigin="anonymous"></script>

    <script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="ProductProcess.js"></script>



</body>
</html>