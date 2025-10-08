<?php 
session_start(); 
include("../php/db.php"); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Cart</title>
  <link rel="stylesheet" href="../css/style.css">
  <style>
    /* Simple modal popup */
    #loginPopup {
      display: none;
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.6);
      justify-content: center;
      align-items: center;
    }
    #loginPopup .content {
      background: #fff;
      padding: 20px;
      border-radius: 8px;
      text-align: center;
      width: 300px;
    }
    #loginPopup button {
      margin: 10px;
      padding: 10px;
      background: #333;
      color: #fff;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }
  </style>
</head>
<body>
  <header>
    <h1>Shopping Cart</h1>
    <nav>
      <a href="../php/index.php">Home</a>
      <a href="../auth/login.php">Login</a>
    </nav>
  </header>

  <main>
    <table border="1" cellpadding="10" id="cartTable">
      <tr>
        <th>Product</th>
        <th>Quantity</th>
        <th>Price</th>
        <th>Total</th>
        <th>Action</th>
      </tr>
    </table>
    <h3 id="grandTotal"></h3>
    <button onclick="checkout()">Checkout</button>
  </main>

  <!-- Login/Register Popup -->
  <div id="loginPopup">
    <div class="content">
      <h3>Please Login or Register</h3>
      <p>You must have an account to checkout.</p>
      <button onclick="window.location.href='../auth/login.php'">Login</button>
      <button onclick="window.location.href='../auth/register.php'">Register</button>
      <br><br>
      <button onclick="closePopup()">Cancel</button>
    </div>
  </div>

  <script>
  let cart = JSON.parse(localStorage.getItem("cart")) || [];
  let table = document.getElementById("cartTable");
  let grandTotal = 0;
  let isLoggedIn = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;

  function loadCart() {
    table.innerHTML = `
      <tr>
        <th>Product</th>
        <th>Quantity</th>
        <th>Price</th>
        <th>Total</th>
        <th>Action</th>
      </tr>`;
    
    grandTotal = 0;

    cart.forEach(item => {
      fetch("../php/get_products.php")
        .then(res => res.json())
        .then(data => {
          let product = data.find(p => p.id == item.product_id);
          if(product) {
            let total = item.qty * product.price;
            grandTotal += total;
            let row = `<tr>
                        <td>${product.name}</td>
                        <td>${item.qty}</td>
                        <td>$${product.price}</td>
                        <td>$${total}</td>
                        <td><button onclick="removeFromCart(${product.id})">Remove</button></td>
                      </tr>`;
            table.innerHTML += row;
            document.getElementById("grandTotal").innerText = "Grand Total: $" + grandTotal;
          }
        });
    });
  }

  function removeFromCart(id) {
    cart = cart.filter(item => item.product_id !== id);
    localStorage.setItem("cart", JSON.stringify(cart));
    loadCart();
  }

  function checkout() {
    if(cart.length === 0){
      alert("Your cart is empty!");
      return;
    }

    if(!isLoggedIn){
      document.getElementById("loginPopup").style.display = "flex";
      return;
    }

    fetch("../php/checkout.php", {
      method: "POST",
      headers: {"Content-Type": "application/json"},
      body: JSON.stringify(cart)
    })
    .then(res => res.json())
    .then(data => {
      if(data.status === "success"){
        localStorage.removeItem("cart");
        window.location.href = "../php/order_success.php";
      } else {
        alert(data.message);
      }
    })
    .catch(err => {
      alert("Checkout failed: " + err);
    });
  }

  function closePopup() {
    document.getElementById("loginPopup").style.display = "none";
  }

  loadCart();
</script>

</body>
</html>
