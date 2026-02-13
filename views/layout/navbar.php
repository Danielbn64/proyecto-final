<?php require_once 'views/layout/header.php'; ?>
<?php //if (!Utils::hideNavbar()) : 
?>
<span id="darkening"></span>
<span id="darkening_categories_deploy"></span>
<header class="header">
	<nav class="navigation">
		<?php //$categories = Utils::showCategories(); 
		?>
		<div class="menu">
			<div class="menu-left">
				</label>
				<div class="logo-container">
					<a href="<?= base_url ?>">
						<img class="logo-desktop" src="<?= base_url ?>assets/svgs/logo.svg" />
					</a>
					<a href="<?= base_url ?>">
						<img class="logo-mobile" src="<?= base_url ?>assets/svgs/logo-mobile.svg" />
					</a>
				</div>
				<div id="categories_menu" class="categories">
					<div class="menu-deploy-right">
					</div>
					<div class="home-button">
						<a href="<?= base_url ?>">Inicio</a>
					</div>
				</div>
			</div>
			<?php if (!isset($_SESSION['identity'])) : ?>
				<div class="menu-right">
					<div class="user">
						<a href="<?= base_url ?>auth/login">
							<?php
							require_once 'views/includes/in_icon.php';
							?>
						</a>
						<?php
						require_once "views/includes/cart_icon.php";
						?>
					</div>
				</div>
			<?php else : ?>
				<div class="menu-right">
					<div class=" user">
						<?php require_once "views/includes/in_icon.php"; ?>
						<?php require_once "views/includes/user_menu.php"; ?>
						<?php require_once "views/includes/cart_icon.php"; ?>
						<?php require_once "views/includes/cart_info.php"; ?>
						<script type="text/javascript" src="<?= base_url ?>assets/js/in_icon.js" defer="defer"></script>
						<script type="text/javascript" src="<?= base_url ?>assets/js/cart_icon.js" defer="defer"></script>
					</div>
				</div>
			<?php endif ?>
		</div>
	</nav>
</header>
<?php //endif 
?>
<!-- CONTENIDO CENTRAL -->
<div class="central">