<?php require_once 'views/layout/navbar.php'; ?>
<div class="container user-info-container">
    <h1 class="title">Cuenta</h1>
    <div class="account-info d-flex flex-direction-column justify-content-evently">
        <div>
            <h3 class="p-2">Datos de tu cuenta</h3>
            <p class="p-2">Nombre: <?= $_SESSION["identity"]["NAME"] ?></p>
            <p class="p-2">Apellidos: <?= $_SESSION["identity"]["SURNAMES"] ?></p>
            <p class="p-2">Correo electrónico: <?= $_SESSION["identity"]["EMAIL"] ?></p>
            <div class="d-flex m-2">
                <a class="button account-button" href="<?= base_url ?>user/deleteAccount">
                    Borrar datos de cuenta
                </a>
                <a class="button account-button" href="<?= base_url ?>user/updateAccount">
                    Editar datos de cuenta
                </a>
            </div>
            <hr>
            </hr>
            <h3 class="p-2">Direcciones de envio</h3>
            <?php 
            ?>
            <?php foreach ($addresses as $address): ?>
                <label id="labelAddresses" class="custom-radio">
                    <input name="selected_address" type="radio">
                    <?= htmlspecialchars($address['LOCALITY']); ?>,
                    <?= htmlspecialchars($address['HOUSE_NUMBER']); ?>,
                    <?= htmlspecialchars($address['ZIP_CODE']); ?>,
                    <?= htmlspecialchars($address['POPULATION']); ?>,
                    <?= htmlspecialchars($address['PROVINCE']); ?>,
                    <?= htmlspecialchars($address['COUNTRY']); ?>
                </label>
            <?php endforeach; ?>
        </div>
    </div>
</div>