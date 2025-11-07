<?php
// download.php - VERSION SIMPLIFIÉE
require_once 'includes/config.php';

if (!isset($_SESSION['cv_data'])) {
    header('Location: index.php');
    exit;
}

$format = $_GET['format'] ?? 'html';

// Téléchargement DIRECT sans page intermédiaire
if ($format === 'pdf') {
    header('Location: generate-pdf.php');
} else {
    header('Location: generate-html.php');
}
exit;