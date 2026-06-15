<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil</title>
    <link rel="stylesheet" href="global.css">
    <link rel="stylesheet" href="accueil.css">
    <link rel="stylesheet" href="presentation.css">
</head>
<body>
    <section class="accueil-section1">
        <?php include 'nav.html'; ?>
    </section>
    <section c>
        <h1>Bienvenue sur notre site de génération de bulletin scolaire !</h1>
        <div class="presentation1">
            <p>Ce projet a été réalisé dans le cadre d'un projet de fin d'année pour 
                l'option ISN (Informatique et Sciences du Numérique) au lycée.
                Notre objectif est de fournir une plateforme conviviale pour les
                enseignants et les élèves afin de générer facilement des bulletins 
                scolaires personnalisés.
            </p>
        </div>
        <div class="presentation2">
            <p>Sur ce site, vous pouvez accéder à différentes fonctionnalités telles 
                 que la présentation de notre équipe, la génération de bulletins scolaires,
                 et bien plus encore. Nous espérons que vous trouverez notre projet utile et 
                facile à utiliser.
            </p>
        </div>
        <div class="presentation3">
            <p>N'hésitez pas à explorer les différentes sections du site pour en savoir
                plus sur notre projet et ses fonctionnalités. Nous sommes impatients de 
                partager notre travail avec vous !
            </p>
        </div>
    </section>
    <button class="btn-liste" id="btn-liste">Liste</button>
    <button class="btn-formulaire" id="btn-formulaire">Formulaire</button>
    <button class="btn-bulletin" id="btn-bulletin">Bulletin</button>
    <section class="liste">
        <?php include 'presentation.php'; ?>
    </section>
    <section class="footer">
          <?php include 'footer.php'; ?>       
    </section>
</body>
</html>
<script>
    document.getElementById('btn-liste').addEventListener('click', function() {
    window.location.href = 'liste.php';});

    document.getElementById('btn-formulaire').addEventListener('click', function() {
    window.location.href = 'formulaire.html';});

    document.getElementById('btn-bulletin').addEventListener('click', function() {
    window.location.href = 'choix_etudiant.php';});
</script>