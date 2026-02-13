<?php
class Address{
    private $id;
    private $user_id;
    private $country;
    private $province;
    private $population;
    private $zip_code;
    private $locality;
    private $house_number;

    public function getId(){
        return $this->id;
    }

    public function setId($id){
        $this->id = $id;
    }

    public function getUserId(){
        return $this->user_id;
    }

    
    public function setUserId($user_id){
        $this->user_id = $user_id;
    }

    public function getCountry(){
        return $this->country;
    }

    public function setCountry($country){
        $this->country = $country;
    }

    public function getProvince(){
        return $this->province;
    }

    public function setProvince($province){
        $this->province = $province;
    }

    public function getPopulation(){
        return $this->population;
    }

    public function setPopulation($population){
        $this->population = $population;
    }

    public function getZipCode(){
        return $this->zip_code;
    }

    public function setZipCode($zip_code){
        $this->zip_code = $zip_code;
    }

    public function getLocality(){
        return $this->locality;
    }

    public function setLocality($locality){
        $this->locality = $locality;
    }

    public function getHouseNumber(){
        return $this->house_number;
    }

    public function setHouseNumber($house_number){
        $this->house_number = $house_number;
    }
} 