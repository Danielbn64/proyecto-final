<?php

interface IUserRepository
{
    public function login($user);

    public function findById($id);

    public function save($user);

    public function update($user_id, $user);

    public function addCustomerId($user_id, $customer_id);

    public function delete($id);
}
