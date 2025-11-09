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
    
<title>LOGICIEL DE GESTION DE COMMANDES</title>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
        <div class="container-fluid">
            <!-- Nom du système à gauche -->
            <a class="navbar-brand fw-bold text-primary" href="#"></a>

            <!-- Section à droite -->
            <div class="d-flex align-items-center">
                <!-- Cloche de notification -->
                <a href="#" class="text-dark me-3">
                    <i class="fas fa-bell"></i>
                </a>

                <!-- Slash -->
                <span class="text-muted">/</span>

                <!-- Icône utilisateur et rôle -->
                <div class="dropdown ms-3">
                    <a href="#" class="text-dark dropdown-toggle" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-user me-2"></i>
                        <span><?php echo $_SESSION['role']; ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        <li><a class="dropdown-item" href="#">Profil</a></li>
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
                    <h5 class="fw-bold mb-0">Liste des commandes</h5>
                </div>
                <div class="col-md-6">
                    <div class="d-flex justify-content-end">
                        <button class="btn btn-primary btn-sm me-3" data-bs-toggle="modal" data-bs-target="#createModal"><i class="fas fa-folder-plus"> Nouveau </i></button>
                        <a href="process.php?action=export" class="btn btn-success btn-sm me-3" id="export"><i class="fas fa-table"> Exporter </i></a>
                    </div>
                </div>
            </div>
            <div class="dropdown-divider border-warning"></div>
            <div class="row">
                <div class="table-responsive" id="orderTable">
                    <h3 class="text-succes text-center">Chargement des factures...</h3>
                </div>
            </div>
        </section>

        <!-- Modal -->
        <div class="modal fade" id="createModal" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createModalLabel">Nouvelle commande</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                <form action="" method="post" id="formOrder">
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="custumer" name="custumer" required>
                        <label for="custumer">Nom du client</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="cashier" name="cashier" required>
                        <label for="cashier">Nom du Caissier</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="number" class="form-control" id="amount" name="amount" required>
                        <label for="amount">Montant</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="number" class="form-control" id="received" name="received" required>
                        <label for="received">Montant perçu</label>
                    </div>
                    <div class="form-floating mb-3">
                        <select class="form-select" name="state" aria-label="state" id="state">
                            <option value="Facturée">Facturée</option>
                            <option value="payé">payé</option>
                            <option value="Annulée">Annulée</option>
                        </select>
                        <label for="state">État</label>
                    </div>
                </form>
                </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Anuller</button>
                        <button type="button" class="btn btn-primary" name="create" id="create">Ajouter <i class="fas fa-plus"></i></button>
                    </div>
                </div>
            </div>
        </div>

        <!-- updateModal -->
        <div class="modal fade" id="updateModal" tabindex="-1" aria-labelledby="updateModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="updateModalLabel">Modifier la commande</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">                      
                        <form action="" method="post" id="updateFormOrder">
                            <input  type="hidden" name="id" id="bill_id">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="custumerUpdate" name="custumerUpdate" required>
                                <label for="custumerUpdate">Nom du client</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="cashierUpdate" name="cashierUpdate" required>
                                <label for="cashierUpdate">Nom du Caissier</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="number" class="form-control" id="amountUpdate" name="amountUpdate" required>
                                <label for="amountUpdate">Montant</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="number" class="form-control" id="receivedUpdate" name="receiveUpdate" required>
                                <label for="receivedUpdate">Montant perçu</label>
                            </div>
                            <div class="form-floating mb-3">
                                <select class="form-select" name="stateUpdate" aria-label="stateUpdate" id="stateUpdate">
                                    <option value="Facturée">Facturée</option>
                                    <option value="payé">payé</option>
                                    <option value="Annulée">Annulée</option>
                                </select>
                                <label for="">État</label>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Anuller</button>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#updateModal" name="update" id="update">Mettre à jour <i class="fas fa-sync"></i></button>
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

    <script src="process.js"></script>



</body>
</html>