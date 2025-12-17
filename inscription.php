<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Inscription | CoachPro</title>
  <link rel="stylesheet" href="front/css/index.css">
</head>
<body class="auth-body">

<header class="navbar">
  <div class="logo">CoachPro</div>
  <nav>
    <a href="index.php">Accueil</a>
    <a href="#">Coachs</a>
    <a href="#">Contact</a>
  </nav>
</header>

<section class="auth-container">
  <div class="auth-box">

    <h2>Créer un compte</h2>
    <p>Rejoins CoachPro et commence ton parcours sportif</p>

    <form onsubmit="register(event)">
      <input type="text" id="name" placeholder="Nom complet" required>
      <input type="email" id="email" placeholder="Adresse email" required>
      <input type="tel" id="phone" placeholder="Téléphone" required>
      <input type="password" id="password" placeholder="Mot de passe" required>

      <select id="role" required>
        <option value="">Choisir un rôle</option>
        <option value="sportif">Sportif</option>
        <option value="coach">Coach</option>
      </select>

      <button type="submit" class="btn-primary full">S'inscrire</button>
    </form>

    <div class="auth-links">
      <p>Déjà inscrit ? <a href="login.php">Se connecter</a></p>
    </div>

  </div>
</section>

<script src="js/auth.js"></script>
</body>
</html>
