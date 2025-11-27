// Tableau pour stocker les produits du panier
let cart = [];

// Fonction pour ajouter un produit au panier
function addToCart(productName, productPrice) {
  // Créer un objet produit avec le nom et le prix
  let product = { name: productName, price: productPrice };
  
  // Ajouter le produit au panier
  cart.push(product);
  
  // Mettre à jour l'affichage du panier
  updateCart();
}

// Fonction pour vider le panier
function clearCart() {
  cart = [];
  updateCart();
}

// Fonction pour mettre à jour l'affichage du panier et du total
function updateCart() {
  let cartList = document.getElementById('cart');
  let total = 0;
  
  // Vider le panier visuel
  cartList.innerHTML = '';

  // Ajouter les produits du panier à la liste
  cart.forEach(product => {
    let listItem = document.createElement('li');
    listItem.textContent = `${product.name} - ${product.price}€`;
    cartList.appendChild(listItem);
    
    total += product.price;
  });
  
  // Mettre à jour le total
  document.getElementById('total').textContent = total;
}
