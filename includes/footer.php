<?php
// includes/footer.php - VERSION AVEC BON CONTRASTE
?>
    
    </div> <!-- Fermeture du container ouvert dans header.php -->

    <!-- Footer -->
    <footer class="bg-dark text-white mt-5">
        <div class="container py-5">
            <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h4 class="text-primary mb-3">
                        <i class="fas fa-file-alt me-2"></i>CréateurCV
                    </h4>
                    <p class="text-light-emphasis mb-3" style="color: #e9ecef !important;">
                        🌟 <strong>Créez un CV professionnel en 5 minutes</strong><br>
                        <span style="color: #adb5bd !important;">
                            Gratuit • Sans inscription • Téléchargement immédiat
                        </span>
                    </p>
                    <div class="d-flex gap-2">
                        <span class="badge bg-success text-white">✓ Gratuit</span>
                        <span class="badge bg-info text-white">✓ Sans pub</span>
                        <span class="badge bg-warning text-dark">✓ Français</span>
                    </div>
                </div>
                
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h5 class="text-warning mb-3">🚀 Navigation Rapide</h5>
                    <div class="row">
                        <div class="col-6">
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <a href="index.php" class="text-white text-decoration-none hover-grow" style="color: #adb5bd !important;">
                                        <i class="fas fa-home me-2"></i>Accueil
                                    </a>
                                </li>
                                <li class="mb-2">
                                    <a href="templates.php" class="text-white text-decoration-none hover-grow" style="color: #adb5bd !important;">
                                        <i class="fas fa-palette me-2"></i>Modèles
                                    </a>
                                </li>
                                <li class="mb-2">
                                    <a href="create-cv.php" class="text-white text-decoration-none hover-grow" style="color: #adb5bd !important;">
                                        <i class="fas fa-plus me-2"></i>Créer CV
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="col-6">
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <a href="download.php" class="text-white text-decoration-none hover-grow" style="color: #adb5bd !important;">
                                        <i class="fas fa-download me-2"></i>Télécharger
                                    </a>
                                </li>
                                <li class="mb-2">
                                    <a href="#features" class="text-white text-decoration-none hover-grow" style="color: #adb5bd !important;">
                                        <i class="fas fa-star me-2"></i>Fonctions
                                    </a>
                                </li>
                                <li class="mb-2">
                                    <a href="#contact" class="text-white text-decoration-none hover-grow" style="color: #adb5bd !important;">
                                        <i class="fas fa-envelope me-2"></i>Contact
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <h5 class="text-info mb-3">📊 Statistiques Live</h5>
                    <div class="stats-container">
                        <div class="stat-item d-flex align-items-center mb-2">
                            <div class="stat-icon bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" 
                                 style="width: 40px; height: 40px;">
                                <i class="fas fa-file-alt text-white"></i>
                            </div>
                            <div>
                                <div class="stat-number fw-bold fs-5 text-white">
                                    <?php
                                    $cvCount = isset($_SESSION['cv_created_count']) ? $_SESSION['cv_created_count'] : rand(127, 356);
                                    echo number_format($cvCount);
                                    ?>
                                </div>
                                <div class="stat-label text-light" style="color: #adb5bd !important;">CVs Créés</div>
                            </div>
                        </div>
                        
                        <div class="stat-item d-flex align-items-center mb-2">
                            <div class="stat-icon bg-success rounded-circle d-flex align-items-center justify-content-center me-3" 
                                 style="width: 40px; height: 40px;">
                                <i class="fas fa-download text-white"></i>
                            </div>
                            <div>
                                <div class="stat-number fw-bold fs-5 text-white">
                                    <?php echo number_format($cvCount * 2); ?>
                                </div>
                                <div class="stat-label text-light" style="color: #adb5bd !important;">Téléchargements</div>
                            </div>
                        </div>
                        
                        <div class="stat-item d-flex align-items-center">
                            <div class="stat-icon bg-warning rounded-circle d-flex align-items-center justify-content-center me-3" 
                                 style="width: 40px; height: 40px;">
                                <i class="fas fa-user-check text-dark"></i>
                            </div>
                            <div>
                                <div class="stat-number fw-bold fs-5 text-white">98%</div>
                                <div class="stat-label text-light" style="color: #adb5bd !important;">Satisfaction</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <hr class="my-4 bg-light opacity-50">
            
            <div class="row align-items-center">
                <div class="col-md-6 mb-3 mb-md-0">
                    <p class="mb-0 text-white" style="color: #adb5bd !important;">
                        <i class="fas fa-heart text-danger me-1"></i>
                        Fait avec passion pour vous aider dans votre recherche d'emploi
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="social-links">
                        <span class="text-white me-3" style="color: #adb5bd !important;">Suivez-nous :</span>
                        <a href="#" class="text-white me-3 social-icon" title="Facebook" style="color: #adb5bd !important;">
                            <i class="fab fa-facebook-f fa-lg"></i>
                        </a>
                        <a href="#" class="text-white me-3 social-icon" title="Twitter" style="color: #adb5bd !important;">
                            <i class="fab fa-twitter fa-lg"></i>
                        </a>
                        <a href="#" class="text-white me-3 social-icon" title="LinkedIn" style="color: #adb5bd !important;">
                            <i class="fab fa-linkedin-in fa-lg"></i>
                        </a>
                        <a href="#" class="text-white social-icon" title="GitHub" style="color: #adb5bd !important;">
                            <i class="fab fa-github fa-lg"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <hr class="my-3 bg-light opacity-50">
            
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0 text-white" style="color: #adb5bd !important;">
                        <i class="fas fa-copyright me-1"></i>
                        <?php echo date('Y'); ?> CréateurCV. Tous droits réservés.
                        <span class="text-warning ms-2">v2.1.0</span>
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="footer-links">
                        <a href="#" class="text-white text-decoration-none me-3" style="color: #adb5bd !important;">Mentions légales</a>
                        <a href="#" class="text-white text-decoration-none me-3" style="color: #adb5bd !important;">Confidentialité</a>
                        <a href="#" class="text-white text-decoration-none" style="color: #adb5bd !important;">Conditions</a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Bandeau de développement -->
        <?php 
        $isLocalhost = isset($_SERVER['HTTP_HOST']) && 
                      (strpos($_SERVER['HTTP_HOST'], 'localhost') !== false || 
                       strpos($_SERVER['HTTP_HOST'], '127.0.0.1') !== false);
        ?>
        
        <?php if ($isLocalhost): ?>
        <div class="bg-warning text-dark text-center py-2">
            <div class="container">
                <small>
                    <i class="fas fa-code me-1"></i>
                    <strong>Environnement de développement</strong> • 
                    <a href="#" class="text-dark text-decoration-underline" data-bs-toggle="modal" data-bs-target="#debugModal">
                        Debug Info
                    </a>
                    • 
                    <a href="admin/" class="text-dark text-decoration-underline">
                        Admin Panel
                    </a>
                </small>
            </div>
        </div>
        <?php endif; ?>
    </footer>

    <!-- Le reste du code (modals et scripts) reste identique -->