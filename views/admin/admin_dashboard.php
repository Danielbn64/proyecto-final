<?php require_once 'views/layout/header.php'; ?>
<?php require_once 'views/includes/strip.php'; ?>
<div class="container flex-row">
    <h1>Panel de administrador</h1>
    <div class="dashboard d-flex flex-row">
        <ul class="option-list d-flex flex-row ">
            <li><a href="<?= base_url ?>category/categoryManage">* Listado de categorias</a></li>
            <li><a href="<?= base_url ?>stock/stockManagment">* Listado de productos</a></li>
        </ul>
    </div>
</div>