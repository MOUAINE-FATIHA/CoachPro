<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Coach | CoachPro</title>
  <link rel="stylesheet" href="../css/dashbord.css">
</head>
<body>

<header class="navbar">
  <div class="logo">CoachPro</div>
  <nav>
    <a href="index.html">Accueil</a>
    <a href="#reservations">Réservations</a>
    <a href="#profil">Profil</a>
    <a href="#disponibilites">Disponibilités</a>
  </nav>
  <a href="../login.php" class="btn-nav">Déconnexion</a>
</header>

<main class="dashboard-container">

  <section class="stats-section">
    <div class="stat-card">
      <h3>Demandes en attente</h3>
      <p>3</p>
    </div>
    <div class="stat-card">
      <h3>Séances aujourd'hui</h3>
      <p>2</p>
    </div>
    <div class="stat-card">
      <h3>Séances demain</h3>
      <p>1</p>
    </div>
    <div class="stat-card">
      <h3>Prochaine séance</h3>
      <p>Sportif : Ahmed<br>16:00</p>
    </div>
  </section>


  <section id="reservations">
    <h2>Demandes de séances</h2>

    <div class="booking-card">
      <div class="booking-info">
        <h3>Sportif : Ahmed</h3>
        <p>Date : 2025-12-20</p>
        <p>Heure : 16:00</p>
      </div>
      <div class="booking-actions">
        <button class="btn-primary">Accepter</button>
        <button class="btn danger">Refuser</button>
      </div>
    </div>

    <div class="booking-card">
      <div class="booking-info">
        <h3>Sportif : Sara</h3>
        <p>Date : 2025-12-21</p>
        <p>Heure : 10:00</p>
      </div>
      <div class="booking-actions">
        <button class="btn-primary">Accepter</button>
        <button class="btn danger">Refuser</button>
      </div>
    </div>
  </section>

  <!-- PROFIL COACH -->
  <section id="profil">
    <h2>Mon Profil</h2>

    <form class="profile-form">
      <label>Photo de profil</label>
      <input type="file">

      <label>Biographie</label>
      <textarea rows="4" placeholder="Parlez de votre expérience"></textarea>

      <label>Disciplines sportives</label>
      <input type="text" placeholder="Fitness, Boxe, Musculation">

      <label>Certifications</label>
      <input type="text" placeholder="Diplôme, Certification...">

      <button class="btn-primary full">Mettre à jour</button>
    </form>
  </section>

  <!-- DISPONIBILITES -->
  <section id="disponibilites">
    <h2>Mes Disponibilités</h2>

    <div class="availability-list">
      <div class="availability-card">
        <p>Lundi - 09:00 à 11:00</p>
        <button class="btn danger">Supprimer</button>
      </div>

      <div class="availability-card">
        <p>Mercredi - 14:00 à 16:00</p>
        <button class="btn danger">Supprimer</button>
      </div>
    </div>

    <form class="availability-form">
      <h4>Ajouter un créneau</h4>
      <input type="text" placeholder="Jour">
      <input type="time">
      <input type="time">
      <button class="btn-primary">Ajouter</button>
    </form>
  </section>

</main>

</body>
</html>
