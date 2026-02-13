<?php
require_once 'entity/Address.php';
require_once 'validation/validation.php';
require_once 'auth/auth.php';

class OrderController
{
    private $addressService;

    public function __construct(AddressService $addressService)
    {
        $this->addressService = $addressService;
    }

    public function orderForm()
    {
        Auth::isIdentity();
        require_once("views/order/order_form.php");
    }

    public function orderConfirmed()
    {
        Auth::isIdentity();
        require_once("views/order/confirmed.php");
    }

    public function findUserAddress()
    {
        $user_id = $_SESSION['identity']['ID'] ?? null;
        $result = $this->addressService->findAddressByUserId($user_id);
        if (is_array($result) && !empty($result)) {
            header('Location:' . base_url . 'order/confirm');
        } else {
            header('Location:' . base_url . 'order/orderForm');
        }
    }

    public function confirm()
    {
        Auth::isIdentity();
        $customerId = $_SESSION['identity']['CUSTOMER_ID'] ?? null;
        if ($customerId) {
            $user_id = $_SESSION['identity']['ID'] ?? null;
            $addresses = $this->addressService->findAddressByUserId($user_id) ?? [];
            unset($_SESSION['address']);
            require_once("views/order/confirm.php");
        } else {
            require_once("views/order/payment_method.php");
        }
    }

    public function getAddresses()
    {
        $apiUrl = 'http://69.62.109.92:8080/';
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        if (curl_errno($ch)) {
            curl_close($ch);
            return "Error en la solicitud: " . curl_error($ch);
        } else {
            $data = json_decode($response, true);
            return $data;
        }
    }

    public function addAddress()
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }


        $user_id = $_SESSION['identity']['ID'] ?? null;
        if (isset($_POST)) {
            $country = isset($_POST['country']) ? $_POST['country'] : false;
            $zip_code = isset($_POST['zip_code']) ? $_POST['zip_code'] : false;
            $locality = isset($_POST['locality']) ? $_POST['locality'] : false;
            $province = isset($_POST['province']) ? $_POST['province'] : false;
            $house_number = isset($_POST['house_number']) ? $_POST['house_number'] : false;
            $population = isset($_POST['population']) ? $_POST['population'] : false;

            $addresses = $this->getAddresses();
            $addressData = array(
                "country" => $country,
                "province" => $province,
                "population" => $population,
                "zip_code" => $zip_code,
                "locality" => $locality,
                "house_number" => $house_number
            );

            $validation = new Validation();
            $address = new Address();
            $address->setCountry($country);
            $address->setProvince($province);
            $address->setZipCode($zip_code);
            $address->setHouseNumber($house_number);
            $address->setPopulation($population);
            $address->setLocality($locality);
            $validated = $validation->validationAddress($addresses, $addressData);
            if ($validated) {
                $result = $this->addressService->createAddress($address, $user_id);
                if ($result == true) {
                    $_SESSION['address'] = "complete";
                    //echo "<script  type='text/javascript'>location.reload()</script>";
                    header('Location:' . base_url . 'payment/paymentMethod');
                } else {
                    $_SESSION['address'] = "failed";
                    echo "<script  type='text/javascript'>location.reload()</script>";
                    header('Location:' . base_url . 'order/orderForm');
                }
            } else {
                echo "<script  type='text/javascript'>location.reload()</script>";
                $_SESSION['address'] = "not_validated";
                header('Location:' . base_url . 'order/orderForm');
            }
        }
    }
}
