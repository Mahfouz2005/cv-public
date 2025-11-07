<?php
// debug-photo.php
session_start();
require_once 'includes/config.php';

echo "<h1>Debug Photo</h1>";

if (!isset($_SESSION['cv_data'])) {
    echo "<p style='color:red'>Aucune donnée CV en session</p>";
    exit;
}

$cvData = $_SESSION['cv_data'];

echo "<h3>Données du CV :</h3>";
echo "<pre>";
print_r($cvData);
echo "</pre>";

echo "<h3>Informations sur la photo :</h3>";
if (!empty($cvData['personal_info']['photo'])) {
    $photoPath = $cvData['personal_info']['photo'];
    $absolutePath = __DIR__ . '/' . $photoPath;
    
    echo "URL de la photo: " . $photoPath . "<br>";
    echo "Chemin absolu: " . $absolutePath . "<br>";
    echo "Fichier existe: " . (file_exists($absolutePath) ? "✅ OUI" : "❌ NON") . "<br>";
    echo "Est lisible: " . (is_readable($absolutePath) ? "✅ OUI" : "❌ NON") . "<br>";
    
    if (file_exists($absolutePath)) {
        echo "<h4>Aperçu de la photo :</h4>";
        echo "<img src='" . $photoPath . "' style='max-width: 300px; border: 2px solid green;'>";
        echo "<p><em>Si l'image s'affiche ici, elle devrait s'afficher dans preview.php</em></p>";
    } else {
        echo "<p style='color:red'>Le fichier photo n'existe pas à l'emplacement spécifié.</p>";
        
        // Chercher dans d'autres dossiers possibles
        echo "<h4>Recherche dans d'autres dossiers :</h4>";
        $possiblePaths = [
            'uploads/' . basename($photoPath),
            'assets/uploads/' . basename($photoPath),
            'assets/assets/upload/photo/' . basename($photoPath)
        ];
        
        foreach ($possiblePaths as $path) {
            $fullPath = __DIR__ . '/' . $path;
            echo "Recherche: " . $path . " - " . (file_exists($fullPath) ? "✅ TROUVÉ" : "❌ NON TROUVÉ") . "<br>";
        }
    }
} else {
    echo "<p style='color:orange'>Aucune photo définie dans les données du CV</p>";
}
?>