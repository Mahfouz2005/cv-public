<?php
// generate-html.php
require_once 'includes/config.php';

if (!isset($_SESSION['cv_data'])) {
    header('Location: index.php');
    exit;
}

$cvData = $_SESSION['cv_data'];

// Nettoyer tous les buffers
while (ob_get_level()) {
    ob_end_clean();
}

// PHOTO - Vérifier si elle existe
$photoHtml = '';
if (!empty($cvData['personal_info']['photo'])) {
    $photoPath = $cvData['personal_info']['photo'];
    $absolutePath = __DIR__ . '/' . $photoPath;
    
    if (file_exists($absolutePath)) {
        $photoHtml = '
        <div class="text-center mb-4">
            <img src="' . $photoPath . '" 
                 class="profile-photo"
                 style="width: 150px; height: 150px; object-fit: cover; border-radius: 50%; border: 4px solid #3498db;"
                 alt="Photo de ' . htmlspecialchars($cvData['personal_info']['nom_complet']) . '">
        </div>';
    }
}

// Générer le contenu HTML COMPLET avec la photo
$htmlContent = '<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV - ' . htmlspecialchars($cvData['personal_info']['nom_complet']) . '</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            line-height: 1.6; 
            margin: 0; 
            padding: 20px; 
            color: #333;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .cv-container {
            max-width: 800px;
            margin: 20px auto;
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        .header { 
            text-align: center; 
            border-bottom: 3px solid #3498db; 
            padding-bottom: 30px; 
            margin-bottom: 30px; 
        }
        .header h1 {
            color: #2c3e50;
            margin: 20px 0 10px 0;
            font-size: 2.5em;
        }
        .header h2 {
            color: #3498db;
            margin-bottom: 20px;
            font-size: 1.5em;
        }
        .contact-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            margin: 20px 0;
        }
        .section { 
            margin-bottom: 30px; 
        }
        .section h3 { 
            color: #2c3e50; 
            border-bottom: 2px solid #3498db; 
            padding-bottom: 10px;
            margin-bottom: 20px;
            font-size: 1.4em;
        }
        .experience, .formation { 
            margin-bottom: 25px; 
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #3498db;
        }
        .experience h4, .formation h4 {
            color: #2c3e50;
            margin: 0 0 10px 0;
            font-size: 1.2em;
        }
        .company, .school {
            color: #3498db;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .period {
            color: #7f8c8d;
            font-style: italic;
            margin-bottom: 10px;
        }
        .competences-list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 10px;
        }
        .competence-tag { 
            background: linear-gradient(45deg, #3498db, #2980b9); 
            color: white; 
            padding: 8px 15px; 
            border-radius: 20px; 
            font-size: 0.9em;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .profile-photo {
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        @media print {
            body { background: white !important; }
            .cv-container { box-shadow: none; margin: 0; }
        }
    </style>
</head>
<body>
    <div class="cv-container">
        <div class="header">
            ' . $photoHtml . '
            
            <h1>' . htmlspecialchars($cvData['personal_info']['nom_complet']) . '</h1>
            <h2>' . htmlspecialchars($cvData['personal_info']['titre']) . '</h2>
            
            <div class="contact-info">
                <strong>📧 Email:</strong> ' . htmlspecialchars($cvData['personal_info']['email']) . ' | 
                <strong>📞 Téléphone:</strong> ' . htmlspecialchars($cvData['personal_info']['telephone']) . ' | 
                <strong>📍 Adresse:</strong> ' . htmlspecialchars($cvData['personal_info']['adresse']) . '
            </div>
        </div>';

// Expériences professionnelles
if (!empty($cvData['experiences'])) {
    $htmlContent .= '
        <div class="section">
            <h3>💼 Expériences Professionnelles</h3>';
    foreach ($cvData['experiences'] as $experience) {
        $htmlContent .= '
            <div class="experience">
                <h4>' . htmlspecialchars($experience['poste']) . '</h4>
                <div class="company">' . htmlspecialchars($experience['entreprise']) . '</div>
                <div class="period">' . htmlspecialchars($experience['periode']) . '</div>';
        if (!empty($experience['description'])) {
            $htmlContent .= '<div>' . nl2br(htmlspecialchars($experience['description'])) . '</div>';
        }
        $htmlContent .= '
            </div>';
    }
    $htmlContent .= '
        </div>';
}

// Formations
if (!empty($cvData['formations'])) {
    $htmlContent .= '
        <div class="section">
            <h3>🎓 Formations</h3>';
    foreach ($cvData['formations'] as $formation) {
        $htmlContent .= '
            <div class="formation">
                <h4>' . htmlspecialchars($formation['diplome']) . '</h4>
                <div class="school">' . htmlspecialchars($formation['etablissement']) . '</div>
                <div class="period">' . htmlspecialchars($formation['annee']) . '</div>
            </div>';
    }
    $htmlContent .= '
        </div>';
}

// Compétences
if (!empty($cvData['competences'])) {
    $htmlContent .= '
        <div class="section">
            <h3>🛠️ Compétences</h3>
            <div class="competences-list">';
    foreach ($cvData['competences'] as $competence) {
        $htmlContent .= '
                <span class="competence-tag">' . htmlspecialchars($competence) . '</span>';
    }
    $htmlContent .= '
            </div>
        </div>';
}

$htmlContent .= '
    </div>
</body>
</html>';

// Headers pour téléchargement HTML
header('Content-Type: text/html; charset=utf-8');
header('Content-Disposition: attachment; filename="cv-' . preg_replace('/[^a-zA-Z0-9]/', '_', $cvData['personal_info']['nom_complet']) . '.html"');
header('Content-Length: ' . strlen($htmlContent));
header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
header('Pragma: no-cache');
header('Expires: 0');

echo $htmlContent;
exit;
?>