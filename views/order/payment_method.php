<?php require_once 'views/layout/header.php'; ?>
<?php require_once 'views/includes/strip.php'; ?>
<h1 class="title">Metodo de pago</h1>
<a class="payment-method" href="<?= base_url ?>payment/paymentForm" class="button">
    <div class="credit-card">
        <div class="payment-option-wrapper">
            <img class="payment-method-image" src="<?= base_url ?>assets/images/visa_mastercard.png">
        </div>
        <div class="payment-option-wrapper">
            Tarjeta de credito o debito
        </div>
    </div>
</a>