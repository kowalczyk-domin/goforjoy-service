function updateClock() {
  const now = new Date();
  const time = now.toLocaleTimeString("pl-PL");
  const date = now.toLocaleDateString("pl-PL");

  const clock = document.getElementById("clock");
  if (clock) {
    clock.textContent = `Aktualna data i godzina: ${date} ${time}`;
  }
}

updateClock();
setInterval(updateClock, 1000);
