<?php require_once 'views/layout/header.php'; ?>
<?php require_once 'views/includes/strip.php'; ?>
<div class="central">
    <h1 class="title">Ingresar</h1>
    <div class="form-container">
        <form action="<?= base_url ?>auth/signIn" method="post">
            <label for="email">Email</label>
            <input type="email" name="email" />
            <label for="password">Contraseña</label>
            <input type="password" name="password" />
            <input class="button button-submit" type="submit" value="Enviar" />
            <?php if(isset($_SESSION['error_login']) && $_SESSION['error_login'] == "true") : ?>
                <span>Indentificación fallida</span>
            <?php endif ?>
        </form>
    </div>
    <a class="button" href="<?= base_url ?>user/register">
        Registrarse
    </a>
</div>