<?php

class Auth
{
	public static function deleteSession($name)
	{
		if (isset($_SESSION[$name])) {
			$_SESSION[$name] = null;
			unset($_SESSION[$name]);
		}

		return $name;
	}

	public static function isIdentity()
	{
		if (!isset($_SESSION['identity'])) {
			header("Location:" . base_url . "auth/login");
		} else {
			return true;
		}
	}
}
