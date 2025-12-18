const form = document.querySelector("#contact-form");
let sending = false;

form.addEventListener("submit", function (e) {
  e.preventDefault();
  if (sending) return;

  sending = true;
  form.querySelector("button").disabled = true;

  const data = new FormData(form);

  fetch("/api/contact.php", { method: "POST", body: data })
    .then(r => r.json())
    .then(res => {
      sending = false;
      form.querySelector("button").disabled = false;

      if (res.status === "ok") {
        document.querySelector("#confirmation").style.display = "block";
        form.reset();
      } else {
        alert(res.msg);
      }
    })
    .catch(() => {
      sending = false;
      form.querySelector("button").disabled = false;
      alert("Błąd połączenia.");
    });
});
