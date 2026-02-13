"use strict";

var cartList = localStorage.getItem("cartList");
const containerProduct = document.getElementById("containerProduct");
const totalCartElement = document.getElementById("total_cart");
const cleanCartButton = document.getElementById("cleanCart");

if (cartList !== null) {
  var cartListObject = JSON.parse(cartList);
  let htmlTable = `
     <table class="table">
        <tr>
            <th>Imagen</th>
            <th>Nombre</th>
            <th>Precio</th>
            <th>Unidades</th>
            <th>Eliminar</th>
        </tr>
    `;

  var totalCartValue = 0; 
  cartListObject.forEach((product) => {
    const productPrice = parseFloat(product.price);
    const productQuantity = parseInt(product.quantity);
    let total = productPrice * productQuantity;
    totalCartValue += total;
    htmlTable += `
        <tr>
            <td>
                <img class="image-cart" width="100px" height="auto" src="http://localhost/proyecto-final/assets/images/${
      product.image
    }" />
            </td>
            <td>
            ${product.name}
            </td>
            <td>
            ${total.toFixed(3) + "€"}
            </td>
            <td>
                <div class="updown-unities" data-info="${product.name}">
                    <span>${product.quantity}</span>
                    <button class="button adjust-size increase-button">+</button>
                    <button class="button adjust-size decrement-button">-</button>
                </div>
            </td>
            <td data-info="${product.name}">
                <button class="button warning adjust-size delete-button">Quitar</button>
            </td>
        </tr>
        `;
  });
  htmlTable += "</table>";
  containerProduct.innerHTML = htmlTable;
  totalCartElement.innerHTML = `
  <h4 class="total-cart">${"Total pedido: " + totalCartValue.toFixed(3) + "€"}</h4>
  `;
} else {
  let optionWrapper = document.getElementById('optionWrapper');
  optionWrapper.parentNode.removeChild(optionWrapper);
  document.getElementById('cartTitle').innerText = "El carrito de la compra esta vacio";
}

function increaseUnits(eventTarget) {
  let cartListStorageString = localStorage.getItem("cartList");
  let cartListStorageObject = JSON.parse(cartListStorageString);
  let parentNode = eventTarget.parentNode;

  const products = cartListStorageObject.map((product) => {
    if (product.name === parentNode.dataset.info) {
      product.quantity++;
      return product;
    } else {
      return product;
    }
  });
  cartList = [...products];
  let cartListString = JSON.stringify(cartListStorageObject);
  localStorage.setItem("cartList", cartListString);
  location.reload();
}

function decreasetUnits(eventTarget) {
  let cartListStorageString = localStorage.getItem("cartList");
  let cartListStorageObject = JSON.parse(cartListStorageString);
  let parentNode = eventTarget.parentNode;

  const products = cartListStorageObject.map((product) => {
    if (product.name === parentNode.dataset.info && product.quantity > 1) {
      product.quantity--;
      return product;
    } else {
      return product;
    }
  });
  cartList = [...products];
  let cartListString = JSON.stringify(cartListStorageObject);
  localStorage.setItem("cartList", cartListString);
  location.reload();
}

function removeProduct(eventTarget) {
  let cartListStorageString = localStorage.getItem("cartList");
  let cartListStorageObject = JSON.parse(cartListStorageString);
  let parentNode = eventTarget.parentNode;
  let cartListFiltered = cartListStorageObject.filter(
    (product) => product.name !== parentNode.dataset.info
  );
  let cartListString = JSON.stringify(cartListFiltered);
  localStorage.setItem("cartList", cartListString);
  location.reload(true);
}

function cleanCart() {
  localStorage.removeItem("cartList");
  localStorage.clear();
  location.reload();
}

document.addEventListener("click", function (event) {
  if (event.target.classList.contains("increase-button")) {
    increaseUnits(event.target);
  }
});

document.addEventListener("click", function (event) {
  if (event.target.classList.contains("decrement-button")) {
    decreasetUnits(event.target);
  }
});

document.addEventListener("click", function (event) {
  if (event.target.classList.contains("delete-button")) {
    removeProduct(event.target);
  }
});

cleanCartButton.addEventListener("click", () => {
  cleanCart();
});
