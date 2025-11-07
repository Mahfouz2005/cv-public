<?php
// includes/functions.php
require_once 'database.php';

class CVFunctions {
    
    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    // Sauvegarder les données CV en session
    public static function saveCVData($data) {
        $_SESSION['cv_data'] = $data;
        return true;
    }
    
    // Récupérer les données CV
    public static function getCVData() {
        return $_SESSION['cv_data'] ?? null;
    }
    
    // Générer un identifiant unique pour le partage
    public static function generateShareId() {
        return uniqid('cv_', true);
    }
    
    // Valider les données du formulaire
    public static function validateFormData($data) {
        $errors = [];
        
        if (empty(trim($data['nom_complet']))) {
            $errors[] = "Le nom complet est obligatoire";
        }
        
        if (empty(trim($data['titre']))) {
            $errors[] = "Le titre professionnel est obligatoire";
        }
        
        if (empty(trim($data['email'])) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Une adresse email valide est obligatoire";
        }
        
        return $errors;
    }
    
    // Formater les compétences
    public static function formatSkills($skillsText) {
        $skills = explode("\n", $skillsText);
        $formatted = array_map('trim', $skills);
        $formatted = array_filter($formatted); // Supprimer les lignes vides
        return array_values($formatted);
    }
    
    // Nettoyer les données
    public static function cleanInput($data) {
        if (is_array($data)) {
            return array_map([self::class, 'cleanInput'], $data);
        }
        return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    }
    
    // Sauvegarder le template choisi
    public static function saveTemplate($template) {
        $_SESSION['cv_template'] = $template;
        return true;
    }
    
    // Récupérer le template
    public static function getTemplate() {
        return $_SESSION['cv_template'] ?? 'modern';
    }
}

// Fonctions utilitaires
function getCurrentDateTime() {
    return date('Y-m-d H:i:s');
}

function formatDate($date, $format = 'd/m/Y') {
    return date($format, strtotime($date));
}

// Gestion des fichiers
function handleFileUpload($file, $targetDir) {
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }
    
    $fileName = uniqid() . '_' . basename($file['name']);
    $targetFile = $targetDir . $fileName;
    
    if (move_uploaded_file($file['tmp_name'], $targetFile)) {
        return $fileName;
    }
    
    return false;
}
?>