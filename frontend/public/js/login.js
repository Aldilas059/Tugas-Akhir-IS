// login.js (Nasser)
(function () {
  const form = document.getElementById("login-form");
  const errorBox = document.getElementById("login-error");
  const button = form.querySelector("button[type=submit]");

  form.addEventListener("submit", async (event) => {
    event.preventDefault();
    errorBox.classList.add("d-none");
    button.disabled = true;
    button.textContent = "Memeriksa...";

    try {
      const data = await apiFetch("/login", {
        method: "POST",
        body: JSON.stringify({
          username: document.getElementById("username").value.trim(),
          password: document.getElementById("password").value,
        }),
      });
      sessionStorage.setItem("token", data.access_token);
      window.location.href = "/dashboard";
    } catch (error) {
      errorBox.textContent = error.message;
      errorBox.classList.remove("d-none");
      button.disabled = false;
      button.textContent = "Masuk";
    }
  });
})();
