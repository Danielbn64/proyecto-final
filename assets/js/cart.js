"use strict";

var cartList = [];

function increaseUnits(cartListObject, productInfo) {
  const products = cartListObject.map((product) => {
    if (product.name === productInfo.name) {
      product.quantity++;
      return product;
    } else {
      return product;
    }
  });
  return (cartList = [...products]);
}

function rescuePrevInfo(cartListObject) {
  let cartListStorageString = localStorage.getItem("cartList");
  if (cartListStorageString !== null) {
    let cartListStorageObject = JSON.parse(cartListStorageString);
    let newCart = [];
    newCart = [...cartListStorageObject, ...cartListObject];
    let clearCart = newCart.filter(
      (item, index, self) =>
        index === self.findIndex((p) => p.name === item.name)
    );
    return clearCart;
  } else {
    return cartListObject;
  }
}

function addNewProduct(cartListObject) {
  let cartListUpdateObject = rescuePrevInfo(cartListObject);
  let cartListString = JSON.stringify(cartListUpdateObject);
  localStorage.setItem("cartList", cartListString);
}

function addSameProduct(cartListStorageObject, productInfo) {
  let cartListUpdated = increaseUnits(cartListStorageObject, productInfo);
  let cartListUpdatedString = JSON.stringify(cartListUpdated);
  localStorage.setItem("cartList", cartListUpdatedString);
}

function addCart(productElement) {
  let productName = productElement.querySelector("h4").textContent;
  let productPrice = productElement.querySelector("span").textContent;
  let productImageName = productElement
    .querySelector("img")
    .getAttribute("name");

  let productInfo = {
    name: productName,
    price: productPrice,
    image: productImageName,
    quantity: 1,
  };

  let cartListStorage = localStorage.getItem("cartList");
  if (cartListStorage !== null) {
    let cartListStorageObject = JSON.parse(cartListStorage);
    const exists = cartListStorageObject.some(
      (product) => product.name === productInfo.name
    );
    if (exists) {
      addSameProduct(cartListStorageObject, productInfo);
    } else {
      let cartListObject = [...cartList, productInfo];
      addNewProduct(cartListObject);
    }
  } else {
    let cartListObject = [...cartList, productInfo];
    addNewProduct(cartListObject);
  }
}

document.addEventListener("click", function (event) {
  if (event.target.classList.contains("add-cart")) {
    let productElement = event.target.closest(".product");

    addCart(productElement);
  }
});
