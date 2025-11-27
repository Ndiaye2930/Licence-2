let display = document.getElementById('display');
let historyList = document.getElementById('history');
let isDarkMode = false;

// Fonction pour ajouter une valeur à l'écran
function appendValue(value) {
  display.value += value;
}

// Fonction pour effacer l'écran
function clearDisplay() {
  display.value = '';
}

// Fonction pour basculer le mode sombre
function toggleMode() {
  isDarkMode = !isDarkMode;
  document.body.classList.toggle('dark-mode', isDarkMode);
  document.querySelector('.calculator').classList.toggle('dark-mode', isDarkMode);
  document.getElementById('toggleMode').textContent = isDarkMode ? 'Mode Clair' : 'Mode Sombre';
}

// Fonction pour calculer l'expression
function calculate() {
  try {
    let result = evaluateExpression(display.value);
    display.value = result;
    addToHistory(display.value + ' = ' + result);
  } catch (error) {
    display.value = 'Erreur';
    addToHistory('Erreur : ' + display.value, true);
  }
}

// Fonction pour évaluer une expression sans eval
function evaluateExpression(expression) {
  try {
    // Remplacer les opérateurs et évaluer l'expression
    return new Function('return ' + expression.replace(/[^-()\d/*+.]/g, ''))();
  } catch (error) {
    throw new Error('Expression invalide');
  }
}

// Ajouter une entrée à l'historique
function addToHistory(entry, isError = false) {
  let li = document.createElement('li');
  li.textContent = entry;
  if (isError) li.classList.add('error');
  historyList.appendChild(li);

  // Limiter l'historique à 5 éléments
  if (historyList.children.length > 5) {
    historyList.removeChild(historyList.firstChild);
  }
}
