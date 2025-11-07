<?php
// debug-session.php
session_start();
require_once 'includes/config.php';

echo "<h1>Debug Session</h1>";
echo "<pre>";
echo "Session ID: " . session_id() . "\n";
echo "Session Status: " . session_status() . "\n";
echo "Session Data:\n";
print_r($_SESSION);
echo "</pre>";

if (isset($_SESSION['cv_data'])) {
    echo "<h2>CV Data exists!</h2>";
    echo "<a href='generate-html.php' target='_blank'>Tester generate-html.php</a><br>";
    echo "<a href='generate-pdf.php' target='_blank'>Tester generate-pdf.php</a>";
} else {
    echo "<h2 style='color:red'>Aucune donnée CV!</h2>";
    echo "<a href='index.php'>Créer un CV d'abord</a>";
}
?>