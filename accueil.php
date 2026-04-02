<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LearnConnect - Plateforme LMS Moderne</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style-accueil.css">    
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-custom fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#" style="color: var(--primary);">
                <i class="bi bi-book me-2"></i>LearnConnect
            </a>
        </div>
    </nav>

    <!-- Contenu principal -->
    <div class="container" style="margin-top: 80px;">
        <!-- Hero Section -->
        <div class="hero-section text-center">
            <h1 class="fw-bold display-4 mb-3">Bienvenue sur LearnConnect</h1>
            <p class="lead mb-4" style="opacity: 0.9;">La plateforme d'apprentissage qui s'adapte à vos besoins</p>
           
        </div>
        
        <!-- Section profils -->
        <div class="text-center mt-5 pt-5">
            <h2 class="fw-bold mb-3">Accédez à votre espace</h2>
            <p class="text-muted mb-5">Une expérience personnalisée selon votre profil</p>
            
            <div class="row g-4 justify-content-center">
                <div class="col-lg-4 col-md-6">
                    <div class="profile-card">
                        <i class="bi bi-shield-lock icon-large"></i>
                        <h3>Administrateur</h3>
                        <p class="text-muted">Gestion complète de la plateforme et des utilisateurs</p>
                        <a href="connexion.php?type=admin" class="btn-modern mt-3">Connexion</a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="profile-card">
                        <i class="bi bi-mortarboard icon-large"></i>
                        <h3>Étudiant</h3>
                        <p class="text-muted">Accédez à vos cours et suivez votre progression</p>
                        <a href="connexion.php?type=eleves" class="btn-modern mt-3">Connexion</a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="profile-card">
                        <i class="bi bi-person-circle icon-large"></i>
                        <h3>Professeur</h3>
                        <p class="text-muted">Créez et gérez vos contenus pédagogiques</p>
                        <a href="connexion.php?type=profs" class="btn-modern mt-3">Connexion</a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                <div class="profile-card">
                    <i class="bi bi-briefcase icon-large"></i>
                    <h3>Tuteur/Maître d'apprentissage</h3>
                    <p>Accompagnez les étudiants dans leur parcours.</p>
                    <a href="connexion.php?type=tuteurs" class="btn-modern">Connexion</a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Section Fonctionnalités -->
        <div class="row mt-7 py-5 g-4">
            <div class="col-12 text-center mb-5">
                <h2 class="fw-bold">Pourquoi choisir LearnConnect ?</h2>
                <p class="text-muted">Une expérience d'apprentissage révolutionnaire</p>
            </div>
            
            <div class="col-md-4">
                <div class="feature-icon mx-auto">
                    <i class="bi bi-speedometer2"></i>
                </div>
                <h4 class="text-center mt-3">Interface intuitive</h4>
                <p class="text-muted text-center">Navigation simplifiée pour un accès rapide à tous vos contenus.</p>
            </div>
            
            <div class="col-md-4">
                <div class="feature-icon mx-auto">
                    <i class="bi bi-bar-chart"></i>
                </div>
                <h4 class="text-center mt-3">Suivi de progression</h4>
                <p class="text-muted text-center">Visualisez vos avancées et vos résultats en temps réel.</p>
            </div>
            
            <div class="col-md-4">
                <div class="feature-icon mx-auto">
                    <i class="bi bi-people"></i>
                </div>
                <h4 class="text-center mt-3">Collaboration</h4>
                <p class="text-muted text-center">Travaillez en équipe avec vos pairs et vos enseignants.</p>
            </div>

            
        </div>
    </div>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="container text-center">
            <h3 class="mb-4">LearnConnect</h3>
            <div class="mt-4">
                <a href="#" class="text-white mx-2"><i class="bi bi-facebook"></i></a>
                <a href="#" class="text-white mx-2"><i class="bi bi-twitter"></i></a>
                <a href="#" class="text-white mx-2"><i class="bi bi-linkedin"></i></a>
            </div>
            <p class="mt-4 mb-0">© 2025 LearnConnect. Tous droits réservés.</p>
        </div>
    </footer>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>