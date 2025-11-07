// assets/js/cv-builder.js
class CVBuilder {
    constructor() {
        this.templates = {
            modern: this.modernTemplate,
            classic: this.classicTemplate, 
            creative: this.creativeTemplate
        };
    }

    // Template Moderne
    modernTemplate(cvData) {
        return `
            <div class="cv-modern">
                <div class="cv-header text-center text-white">
                    ${cvData.personal.photo_url ? 
                        `<img src="${cvData.personal.photo_url}" class="rounded-circle mb-3" width="120" height="120" style="object-fit: cover; border: 4px solid white;">` 
                        : '<div class="bg-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 120px; height: 120px;"><i class="fas fa-user text-primary" style="font-size: 3rem;"></i></div>'
                    }
                    <h1 class="display-5 fw-bold">${cvData.personal.nom_complet}</h1>
                    <h3 class="fw-light">${cvData.personal.titre}</h3>
                    <div class="contact-info mt-3">
                        <p class="mb-1">
                            <i class="fas fa-envelope me-2"></i>${cvData.personal.email}
                            <span class="mx-3">|</span>
                            <i class="fas fa-phone me-2"></i>${cvData.personal.telephone}
                        </p>
                        <p class="mb-0"><i class="fas fa-map-marker-alt me-2"></i>${cvData.personal.adresse}</p>
                    </div>
                </div>

                <div class="row mt-4">
                    ${cvData.experiences.length > 0 ? `
                    <div class="col-md-6">
                        <div class="cv-section">
                            <h4 class="section-title"><i class="fas fa-briefcase me-2"></i>Expérience Professionnelle</h4>
                            ${cvData.experiences.map(exp => `
                                <div class="experience-item">
                                    <h5 class="fw-bold text-primary mb-1">${exp.poste}</h5>
                                    <h6 class="text-muted mb-1">${exp.entreprise} | ${exp.periode}</h6>
                                    <p class="mb-0">${exp.description}</p>
                                </div>
                            `).join('')}
                        </div>
                    </div>
                    ` : ''}

                    ${cvData.formations.length > 0 ? `
                    <div class="col-md-6">
                        <div class="cv-section">
                            <h4 class="section-title"><i class="fas fa-graduation-cap me-2"></i>Formation</h4>
                            ${cvData.formations.map(form => `
                                <div class="formation-item">
                                    <h5 class="fw-bold text-success mb-1">${form.diplome}</h5>
                                    <h6 class="text-muted mb-1">${form.etablissement}</h6>
                                    <p class="mb-0">${form.annee}</p>
                                </div>
                            `).join('')}
                        </div>
                    </div>
                    ` : ''}
                </div>

                ${cvData.competences ? `
                <div class="cv-section mt-4">
                    <h4 class="section-title"><i class="fas fa-cogs me-2"></i>Compétences</h4>
                    <div class="competences">
                        ${cvData.competences.split('\n').filter(comp => comp.trim()).map(comp => 
                            `<span class="badge bg-primary me-2 mb-2 fs-6">${comp.trim()}</span>`
                        ).join('')}
                    </div>
                </div>
                ` : ''}
            </div>
        `;
    }

    // Template Classique
    classicTemplate(cvData) {
        return `
            <div class="cv-classic p-4">
                <div class="row align-items-center mb-4">
                    ${cvData.personal.photo_url ? `
                    <div class="col-md-3 text-center">
                        <img src="${cvData.personal.photo_url}" class="rounded img-fluid" width="150" height="150" style="object-fit: cover;">
                    </div>
                    ` : ''}
                    <div class="${cvData.personal.photo_url ? 'col-md-9' : 'col-12'}">
                        <h1 class="fw-bold">${cvData.personal.nom_complet}</h1>
                        <h3 class="text-muted fw-light">${cvData.personal.titre}</h3>
                        <div class="contact-info mt-3">
                            <p class="mb-1"><strong>Email:</strong> ${cvData.personal.email}</p>
                            <p class="mb-1"><strong>Téléphone:</strong> ${cvData.personal.telephone}</p>
                            <p class="mb-0"><strong>Adresse:</strong> ${cvData.personal.adresse}</p>
                        </div>
                    </div>
                </div>

                ${cvData.experiences.length > 0 ? `
                <div class="cv-section mb-4">
                    <h4 class="section-title border-bottom pb-2">EXPÉRIENCE PROFESSIONNELLE</h4>
                    ${cvData.experiences.map(exp => `
                        <div class="experience-item mb-3">
                            <div class="d-flex justify-content-between align-items-start">
                                <h5 class="fw-bold mb-1">${exp.poste}</h5>
                                <span class="text-muted">${exp.periode}</span>
                            </div>
                            <h6 class="text-muted mb-2">${exp.entreprise}</h6>
                            <p class="mb-0">${exp.description}</p>
                        </div>
                    `).join('')}
                </div>
                ` : ''}

                ${cvData.formations.length > 0 ? `
                <div class="cv-section mb-4">
                    <h4 class="section-title border-bottom pb-2">FORMATION</h4>
                    ${cvData.formations.map(form => `
                        <div class="formation-item mb-3">
                            <div class="d-flex justify-content-between align-items-start">
                                <h5 class="fw-bold mb-1">${form.diplome}</h5>
                                <span class="text-muted">${form.annee}</span>
                            </div>
                            <p class="text-muted mb-0">${form.etablissement}</p>
                        </div>
                    `).join('')}
                </div>
                ` : ''}

                ${cvData.competences ? `
                <div class="cv-section">
                    <h4 class="section-title border-bottom pb-2">COMPÉTENCES</h4>
                    <div class="competences">
                        ${cvData.competences.split('\n').filter(comp => comp.trim()).map(comp => 
                            `<span class="d-block mb-1">• ${comp.trim()}</span>`
                        ).join('')}
                    </div>
                </div>
                ` : ''}
            </div>
        `;
    }

    // Template Créatif
    creativeTemplate(cvData) {
        return `
            <div class="cv-creative">
                <div class="cv-header mb-4">
                    ${cvData.personal.photo_url ? `
                    <div class="text-center mb-3">
                        <img src="${cvData.personal.photo_url}" class="rounded-circle shadow" width="140" height="140" style="object-fit: cover; border: 5px solid white;">
                    </div>
                    ` : ''}
                    <h1 class="text-center fw-bold text-dark">${cvData.personal.nom_complet}</h1>
                    <h3 class="text-center text-primary mb-3">${cvData.personal.titre}</h3>
                    <div class="text-center">
                        <span class="badge bg-light text-dark me-2"><i class="fas fa-envelope me-1"></i>${cvData.personal.email}</span>
                        <span class="badge bg-light text-dark me-2"><i class="fas fa-phone me-1"></i>${cvData.personal.telephone}</span>
                        <span class="badge bg-light text-dark"><i class="fas fa-map-marker-alt me-1"></i>${cvData.personal.adresse}</span>
                    </div>
                </div>

                <div class="row">
                    ${cvData.experiences.length > 0 ? `
                    <div class="col-lg-6">
                        <div class="cv-section bg-white p-3 rounded shadow-sm mb-3">
                            <h4 class="text-warning mb-3"><i class="fas fa-briefcase me-2"></i>Expérience</h4>
                            ${cvData.experiences.map(exp => `
                                <div class="experience-item mb-3">
                                    <h6 class="fw-bold mb-1">${exp.poste}</h6>
                                    <p class="text-muted small mb-1">${exp.entreprise} • ${exp.periode}</p>
                                    <p class="small mb-0">${exp.description}</p>
                                </div>
                            `).join('')}
                        </div>
                    </div>
                    ` : ''}

                    ${cvData.formations.length > 0 ? `
                    <div class="col-lg-6">
                        <div class="cv-section bg-white p-3 rounded shadow-sm mb-3">
                            <h4 class="text-success mb-3"><i class="fas fa-graduation-cap me-2"></i>Formation</h4>
                            ${cvData.formations.map(form => `
                                <div class="formation-item mb-3">
                                    <h6 class="fw-bold mb-1">${form.diplome}</h6>
                                    <p class="text-muted small mb-1">${form.etablissement}</p>
                                    <p class="small mb-0">${form.annee}</p>
                                </div>
                            `).join('')}
                        </div>
                    </div>
                    ` : ''}
                </div>

                ${cvData.competences ? `
                <div class="cv-section bg-white p-3 rounded shadow-sm">
                    <h4 class="text-info mb-3"><i class="fas fa-star me-2"></i>Compétences</h4>
                    <div class="row">
                        ${cvData.competences.split('\n').filter(comp => comp.trim()).map((comp, index) => `
                            <div class="col-sm-6 col-md-4 mb-2">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-check text-success me-2"></i>
                                    <span>${comp.trim()}</span>
                                </div>
                            </div>
                        `).join('')}
                    </div>
                </div>
                ` : ''}
            </div>
        `;
    }

    // Générer l'aperçu
    generatePreview(cvData) {
        const template = cvData.personal.template || 'modern';
        const templateFunction = this.templates[template] || this.modernTemplate;
        return templateFunction(cvData);
    }
}

// Instance globale
const cvBuilder = new CVBuilder();

// Fonction globale pour générer l'aperçu
function generateCVPreview(cvData) {
    const previewElement = document.getElementById('cv-preview');
    if (previewElement) {
        previewElement.innerHTML = cvBuilder.generatePreview(cvData);
    }
}

// Export pour utilisation globale
window.generateCVPreview = generateCVPreview;
window.cvBuilder = cvBuilder;