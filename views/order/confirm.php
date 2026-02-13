<?php require_once 'views/layout/header.php'; ?>
<?php require_once 'views/includes/strip.php'; ?>
<title>Detalles del pedido</title>

<div class="container">
    <div class="confirm-layout">
        <h2>Detalles del pedido</h2>
        <div id="sectionProducts" class="section product">
        </div>
        <div class="section payment">
            <p>Método de pago</p>
            <div class="section payment" id="payment-details">
                <p>Tarjeta: <span id="card-brand"></span></p>
                <p>Número de tarjeta: <span id="card-last4"></p>
                <p>Expiración: <span id="card-expiry"></p>
            </div>
        </div>
        <div class="section address">
            <p>Elige una dirección de envio</p>
            <?php foreach ($addresses as $address): ?>
                <label class="custom-radio">
                    <input name="selected_address" type="radio">
                    <span class="radio-mark"></span>
                    <?= htmlspecialchars($address['LOCALITY']); ?>,
                    <?= htmlspecialchars($address['HOUSE_NUMBER']); ?>,
                    <?= htmlspecialchars($address['ZIP_CODE']); ?>,
                    <?= htmlspecialchars($address['POPULATION']); ?>,
                    <?= htmlspecialchars($address['PROVINCE']); ?>,
                    <?= htmlspecialchars($address['COUNTRY']); ?>
                </label>
            <?php endforeach; ?>
        </div>
        <div class="button-container">
            <a href="<?= base_url ?>order/orderForm">Añadir otra dirección</a>
            <a class="disabled-link" id="confirmOrder" href="<?= base_url ?>order/orderConfirmed">Confirmar pedido</a>
        </div>
    </div>
</div>
<script type="text/javascript" src="<?= base_url ?>assets/js/confirm.js" defer="defer"></script>