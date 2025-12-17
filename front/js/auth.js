function login(e) {
  e.preventDefault();

  const email = document.getElementById("email").value;
  const password = document.getElementById("password").value;
  const role = document.getElementById("role").value;

  if (email !== "" && password !== "") {

    localStorage.setItem("userRole", role);

    if (role === "coach") {
      window.location.href = "dashboard-coach.html";
    } else {
      window.location.href = "dashboard-sportif.html";
    }

  } else {
    alert("Veuillez remplir tous les champs");
  }
}
function register(e) {
  e.preventDefault();

  const name = document.getElementById("name").value;
  const email = document.getElementById("email").value;
  const phone = document.getElementById("phone").value;
  const password = document.getElementById("password").value;
  const role = document.getElementById("role").value;

  if (name && email && phone && password && role) {

    alert("Inscription réussie !");
    window.location.href = "login.html";

  } else {
    alert("Veuillez remplir tous les champs");
  }
}
function logout() {
  localStorage.removeItem("userRole");
  window.location.href = "login.html";
}
function protectPage(requiredRole) {
  const role = localStorage.getItem("userRole");

  if (!role || role !== requiredRole) {
    window.location.href = "login.html";
  }
}
