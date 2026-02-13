<?php
require_once __DIR__ . '/../container.php';
require_once 'auth/auth.php';

class PaymentController
{
    private $userService;
    private $addressService;

    public function __construct(UserService $userService, AddressService $addressService)
    {
        $this->userService = $userService;
        $this->addressService = $addressService;
    }

    public function paymentMethod()
    {
        require_once 'auth/auth.php';
        Auth::isIdentity();
        $customerId = $_SESSION['identity']['CUSTOMER_ID'];
        if (!$customerId) {
            require_once("views/order/payment_method.php");
        } else {
            header('Location:' . base_url . 'payment/confirm');
        }
    }


    public function confirm()
    {
        Auth::isIdentity();
        $user_id = $_SESSION['identity']['ID'] ?? null;
        $addresses = $this->addressService->findAddressByUserId($user_id) ?? [];
        require_once("views/order/confirm.php");
    }

    public function paymentForm()
    {
        require_once 'auth/auth.php';
        Auth::isIdentity();
        require_once("views/order/payment_form.php");
    }

    public function addCreditCard($token)
    {
        require_once __DIR__ . '../../vendor/autoload.php';
        $dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
        $dotenv->load();
        \Stripe\Stripe::setApiKey($_ENV['PRIVATE_KEY']);
        $customerId = $_SESSION['identity']['CUSTOMER_ID'];
        try {
            if (!$customerId) {
                $customer = \Stripe\Customer::create([
                    'name' => 'Cliente de prueba',
                    'email' => 'cliente.prueba@example.com',
                ]);

                $result = $this->userService->addCustomerId($customer->id, $_SESSION['identity']['ID'] ?? null);
                if ($result) {
                    $paymentMethod = \Stripe\PaymentMethod::create([
                        'type' => 'card',
                        'card' => ['token' => $token]
                    ]);

                    $paymentMethod->attach(['customer' => $customer->id]);
                    \Stripe\Customer::update($customer->id, [
                        'invoice_settings' => ['default_payment_method' => $paymentMethod->id]
                    ]);
                    $_SESSION['identity']['CUSTOMER_ID'] = $customer->id;
                } else {
                    header('Content-Type: application/json');
                    echo json_encode([
                        'status' => 'error',
                        'message' => "error al crear nuevo cliente de stripe, no se modifico ningun registro en la tabla users:  . $result"
                    ]);
                    exit();
                }
            }
            header('Content-Type: application/json');
            echo json_encode(['status' => 'success', 'customer_id' => $customer->id, 'token' => $token, 'redirection' => base_url . 'order/orderConfirmed']);
            exit();
        } catch (\Stripe\Exception\ApiErrorException $e) {
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }

    public function getCreditCard()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = file_get_contents("php://input");
            $token = json_decode($data, true);
            if (isset($token['token'])) {
                $this->addCreditCard($token['token']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'token no proporcionado']);
            }
        }
    }

    public function getPaymentMethod()
    {
        require_once __DIR__ . '../../vendor/autoload.php';
        $dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
        $dotenv->load();
        \Stripe\Stripe::setApiKey($_ENV['PRIVATE_KEY']);
        $customerId = $_SESSION['identity']['CUSTOMER_ID'];

        if (!$customerId) {
            echo json_encode([
                'status' => 'error',
                'message' => 'No se encontró un cliente en Stripe.'
            ]);
            return;
        }

        try {
            $paymentMethods = \Stripe\PaymentMethod::all([
                'customer' => $customerId,
                'type' => 'card'
            ]);

            if (count($paymentMethods->data) === 0) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'No hay tarjetas asociadas a este cliente.'
                ]);
                return;
            }
            $card = $paymentMethods->data[0]->card;
            header('Content-type: application/json');
            echo json_encode([
                'status' => 'success',
                'card' => [
                    'brand' => $card->brand,
                    'last4' => $card->last4,
                    'exp_month' => $card->exp_month,
                    'exp_year' => $card->exp_year
                ]
            ]);
            exit;
        } catch (\Stripe\Exception\ApiConnectionException $e) {
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }
}
