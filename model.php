<?php

class Database{
    private $host = 'localhost';
    private $db_name = 'bd_factures';
    private $username = 'root';
    private $password = ''; // mot de passe de votre base de données
    public $connection;

    public function getConnection() {
        $this->connection = null;

        try {
            $this->connection = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $exception) {
            echo "Erreur de connexion : " . $exception->getMessage();
        }

        return $this->connection;
    }

    public function __construct() {
        $this->getConnection(); // Initialise la connexion à la base de données
    }

    // Créer une facture
    public function create(string $custumer, string $cashier, int $amount, float $received, float $returned, string $state){
        try {
            $stmt = $this->getConnection()->prepare("INSERT INTO commandes (custumer, cashier, amount, received, returned, state) VALUES (?, ?, ?, ?, ?, ?)");
            return $stmt->execute([$custumer, $cashier, $amount, $received, $returned, $state]);
            echo "Données insérées : " . json_encode([$custumer, $cashier, $amount, $received, $returned, $state]);
        } catch (PDOException $exception) {
            echo "Erreur de connexion : " . $exception->getMessage();
            return false;
        }
        
    }

    // Récupérer toutes les commandes
    public function read(){
       return $sql = $this->getConnection()->query("SELECT * FROM commandes ORDER BY id")->fetchAll(PDO::FETCH_OBJ);
    }

    // Compter le nombre de commandes
    public function countBills() : int{
         return(int) $this->getConnection()->query("SELECT COUNT(id) as count FROM commandes")->fetch()[0];
    }

    // Récupérer une facture par son ID
    public function getSingleBill(int $id) {
        $stmt = $this->getConnection()->prepare("SELECT * FROM commandes WHERE id = :id");
        $stmt->execute(['id'  => $id]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    // modifier une facture
    public function update(int $id, string $custumer, string $cashier, int $amount, float $received, float $returned, string $state)
    {
        $req = $this->getConnection()->prepare("UPDATE commandes SET custumer = :custumer, cashier = :cashier, amount = :amount, received = :received, returned = :returned, state = :state WHERE id = :id");
        return $req->execute([
            'custumer' => $custumer,
            'cashier' => $cashier,
            'amount' => $amount,
            'received' => $received,
            'returned' => $returned,
            'state' => $state,
            'id' => $id
        ]);
    }

    // Suppression de la facture
    public function delete(int $id) : bool {
        $req = $this->getConnection()->prepare("DELETE FROM commandes WHERE id = :id");
        return $req->execute(['id' => $id]);
    }

    //.....Partie des produits...//

    // Récupérer tous les produits
    public function getAllProducts() {
        $sql = "SELECT * FROM products";
        $stmt = $this->connection->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Compter le nombre de produits
    public function countProducts() : int{
         return(int) $this->getConnection()->query("SELECT COUNT(id) as count FROM products")->fetch()[0];
    }

    // Ajouter un produit
    public function addProduct($image, $name, $price, $quantity, $category) {
        try {
            $conn = $this->getConnection(); // s'assure que la connection existe
            $sql = "INSERT INTO products (image, name, price, quantity, category) VALUES (:image, :name, :price, :quantity, :category)";
            $stmt = $conn->prepare($sql);
            $ok = $stmt->execute([
                'image' => $image,
                'name' => $name,
                'price' => $price,
                'quantity' => $quantity,
                'category' => $category
            ]);
            if ($ok) {
                $id = $conn->lastInsertId();
                // retourne l'id inséré (int) si présent, sinon true
                return ($id && $id !== "0") ? (int)$id : true;
            }
            return false;
        } catch (PDOException $e) {
            error_log("addProduct error: " . $e->getMessage());
            return false;
        }
    }

    // Récupérer un produit par ID
    public function getProductById($id) {
        $sql = "SELECT * FROM products WHERE id = :id";
        $stmt = $this->connection->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Mettre à jour un produit
    public function updateProduct($id, $image, $name, $price, $quantity, $category) {
        try {
            if ($image) {
                // ✅ L’utilisateur a envoyé une nouvelle image
                $sql = "UPDATE products 
                        SET image = :image, name = :name, price = :price, quantity = :quantity, category = :category 
                        WHERE id = :id";
                $stmt = $this->connection->prepare($sql);
                $stmt->execute([
                    ':id' => $id,
                    ':image' => $image,
                    ':name' => $name,
                    ':price' => $price,
                    ':quantity' => $quantity,
                    ':category' => $category
                ]);
            } else {
                // ✅ Aucune nouvelle image → ne pas modifier le champ `image`
                $sql = "UPDATE products 
                        SET name = :name, price = :price, quantity = :quantity, category = :category 
                        WHERE id = :id";
                $stmt = $this->connection->prepare($sql);
                $stmt->execute([
                    ':id' => $id,
                    ':name' => $name,
                    ':price' => $price,
                    ':quantity' => $quantity,
                    ':category' => $category
                ]);
            }

            return true; // ✅ Très important : il faut retourner un booléen !
        } catch (PDOException $e) {
            error_log("Erreur updateProduct: " . $e->getMessage());
            return false;
        }
    }


    // Supprimer un produit
    public function deleteProduct($id) {
        $sql = "DELETE FROM products WHERE id = :id";
        $stmt = $this->connection->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount(); // Retourne le nombre de lignes supprimées
    }

    
    //...Partie des utilisateurs...//

    //creation d'un user
    public function createUser(string $username, string $password, string $role){
        try {
            $stmt = $this->getConnection()->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
            return $stmt->execute([$username, $password, $role]);
            echo "Données insérées : " . json_encode([$username, $password, $role]);
        } catch (PDOException $exception) {
            echo "Erreur de connexion : " . $exception->getMessage();
            return false;
        }
        
    }

    // Récupérer toutes les commandes
    public function readUser(){
       return $sql = $this->getConnection()->query("SELECT * FROM users ORDER BY id")->fetchAll(PDO::FETCH_OBJ);
    }
    
     // Compter le nombre de commandes
    public function countUsers() : int{
         return(int) $this->getConnection()->query("SELECT COUNT(id) as count FROM users")->fetch()[0];
    }

    // Récupérer une facture par son ID
    public function getSingleUser(int $id) {
        $stmt = $this->getConnection()->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute(['id'  => $id]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    // modifier un user
    public function updateUser(int $id, string $username, string $password, string $role){
        $req = $this->getConnection()->prepare("UPDATE users SET username = :username, password = :password, role = :role WHERE id = :id");
        return $req->execute([
            'username' => $username,
            'password' => $password,
            'role' => $role,
            'id' => $id
        ]);
    }
  
    // Suppression de la facture
    public function deleteUser(int $id) : bool {
        $req = $this->getConnection()->prepare("DELETE FROM users WHERE id = :id");
        return $req->execute(['id' => $id]);
    }

}