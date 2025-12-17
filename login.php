<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Connexion | CoachPro</title>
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

    <h2>Connexion</h2>
    <p>Accède à ton espace CoachPro</p>

    <form onsubmit="login(event)">
      <input type="email" id="email" placeholder="Adresse email" required>
      <input type="password" id="password" placeholder="Mot de passe" required>

      <select id="role">
        <option value="sportif">Sportif</option>
        <option value="coach">Coach</option>
      </select>

      <button type="submit" class="btn-primary full">Se connecter</button>
    </form>

    <div class="auth-links">
      <a href="#">Mot de passe oublié ?</a>
      <p>Pas encore inscrit ? <a href="inscription.php">Créer un compte</a></p>
    </div>

  </div>
</section>

<script src="js/auth.js"></script>
</body>
</html>
