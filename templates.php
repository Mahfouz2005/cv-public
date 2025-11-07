<?php
define('PAGE_TITLE', 'Choix du Template');
require_once 'includes/config.php';
require_once 'includes/header.php';
?>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-12 text-center mb-5">
            <h1 class="display-4">Choisissez Votre Template</h1>
            <p class="lead">Sélectionnez le design qui vous représente le mieux</p>
        </div>
    </div>

    <div class="row">
        <!-- Template Moderne -->
        <div class="col-md-4 mb-4">
            <div class="card template-card" data-template="modern">
                <div class="card-header bg-primary text-white text-center">
                    <h5 class="mb-0">Moderne</h5>
                </div>
                <div class="card-body">
                    <div class="template-preview modern-preview p-3">
                        <div class="text-center mb-3">
                            <div class="bg-primary rounded-circle d-inline-block" style="width: 60px; height: 60px;"></div>
                        </div>
                        <h6 class="text-center">VOTRE NOM</h6>
                        <p class="text-center text-muted small">Titre Professionnel</p>
                        <div class="border-top pt-2">
                            <div class="row small">
                                <div class="col-6">Expérience</div>
                                <div class="col-6">Formation</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <button class="btn btn-outline-primary btn-sm select-template" data-template="modern">
                        Choisir ce template
                    </button>
                </div>
            </div>
        </div>

        <!-- Template Classique -->
        <div class="col-md-4 mb-4">
            <div class="card template-card" data-template="classic">
                <div class="card-header bg-success text-white text-center">
                    <h5 class="mb-0">Classique</h5>
                </div>
                <div class="card-body">
                    <div class="template-preview classic-preview p-3">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-success rounded-circle me-3" style="width: 50px; height: 50px;"></div>
                            <div>
                                <h6 class="mb-0">VOTRE NOM</h6>
                                <p class="text-muted small mb-0">Titre Professionnel</p>
                            </div>
                        </div>
                        <div class="border-top pt-2">
                            <div class="small">
                                <div>• Expérience professionnelle</div>
                                <div>• Formation</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <button class="btn btn-outline-success btn-sm select-template" data-template="classic">
                        Choisir ce template
                    </button>
                </div>
            </div>
        </div>

        <!-- Template Créatif -->
        <div class="col-md-4 mb-4">
            <div class="card template-card" data-template="creative">
                <div class="card-header bg-warning text-dark text-center">
                    <h5 class="mb-0">Créatif</h5>
                </div>
                <div class="card-body">
                    <div class="template-preview creative-preview p-3">
                        <div class="text-center mb-3">
                            <div class="bg-warning rounded-circle d-inline-block" style="width: 70px; height: 70px;"></div>
                        </div>
                        <h6 class="text-center text-dark">VOTRE NOM</h6>
                        <p class="text-center text-muted small">Titre Professionnel</p>
                        <div class="text-center">
                            <span class="badge bg-light text-dark me-1">Compétence</span>
                            <span class="badge bg-light text-dark">Compétence</span>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <button class="btn btn-outline-warning btn-sm select-template" data-template="creative">
                        Choisir ce template
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-12 text-center">
            <a href="index.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour au formulaire
            </a>
        </div>
    </div>
</div>

<style>
.template-card {
    cursor: pointer;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    height: 100%;
}

.template-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
}

.template-preview {
    height: 200px;
    background: #f8f9fa;
    border-radius: 5px;
}

.modern-preview {
    border-left: 4px solid #007bff;
}

.classic-preview {
    border-left: 4px solid #28a745;
}

.creative-preview {
    border-left: 4px solid #ffc107;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Sélection du template
    document.querySelectorAll('.select-template').forEach(button => {
        button.addEventListener('click', function() {
            const template = this.dataset.template;
            
            // Stocker le template en session
            fetch('includes/save-template.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'template=' + template
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = 'index.php';
                }
            });
        });
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>