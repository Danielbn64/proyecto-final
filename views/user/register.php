<?php require_once 'views/layout/header.php'; ?>
<?php
if (session_status() == PHP_SESSION_NONE) {
	session_start();

	$showErrors = isset($_SESSION['form_submitted']) && $_SESSION['form_submitted'];
}
?>
<?php
if ($edit == true) {
	$actionUrl = base_url . "user/saveUpdate";
} else {
	$actionUrl = base_url . "user/createAccount";
}
?>
<?php require_once 'views/includes/strip.php'; ?>
<div class="central">
	<h1 class=title>Registrarse</h1>
	<div class="form-container">
		<?php
		if (isset($_SESSION['register']) && $_SESSION['register'] == 'complete') : ?>
			<strong class="alert_green">Registro completado correctamente</strong>
		<?php elseif (isset($_SESSION['register']) && $_SESSION['register'] == 'failed') : ?>
			<strong class="alert_red">Registro fallido, introduce bien los datos</strong>
		<?php endif; ?>

		<form action="<?= $actionUrl ?>" method="POST">
			<label for="name">Nombre</label>
			<input type="text" name="name" value="<?= isset($userData) ? $userData["NAME"] : "" ?>" />
			<?php if (isset($_SESSION['errors']['name'])) : ?>
				<span style="color: red;"><?= $_SESSION['errors']['name'] ?></span>
			<?php endif ?>

			<label for="surnames">Apellidos</label>
			<input type="text" name="surnames" value="<?= isset($userData) ? $userData["SURNAMES"] : "" ?>" />
			<?php if (isset($_SESSION['errors']['surnames'])) : ?>
				<span style="color: red;"><?= $_SESSION['errors']['surnames'] ?></span>
			<?php endif ?>

			<label for="email">Email</label>
			<input type="email" name="email" value="<?= isset($userData) ? $userData["EMAIL"] : "" ?>" />
			<?php if (isset($_SESSION['errors']['email'])) : ?>
				<span style="color: red;"><?= $_SESSION['errors']['email'] ?></span>
			<?php endif ?>

			<label for="password">Contraseña</label>
			<input type="password" name="password" required />
			<?php if (isset($_SESSION['errors']['password'])) : ?>
				<span style="color: red;"><?= $_SESSION['errors']['password'] ?></span>
			<?php endif ?>
			<input class="button button-margin" type="submit" value="Registrarse" />
		</form>
	</div>
	<?php
	unset($_SESSION['errors']);
	unset($_SESSION['old_data']);
	unset($_SESSION['register']);
	unset($_SESSION['form_submitted']);
	?>