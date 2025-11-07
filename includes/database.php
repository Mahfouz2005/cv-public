<?php
// includes/database.php - VERSION CORRIGÉE ET SÉCURISÉE
require_once 'config.php';

class Database {
    private $connection;
    private $error;
    
    public function __construct() {
        $this->connect();
    }
    
    private function connect() {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $this->connection = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
            ]);
            
            $this->createTablesIfNotExist();
            
        } catch(PDOException $e) {
            $this->error = "Erreur de connexion: " . $e->getMessage();
            error_log($this->error);
            
            // 🔥 CORRECTION : Gestion d'erreur sans DEBUG
            $this->handleConnectionError($e);
        }
    }
    
    /**
     * Gestion des erreurs de connexion
     */
    private function handleConnectionError($exception) {
        // Déterminer si on est en environnement de développement
        $isDevelopment = $this->isDevelopmentEnvironment();
        
        if ($isDevelopment) {
            // En développement : afficher l'erreur détaillée
            $errorMessage = "
            <div style='padding: 20px; background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 5px; margin: 20px;'>
                <h3>🚨 Erreur de Connexion Base de Données</h3>
                <p><strong>Message:</strong> {$exception->getMessage()}</p>
                <p><strong>Vérifiez:</strong></p>
                <ul>
                    <li>Le serveur MySQL est-il démarré ?</li>
                    <li>Les identifiants dans config.php sont-ils corrects ?</li>
                    <li>La base de données '{$this->getDatabaseName()}' existe-t-elle ?</li>
                </ul>
            </div>
            ";
            die($errorMessage);
        } else {
            // En production : message générique
            die("
            <div style='padding: 20px; background: #e2e3e5; color: #383d41; border: 1px solid #d6d8db; border-radius: 5px; margin: 20px; text-align: center;'>
                <h3>⚠️ Service Temporairement Indisponible</h3>
                <p>Nous rencontrons des difficultés techniques. Veuillez réessayer dans quelques minutes.</p>
            </div>
            ");
        }
    }
    
    /**
     * Vérifier si on est en environnement de développement
     */
    private function isDevelopmentEnvironment() {
        // Vérifier l'adresse du serveur
        $host = $_SERVER['HTTP_HOST'] ?? '';
        if (strpos($host, 'localhost') !== false || 
            strpos($host, '127.0.0.1') !== false ||
            strpos($host, '.local') !== false) {
            return true;
        }
        
        // Vérifier la variable d'environnement (si définie)
        if (defined('DEBUG')) {
            return true;
        }
        
        return false;
    }
    
    /**
     * Obtenir le nom de la base de données pour les messages d'erreur
     */
    private function getDatabaseName() {
        return DB_NAME;
    }
    
    // ... [le reste du code reste identique] ...
    
    public function getConnection() {
        return $this->connection;
    }
    
    public function getError() {
        return $this->error;
    }
    
    public function isConnected() {
        return $this->connection !== null;
    }
    
    /**
     * Créer les tables si elles n'existent pas
     */
    private function createTablesIfNotExist() {
        try {
            // Table des CV sauvegardés
            $sql = "CREATE TABLE IF NOT EXISTS saved_cvs (
                id INT PRIMARY KEY AUTO_INCREMENT,
                unique_id VARCHAR(50) UNIQUE NOT NULL,
                cv_data LONGTEXT NOT NULL,
                template VARCHAR(50) DEFAULT 'modern',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                download_count INT DEFAULT 0,
                is_public BOOLEAN DEFAULT TRUE,
                INDEX idx_unique_id (unique_id),
                INDEX idx_created_at (created_at)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
            
            $this->connection->exec($sql);
            
            // Table des templates disponibles
            $sql = "CREATE TABLE IF NOT EXISTS cv_templates (
                id INT PRIMARY KEY AUTO_INCREMENT,
                name VARCHAR(100) NOT NULL,
                slug VARCHAR(50) UNIQUE NOT NULL,
                description TEXT,
                thumbnail_url VARCHAR(255),
                is_active BOOLEAN DEFAULT TRUE,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
            
            $this->connection->exec($sql);
            
            // Insérer les templates par défaut
            $this->insertDefaultTemplates();
            
        } catch(PDOException $e) {
            error_log("Erreur création tables: " . $e->getMessage());
            // Ne pas bloquer l'application si les tables existent déjà
        }
    }
    
    /**
     * Insérer les templates par défaut
     */
    private function insertDefaultTemplates() {
        $templates = [
            ['modern', 'Moderne', 'Design moderne et professionnel'],
            ['classic', 'Classique', 'Style classique et épuré'],
            ['creative', 'Créatif', 'Design créatif et original']
        ];
        
        foreach ($templates as $template) {
            try {
                $check = $this->connection->prepare("SELECT COUNT(*) FROM cv_templates WHERE slug = ?");
                $check->execute([$template[0]]);
                
                if ($check->fetchColumn() == 0) {
                    $sql = "INSERT INTO cv_templates (slug, name, description) VALUES (?, ?, ?)";
                    $stmt = $this->connection->prepare($sql);
                    $stmt->execute($template);
                }
            } catch (PDOException $e) {
                // Ignorer les erreurs d'insertion (template déjà existant)
                error_log("Erreur insertion template: " . $e->getMessage());
            }
        }
    }
    
    // ... [les autres méthodes restent identiques] ...
}

// Fonction utilitaire pour obtenir une instance de base de données
function getDatabase() {
    static $db = null;
    if ($db === null) {
        $db = new Database();
    }
    return $db;
}
?>