const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
const phoneRegex = /^(06|07)\d{8}$/;
const passwordRegex = /^(?=.*[A-Z])(?=.*\d).{8,}$/;

function validateEmail(email) {
  return emailRegex.test(email);
}

function validatePhone(phone) {
  return phoneRegex.test(phone);
}

function validatePassword(password) {
  return passwordRegex.test(password);
}
function validateLoginForm() {
  const email = document.getElementById("email").value;
  const password = document.getElementById("password").value;

  if (!validateEmail(email)) {
    alert("Email invalide");
    return false;
  }

  if (password.length < 6) {
    alert("Mot de passe invalide");
    return false;
  }

  return true;
}
function validateRegisterForm() {
  const name = document.getElementById("name").value;
  const email = document.getElementById("email").value;
  const phone = document.getElementById("phone").value;
  const password = document.getElementById("password").value;
  const role = document.getElementById("role").value;

  if (name === "") {
    alert("Nom requis");
    return false;
  }

  if (!validateEmail(email)) {
    alert("Email invalide");
    return false;
  }

  if (!validatePhone(phone)) {
    alert("Téléphone invalide (ex: 06xxxxxxxx)");
    return false;
  }

  if (!validatePassword(password)) {
    alert("Mot de passe doit contenir au moins 8 caractères, une majuscule et un chiffre");
    return false;
  }

  if (role === "") {
    alert("Veuillez choisir un rôle");
    return false;
  }

  return true;
}
function validateProfileForm() {
  const email = document.querySelector("input[type='email']").value;
  const phone = document.querySelector("input[type='tel']").value;

  if (!validateEmail(email)) {
    alert("Email invalide");
    return false;
  }

  if (!validatePhone(phone)) {
    alert("Téléphone invalide");
    return false;
  }

  return true;
}
