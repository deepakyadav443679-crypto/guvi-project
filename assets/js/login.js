document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("loginForm");
  const messageBox = document.getElementById("message");

  form.addEventListener("submit", async function (e) {
    e.preventDefault();
    const formData = new FormData(form);

    try {
      const response = await fetch("php/login.php", {
        method: "POST",
        body: formData
      });

      // PHP redirect check
      if (response.redirected) {
        window.location.href = response.url;
        return;
      }

      const result = await response.text();
      messageBox.innerHTML = result;
    } catch (error) {
      messageBox.innerHTML = "⚠️ Server connection failed!";
    }
  });
});
