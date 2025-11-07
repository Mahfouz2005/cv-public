<?php
define('PAGE_TITLE', 'Créateur de CV en Ligne');
require_once 'includes/config.php';
require_once 'includes/header.php';
?>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-8 mx-auto text-center">
            <h1 class="display-4 mb-4">Créez Votre CV Professionnel</h1>
            <p class="lead mb-5">Gratuit, Sans Inscription, Téléchargement Immédiat</p>
        </div>
    </div>

    <!-- Formulaire de création de CV -->
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-user-edit"></i> Informations Personnelles</h4>
                </div>
                <div class="card-body">
                <form id="cv-form" action="create-cv.php" method="POST" enctype="multipart/form-data">                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Nom Complet *</label>
                                    <input type="text" class="form-control" name="nom_complet" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Titre Professionnel *</label>
                                    <input type="text" class="form-control" name="titre" 
                                           placeholder="Ex: Développeur Web, Chef de Projet..." required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Email *</label>
                                    <input type="email" class="form-control" name="email" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Téléphone</label>
                                    <input type="tel" class="form-control" name="telephone">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Adresse</label>
                                    <textarea class="form-control" name="adresse" rows="3"></textarea>
                                </div>
                                        <div class="mb-3">
                                            <label class="form-label">Photo de Profil</label>
                                            
                                            <!-- Input file simple -->
                                            <input type="file" class="form-control" id="photo_upload" name="photo_upload" 
                                                accept="image/jpeg, image/png, image/webp">
                                            
                                            <small class="text-muted">
                                                Formats acceptés: JPG, PNG, WebP • Taille max: 2MB
                                                <?php if (isset($_SESSION['upload_error'])): ?>
                                                    <div class="text-danger mt-1">
                                                        <i class="fas fa-exclamation-triangle"></i>
                                                        <?php echo $_SESSION['upload_error']; ?>
                                                        <?php unset($_SESSION['upload_error']); ?>
                                                    </div>
                                                <?php endif; ?>
                                            </small>
                                            
                                            <!-- Aperçu client-side seulement -->
                                            <div id="photo_preview" class="mt-3 text-center" style="display: none;">
                                                <img id="preview_image" src="#" class="rounded img-thumbnail" 
                                                    style="max-width: 150px; max-height: 150px; object-fit: cover;">
                                                <div class="mt-2">
                                                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="removePhotoPreview()">
                                                        <i class="fas fa-trash"></i> Supprimer
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <script>
                                        // Aperçu client-side simple
                                        document.getElementById('photo_upload').addEventListener('change', function(e) {
                                            const file = this.files[0];
                                            if (file) {
                                                const reader = new FileReader();
                                                reader.onload = function(e) {
                                                    document.getElementById('preview_image').src = e.target.result;
                                                    document.getElementById('photo_preview').style.display = 'block';
                                                };
                                                reader.readAsDataURL(file);
                                            }
                                        });

                                        function removePhotoPreview() {
                                            document.getElementById('photo_upload').value = '';
                                            document.getElementById('photo_preview').style.display = 'none';
                                        }
                                        </script>
                                
                                        <!-- Aperçu de l'image -->
                                        <div id="photo_preview" class="mt-3 text-center" style="display: none;">
                                            <img id="preview_image" src="#" class="rounded img-thumbnail" 
                                                style="max-width: 150px; max-height: 150px; object-fit: cover;">
                                            <div class="mt-2">
                                                <button type="button" class="btn btn-outline-danger btn-sm" onclick="removePhoto()">
                                                    <i class="fas fa-trash"></i> Supprimer
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                    <label class="form-label">Template de CV</label>
                                    <select class="form-select" name="template">
                                        <option value="modern">Moderne</option>
                                        <option value="classic">Classique</option>
                                        <option value="creative">Créatif</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Expérience Professionnelle -->
                        <div class="mb-4">
                            <h5 class="border-bottom pb-2">Expérience Professionnelle</h5>
                            <div id="experiences-container">
                                <div class="experience-item border p-3 mb-3">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="text" class="form-control mb-2" name="experiences[0][poste]" 
                                                   placeholder="Poste occupé">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" class="form-control mb-2" name="experiences[0][entreprise]" 
                                                   placeholder="Entreprise">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="text" class="form-control mb-2" name="experiences[0][periode]" 
                                                   placeholder="Période (ex: 2020-2023)">
                                        </div>
                                        <div class="col-md-6">
                                            <textarea class="form-control" name="experiences[0][description]" 
                                                      placeholder="Description des missions" rows="2"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="btn btn-outline-primary btn-sm" onclick="addExperience()">
                                <i class="fas fa-plus"></i> Ajouter une expérience
                            </button>
                        </div>

                        <!-- Formation -->
                        <div class="mb-4">
                            <h5 class="border-bottom pb-2">Formation</h5>
                            <div id="formations-container">
                                <div class="formation-item border p-3 mb-3">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="text" class="form-control mb-2" name="formations[0][diplome]" 
                                                   placeholder="Diplôme">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" class="form-control mb-2" name="formations[0][etablissement]" 
                                                   placeholder="Établissement">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="text" class="form-control mb-2" name="formations[0][annee]" 
                                                   placeholder="Année">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="btn btn-outline-primary btn-sm" onclick="addFormation()">
                                <i class="fas fa-plus"></i> Ajouter une formation
                            </button>
                        </div>

                        <!-- Compétences -->
                        <div class="mb-4">
                            <h5 class="border-bottom pb-2">Compétences</h5>
                            <textarea class="form-control" name="competences" rows="4" 
                                      placeholder="Listez vos compétences (une par ligne)"></textarea>
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="fas fa-magic"></i> Créer Mon CV
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
// Gestion de l'upload de photo
document.addEventListener('DOMContentLoaded', function() {
    const photoUpload = document.getElementById('photo_upload');
    const uploadArea = document.querySelector('.upload-area');
    const photoPreview = document.getElementById('photo_preview');
    const previewImage = document.getElementById('preview_image');
    
    if (photoUpload) {
        // Click sur la zone d'upload
        uploadArea.addEventListener('click', function(e) {
            e.preventDefault();
            photoUpload.click();
        });
        
        // Drag & drop
        uploadArea.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.style.borderColor = '#007bff';
            this.style.backgroundColor = '#f8f9fa';
        });
        
        uploadArea.addEventListener('dragleave', function(e) {
            e.preventDefault();
            this.style.borderColor = '';
            this.style.backgroundColor = '';
        });
        
        uploadArea.addEventListener('drop', function(e) {
            e.preventDefault();
            this.style.borderColor = '';
            this.style.backgroundColor = '';
            
            if (e.dataTransfer.files.length > 0) {
                photoUpload.files = e.dataTransfer.files;
                handleFileSelect(e.dataTransfer.files[0]);
            }
        });
        
        // Changement de fichier
        photoUpload.addEventListener('change', function(e) {
            if (this.files.length > 0) {
                handleFileSelect(this.files[0]);
            }
        });
    }
});

function handleFileSelect(file) {
    // Vérifier le type de fichier
    if (!file.type.match('image.*')) {
        alert('Veuillez sélectionner une image (JPG, PNG, WebP)');
        return;
    }
    
    // Vérifier la taille (2MB max)
    if (file.size > 2 * 1024 * 1024) {
        alert('L\'image est trop volumineuse. Maximum 2MB.');
        return;
    }
    
    // Aperçu immédiat
    const reader = new FileReader();
    reader.onload = function(e) {
        const preview = document.getElementById('preview_image');
        const previewContainer = document.getElementById('photo_preview');
        
        preview.src = e.target.result;
        previewContainer.style.display = 'block';
        
        // Mettre à jour le texte de la zone d'upload
        document.querySelector('.upload-area p').innerHTML = 
            '<i class="fas fa-check text-success me-2"></i>Photo sélectionnée';
    };
    reader.readAsDataURL(file);
    
    // Upload automatique en arrière-plan
    uploadPhoto(file);
}

function uploadPhoto(file) {
    const formData = new FormData();
    formData.append('photo_upload', file);
    
    // Afficher un indicateur de chargement
    const uploadArea = document.querySelector('.upload-area');
    if (uploadArea) {
        uploadArea.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Upload en cours...';
    }
    
    fetch('includes/upload-handler.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            if (uploadArea) {
                uploadArea.innerHTML = 
                    '<i class="fas fa-check text-success me-2"></i>Photo uploadée avec succès!';
            }
            
            // Stocker l'URL de la photo dans un champ caché
            let hiddenInput = document.getElementById('photo_url_hidden');
            if (!hiddenInput) {
                hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = 'photo_url';
                hiddenInput.id = 'photo_url_hidden';
                document.getElementById('cv-form').appendChild(hiddenInput);
            }
            hiddenInput.value = data.file_url;
            
        } else {
            if (uploadArea) {
                uploadArea.innerHTML = 
                    '<i class="fas fa-times text-danger me-2"></i>' + data.message;
                // Réinitialiser après 3 secondes
                setTimeout(() => {
                    resetUploadArea();
                }, 3000);
            }
        }
    })
    .catch(error => {
        console.error('Erreur upload:', error);
        if (uploadArea) {
            uploadArea.innerHTML = 
                '<i class="fas fa-times text-danger me-2"></i>Erreur lors de l\'upload';
            setTimeout(() => {
                resetUploadArea();
            }, 3000);
        }
    });
}

function resetUploadArea() {
    const uploadArea = document.querySelector('.upload-area');
    if (uploadArea) {
        uploadArea.innerHTML = 
            '<i class="fas fa-camera fa-2x text-muted mb-2"></i>' +
            '<p class="mb-1"><span class="text-primary">Cliquez pour uploader</span> ou glissez-déposez</p>' +
            '<p class="small text-muted mb-0">Formats: JPG, PNG, WebP • Max: 2MB</p>';
    }
}

function removePhoto() {
    const photoUpload = document.getElementById('photo_upload');
    const photoPreview = document.getElementById('photo_preview');
    const uploadArea = document.querySelector('.upload-area');
    const hiddenInput = document.getElementById('photo_url_hidden');
    
    // Réinitialiser
    photoUpload.value = '';
    photoPreview.style.display = 'none';
    
    if (hiddenInput) {
        hiddenInput.value = '';
    }
    
    uploadArea.innerHTML = 
        '<i class="fas fa-camera fa-2x text-muted mb-2"></i>' +
        '<p class="mb-1"><span class="text-primary">Cliquez pour uploader</span> ou glissez-déposez</p>' +
        '<p class="small text-muted mb-0">Formats: JPG, PNG, WebP • Max: 2MB</p>' +
        '<p class="small text-muted">📱 <em>Sur mobile, vous pouvez prendre une photo directement</em></p>';
}

// Accès caméra mobile
function openCamera() {
    if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
        navigator.mediaDevices.getUserMedia({ video: true })
            .then(function(stream) {
                // Ici vous pouvez implémenter la capture photo
                alert('Fonction caméra - À implémenter');
            })
            .catch(function(error) {
                console.error('Erreur caméra:', error);
                alert('Impossible d\'accéder à la caméra');
            });
    } else {
        alert('Votre navigateur ne supporte pas l\'accès à la caméra');
    }
}
</script>

<script>
let experienceCount = 1;
let formationCount = 1;

function addExperience() {
    const container = document.getElementById('experiences-container');
    const newItem = document.createElement('div');
    newItem.className = 'experience-item border p-3 mb-3';
    newItem.innerHTML = `
        <div class="row">
            <div class="col-md-6">
                <input type="text" class="form-control mb-2" name="experiences[${experienceCount}][poste]" 
                       placeholder="Poste occupé">
            </div>
            <div class="col-md-6">
                <input type="text" class="form-control mb-2" name="experiences[${experienceCount}][entreprise]" 
                       placeholder="Entreprise">
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <input type="text" class="form-control mb-2" name="experiences[${experienceCount}][periode]" 
                       placeholder="Période (ex: 2020-2023)">
            </div>
            <div class="col-md-6">
                <textarea class="form-control" name="experiences[${experienceCount}][description]" 
                          placeholder="Description des missions" rows="2"></textarea>
            </div>
        </div>
        <button type="button" class="btn btn-outline-danger btn-sm" onclick="this.parentElement.remove()">
            <i class="fas fa-trash"></i> Supprimer
        </button>
    `;
    container.appendChild(newItem);
    experienceCount++;
}

function addFormation() {
    const container = document.getElementById('formations-container');
    const newItem = document.createElement('div');
    newItem.className = 'formation-item border p-3 mb-3';
    newItem.innerHTML = `
        <div class="row">
            <div class="col-md-6">
                <input type="text" class="form-control mb-2" name="formations[${formationCount}][diplome]" 
                       placeholder="Diplôme">
            </div>
            <div class="col-md-6">
                <input type="text" class="form-control mb-2" name="formations[${formationCount}][etablissement]" 
                       placeholder="Établissement">
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <input type="text" class="form-control mb-2" name="formations[${formationCount}][annee]" 
                       placeholder="Année">
            </div>
        </div>
        <button type="button" class="btn btn-outline-danger btn-sm" onclick="this.parentElement.remove()">
            <i class="fas fa-trash"></i> Supprimer
        </button>
    `;
    container.appendChild(newItem);
    formationCount++;
}
</script>

<?php require_once 'includes/footer.php'; ?>