<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sections - FESPACO</title>
  <link rel="stylesheet" href="./../CSS/section.css">
</head>
<body>
  <!-- En-tête -->
   <?php include '../PHP/header.php'; ?>

  <section class="section-fespaco">
    <h1 class="section-title">SECTIONS</h1>

    <p class="section-description">
      Sous la direction artistique du délégué général, huit (8) personnalités des cinémas d’Afrique et de la Diaspora ont pour tâche la sélection des films et de leur répartition dans les différentes sections. Chaque section dispose d’un interlocuteur direct qui rend compte à la commission artistique et à la délégation générale.
    </p>

    <div class="cards-container">
      <!-- Carte 1 -->
      <div class="card">
        <img src="./../IMAGE/image-section1.jpg" alt="Compétition Officielle">
        <h2>LA COMPÉTITION OFFICIELLE</h2>
        <p>Avec 70 films par an, elle offre un aperçu représentatif de la production africaine.</p>
      </div>

      <!-- Carte 2 -->
      <div class="card">
        <img src="./../IMAGE/image-section-2.png" alt="Section Perspectives">
        <h2>LA SECTION « PERSPECTIVES »</h2>
        <p>Cette section ouvre différentes perspectives sur des cinémas innovants et émergents.</p>
      </div>

      <!-- Carte 3 -->
      <div class="card">
        <img src="./../IMAGE/image-section-3.png" alt="Section Panorama">
        <h2>LA SECTION PANORAMA</h2>
        <p>Elle concerne les films retenus en sélection hors compétition officielle.</p>
      </div>
    </div>
    <div class="cards-container">
      <!-- Carte 4 -->
      <div class="card">
        <img src="./../IMAGE/image-section4.png" alt="BURKINA FILMS">
        <h2>Burkina Films</h2>
        <p>Doté du Prix du « Président du Faso », cette section concerne les meilleures productions nationales de films de fictions, de documentaires…</p>
      </div>

      <!-- Carte 5 -->
      <div class="card">
        <img src="./../IMAGE/image-section5.png" alt="section Fespaco Classic">
        <h2>Fespaco Classic</h2>
        <p>C’est la section rétrospective où se lit l’histoire de la création cinématographique africaine. Ainsi, les films classiques en format 35mm restaurés…</p>
      </div>

      <!-- Carte 6 -->
      <div class="card">
        <img src="./../IMAGE/image-section6.jpg" alt="Section sukabè">
        <h2>Sukabè</h2>
        <p>Elle se concentre sur des films qui prennent les enfants et les jeunes comme cible principale dans leur récit, leur langage…</p>
      </div>
      <!-- Carte 7 --> 
      <div class="card">
        <img src="./../IMAGE/image-section7.jpg" alt="semaine de la critique">
        <h2>SEMAIINE DE LA CRITIQUE</h2>
        <p>Elle met en lumière les films traitant des enjeux environnementaux en Afrique.</p> 
        </div>
      <!-- Carte 8 -->
      <div class="card">
        <img src="./../IMAGE/image-section8.jpg" alt="Section Prix Thomas SANKARA">
        <h2>Prix Thomas SANKARA</h2>
        <p>C’est la section rétrospective où se lit l’histoire de la création cinématographique africaine. Ainsi, les films classiques en format 35mm restaurés…</p>
      </div>
    </div>  
      
  </section>






  <!-- Pied de page -->
  <footer class="container-footer">
    <?php include '../PHP/footer.php'; ?> 
</body>
</html>
