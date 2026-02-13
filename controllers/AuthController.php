<?php
require_once 'entity/User.php';

class AuthController
{
    private $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function login()
    {
        require_once("views/user/login.php");
    }

    public function signIn()
    {
        if (isset($_POST)) {
            $user = new User();
            $user->setEmail($_POST['email']);
            $user->setPassword($_POST['password']);
            $identity = $this->userService->login($user);

            if (is_array($identity) && !empty($identity)) {
                $_SESSION['identity'] = $identity;
                header("Location:" . base_url);
            } else {
                $_SESSION['error_login'] = 'true';
                header("Location:" . base_url . 'auth/login');
            }
        }
    }

    public function signOut()
    {
        if (isset($_SESSION['identity'])) {
            unset($_SESSION['identity']);
            session_start();
            $_SESSION = [];
            session_destroy();
        }
        echo "<script  type='text/javascript'>location.reload()</script>";
        header("Location:" . base_url);
    }
}
