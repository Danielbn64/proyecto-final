<?php require_once 'views/layout/header.php'; ?>
<?php require_once 'views/includes/strip.php'; ?>

<?php
?>
<div>
    <div class="d-flex flex-wrap justify-content-center">
        <div class="form-container">
            <form action="<?= base_url ?>order/addAddress" method="POST" id="OrderForm">
                <h2>Dirección de envio</h2>
                <label for="country">Pais</label>
                <input type="text" name="country">
                <label for="province">Provincia</label>
                <input type="text" name="province">
                <label for="population">Ciudad</label>
                <input type="text" name="population">
                <label for="zip_code">Código postal</label>
                <input type="text" name="zip_code">
                <label for="locality">Localidad</label>
                <input type="text" name="locality">
                <label for="house_number">Numero de casa</label>
                <input type="number" name="house_number">
                <input class="button button-margin" type="submit" value="Añadir direción">
            </form>
            <?php
            if (isset($_SESSION['address']) && $_SESSION['address'] == 'complete' && $_SESSION['identity']['CUSTOMER_ID']) : ?>
                <strong class="alert_green">Dirección añadida correctamente</strong>
                <?php header("Location:" . base_url . "order/confirm"); ?>
            <?php elseif (isset($_SESSION['address']) && $_SESSION['address'] == 'not_validated') : ?>
                <strong class="alert_red">La dirección de envio no existe</strong>
            <?php elseif (isset($_SESSION['address']) && $_SESSION['address'] == 'failed') : ?>
                <strong class="alert_red">Debes iniciar sesión antes de añadir una dirección</strong>
                <a href="<?= base_url ?>auth/login">Iniciar sesión</a>
            <?php endif; ?>
            <?php //Utils::deleteSession('register'); 
            ?>
        </div>
        <div class="d-flex flex-column api-info">
            <div class="form-container">
                <div>
                    <p>
                        La dirección de envio no puede ser cualquiera, la aplicación solo considerará
                        válidas las direcciónes que se encuentran dentro de la api que esta consultando.
                        <br>
                        <br>
                        Para completar el formulario de direccion de envio pincha en el enlace que te llevará
                        a la API y elige una de las direcciónes disponibles ejemplo:
                        <br>
                        [country] => España
                        [province] => Madrid
                        [population] => Madrid
                        [zip_code] => 28001
                        [locality] => Calle Gran Vía 15, Edificio Sol
                        [house_number] => 15
                        <br>
                        <br>

                    </p>
                    <a target="blanck" href="http://185.77.96.216:8083">Enlace a la API</a>
                </div>
                <!-- <a id="buyButton" class="button" href="<?= base_url ?>payment/paymentMethod">Continuar compra</a> -->
            </div>
        </div>
    </div>
</div>