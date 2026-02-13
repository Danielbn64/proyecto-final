<?php

//require_once 'repository/AddressRepository.php';

class AddressService
{
    private $addressRepository;

    public function __construct(AddressRepository $addressRepository)
    {
        $this->addressRepository = $addressRepository;
    }

    public function createAddress($address, $user_id){
        return $this->addressRepository->save($address, $user_id);
    }

    public function findAddressByUserId($user_id){
        return $this->addressRepository->findAddressByUserId($user_id);
    }

    public function updateAddress($id){
        return $this->addressRepository->update($id);
    }
}
