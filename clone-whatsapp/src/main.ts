import axios from "axios";
import 'bootstrap';

document.addEventListener("DOMContentLoaded", () => {
  const contactsList = document.getElementById("contactsList") as HTMLDivElement;
  const chatHeader = document.getElementById("chatHeader") as HTMLHeadingElement;
  const chatMessages = document.getElementById("chatMessages") as HTMLDivElement;
  const messageForm = document.getElementById("messageForm") as HTMLFormElement;
  const messageInput = document.getElementById("messageInput") as HTMLInputElement;
  const btnAddContact = document.getElementById("btnAddContact") as HTMLButtonElement;
  const addContactList = document.getElementById("addContactList") as HTMLDivElement;
  const btnProfile = document.getElementById("btnProfile") as HTMLButtonElement;
  const profileForm = document.getElementById("profileForm") as HTMLFormElement;
  const profileName = document.getElementById("profileName") as HTMLInputElement;
  const profileStatus = document.getElementById("profileStatus") as HTMLInputElement;
  const profileAvatar = document.getElementById("profileAvatar") as HTMLInputElement;
  const btnLogout = document.getElementById("btnLogout") as HTMLButtonElement;

  const storedUserId = localStorage.getItem("currentUserId");
  const currentUserId = storedUserId ? storedUserId : null;

  if (!currentUserId) {
    window.location.href = "login.html";
  }

  let currentConversationId: string | null = null;

  // Déconnexion
  btnLogout?.addEventListener("click", () => {
    localStorage.removeItem("currentUserId");
    window.location.href = "login.html";
  });

  // Gestion du profil utilisateur
  btnProfile?.addEventListener("click", async () => {
    try {
      const user = (await axios.get(`http://localhost:3000/users/${currentUserId}`)).data;
      profileName.value = user.name;
      profileStatus.value = user.status || "";
      profileAvatar.value = user.avatar;
      new bootstrap.Modal(document.getElementById("profileModal")!).show();
    } catch (err) {
      console.error("Erreur chargement profil :", err);
    }
  });

  profileForm?.addEventListener("submit", async (e) => {
    e.preventDefault();
    try {
      await axios.patch(`http://localhost:3000/users/${currentUserId}`, {
        name: profileName.value,
        status: profileStatus.value,
        avatar: profileAvatar.value,
      });
      alert("Profil mis à jour !");
      bootstrap.Modal.getInstance(document.getElementById("profileModal")!)?.hide();
      loadContacts();
    } catch (err) {
      console.error("Erreur mise à jour profil :", err);
    }
  });

  // Charger les contacts
  async function loadContacts() {
    try {
      const contacts = (await axios.get(`http://localhost:3000/contacts?userId=${currentUserId}`)).data;
      const unreadMessages = (await axios.get(`http://localhost:3000/messages?read=false`)).data;

      contactsList.innerHTML = "";
      const displayedContactIds = new Set<string>();

      for (const contact of contacts) {
        const contactIdStr = contact.contactId.toString();
        if (displayedContactIds.has(contactIdStr)) continue;
        displayedContactIds.add(contactIdStr);

        const user = (await axios.get(`http://localhost:3000/users/${contactIdStr}`)).data;

        // Trouver la conversation
        let convRes = await axios.get(`http://localhost:3000/conversations?user1=${currentUserId}&user2=${contactIdStr}`);
        let conversation = convRes.data[0];
        if (!conversation) {
          convRes = await axios.get(`http://localhost:3000/conversations?user1=${contactIdStr}&user2=${currentUserId}`);
          conversation = convRes.data[0];
        }

        // Dernier message
        let lastMessageText = "";
        if (conversation) {
          const lastMessageRes = await axios.get(`http://localhost:3000/messages?conversationId=${conversation.id}&_sort=timestamp&_order=desc&_limit=1`);
          const lastMessage = lastMessageRes.data[0];
          if (lastMessage) {
            lastMessageText = lastMessage.text;
          }
        }

        // Messages non lus
        let unreadCount = 0;
        if (conversation) {
          unreadCount = unreadMessages.filter(
            (msg: any) => msg.conversationId === conversation.id.toString() && msg.senderId !== currentUserId
          ).length;
        }

        const contactDiv = document.createElement("div");
        contactDiv.className = "d-flex align-items-center p-3 border-bottom contact-item justify-content-between";
        contactDiv.style.cursor = "pointer";

        contactDiv.innerHTML = `
          <div class="d-flex align-items-center">
            <img src="${user.avatar}" class="rounded-circle me-3" width="50" height="50" />
            <div>
              <strong>${user.name}</strong><br />
              <small style="color:#8a9ba8;">${lastMessageText || "Pas de message"}</small><br />
              <small style="color:#25d366; font-weight: 600;">${user.status}</small>
            </div>
          </div>
          ${unreadCount > 0 ? `<span class="badge bg-success rounded-pill">${unreadCount}</span>` : ""}
        `;

        contactDiv.addEventListener("click", () => openConversation(user));
        contactsList.appendChild(contactDiv);
      }
    } catch (error) {
      console.error("Erreur chargement contacts :", error);
    }
  }

  // Ouvrir une conversation
  async function openConversation(user: any) {
    chatHeader.innerText = `Discussion avec ${user.name}`;
    chatMessages.innerHTML = "<p>Chargement des messages...</p>";

    try {
      let convRes = await axios.get(`http://localhost:3000/conversations?user1=${currentUserId}&user2=${user.id}`);
      let conversation = convRes.data[0];

      if (!conversation) {
        convRes = await axios.get(`http://localhost:3000/conversations?user1=${user.id}&user2=${currentUserId}`);
        conversation = convRes.data[0];
      }

      if (!conversation) {
        const createRes = await axios.post("http://localhost:3000/conversations", {
          user1: currentUserId,
          user2: user.id,
        });
        conversation = createRes.data;
      }

      currentConversationId = conversation.id.toString();
      await markMessagesAsRead(currentConversationId);
      await loadMessages();
      await loadContacts();
    } catch (error) {
      chatMessages.innerHTML = "<p>Erreur lors du chargement des messages.</p>";
      console.error("Erreur conversation :", error);
    }
  }

  // Charger messages d'une conversation
  async function loadMessages() {
    if (!currentConversationId) return;

    try {
      const messages = (await axios.get(`http://localhost:3000/messages?conversationId=${currentConversationId}`)).data;
      chatMessages.innerHTML = "";

      messages.forEach((msg: any) => {
        const div = document.createElement("div");
        div.className = msg.senderId === currentUserId ? "text-end mb-2" : "text-start mb-2";
        div.innerHTML = `
          <span class="badge ${msg.senderId === currentUserId ? "bg-primary" : "bg-secondary"}">
            ${msg.text}
          </span>
        `;
        chatMessages.appendChild(div);
      });

      chatMessages.scrollTop = chatMessages.scrollHeight;
    } catch (error) {
      console.error("Erreur chargement messages :", error);
    }
  }

  // Marquer comme lus
  async function markMessagesAsRead(conversationId: string) {
    try {
      const unread = (await axios.get(`http://localhost:3000/messages?conversationId=${conversationId}&read=false`)).data;
      for (const msg of unread) {
        if (msg.senderId !== currentUserId) {
          await axios.patch(`http://localhost:3000/messages/${msg.id}`, { read: true });
        }
      }
    } catch (error) {
      console.error("Erreur marquage messages :", error);
    }
  }

  // Envoi message
  messageForm.addEventListener("submit", async (e) => {
    e.preventDefault();
    const text = messageInput.value.trim();
    if (!text || !currentConversationId) return;

    const newMessage = {
      conversationId: currentConversationId,
      senderId: currentUserId,
      text,
      timestamp: new Date().toISOString(),
      status: "sent",
      read: false
    };

    try {
      await axios.post("http://localhost:3000/messages", newMessage);
      messageInput.value = "";
      await loadMessages();
      await loadContacts();
    } catch (error) {
      console.error("Erreur envoi message :", error);
    }
  });

  // Ajouter contact
  btnAddContact.addEventListener("click", async () => {
    try {
      const users = (await axios.get("http://localhost:3000/users")).data;
      const contacts = (await axios.get(`http://localhost:3000/contacts?userId=${currentUserId}`)).data;
      const contactIds = contacts.map((c: any) => c.contactId.toString());
      contactIds.push(currentUserId);

      const potentialContacts = users.filter((u: any) => !contactIds.includes(u.id.toString()));
      addContactList.innerHTML = "";

      if (potentialContacts.length === 0) {
        addContactList.innerHTML = "<p>Aucun contact disponible.</p>";
      } else {
        potentialContacts.forEach((user: any) => {
          const div = document.createElement("div");
          div.className = "d-flex justify-content-between align-items-center border-bottom py-2";

          div.innerHTML = `
            <div>
              <strong>${user.name}</strong><br />
              <small>${user.phone}</small>
            </div>
            <button class="btn btn-sm btn-success">Ajouter</button>
          `;

          const addBtn = div.querySelector("button")!;
          addBtn.addEventListener("click", async () => {
            await axios.post("http://localhost:3000/contacts", {
              userId: currentUserId,
              contactId: user.id
            });
            await axios.post("http://localhost:3000/contacts", {
              userId: user.id,
              contactId: currentUserId
            });

            alert(`${user.name} ajouté comme contact !`);
            bootstrap.Modal.getInstance(document.getElementById("addContactModal")!)?.hide();
            loadContacts();
          });

          addContactList.appendChild(div);
        });
      }

      new bootstrap.Modal(document.getElementById("addContactModal")!).show();

    } catch (err) {
      console.error("Erreur chargement utilisateurs :", err);
    }
  });

  loadContacts();
});
