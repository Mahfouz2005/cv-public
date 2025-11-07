<?php
// includes/save-template.php
require_once 'config.php';
require_once 'database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $template = $_POST['template'] ?? 'modern';
    
    // Valider le template
    $allowedTemplates = ['modern', 'classic', 'creative'];
    if (!in_array($template, $allowedTemplates)) {
        $template = 'modern';
    }
    
    // Sauvegarder en session
    $_SESSION['cv_template'] = $template;
    
    echo json_encode([
        'success' => true,
        'template' => $template,
        'message' => 'Template sauvegardé'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'error' => 'Méthode non autorisée'
    ]);
}
?>