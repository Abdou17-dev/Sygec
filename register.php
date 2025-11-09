<?php
require_once 'model.php'; // Inclure la connexion à la base de données

// Créer une instance de la classe Database
$database = new Database();
$pdo = $database->getConnection();

// Vérifier si le formulaire d'inscription est soumis
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    // Hacher le mot de passe pour plus de sécurité
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    // Insérer l'utilisateur dans la base de données
    $sql = "INSERT INTO users (username, password, role) VALUES (:username, :password, :role)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'username' => $username,
        'password' => $hashedPassword,
        'role' => $role
    ]);

    // Rediriger vers la page de connexion
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Inscription</title>
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header text-center">
                        <strong><h4>Inscription</h4></strong>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="username" class="form-label">Nom d'utilisateur</label>
                                <input type="text" class="form-control" id="username" name="username" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Mot de passe</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            <div class="mb-3">
                                <label for="role" class="form-label">Rôle</label>
                                <select class="form-control" id="role" name="role" required>
                                    <option value="User">Utilisateur</option>
                                    <option value="Admin">Administrateur</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary w-100"><i class="fa fa-plus" aria-hidden="true"></i> Créer un compte</button>
                        </form>
                        <div class="text-center mt-3">
                            <p class="text-muted">Déjà un compte ? <a href="login.php" class="text-primary">Connectez-vous</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>