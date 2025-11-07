<?php
// includes/upload-handler.php

function handlePhotoUpload($files) {
    // Chemin CORRECT du dossier d'upload
    $uploadDir = __DIR__ . '/../assets/assets/upload/photo/';
    
    // Créer le dossier s'il n'existe pas
    if (!file_exists($uploadDir)) {
        if (!mkdir($uploadDir, 0755, true)) {
            return [
                'success' => false, 
                'message' => 'Impossible de créer le dossier de téléchargement.'
            ];
        }
    }

    // Vérifier si un fichier a été uploadé
    if (!isset($files['photo_upload']) || $files['photo_upload']['error'] !== UPLOAD_ERR_OK) {
        $errorMessages = [
            UPLOAD_ERR_INI_SIZE => 'Le fichier dépasse la taille maximale autorisée.',
            UPLOAD_ERR_FORM_SIZE => 'Le fichier dépasse la taille maximale du formulaire.',
            UPLOAD_ERR_PARTIAL => 'Le fichier n\'a été que partiellement téléchargé.',
            UPLOAD_ERR_NO_FILE => 'Aucun fichier n\'a été téléchargé.',
            UPLOAD_ERR_NO_TMP_DIR => 'Dossier temporaire manquant.',
            UPLOAD_ERR_CANT_WRITE => 'Échec de l\'écriture du fichier sur le disque.',
            UPLOAD_ERR_EXTENSION => 'Une extension PHP a arrêté le téléchargement.'
        ];
        
        $errorCode = $files['photo_upload']['error'] ?? UPLOAD_ERR_NO_FILE;
        $message = $errorMessages[$errorCode] ?? 'Erreur inconnue lors du téléchargement.';
        
        return ['success' => false, 'message' => $message];
    }

    $file = $files['photo_upload'];
    
    // Validation du type de fichier
    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png', 
        'image/gif' => 'gif',
        'image/webp' => 'webp'
    ];
    
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!array_key_exists($mimeType, $allowedTypes)) {
        return [
            'success' => false, 
            'message' => 'Type de fichier non autorisé. Formats acceptés: JPG, PNG, GIF, WebP.'
        ];
    }

    // Validation de la taille (2MB max)
    $maxSize = 2 * 1024 * 1024; // 2MB
    if ($file['size'] > $maxSize) {
        return [
            'success' => false, 
            'message' => 'Le fichier est trop volumineux. Taille maximale: 2MB.'
        ];
    }

    // Validation supplémentaire avec getimagesize
    $imageInfo = @getimagesize($file['tmp_name']);
    if (!$imageInfo) {
        return [
            'success' => false, 
            'message' => 'Le fichier n\'est pas une image valide.'
        ];
    }

    // Nettoyer le nom du fichier
    $originalName = pathinfo($file['name'], PATHINFO_FILENAME);
    $cleanName = preg_replace('/[^a-zA-Z0-9_-]/', '_', $originalName);
    $cleanName = substr($cleanName, 0, 50); // Limiter la longueur
    
    // Générer un nom de fichier unique
    $extension = $allowedTypes[$mimeType];
    $fileName = uniqid('cv_photo_') . '_' . $cleanName . '.' . $extension;
    $filePath = $uploadDir . $fileName;

    // Déplacer le fichier uploadé
    if (move_uploaded_file($file['tmp_name'], $filePath)) {
        // Vérifier que le fichier a bien été créé
        if (file_exists($filePath)) {
            // ⚠️ COMMENTEZ CETTE LIGNE - Désactive le redimensionnement
            // resizeImageIfNeeded($filePath, 500, 500);
            
            return [
                'success' => true, 
                'file_url' => 'assets/assets/upload/photo/' . $fileName,
                'file_path' => $filePath,
                'message' => 'Photo téléchargée avec succès.'
            ];
        } else {
            return [
                'success' => false, 
                'message' => 'Erreur: le fichier n\'a pas été créé.'
            ];
        }
    } else {
        return [
            'success' => false, 
            'message' => 'Erreur lors du déplacement du fichier.'
        ];
    }
}

// ⚠️ COMMENTEZ TOUTE LA FONCTION DE REDIMENSIONNEMENT
/*
function resizeImageIfNeeded($filePath, $maxWidth, $maxHeight) {
    // ... tout le code de la fonction ...
}
*/

// Fonction pour supprimer une photo
function deletePhoto($fileUrl) {
    if (empty($fileUrl)) return true;
    
    $filePath = __DIR__ . '/../' . $fileUrl;
    
    if (file_exists($filePath) && is_writable($filePath)) {
        return unlink($filePath);
    }
    
    return false;
}

// Fonction pour valider une image avant upload (côté serveur)
function validateImage($tmpFilePath) {
    // Vérifier que c'est une image valide
    if (!file_exists($tmpFilePath)) {
        return false;
    }

    $imageInfo = @getimagesize($tmpFilePath);
    if (!$imageInfo) {
        return false;
    }

    // Vérifier les types MIME autorisés
    $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    if (!in_array($imageInfo['mime'], $allowedMimeTypes)) {
        return false;
    }

    return true;
}
?>