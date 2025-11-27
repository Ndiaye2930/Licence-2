const taskInput = document.getElementById("taskInput");
const addBtn = document.getElementById("addBtn");
const taskList = document.getElementById("taskList");

addBtn.addEventListener("click", () => {
  const task = taskInput.value.trim();
  if (task) {
    ajouterTache(task);
    taskInput.value = "";
  }
});

function ajouterTache(tache) {
  const li = document.createElement("li");
  li.textContent = tache;

  const supprimer = document.createElement("span");
  supprimer.textContent = "✖";
  supprimer.addEventListener("click", () => {
    li.remove();
  });

  li.appendChild(supprimer);
  taskList.appendChild(li);
}
