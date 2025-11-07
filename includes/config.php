<?php
// includes/config.php
define('DB_HOST', 'localhost');
define('DB_NAME', 'mon_cv_db'); 
define('DB_USER', 'root');
define('DB_PASS', '');

// 🔥 AJOUTEZ CES LIGNES - MODIFIEZ SELON VOTRE ENVIRONNEMENT
define('SITE_NAME', 'Créateur de CV en Ligne');

// Pour développement local :
define('SITE_URL', 'http://localhost/cv-creator');

// Pour hébergement en ligne, utilisez votre vrai domaine :
// define('SITE_URL', 'https://votresite.com');

// Configuration admin
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD', 'password123');



// Démarrer la session
session_start();

// Chemins
define('UPLOAD_PATH', 'assets/uploads/photos/');

?>