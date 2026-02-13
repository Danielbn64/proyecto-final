"use_strict";

let cartListStorageString = localStorage.getItem("cartList");
products = JSON.parse(cartListStorageString);

if (products) {
  localStorage.removeItem('cartList');
  fetch("http://localhost/proyecto-final/user/savePurchasedProducts", {
    method: "POST",
    body: JSON.stringify({ products: products }),
    headers: { "Content-Type": "application/json; charset=utf-8" },
  })
  .then((response) => response.text())
  .then((data) => {
      console.log("Respuesta del servidor:", data);
  })
  .catch((error) => {
    console.error("Ha ocurrido un error en la petición: ", error.message);
  });
}
