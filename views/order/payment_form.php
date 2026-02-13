<?php require_once 'views/layout/header.php'; ?>
<?php require_once 'views/includes/strip.php'; ?>
<script src="https://js.stripe.com/v3/"></script>
<script type="text/javascript" src="<?= base_url ?>assets/js/payment_form.js" defer="defer"></script>
<div>
    <div class="d-flex flex-wrap justify-content-center">
        <div class="form-container payment-form">
            <form id="payment-form">
                <div class="input-container">
                    <h2>Datos de tarjeta</h2>
                    <div id="card-element" class="input-container"></div>
                    <div id="card-error" role="alert"></div>
                    <button id="submit">Pagar</button>
                    <div id="payment-status"></div>
                </div>
            </form>
            <style>
                #card-element {
                    padding: 12px;
                    border: 1px solid #ccc;
                    border-radius: 5px;
                    font-size: 18px;
                    margin-bottom: 15px;
                }

                #payment-form button {
                    background-color: #4fa988;
                    color: white;
                    padding: 10px 20px;
                    border: none;
                    border-radius: 5px;
                    font-size: 16px;
                    cursor: pointer;
                }

                #payment-form button:hover {
                    background-color: #38957b;
                }

                #card-errors {
                    color: red;
                    margin-top: 10px;
                }
            </style>
        </div>
        <div class="d-flex flex-column">
            <div class="payment-info">
                <ul>
                    <li>
                        <br>
                        Usar el numero de tarjeta de credito de prueba de Stripe: 4242 4242 4242 4242
                        <br>
                    </li>
                    <li>
                        <br>
                        El dia y el año pueden ser cualquiera superior a la fecha actual.
                        <br>

                    </li>
                    <li>
                        <br>

                        El código de seguridad CVV o CVC puede ser cualquiera ejemplo: 123
                        <br>

                    </li>
                    <li>
                        <br>

                        El código postal puede ser inventado ejemplo: 12345
                        <br>

                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>