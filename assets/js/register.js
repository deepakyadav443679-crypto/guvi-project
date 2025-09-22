document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("registerForm");
  const message = document.getElementById("message");

  form.addEventListener("submit", function (e) {
    e.preventDefault();

    const email = document.getElementById("email").value;
    const password = document.getElementById("password").value;

    if (!email || !password) {
      message.innerText = "Please fill all fields!";
      return;
    }

    fetch("php/register.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: `email=${encodeURIComponent(email)}&password=${encodeURIComponent(password)}`
    })
      .then(res => res.text())
      .then(data => {
        message.innerText = data;
      })
      .catch(err => {
        message.innerText = "Error: " + err;
      });
  });
});
