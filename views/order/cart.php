<?php require_once 'views/layout/header.php'; ?>
<?php require_once 'views/includes/strip.php'; ?>
<div class="container cart-container">
    <h1 id="cartTitle" class="title">Carrito de la compra</h1>
    <div id="containerProduct">
    </div>
    <br />
    <div class="options-container">
        <div id="optionWrapper" class="options-wrapper">
            <a id="makeOrder" class="link-button" href="<?= base_url ?>order/findUserAddress">Hacer pedido</a>
            <button id="cleanCart" class="button warning ">Vaciar carrito</button>
            <div id="total_cart" class="total-cart">
            </div>
        </div>
    </div>
</div>
<script>
    const baseUrl = '<?= base_url ?>'
</script>
<script type="text/javascript" src="<?= base_url ?>assets/js/cart_order.js" defer="defer">
</script>