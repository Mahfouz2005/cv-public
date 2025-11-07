<?php
// process-form.php
require_once 'includes/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $photo_url = '';
    
    // Gestion de l'upload de photo
    if (isset($_FILES['photo_upload']) && $_FILES['photo_upload']['error'] === UPLOAD_ERR_OK) {
        require_once 'includes/upload-handler.php';
        $uploadResult = handlePhotoUpload($_FILES);
        
        if ($uploadResult['success']) {
            $photo_url = $uploadResult['file_url'];
            error_log("Photo uploadée: " . $photo_url);
        } else {
            $_SESSION['upload_error'] = $uploadResult['message'];
            header('Location: index.php');
            exit;
        }
    }
    
    // Récupérer les données du formulaire
    $cvData = [
        'personal_info' => [
            'nom_complet' => $_POST['nom_complet'] ?? '',
            'titre' => $_POST['titre'] ?? '',
            'email' => $_POST['email'] ?? '',
            'telephone' => $_POST['telephone'] ?? '',
            'adresse' => $_POST['adresse'] ?? '',
            'template' => $_POST['template'] ?? 'modern',
            'photo' => $photo_url  // IMPORTANT: utiliser l'URL de l'upload
        ],
        'experiences' => [],
        'formations' => [],
        'competences' => []
    ];

    // Traiter les expériences...
    if (isset($_POST['experiences'])) {
        foreach ($_POST['experiences'] as $experience) {
            if (!empty(trim($experience['poste'] ?? ''))) {
                $cvData['experiences'][] = [
                    'poste' => $experience['poste'],
                    'entreprise' => $experience['entreprise'] ?? '',
                    'periode' => $experience['periode'] ?? '',
                    'description' => $experience['description'] ?? ''
                ];
            }
        }
    }

    // Traiter les formations...
    if (isset($_POST['formations'])) {
        foreach ($_POST['formations'] as $formation) {
            if (!empty(trim($formation['diplome'] ?? ''))) {
                $cvData['formations'][] = [
                    'diplome' => $formation['diplome'],
                    'etablissement' => $formation['etablissement'] ?? '',
                    'annee' => $formation['annee'] ?? ''
                ];
            }
        }
    }

    // Traiter les compétences...
    if (!empty($_POST['competences'])) {
        $competences = explode("\n", $_POST['competences']);
        $cvData['competences'] = array_map('trim', array_filter($competences));
    }

    // DEBUG: Log les données
    error_log("CV Data to save: " . print_r($cvData, true));

    // Sauvegarder dans la session
    $_SESSION['cv_data'] = $cvData;

    // Rediriger vers preview.php
    header('Location: preview.php');
    exit;
} else {
    header('Location: index.php');
    exit;
}
?>