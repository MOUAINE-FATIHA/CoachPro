<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Sportif | CoachPro</title>
  <link rel="stylesheet" href="../front/css/index.css">
  <link rel="stylesheet" href="../front/css/dashboard.css">
</head>
<body>
<header class="navbar">
  <div class="logo">CoachPro</div>
  <nav>
    <a href="../index.php">Accueil</a>
    <a href="coaches.php">Coachs</a>
    <a href="#mes-reservations">Mes Réservations</a>
    <a href="#profil">Profil</a>
  </nav>
  <a href="../login.php" class="btn-nav">Déconnexion</a>
</header>

<main class="dashboard-container">
  <section id="coachs">
    <h2>Nos Coachs</h2>
    <div class="coach-list">
      <div class="coach-card">
        <h3>Youssef</h3>
        <p>Discipline : Fitness</p>
        <p>Années d'expérience : 5</p>
        <p>Certifications : Coach certifié</p>
        <button class="btn-primary">Réserver une séance</button>
      </div>

      <div class="coach-card">
        <h3>Ahmed</h3>
        <p>Discipline : Boxe</p>
        <p>Années d'expérience : 7</p>
        <p>Certifications : Coach professionnel</p>
        <button class="btn-primary">Réserver une séance</button>
      </div>
    </div>
  </section>
  <section id="mes-reservations">
    <h2>Mes Réservations</h2>
    <div class="booking-list">
      <div class="booking-card">
        <div class="booking-info">
          <h3>Coach : Youssef</h3>
          <p>Discipline : Fitness</p>
          <p>Date : 2025-12-20</p>
          <p>Heure : 10:00</p>
        </div>
        <div class="booking-actions">
          <button class="btn danger">Modifier</button>
          <button class="btn danger">Annuler</button>
        </div>
      </div>

      <div class="booking-card">
        <div class="booking-info">
          <h3>Coach : Ahmed</h3>
          <p>Discipline : Boxe</p>
          <p>Date : 2025-12-21</p>
          <p>Heure : 15:00</p>
        </div>
        <div class="booking-actions">
          <button class="btn danger">Modifier</button>
          <button class="btn danger">Annuler</button>
        </div>
      </div>
    </div>
  </section>
  <section id="profil">
    <h2>Mon Profil</h2>
    <form class="profile-form">
      <input type="text" placeholder="Nom complet" value="John Doe" required>
      <input type="email" placeholder="Email" value="johndoe@example.com" required>
      <input type="tel" placeholder="Téléphone" value="0600000000" required>
      <button class="btn-primary full">Mettre à jour</button>
    </form>
  </section>

</main>

</body>
</html>
