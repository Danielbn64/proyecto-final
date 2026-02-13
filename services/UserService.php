<?php

//require_once 'repository/UserRepository.php';

class UserService
{
    private $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function login($user)
    {
        return $this->userRepository->login($user);
    }

    public function getUserById($id)
    {
        return $this->userRepository->findById($id);
    }

    public function addCustomerId($user_id, $customer_id){
        return $this->userRepository->addCustomerId($user_id, $customer_id);
    }

    public function createUser($user)
    {
        $result = $this->userRepository->save($user);
        return $result;
    }

    public function deleteUser($user){
        $result = $this->userRepository->delete($user);
        return $result;
    }

    public function updateUser($user_id, $user){
        $result = $this->userRepository->update($user_id, $user);
        return $result;
    }
}
