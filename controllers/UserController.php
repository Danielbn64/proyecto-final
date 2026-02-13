<?php

require_once 'entity/User.php';
require_once 'validation/validation.php';

class UserController
{
    private $userService;
    private $addressService;
    private $productService;

    public function __construct(
        UserService $userService,
        AddressService $addressService,
        ProductService  $productService
    ) {
        $this->userService = $userService;
        $this->addressService = $addressService;
        $this->productService = $productService;
    }

    public function register()
    {
        $edit = false;
        require_once("views/user/register.php");
    }

    public function account()
    {
        $user_id = $_SESSION['identity']['ID'] ?? null;
        if ($user_id) {
            $addresses = $this->addressService->findAddressByUserId($user_id) ?? [];
            require_once("views/user/account.php");
        } else {
            header('Location:' . base_url . 'auth/login');
        }
    }

    public function updateAccount()
    {
        $userData = $_SESSION['identity'];
        $edit = true;
        require_once('views/user/register.php');
    }

    public function createAccount()
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION['errors'] = [];
        $_SESSION['old_data'] = $_POST;
        $_SESSION['form_submitted'] = true;

        if (isset($_POST)) {
            $validation = new Validation();
            if (!$validation->validationName($_POST['name'])) {
                $_SESSION['errors']['name'] = "El nombre no es válido";
            }

            if (!$validation->validationSurnames($_POST['surnames'])) {
                $_SESSION['errors']['surnames'] = "Los apellidos no son válidos";
            }

            if (!$validation->validationEmail($_POST['email'])) {
                $_SESSION['errors']['email'] = "El correo no es valido";
            }

            if (!$validation->validationPassword($_POST['password'])) {
                $_SESSION['errors']['password'] = "La contraseña debe tener mínimo 6 caracteres, una letra minúscula, una letra mayúscula y un número, sin espacios en blanco.";
            }

            if (empty($_SESSION['errors'])) {
                $user = new User();
                $user->setName($_POST['name']);
                $user->setSurnames($_POST['surnames']);
                $user->setEmail($_POST['email']);
                $user->setPassword($_POST['password']);
                $user->setRole("user");
                $user->setImage("placeholder.jpeg");
                $result = $this->userService->createUser($user);
                if ($result) {
                    $_SESSION['register'] = "complete";
                    unset($_SESSION['old_data']);
                    unset($_SESSION['form_submitted']);
                } else {
                    $_SESSION['register'] = "failed";
                }
            } else {
                $_SESSION['register'] = "failed";
            }
        }

        session_write_close();
        header('Location:' . base_url . 'user/register');
    }

    public function deleteAccount()
    {
        $user_id = $_SESSION['identity']['ID'];
        $result = $this->userService->deleteUser($user_id);
        if ($result) {
            if (isset($_SESSION['identity'])) {
                unset($_SESSION['identity']);
            }
            header("Location:" . base_url . 'auth/login');
        } else {
            header("Location:" . base_url . 'user/account');
        }
    }


    public function saveUpdate()
    {
         if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION['errors'] = [];
        $_SESSION['old_data'] = $_POST;
        $_SESSION['form_submitted'] = true;

        if (isset($_POST)) {
            $validation = new Validation();
            if (!$validation->validationName($_POST['name'])) {
                $_SESSION['errors']['name'] = "El nombre no es válido";
            }

            if (!$validation->validationSurnames($_POST['surnames'])) {
                $_SESSION['errors']['surnames'] = "Los apellidos no son válidos";
            }

            if (!$validation->validationEmail($_POST['email'])) {
                $_SESSION['errors']['email'] = "El correo no es valido";
            }

            if (!$validation->validationPassword($_POST['password'])) {
                $_SESSION['errors']['password'] = "La contraseña debe tener minimo 6 caracteres una letra mayuscula y un numero sin espacios en blanco";
            }

            if (empty($_SESSION['errors'])) {
                $user = new User();
                $user->setName($_POST['name']);
                $user->setSurnames($_POST['surnames']);
                $user->setEmail($_POST['email']);
                $user->setPassword($_POST['password']);
                $user->setRole("user");
                $user->setImage("placeholder.jpeg");
                $result = $this->userService-> updateUser($_SESSION["identity"]["ID"], $user);
                if ($result) {
                    $_SESSION['register'] = "complete";

                    unset($_SESSION['old_data']);
                    unset($_SESSION['form_submitted']);
                    unset($_SESSION['identity']);
                    session_write_close();
                    header("Location:" . base_url . 'auth/login');
                } else {
                    $_SESSION['register'] = "failed";
                }
            } else {
                $_SESSION['register'] = "failed";
            }
        }
    }

    function savePurchasedProducts()
    {
        $user_id = $_SESSION['identity']['ID'] ?? null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = file_get_contents("php://input");
            $products = json_decode($data);
            $result = $this->productService->saveProducts($user_id, $products);
            $_SESSION['saved'] = $result;
            echo json_encode(['status' => 'success', 'result' => $result]);
            exit;
        }
    }
}
