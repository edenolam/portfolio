<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>EdenOlam | Développeur PHP Symfony Freelance Levallois-Perret</title>
    <meta name="description"
          content="Expert en développement PHP et Symfony (v3 à v7). EdenOlam conçoit vos logiciels métiers, API et sites web sur mesure. Plus de 10 ans d'expertise à votre service.">
    <meta name="keywords"
          content="Développeur Symfony, Expert PHP, Freelance Symfony, Levallois-Perret, création logiciel sur mesure, API Platform, PHP 8">
    <link rel="canonical" href="https://www.edenolam.com/">

    <meta property="og:type" content="website">
    <meta property="og:url" content="https://www.edenolam.com/">
    <meta property="og:title" content="EdenOlam - Expert Développement Symfony & PHP">
    <meta property="og:description" content="Solutions logicielles robustes et accompagnement technique sur mesure.">
    <meta property="og:image" content="https://www.edenolam.com/img/mainlogo.png">

    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "ProfessionalService",
            "name": "EdenOlam",
            "image": "https://www.edenolam.com/img/mainlogo.png",
            "description": "Développeur Web expert en PHP et Symfony.",
            "address": {
                "@type": "PostalAddress",
                "addressLocality": "Levallois-Perret",
                "addressCountry": "FR"
            },
            "url": "https://www.edenolam.com",
            "telephone": "+33661916148",
            "priceRange": "€€",
            "knowsAbout": [
                "Symfony",
                "PHP",
                "API Platform",
                "MySQL",
                "Architecture Logicielle"
            ]
        }
    </script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css"
          integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/jb.css">

    <link rel="sitemap" type="application/xml" href="sitemap.xml">

    <style>
        .jb-small {
            position: relative;
            max-width: 400px;
            overflow: hidden;
        }

        .jb-small img {
            width: 100%;
            height: auto;
            transition: opacity 0.3s ease;
        }

        .jb-small:hover img {
            opacity: 0.7;
        }
    </style>
</head>
<body class="jb-black">
<audio id="background-music" src="audio/gnossienne-1.mp3" autoplay></audio>
<script>
    const backgroundMusic = document.getElementById('background-music');

    document.addEventListener('click', () => {
        if (backgroundMusic.paused && !backgroundMusic.ended) {
            backgroundMusic.play().catch(() => {
                // Le navigateur peut refuser la lecture selon ses réglages.
            });
        }
    }, {once: true});
</script>

<!-- Icon Bar (Sidebar - hidden on small screens) -->
<nav class="jb-sidebar jb-black jb-bar-block jb-small jb-hide-small jb-center">
    <!-- Avatar image in top left corner -->
    <a href="#" class="jb-bar-item jb-button jb-padding-large">
        <img src="img/mainlogo.png" class="jb-image w-50" alt="">
    </a>
    <a href="#" class="jb-bar-item jb-button jb-padding-large">
        <i class="fa fa-home jb-xxlarge"></i>
        <p>ACCUEIL</p>
    </a>
    <a href="#about" class="jb-bar-item jb-button jb-padding-large">
        <i class="fa fa-user jb-xxlarge"></i>
        <p>A PROPOS</p>
    </a>
    <a href="#photos" class="jb-bar-item jb-button jb-padding-large">
        <i class="fa fa-eye jb-xxlarge"></i>
        <p>REALISATIONS</p>
    </a>
    <a href="#testimonials" class="jb-bar-item jb-button jb-padding-large">
        <i class="fa fa-users jb-xxlarge"></i>
        <p>NOS CLIENTS</p>
    </a>
    <a href="#contact" class="jb-bar-item jb-button jb-padding-large">
        <i class="fa fa-envelope jb-xxlarge"></i>
        <p>CONTACT</p>
    </a>
</nav>

<!-- Navbar on small screens (Hidden on medium and large screens) -->
<div class="jb-top jb-hide-large jb-hide-medium" id="myNavbar">
    <div class="jb-bar jb-black jb-opacity jb-hover-opacity-off jb-center jb-small">
        <a href="#" class="jb-bar-item jb-button" style="width:25% !important">ACCUEIL</a>
        <a href="#about" class="jb-bar-item jb-button" style="width:25% !important">A PROPOS</a>
        <a href="#photos" class="jb-bar-item jb-button" style="width:25% !important">SITES</a>
        <a href="#photos" class="jb-bar-item jb-button" style="width:25% !important">REALISATIONS</a>
        <a href="#contact" class="jb-bar-item jb-button" style="width:25% !important">CONTACT</a>
    </div>
</div>

<!-- Page Content -->
<div class="jb-padding-large" id="main">
    <!-- Header/Home -->
    <header class="jb-container jb-padding-32 jb-center jb-black" id="home">
        <h1 class="jb-jumbo">EdenOlam.</h1>
        <p>Web Developer.</p>
        <img src="img/logo.png" alt="logo" class="jb-image"
             width="992" height="1108">
    </header>

    <!-- About Section -->
    <div class="jb-content jb-justify jb-text-grey jb-padding-64" id="about">
        <h2 class="jb-text-grey">A propos</h2>
        <hr style="width:200px" class="jb-opacity">
        <p>
            Expert en développement <strong>PHP / Symfony</strong>, j'accompagne les entreprises dans la création de
            solutions logicielles
            sur mesure et scalables. Mon approche ne se limite pas au code : je m'immerge dans vos <strong>besoins
                métiers</strong>
            pour concevoir des applications intuitives qui optimisent vos processus et simplifient la gestion de vos
            opérations au quotidien.
        </p>
        <p>
            Que vous ayez besoin de moderniser une infrastructure existante (migration Symfony, refonte technique) ou de
            développer un nouveau système complexe à partir de zéro, je garantis un code <strong>performant, sécurisé et
                maintenable</strong>.
            Mon objectif est de transformer votre vision stratégique en une réalité logicielle robuste, capable
            d'évoluer avec votre croissance.
        </p>
        <h3 class="jb-padding-16 jb-text-grey">Expertise Technique</h3>

        <p class="jb-wide">PHP 5 / 7 / 8 & Programmation Orientée Objet (POO)</p>
        <div class="jb-white">
            <div class="jb-dark-grey" style="height:28px;width:95%"></div>
        </div>

        <p class="jb-wide">Symfony (Versions 3 à 7) & Twig / Doctrine</p>
        <div class="jb-white">
            <div class="jb-dark-grey" style="height:28px;width:90%"></div>
        </div>

        <p class="jb-wide">Bases de données MySQL / PostgreSQL / SQL</p>
        <div class="jb-white">
            <div class="jb-dark-grey" style="height:28px;width:85%"></div>
        </div>

        <p class="jb-wide">Architecture API (REST / API Platform)</p>
        <div class="jb-white">
            <div class="jb-dark-grey" style="height:28px;width:80%"></div>
        </div>

        <p class="jb-wide">HTML5 / CSS3 / JavaScript (ES6)</p>
        <div class="jb-white">
            <div class="jb-dark-grey" style="height:28px;width:75%"></div>
        </div>

        <p class="jb-wide">Déploiement & Serveurs (Linux / Apache / Nginx)</p>
        <div class="jb-white">
            <div class="jb-dark-grey" style="height:28px;width:70%"></div>
        </div>

        <br>

        <div class="jb-row jb-center jb-padding-16 jb-section jb-light-grey">
            <div class="jb-quarter jb-section">
                <i class="fa fa-calendar jb-xlarge"></i><br>
                <span class="jb-xlarge">10+</span><br>
                Années d'expérience
            </div>
            <div class="jb-quarter jb-section">
                <i class="fa fa-code jb-xlarge"></i><br>
                <span class="jb-xlarge">65+</span><br>
                Projets livrés
            </div>
            <div class="jb-quarter jb-section">
                <i class="fa fa-users jb-xlarge"></i><br>
                <span class="jb-xlarge">40+</span><br>
                Clients satisfaits
            </div>
            <div class="jb-quarter jb-section">
                <i class="fa fa-coffee jb-xlarge"></i><br>
                <span class="jb-xlarge">1k+</span><br>
                Cafés bus
            </div>
        </div>


        <a href="img/cv-dev-julien-basquin.pdf"
           class="jb-button jb-light-grey jb-padding-large jb-section">
            <i class="fa fa-download"></i> Telecharger mon cv
        </a>


        <!-- Grid for pricing tables -->
        <h3 class="jb-padding-16 jb-text-grey">Tarifs & Prestations</h3>
        <div class="jb-row-padding" style="margin:0 -16px">
            <div class="jb-half jb-margin-bottom">
                <ul class="jb-ul jb-white jb-center jb-opacity jb-hover-opacity-off">
                    <li class="jb-dark-grey jb-xlarge jb-padding-32">Pack Vitrine</li>
                    <li class="jb-padding-16">Web Design Responsive</li>
                    <li class="jb-padding-16">Développement Symfony / CMS</li>
                    <li class="jb-padding-16">Optimisation SEO & Performance</li>
                    <li class="jb-padding-16">
                        <h2>1 200 €</h2>
                        <span class="jb-opacity">à partir de / projet</span>
                    </li>
                    <li class="jb-light-grey jb-padding-24">
                        <a href="#contact" class="jb-button jb-white jb-padding-large jb-hover-black">Demander un
                            devis</a>
                    </li>
                </ul>
            </div>

            <div class="jb-half">
                <ul class="jb-ul jb-white jb-center jb-opacity jb-hover-opacity-off">
                    <li class="jb-dark-grey jb-xlarge jb-padding-32">Pack Applicatif</li>
                    <li class="jb-padding-16">Développement Logiciel Métier</li>
                    <li class="jb-padding-16">Architecture Base de Données</li>
                    <li class="jb-padding-16">Espace Client & API</li>
                    <li class="jb-padding-16">
                        <h2>2 800 €</h2>
                        <span class="jb-opacity">à partir de / projet</span>
                    </li>
                    <li class="jb-light-grey jb-padding-24">
                        <a href="#contact" class="jb-button jb-white jb-padding-large jb-hover-black">Démarrer un
                            projet</a>
                    </li>
                </ul>
            </div>
        </div>


    </div>
    <div class="jb-padding-64 jb-content jb-text-grey" id="testimonials">

        <!-- Testimonials -->
        <h3 class="jb-padding-24 jb-text-grey">Avis</h3>

        <img src="https://www.w3schools.com/w3images/avatar2.png" alt="Avatar"
             class="jb-left jb-circle jb-margin-right" style="width:80px">
        <p><span class="jb-large jb-margin-right">Ian SPRUNCK</span> AI Project Management / Technical Project
            Management — Lamy Liaisons</p>
        <p>Julien a contribué à la modernisation de nos plateformes de formation et de commerce en ligne.
            Sa maîtrise de Symfony et de Magento, son autonomie et sa capacité à comprendre nos enjeux métiers
            ont été particulièrement appréciées par nos équipes.</p><br>


        <img src="https://www.w3schools.com/w3images/avatar2.png" alt="Avatar"
             class="jb-left jb-circle jb-margin-right" style="width:80px">
        <p><span class="jb-large jb-margin-right">Benoit</span> Sensio labs.</p>
        <p>Le travail en equipe avec julien est un plaisir, il sait se faire comprendre, et n'hesite pas a faire des
            changements quand cela est necessaire.</p><br>


        <img src="https://www.w3schools.com/w3images/avatar6.png" alt="Avatar"
             class="jb-left jb-circle jb-margin-right" style="width:80px">
        <p><span class="jb-large jb-margin-right">Danielle</span></p>
        <p>Julien Basquin a réalisé mon application pour gerer mes comptes clients, le travail et la maintenance sont
            d'une qualité tres professionnel</p><br>


        <img src="https://www.w3schools.com/w3images/avatar2.png" alt="Avatar"
             class="jb-left jb-circle jb-margin-right" style="width:80px">
        <p><span class="jb-large jb-margin-right">Marc</span> CTO Tech-Solutions</p>
        <p>Une expertise technique impressionnante sur l'écosystème Symfony. Julien est intervenu sur une architecture
            complexe et a livré un code propre et maintenable.</p><br>


        <img src="https://www.w3schools.com/w3images/avatar6.png" alt="Avatar"
             class="jb-left jb-circle jb-margin-right" style="width:80px">
        <p><span class="jb-large jb-margin-right">Sophie</span> Directrice de Projet</p>
        <p>Julien est un développeur rigoureux qui comprend parfaitement les enjeux métiers. Il a su transformer nos
            besoins complexes en une interface intuitive et rapide.</p><br>
        <!-- End About Section -->




        <!-- Portfolio Section -->
        <div class="jb-padding-64 jb-content" id="photos">
            <h2 class="jb-text-grey">Projets</h2>
            <hr style="width:200px" class="jb-opacity">


        </div>

        <!-- Grid for photos -->
        <div class="jb-row-padding" style="margin:0 -16px">
            <div class="jb-half">
                <p class="jb-small jb-display-container">
                    <a href="https://ai.edenolam.com/">
                        <img src="https://picsum.photos/400/200?random=1" alt="" title="AI"
                             style="width:100%; brightness(0.7);">
                        <span class="jb-display-middle jb-xlarge jb-text-white"
                              style="text-shadow: 2px 2px 4px #000; font-weight: bold; width: 100%; text-align: center;">AI</span>
                    </a>
                </p>
            </div>

            <div class="jb-half">
                <p class="jb-small jb-display-container">
                    <a href="https://annuaire-entreprises.edenolam.com/">
                        <img src="https://picsum.photos/400/200?random=2" alt="" title="Annuaire Entreprises"
                             style="width:100%; brightness(0.7);">
                        <span class="jb-display-middle jb-xlarge jb-text-white"
                              style="text-shadow: 2px 2px 4px #000; font-weight: bold; width: 100%; text-align: center;">ANNUAIRE ENTREPRISES</span>
                    </a>
                </p>
            </div>

            <div class="jb-half">
                <p class="jb-small jb-display-container">
                    <a href="https://appointment.edenolam.com/">
                        <img src="https://picsum.photos/400/200?random=3" alt="" title="Appointment"
                             style="width:100%; brightness(0.7);">
                        <span class="jb-display-middle jb-xlarge jb-text-white"
                              style="text-shadow: 2px 2px 4px #000; font-weight: bold; width: 100%; text-align: center;">APPOINTMENT</span>
                    </a>
                </p>
            </div>

            <div class="jb-half">
                <p class="jb-small jb-display-container">
                    <a href="https://archaeologist.edenolam.com/">
                        <img src="https://picsum.photos/400/200?random=4" alt="" title="Archaeologist"
                             style="width:100%; brightness(0.7);">
                        <span class="jb-display-middle jb-xlarge jb-text-white"
                              style="text-shadow: 2px 2px 4px #000; font-weight: bold; width: 100%; text-align: center;">ARCHAEOLOGIST</span>
                    </a>
                </p>
            </div>

            <div class="jb-half">
                <p class="jb-small jb-display-container">
                    <a href="https://cv.edenolam.com/">
                        <img src="https://picsum.photos/400/200?random=5" alt="" title="CV"
                             style="width:100%; brightness(0.7);">
                        <span class="jb-display-middle jb-xlarge jb-text-white"
                              style="text-shadow: 2px 2px 4px #000; font-weight: bold; width: 100%; text-align: center;">CV</span>
                    </a>
                </p>
            </div>

            <div class="jb-half">
                <p class="jb-small jb-display-container">
                    <a href="https://films.edenolam.com/">
                        <img src="https://picsum.photos/400/200?random=6" alt="" title="Films"
                             style="width:100%; filter:brightness(0.7);">
                        <span class="jb-display-middle jb-xlarge jb-text-white"
                              style="text-shadow: 2px 2px 4px #000; font-weight: bold; width: 100%; text-align: center;">FILMS</span>
                    </a>
                </p>
            </div>

            <div class="jb-half">
                <p class="jb-small jb-display-container">
                    <a href="https://formationhebreux.edenolam.com/">
                        <img src="https://picsum.photos/400/200?random=8" alt="" title="Formation Hébreu"
                             style="width:100%; brightness(0.7);">
                        <span class="jb-display-middle jb-xlarge jb-text-white"
                              style="text-shadow: 2px 2px 4px #000; font-weight: bold; width: 100%; text-align: center;">FORMATION HÉBREU</span>
                    </a>
                </p>
            </div>

            <div class="jb-half">
                <p class="jb-small jb-display-container">
                    <a href="https://formationhtml.edenolam.com/">
                        <img src="https://picsum.photos/400/200?random=9" alt="" title="Formation HTML"
                             style="width:100%; brightness(0.7);">
                        <span class="jb-display-middle jb-xlarge jb-text-white"
                              style="text-shadow: 2px 2px 4px #000; font-weight: bold; width: 100%; text-align: center;">FORMATION HTML</span>
                    </a>
                </p>
            </div>

            <div class="jb-half">
                <p class="jb-small jb-display-container">
                    <a href="https://formationweb.edenolam.com/">
                        <img src="https://picsum.photos/400/200?random=10" alt="" title="Formation Web"
                             style="width:100%; brightness(0.7);">
                        <span class="jb-display-middle jb-xlarge jb-text-white"
                              style="text-shadow: 2px 2px 4px #000; font-weight: bold; width: 100%; text-align: center;">FORMATION WEB</span>
                    </a>
                </p>
            </div>

            <div class="jb-half">
                <p class="jb-small jb-display-container">
                    <a href="https://freereads.edenolam.com/">
                        <img src="https://picsum.photos/400/200?random=11" alt="" title="Freereads"
                             style="width:100%; brightness(0.7);">
                        <span class="jb-display-middle jb-xlarge jb-text-white"
                              style="text-shadow: 2px 2px 4px #000; font-weight: bold; width: 100%; text-align: center;">FREEREADS</span>
                    </a>
                </p>
            </div>

            <div class="jb-half">
                <p class="jb-small jb-display-container">
                    <a href="https://gestionlp.edenolam.com/">
                        <img src="https://picsum.photos/400/200?random=12" alt="" title="Gestion LP"
                             style="width:100%; brightness(0.7);">
                        <span class="jb-display-middle jb-xlarge jb-text-white"
                              style="text-shadow: 2px 2px 4px #000; font-weight: bold; width: 100%; text-align: center;">GESTION LP</span>
                    </a>
                </p>
            </div>

            <div class="jb-half">
                <p class="jb-small jb-display-container">
                    <a href="https://indemnite.edenolam.com/">
                        <img src="https://picsum.photos/400/200?random=13" alt="" title="Indemnité"
                             style="width:100%; brightness(0.7);">
                        <span class="jb-display-middle jb-xlarge jb-text-white"
                              style="text-shadow: 2px 2px 4px #000; font-weight: bold; width: 100%; text-align: center;">INDEMNITÉ</span>
                    </a>
                </p>
            </div>

            <div class="jb-half">
                <p class="jb-small jb-display-container">
                    <a href="https://intelligence-artificiel.edenolam.com/web/">
                        <img src="https://picsum.photos/400/200?random=14" alt="" title="Intelligence Artificielle"
                             style="width:100%; brightness(0.7);">
                        <span class="jb-display-middle jb-xlarge jb-text-white"
                              style="text-shadow: 2px 2px 4px #000; font-weight: bold; width: 100%; text-align: center;">INTELLIGENCE ARTIFICIELLE</span>
                    </a>
                </p>
            </div>

            <div class="jb-half">
                <p class="jb-small jb-display-container">
                    <a href="https://landingpagemanager.edenolam.com/">
                        <img src="https://picsum.photos/400/200?random=15" alt="" title="Landing Page Manager"
                             style="width:100%; brightness(0.7);">
                        <span class="jb-display-middle jb-xlarge jb-text-white"
                              style="text-shadow: 2px 2px 4px #000; font-weight: bold; width: 100%; text-align: center;">LANDING PAGE MANAGER</span>
                    </a>
                </p>
            </div>

            <div class="jb-half">
                <p class="jb-small jb-display-container">
                    <a href="https://lexique-ia.edenolam.com/">
                        <img src="https://picsum.photos/400/200?random=16" alt="" title="Lexique IA"
                             style="width:100%; brightness(0.7);">
                        <span class="jb-display-middle jb-xlarge jb-text-white"
                              style="text-shadow: 2px 2px 4px #000; font-weight: bold; width: 100%; text-align: center;">LEXIQUE IA</span>
                    </a>
                </p>
            </div>

            <div class="jb-half">
                <p class="jb-small jb-display-container">
                    <a href="https://liranyuzbegi.com/">
                        <img src="https://picsum.photos/400/200?random=17" alt="" title="Liran Yuzbegi"
                             style="width:100%; brightness(0.7);">
                        <span class="jb-display-middle jb-xlarge jb-text-white"
                              style="text-shadow: 2px 2px 4px #000; font-weight: bold; width: 100%; text-align: center;">LIRAN YUZBEGI</span>
                    </a>
                </p>
            </div>

            <div class="jb-half">
                <p class="jb-small jb-display-container">
                    <a href="https://liste-ia.edenolam.com/">
                        <img src="https://picsum.photos/400/200?random=18" alt="" title="Liste IA"
                             style="width:100%; brightness(0.7);">
                        <span class="jb-display-middle jb-xlarge jb-text-white"
                              style="text-shadow: 2px 2px 4px #000; font-weight: bold; width: 100%; text-align: center;">LISTE IA</span>
                    </a>
                </p>
            </div>

            <div class="jb-half">
                <p class="jb-small jb-display-container">
                    <a href="https://lokisalle.edenolam.com/">
                        <img src="https://picsum.photos/400/200?random=19" alt="" title="Lokisalle"
                             style="width:100%; brightness(0.7);">
                        <span class="jb-display-middle jb-xlarge jb-text-white"
                              style="text-shadow: 2px 2px 4px #000; font-weight: bold; width: 100%; text-align: center;">LOKISALLE</span>
                    </a>
                </p>
            </div>

            <div class="jb-half">
                <p class="jb-small jb-display-container">
                    <a href="https://minichat.edenolam.com/">
                        <img src="https://picsum.photos/400/200?random=20" alt="" title="Minichat"
                             style="width:100%; brightness(0.7);">
                        <span class="jb-display-middle jb-xlarge jb-text-white"
                              style="text-shadow: 2px 2px 4px #000; font-weight: bold; width: 100%; text-align: center;">MINICHAT</span>
                    </a>
                </p>
            </div>

            <div class="jb-half">
                <p class="jb-small jb-display-container">
                    <a href="https://ngybeautystudio.edenolam.com/">
                        <img src="https://picsum.photos/400/200?random=21" alt="" title="Ngy Beauty Studio"
                             style="width:100%; brightness(0.7);">
                        <span class="jb-display-middle jb-xlarge jb-text-white"
                              style="text-shadow: 2px 2px 4px #000; font-weight: bold; width: 100%; text-align: center;">NGY BEAUTY STUDIO</span>
                    </a>
                </p>
            </div>

            <div class="jb-half">
                <p class="jb-small jb-display-container">
                    <a href="https://ngyfrenchteacher.edenolam.com/">
                        <img src="https://picsum.photos/400/200?random=22" alt="" title="Ngy French Teacher"
                             style="width:100%; brightness(0.7);">
                        <span class="jb-display-middle jb-xlarge jb-text-white"
                              style="text-shadow: 2px 2px 4px #000; font-weight: bold; width: 100%; text-align: center;">NGY FRENCH TEACHER</span>
                    </a>
                </p>
            </div>

            <div class="jb-half">
                <p class="jb-small jb-display-container">
                    <a href="https://parimis.edenolam.com/">
                        <img src="https://picsum.photos/400/200?random=23" alt="" title="Parimis"
                             style="width:100%; brightness(0.7);">
                        <span class="jb-display-middle jb-xlarge jb-text-white"
                              style="text-shadow: 2px 2px 4px #000; font-weight: bold; width: 100%; text-align: center;">PARIMIS</span>
                    </a>
                </p>
            </div>

            <div class="jb-half">
                <p class="jb-small jb-display-container">
                    <a href="https://portfolio.edenolam.com/">
                        <img src="https://picsum.photos/400/200?random=24" alt="" title="Portfolio"
                             style="width:100%; brightness(0.7);">
                        <span class="jb-display-middle jb-xlarge jb-text-white"
                              style="text-shadow: 2px 2px 4px #000; font-weight: bold; width: 100%; text-align: center;">PORTFOLIO</span>
                    </a>
                </p>
            </div>

            <div class="jb-half">
                <p class="jb-small jb-display-container">
                    <a href="https://portfolioifocop.edenolam.com/">
                        <img src="https://picsum.photos/400/200?random=25" alt="" title="Portfolio IFOCOP"
                             style="width:100%; brightness(0.7);">
                        <span class="jb-display-middle jb-xlarge jb-text-white"
                              style="text-shadow: 2px 2px 4px #000; font-weight: bold; width: 100%; text-align: center;">PORTFOLIO IFOCOP</span>
                    </a>
                </p>
            </div>

            <div class="jb-half">
                <p class="jb-small jb-display-container">
                    <a href="https://prompt.edenolam.com/">
                        <img src="https://picsum.photos/400/200?random=26" alt="" title="Prompt IA"
                             style="width:100%; brightness(0.7);">
                        <span class="jb-display-middle jb-xlarge jb-text-white"
                              style="text-shadow: 2px 2px 4px #000; font-weight: bold; width: 100%; text-align: center;">PROMPT IA</span>
                    </a>
                </p>
            </div>

            <div class="jb-half">
                <p class="jb-small jb-display-container">
                    <a href="https://psychologuegozlan.edenolam.com/">
                        <img src="https://picsum.photos/400/200?random=27" alt="" title="Psychologue Gozlan"
                             style="width:100%; brightness(0.7);">
                        <span class="jb-display-middle jb-xlarge jb-text-white"
                              style="text-shadow: 2px 2px 4px #000; font-weight: bold; width: 100%; text-align: center;">PSYCHOLOGUE GOZLAN</span>
                    </a>
                </p>
            </div>

            <div class="jb-half">
                <p class="jb-small jb-display-container">
                    <a href="https://rdvdoc.edenolam.com/">
                        <img src="https://picsum.photos/400/200?random=28" alt="" title="Rdv Doc"
                             style="width:100%; brightness(0.7);">
                        <span class="jb-display-middle jb-xlarge jb-text-white"
                              style="text-shadow: 2px 2px 4px #000; font-weight: bold; width: 100%; text-align: center;">RDV DOC</span>
                    </a>
                </p>
            </div>

            <div class="jb-half">
                <p class="jb-small jb-display-container">
                    <a href="https://repassage.edenolam.com/">
                        <img src="https://picsum.photos/400/200?random=29" alt="" title="Repassage"
                             style="width:100%; brightness(0.7);">
                        <span class="jb-display-middle jb-xlarge jb-text-white"
                              style="text-shadow: 2px 2px 4px #000; font-weight: bold; width: 100%; text-align: center;">REPASSAGE</span>
                    </a>
                </p>
            </div>

            <div class="jb-half">
                <p class="jb-small jb-display-container">
                    <a href="https://sabrinaelbaz.edenolam.com/">
                        <img src="https://picsum.photos/400/200?random=33" alt="" title="Sabrina Elbaz"
                             style="width:100%; filter:brightness(0.7);">
                        <span class="jb-display-middle jb-xlarge jb-text-white"
                              style="text-shadow: 2px 2px 4px #000; font-weight: bold; width: 100%; text-align: center;">SABRINA ELBAZ</span>
                    </a>
                </p>
            </div>

            <div class="jb-half">
                <p class="jb-small jb-display-container">
                    <a href="https://skinbychoice.edenolam.com/">
                        <img src="https://picsum.photos/400/200?random=30" alt="" title="Skin By Choice"
                             style="width:100%; brightness(0.7);">
                        <span class="jb-display-middle jb-xlarge jb-text-white"
                              style="text-shadow: 2px 2px 4px #000; font-weight: bold; width: 100%; text-align: center;">SKIN BY CHOICE</span>
                    </a>
                </p>
            </div>

            <div class="jb-half">
                <p class="jb-small jb-display-container">
                    <a href="https://testmars.edenolam.com/">
                        <img src="https://picsum.photos/400/200?random=31" alt="" title="Test Mars"
                             style="width:100%; brightness(0.7);">
                        <span class="jb-display-middle jb-xlarge jb-text-white"
                              style="text-shadow: 2px 2px 4px #000; font-weight: bold; width: 100%; text-align: center;">TEST MARS</span>
                    </a>
                </p>
            </div>

            <div class="jb-half">
                <p class="jb-small jb-display-container">
                    <a href="https://thila.eu/">
                        <img src="https://picsum.photos/400/200?random=34" alt="" title="Thila"
                             style="width:100%; filter:brightness(0.7);">
                        <span class="jb-display-middle jb-xlarge jb-text-white"
                              style="text-shadow: 2px 2px 4px #000; font-weight: bold; width: 100%; text-align: center;">THILA</span>
                    </a>
                </p>
            </div>

            <div class="jb-half">
                <p class="jb-small jb-display-container">
                    <a href="https://todo.edenolam.com/">
                        <img src="https://picsum.photos/400/200?random=32" alt="" title="Todo"
                             style="width:100%; brightness(0.7);">
                        <span class="jb-display-middle jb-xlarge jb-text-white"
                              style="text-shadow: 2px 2px 4px #000; font-weight: bold; width: 100%; text-align: center;">TODO</span>
                    </a>
                </p>
            </div>

            <div class="jb-half">
                <p class="jb-small jb-display-container">
                    <a href="https://tsm-renovation.edenolam.com/">
                        <img src="https://picsum.photos/400/200?random=35" alt="" title="TSM Renovation"
                             style="width:100%; brightness(0.7);">
                        <span class="jb-display-middle jb-xlarge jb-text-white"
                              style="text-shadow: 2px 2px 4px #000; font-weight: bold; width: 100%; text-align: center;">TSM RENOVATION</span>
                    </a>
                </p>
            </div>

            <!-- End photo grid -->
        </div>

    </div>

</div>

<!-- Contact Section -->
<div class="jb-padding-64 jb-content jb-text-grey" id="contact">
    <h2 class="jb-text-grey">Contactez nous</h2>
    <hr style="width:200px" class="jb-opacity">

    <div class="jb-section">
        <p><i class="fa fa-map-marker fa-fw jb-text-white jb-xxlarge jb-margin-right"></i><a
                    href="https://maps.app.goo.gl/Bs9RNLHpwnBxA98N9">Levallois-Perret, France</a></p>
        <!--<p><i class="fa fa-phone fa-fw jb-text-white jb-xxlarge jb-margin-right"></i><a href="tel:0033661916148">0661916148</a>-->
        <!--</p>-->
        <p><i class="fa fa-envelope fa-fw jb-text-white jb-xxlarge jb-margin-right"> </i> <a
                    href="mailto:contact@edenolam.com">contact@edenolam.com</a></p>
    </div>
    <br>
    <form action="sendmail.php" method="post" novalidate>
        <div class="jb-row-padding" style="margin:0 -16px">
            <div class="jb-half">
                <p>
                    <input class="jb-input jb-border" type="text" placeholder="Prénom & Nom" required name="name">
                </p>
            </div>
            <div class="jb-half">
                <p>
                    <input class="jb-input jb-border" type="email" placeholder="Email professionnel" required
                           name="email">
                </p>
            </div>
        </div>

        <p>
            <select class="jb-input jb-border jb-padding-16" name="subject" required>
                <option value="" disabled selected>Quel est votre besoin ?</option>
                <option value="vitrine">Site Vitrine / Refonte</option>
                <option value="logiciel">Développement Logiciel / Symfony</option>
                <option value="maintenance">Maintenance & Support</option>
                <option value="autre">Autre demande</option>
            </select>
        </p>

        <p>
            <textarea class="jb-input jb-border jb-padding-16" placeholder="Décrivez votre projet en quelques lignes..."
                      required name="message" rows="6"></textarea>
        </p>

        <input type="text" name="website" style="display:none">

        <p class="jb-small">
            <input type="checkbox" required name="rgpd"> En envoyant ce message, j'accepte le traitement de mes données
            pour la réponse à ma demande.
        </p>

        <p>
            <button class="jb-button jb-black jb-padding-large" type="submit">
                <i class="fa fa-paper-plane"></i> ENVOYER LA DEMANDE
            </button>
        </p>
    </form>

    <!-- End Contact Section -->
</div>

<!-- Footer -->
<footer class="jb-content jb-padding-64 jb-text-grey jb-xlarge">
    <i class="fa fa-facebook-official jb-hover-opacity"></i>
    <i class="fa fa-linkedin jb-hover-opacity"></i>
    <i class="fa fa-whatsapp jb-hover-opacity"></i>
    <p class="jb-small">Ce site est realisé par l'agence Edenolam</p>
    <p class="jb-small"><a href="https://ai.edenolam.com/">AI</a></p>
    <p class="jb-small"><a href="https://annuaire-entreprises.edenolam.com/">ANNUAIRE-ENTREPRISES</a></p>
    <p class="jb-small"><a href="https://appointment.edenolam.com/">APPOINTMENT</a></p>
    <p class="jb-small"><a href="https://archaeologist.edenolam.com/">ARCHAEOLOGIST</a></p>
    <p class="jb-small"><a href="https://cv.edenolam.com/">CV</a></p>
    <p class="jb-small"><a href="https://films.edenolam.com/">FILMS</a></p>
    <p class="jb-small"><a href="http://formationhebreux.edenolam.com/">FORMATION HEBREU</a></p>
    <p class="jb-small"><a href="https://formationhtml.edenolam.com/">FORMATIONHTML</a></p>
    <p class="jb-small"><a href="http://formationweb.edenolam.com/">FORMATION WEB</a></p>
    <p class="jb-small"><a href="https://freereads.edenolam.com/">FREEREADS</a></p>
    <p class="jb-small"><a href="http://landingpagemanager.edenolam.com/">GESTIONNAIRE DE LANDING PAGES</a></p>
    <p class="jb-small"><a href="https://gestionlp.edenolam.com/">GESTIONLP</a></p>
    <p class="jb-small"><a href="https://indemnite.edenolam.com/">INDEMNITE</a></p>
    <p class="jb-small"><a href="https://intelligence-artificiel.edenolam.com/web/">INTELLIGENCE-ARTIFICIEL</a></p>
    <p class="jb-small"><a href="https://lexique-ia.edenolam.com/">LEXIQUE-IA</a></p>
    <p class="jb-small"><a href="https://liranyuzbegi.com/">LIRANYUZBEGI</a></p>
    <p class="jb-small"><a href="https://liste-ia.edenolam.com/">LISTE-IA</a></p>
    <p class="jb-small"><a href="http://lokisalle.edenolam.com/">LOKISALLE</a></p>
    <p class="jb-small"><a href="https://minichat.edenolam.com/">MINICHAT</a></p>
    <p class="jb-small"><a href="https://ngybeautystudio.edenolam.com/">NGYBEAUTYSTUDIO</a></p>
    <p class="jb-small"><a href="https://ngyfrenchteacher.edenolam.com/">NGYFRENCHTEACHER</a></p>
    <p class="jb-small"><a href="https://parimis.edenolam.com/">PARIMIS</a></p>
    <p class="jb-small"><a href="https://portfolio.edenolam.com/">PORTFOLIO</a></p>
    <p class="jb-small"><a href="https://portfolioifocop.edenolam.com/">PORTFOLIOIFOCOP</a></p>
    <p class="jb-small"><a href="https://prompt.edenolam.com/">PROMPT</a></p>
    <p class="jb-small"><a href="https://psychologuegozlan.edenolam.com/">PSYCHOLOGUEGOZLAN</a></p>
    <p class="jb-small"><a href="https://rdvdoc.edenolam.com/">RDVDOC</a></p>
    <p class="jb-small"><a href="https://repassage.edenolam.com/">REPASSAGE</a></p>
    <p class="jb-small"><a href="https://sabrinaelbaz.edenolam.com/">SABRINA ELBAZ</a></p>
    <p class="jb-small"><a href="https://skinbychoice.edenolam.com/">SKINBYCHOICE</a></p>
    <p class="jb-small"><a href="https://testmars.edenolam.com/">TESTMARS</a></p>
    <p class="jb-small"><a href="https://thila.eu/">THILA</a></p>
    <p class="jb-small"><a href="https://todo.edenolam.com/">TODO</a></p>
    <p class="jb-small"><a href="https://tsm-renovation.edenolam.com/">TSM-RENOVATION</a></p>


    <!-- End footer -->
</footer>

<!-- END PAGE CONTENT -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
</body>
</html>
