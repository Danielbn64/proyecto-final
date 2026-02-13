"use strict";

document.addEventListener("DOMContentLoaded", function () {
  const radioButtons = document.querySelectorAll(
    'input[name="selected_address"]'
  );
  radioButtons.forEach((radio) => {
    radio.addEventListener("change", toggleConfirmButton);
  });

  toggleConfirmButton();
  getCartList();

  fetch("http://localhost/proyecto-final/payment/getPaymentMethod")
    .then((response) => response.json())
    .then((data) => {
      console.log(data);
      if (data.status === "success") {
        document.getElementById("card-brand").textContent = data.card.brand;
        document.getElementById("card-last4").textContent =
          " **** **** **** " + data.card.exp_year;
        document.getElementById("card-expiry").textContent =
          data.card.exp_month + "/" + data.card.exp_year;
      } else {
        document.getElementById("payment-details").innerHTML =
          "<p>No hay tarjetas guardadas.</p>";
      }
    })
    .catch((error) => console.error("Error al obtener la tarjeta: ", error));
});

function toggleConfirmButton() {
  const confirm_button = document.getElementById("confirmOrder");
  const selected_address = document.querySelector(
    'input[name="selected_address"]:checked'
  );
  if (selected_address) {
    confirm_button.classList.remove("disabled-link");
  } else {
    confirm_button.classList.add("disabled-link");
  }
}

function getCartList() {
  var cartList = localStorage.getItem("cartList");
  if (cartList !== null) {
    var cartListObject = JSON.parse(cartList);
    const section_products = document.getElementById("sectionProducts");

    section_products.innerHTML = "";
    cartListObject.forEach((product) => {
      let product_div = document.createElement("div");
      product_div.classList.add("section", "product-card");

      let img = document.createElement("img");
      img.src = 'http://localhost/proyecto-final/assets/images/' + product.image;
      img.alt = 'Imagen de ' + product.name;

      let product_info = document.createElement("div");
      product_info.classList.add("product-info");

      let price = document.createElement("p");
      price.textContent = 'Monto: ' + product.price;

      let description = document.createElement("p");
      description.textContent = product.name;

      let quantity = document.createElement("p");
      quantity.textContent = 'Unidades: ' + product.quantity;

      product_info.appendChild(price);
      product_info.appendChild(description);
      product_info.appendChild(quantity);

      product_div.appendChild(img);
      product_div.appendChild(product_info);

      section_products.appendChild(product_div);
    });
  }
}
