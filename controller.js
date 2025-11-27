class CalculatorController {
  constructor(model, view) {
    this.model = model;
    this.view = view;
    this.view.bindButtonClick(this.handleInput.bind(this));
  }
  handleInput(value) {
    if (value === "C") {
      this.model.clear();
    } else if (value === "=") {
      const result = this.model.calculate();
      this.model.clear();
      this.model.append(result);
    } else {
      this.model.append(value);
    }
    this.view.updateDisplay(this.model.getExpression());
  }
}