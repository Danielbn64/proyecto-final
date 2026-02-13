const stripe = Stripe(
  "pk_test_51QjhhXFNnu08Fsi3z9hXcG9iYnhCIBjHjOrpQ7YqDzPzEUzRXKSR8b0BcggRlBcIzFrhFsaAA8Avp4fuWNJp74de00m4e2kftM"
);
const elements = stripe.elements();

const cardElement = elements.create("card", {
  style: {
    base: {
      color: "#32325d",
      fontFamily: '"Helvetica Neue", Helvetica, sans-serif',
      fontSmoothing: "antialiased",
      fontSize: "18px",
      "::placeholder": {
        color: "#aab7c4",
      },
      border: "1px solid #ccc",
      padding: "12px",
    },
    invalid: {
      color: "#fa755a",
      iconColor: "#fa755a",
    },
  },
});

cardElement.mount("#card-element");

cardElement.on("change", function (event) {
  const errorDiv = document.getElementById("card-errors");
  if (event.error) {
    errorDiv.textContent = event.error.message;
  } else {
    console.log("exito");
  }
});

// Manejar la presentación del formulario
const form = document.getElementById("payment-form");
form.addEventListener("submit", async (event) => {
  event.preventDefault();
  document.getElementById("payment-status").textContent =
    "Procesando el pago...";

  const { token, error } = await stripe.createToken(cardElement);

  if (error) {
    document.getElementById(
      "payment-status"
    ).textContent = `Error: ${error.message}`;
    console.error("Error al crear el token:", error);
  } else {
    document.getElementById("payment-status").textContent =
      "¡Pago exitoso! Token generado: " + token.id;

    fetch("http://localhost/proyecto-final/payment/getCreditCard", {
      method: "POST",
      body: JSON.stringify({ token: token.id }),
      headers: { "Content-Type": "application/json; charset=utf-8" },
    })
      .then((response) => response.json())
      .then((data) => {
        console.log("Respuesta del servidor:", data);
        if (data.redirection) {
          location.href = data.redirection;
        } else {
          console.log("No se encontro la ruta de redirección");
        }
      })
      .catch((error) => {
        console.error("Ha ocurrido un error en la petición: ", error.message);
      });
  }
});
