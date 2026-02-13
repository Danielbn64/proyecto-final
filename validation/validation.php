<?php

class Validation
{
    public function validationName($name)
    {
        if (!empty($name) && !is_numeric($name) && !preg_match("/[0-9]/", $name)) {
            return true;
        } else {
            return false;
        }
    }

    public function validationSurnames($surnames)
    {
        if (!empty($surnames) && !is_numeric($surnames) && !preg_match("/[0-9]/", $surnames)) {
            return true;
        } else {
            return false;
        }
    }

    public function validationEmail($email)
    {
        if (!empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return true;
        } else {
            return false;
        }
    }

    public function validationPassword($password)
    {
        $validation_password = false;
        if (strpos($password, " ")) {
            $validation_password = false;
        } else {
            $validation_password = true;
        }
        
        if (preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/', $password)  && strlen($password) >= 6) {

            $validation_password = true;
        } else {

            $validation_password = false;
        }

        if (!$validation_password) {
            return false;
        } else {
            return true;
        }
        return $validation_password;
    }

    public function validationAddress($addresses, $addressData)
    {
        $validation_address = false;
        foreach ($addresses["addresses"] as $address) {
            if (
                $address["country"] == $addressData["country"] &&
                $address["province"] == $addressData["province"] &&
                $address["population"] == $addressData["population"] &&
                $address["zip_code"] == $addressData["zip_code"] &&
                $address["locality"] == $addressData["locality"] &&
                $address["house_number"] == $addressData["house_number"]
            ) {
                $validation_address = true;
                break;
            }
        }
        if ($validation_address) {
            return $validation_address;
        } else {
            return $validation_address;
        }
    }
}
