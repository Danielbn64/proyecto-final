<?php require_once 'views/layout/header.php'; ?>
<?php require_once 'views/includes/strip.php'; ?>
<h1 class=title>Crear nueva categoria</h1>
<div class="container spacing">
    <form action="<?= base_url ?>category/save" method="POST">
        <label for="name">Nombre</label>
        <input type="text" name="name" required />
        <input class="button" type="submit" value="Guardar" />
    </form>
</div>