class CalculatorView {
  constructor() {
    this.display = document.getElementById("display");
    this.buttons = document.querySelectorAll("button");
  }
  updateDisplay(value) {
    this.display.value = value;
  }
  bindButtonClick(handler) {
    this.buttons.forEach((btn) => {
      btn.addEventListener("click", () => {
        const val = btn.getAttribute("data-value");
        if (val) handler(val);
      });
    });
  }
}