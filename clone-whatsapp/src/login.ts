import axios from "axios";

document.addEventListener("DOMContentLoaded", () => {
  const loginForm = document.getElementById("loginForm") as HTMLFormElement;
  const messageDiv = document.getElementById("message") as HTMLDivElement;

  loginForm.addEventListener("submit", async (e) => {
    e.preventDefault();

    const phone = (document.getElementById("phone") as HTMLInputElement).value.trim();

    try {
      const res = await axios.get(`http://localhost:3000/users?phone=${encodeURIComponent(phone)}`);

      if (res.data.length === 0) {
        messageDiv.innerHTML = `<div class="alert alert-danger">Numéro incorrect ou non inscrit.</div>`;
        return;
      }

      const user = res.data[0];
      localStorage.setItem("currentUserId", user.id);

      // ✅ Message clair + redirection avec délai
      messageDiv.innerHTML = `<div class="alert alert-success">Connexion réussie ! Redirection vers le chat...</div>`;
      setTimeout(() => {
        window.location.href = "index.html"; // ou ton fichier de chat principal
      }, 1500);

    } catch (error) {
      console.error(error);
      messageDiv.innerHTML = `<div class="alert alert-danger">Erreur serveur. Réessaye plus tard.</div>`;
    }
  });
});
