<?php

interface IAddressRepository
{
    public function save($address, $user_id);

    public function update($id);

    public function findAddressByUserId($user_id);
}
