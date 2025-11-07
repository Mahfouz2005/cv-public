<?php
// preview.php - Aperçu partageable
define('PAGE_TITLE', 'Aperçu du CV');
require_once 'includes/config.php';
require_once 'includes/header.php';

// Vérifier si des données CV existent dans la session
if (!isset($_SESSION['cv_data'])) {
    echo '<div class="alert alert-warning">Aucun CV trouvé. Veuillez créer un CV d\'abord.</div>';
    echo '<a href="index.php" class="btn btn-primary">Créer un CV</a>';
    include 'includes/footer.php';
    exit;
}

$cvData = $_SESSION['cv_data'];
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-10 mx-auto">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-eye"></i> Aperçu de Votre CV</h2>
                <div>
                    <a href="download.php?format=html" class="btn btn-success me-2">
                        <i class="fas fa-download"></i> Télécharger HTML
                    </a>
                    <a href="download.php?format=pdf" class="btn btn-danger">
                        <i class="fas fa-file-pdf"></i> Télécharger PDF
                    </a>
                </div>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <!-- Aperçu immédiat en PHP -->
                    <div id="cv-preview">
                        <div class="cv-template-<?php echo $cvData['personal_info']['template']; ?>">
                            <div class="cv-header text-center mb-4">
                                <?php if (!empty($cvData['personal_info']['photo'])): ?>
                                <div class="text-center mb-3">
                                    <img src="<?php echo htmlspecialchars($cvData['personal_info']['photo']); ?>" 
                                         class="rounded-circle" 
                                         style="width: 120px; height: 120px; object-fit: cover; border: 4px solid #007bff;">
                                </div>
                                <?php endif; ?>
                                
                                <h1 class="text-primary"><?php echo htmlspecialchars($cvData['personal_info']['nom_complet']); ?></h1>
                                <h3 class="text-secondary"><?php echo htmlspecialchars($cvData['personal_info']['titre']); ?></h3>
                                <p class="text-muted">
                                    <?php echo htmlspecialchars($cvData['personal_info']['email']); ?> | 
                                    <?php echo htmlspecialchars($cvData['personal_info']['telephone']); ?> | 
                                    <?php echo htmlspecialchars($cvData['personal_info']['adresse']); ?>
                                </p>
                            </div>
                            
                            <?php if (!empty($cvData['experiences'])): ?>
                            <div class="cv-section mb-4">
                                <h4 class="section-title border-bottom pb-2">
                                    <i class="fas fa-briefcase"></i> Expériences Professionnelles
                                </h4>
                                <?php foreach ($cvData['experiences'] as $experience): ?>
                                <div class="experience-item mb-3">
                                    <div class="d-flex justify-content-between">
                                        <h5 class="mb-1"><?php echo htmlspecialchars($experience['poste']); ?></h5>
                                        <span class="text-muted"><?php echo htmlspecialchars($experience['periode']); ?></span>
                                    </div>
                                    <p class="text-muted mb-1">
                                        <strong><?php echo htmlspecialchars($experience['entreprise']); ?></strong>
                                    </p>
                                    <?php if (!empty($experience['description'])): ?>
                                    <p class="mb-0"><?php echo nl2br(htmlspecialchars($experience['description'])); ?></p>
                                    <?php endif; ?>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($cvData['formations'])): ?>
                            <div class="cv-section mb-4">
                                <h4 class="section-title border-bottom pb-2">
                                    <i class="fas fa-graduation-cap"></i> Formations
                                </h4>
                                <?php foreach ($cvData['formations'] as $formation): ?>
                                <div class="formation-item mb-2">
                                    <div class="d-flex justify-content-between">
                                        <h5 class="mb-1"><?php echo htmlspecialchars($formation['diplome']); ?></h5>
                                        <span class="text-muted"><?php echo htmlspecialchars($formation['annee']); ?></span>
                                    </div>
                                    <p class="text-muted"><?php echo htmlspecialchars($formation['etablissement']); ?></p>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($cvData['competences'])): ?>
                            <div class="cv-section">
                                <h4 class="section-title border-bottom pb-2">
                                    <i class="fas fa-cogs"></i> Compétences
                                </h4>
                                <div class="competences-list">
                                    <?php foreach ($cvData['competences'] as $competence): ?>
                                    <span class="badge bg-primary me-1 mb-1"><?php echo htmlspecialchars($competence); ?></span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-4">
                <a href="index.php" class="btn btn-primary me-2">
                    <i class="fas fa-edit"></i> Modifier le CV
                </a>
                <a href="index.php" class="btn btn-outline-primary">
                    <i class="fas fa-plus"></i> Créer un Nouveau CV
                </a>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>