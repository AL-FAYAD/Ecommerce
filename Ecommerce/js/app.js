function addToCart(id) {
  let cart = JSON.parse(localStorage.getItem("cart")) || [];
  
  // check if product already in cart
  let found = cart.find(item => item.product_id === id);
  if(found) {
    found.qty += 1;
  } else {
    cart.push({ product_id: id, qty: 1 });
  }
  
  localStorage.setItem("cart", JSON.stringify(cart));
  alert("Added to cart!");
}
