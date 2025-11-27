import axios from "axios";

document.addEventListener("DOMContentLoaded", () => {
  const registerForm = document.getElementById("registerForm") as HTMLFormElement;
  const messageDiv = document.getElementById("message") as HTMLDivElement;

  registerForm.addEventListener("submit", async (e) => {
    e.preventDefault();

    const name = (document.getElementById("name") as HTMLInputElement).value.trim();
    const phone = (document.getElementById("phone") as HTMLInputElement).value.trim();
    let avatar = (document.getElementById("avatar") as HTMLInputElement).value.trim();

    if (!avatar) {
      avatar = `https://i.pravatar.cc/150?u=${encodeURIComponent(phone)}`;
    }

    try {
      const res = await axios.get(`http://localhost:3000/users?phone=${encodeURIComponent(phone)}`);
      if (res.data.length > 0) {
        messageDiv.innerHTML = `<div class="alert alert-danger">Ce numéro est déjà utilisé.</div>`;
        return;
      }

      const newUser = { name, phone, avatar, status: "En ligne" };
      await axios.post("http://localhost:3000/users", newUser);

      // ✅ Message de succès
      messageDiv.innerHTML = `<div class="alert alert-success">Inscription réussie ! Redirection vers la connexion...</div>`;

      // ✅ Attendre un peu puis rediriger
      setTimeout(() => {
        window.location.href = "login.html";
      }, 2000); // 2 secondes d’attente

    } catch (error) {
      console.error(error);
      messageDiv.innerHTML = `<div class="alert alert-danger">Erreur serveur. Veuillez réessayer.</div>`;
    }
  });
});
