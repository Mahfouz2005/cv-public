<?php
// generate-pdf.php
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

// Créer un PDF simple avec TCPDF ou solution de secours
if (file_exists('tcpdf/tcpdf.php')) {
    require_once 'tcpdf/tcpdf.php';
    
    $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
    $pdf->SetCreator('CV Generator');
    $pdf->SetAuthor($cvData['personal_info']['nom_complet']);
    $pdf->SetTitle('CV - ' . $cvData['personal_info']['nom_complet']);
    $pdf->AddPage();

    $html = '<h1 style="text-align:center;color:#2c3e50;">' . $cvData['personal_info']['nom_complet'] . '</h1>';
    $html .= '<h3 style="text-align:center;color:#3498db;">' . $cvData['personal_info']['titre'] . '</h3>';
    
    // PHOTO DANS LE PDF - Solution avec image si disponible
    if (!empty($cvData['personal_info']['photo']) && file_exists($cvData['personal_info']['photo'])) {
        $html .= '<div style="text-align:center; margin:20px 0;">';
        $html .= '<img src="' . $cvData['personal_info']['photo'] . '" style="max-width:100px; border-radius:50%;" />';
        $html .= '</div>';
    }
    
    $html .= '<hr>';
    $html .= '<h4>Informations Personnelles</h4>';
    $html .= '<p><strong>Email:</strong> ' . $cvData['personal_info']['email'] . '</p>';
    $html .= '<p><strong>Téléphone:</strong> ' . $cvData['personal_info']['telephone'] . '</p>';
    $html .= '<p><strong>Adresse:</strong> ' . $cvData['personal_info']['adresse'] . '</p>';

    // Expériences
    if (!empty($cvData['experiences'])) {
        $html .= '<h4>Expériences Professionnelles</h4>';
        foreach ($cvData['experiences'] as $experience) {
            $html .= '<p><strong>' . $experience['poste'] . '</strong> - ' . $experience['entreprise'] . ' (' . $experience['periode'] . ')</p>';
            if (!empty($experience['description'])) {
                $html .= '<p><em>' . $experience['description'] . '</em></p>';
            }
        }
    }

    // Formations
    if (!empty($cvData['formations'])) {
        $html .= '<h4>Formations</h4>';
        foreach ($cvData['formations'] as $formation) {
            $html .= '<p><strong>' . $formation['diplome'] . '</strong> - ' . $formation['etablissement'] . ' (' . $formation['annee'] . ')</p>';
        }
    }

    // Compétences
    if (!empty($cvData['competences'])) {
        $html .= '<h4>Compétences</h4>';
        $html .= '<p>' . implode(', ', $cvData['competences']) . '</p>';
    }

    $pdf->writeHTML($html, true, false, true, false, '');
    $pdfContent = $pdf->Output('', 'S');
} else {
    // Solution de secours sans photo dans le PDF
    $pdfContent = "%PDF-1.4
1 0 obj
<< /Type /Catalog /Pages 2 0 R >>
endobj
2 0 obj
<< /Type /Pages /Kids [3 0 R] /Count 1 >>
endobj
3 0 obj
<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R >>
endobj
4 0 obj
<< /Length 500 >>
stream
BT
/F1 16 Tf
50 750 Td
(CV de " . $cvData['personal_info']['nom_complet'] . ") Tj
0 -25 Td
/F1 14 Tf
(" . $cvData['personal_info']['titre'] . ") Tj
0 -30 Td
/F1 12 Tf
(Email: " . $cvData['personal_info']['email'] . ") Tj
0 -20 Td
(Téléphone: " . $cvData['personal_info']['telephone'] . ") Tj
0 -20 Td
(Adresse: " . $cvData['personal_info']['adresse'] . ") Tj
ET
endstream
endobj
xref
0 5
0000000000 65535 f 
0000000009 00000 n 
0000000058 00000 n 
0000000115 00000 n 
0000000250 00000 n 
trailer
<< /Size 5 /Root 1 0 R >>
startxref
450
%%EOF";
}

// Headers pour PDF
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="cv-' . preg_replace('/[^a-zA-Z0-9]/', '_', $cvData['personal_info']['nom_complet']) . '.pdf"');
header('Content-Length: ' . strlen($pdfContent));
header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
header('Pragma: no-cache');
header('Expires: 0');

echo $pdfContent;
exit;
?>