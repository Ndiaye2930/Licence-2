class CalculatorModel {
  constructor() {
    this.expression = "";
  }
  append(value) {
    this.expression += value;
  }
  clear() {
    this.expression = "";
  }
  calculate() {
    try {
      return eval(this.expression).toString();
    } catch {
      return "Erreur";
    }
  }
  getExpression() {
    return this.expression;
  }
}