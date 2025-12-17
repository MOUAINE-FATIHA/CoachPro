const BOOKINGS_KEY = "coachpro_bookings";

function getBookings() {
  return JSON.parse(localStorage.getItem(BOOKINGS_KEY)) || [];
}

function saveBookings(bookings) {
  localStorage.setItem(BOOKINGS_KEY, JSON.stringify(bookings));
}
function bookSession(coach, discipline, date, time) {
  const bookings = getBookings();

  const newBooking = {
    id: Date.now(),
    coach,
    discipline,
    date,
    time,
    status: "En attente"
  };

  bookings.push(newBooking);
  saveBookings(bookings);

  alert("Séance réservée avec succès !");
}
function displayBookings(containerId) {
  const bookings = getBookings();
  const container = document.getElementById(containerId);

  if (!container) return;

  container.innerHTML = "";

  if (bookings.length === 0) {
    container.innerHTML = "<p>Aucune réservation trouvée.</p>";
    return;
  }

  bookings.forEach(booking => {
    const card = document.createElement("div");
    card.className = "booking-card";

    card.innerHTML = `
      <div class="booking-info">
        <h3>Coach : ${booking.coach}</h3>
        <p>Discipline : ${booking.discipline}</p>
        <p>Date : ${booking.date}</p>
        <p>Heure : ${booking.time}</p>
        <p>Status : ${booking.status}</p>
      </div>
      <div class="booking-actions">
        <button class="btn danger" onclick="cancelBooking(${booking.id})">Annuler</button>
      </div>
    `;

    container.appendChild(card);
  });
}
function cancelBooking(id) {
  let bookings = getBookings();
  bookings = bookings.filter(b => b.id !== id);
  saveBookings(bookings);

  alert("Réservation annulée !");
  displayBookings("bookingContainer");
}
function updateBooking(id, newDate, newTime) {
  const bookings = getBookings();

  const booking = bookings.find(b => b.id === id);
  if (booking) {
    booking.date = newDate;
    booking.time = newTime;
    saveBookings(bookings);
    alert("Réservation modifiée !");
  }
}
document.addEventListener("DOMContentLoaded", () => {
  displayBookings("bookingContainer");
});
