<?php
class AddressRepository implements IAddressRepository
{
    private $db;

    public function __construct(Connection $db)
    {
        $this->db = $db->connect();
    }

    public function save($address, $user_id)
    {
        try {
            $sql = "INSERT INTO addresses (user_id, country, province, population, zip_code, locality, house_number)
            VALUES (:user_id, :country, :province, :population, :zip_code, :locality, :house_number)";

            $stmt = $this->db->prepare($sql);

            $country = $address->getCountry();
            $province = $address->getProvince();
            $population = $address->getPopulation();
            $zip_code = $address->getZipCode();
            $locality = $address->getLocality();
            $house_number = $address->getHouseNumber();
            echo $country;
            echo $province;
            echo $population;
            echo $zip_code;
            echo $locality;
            echo $house_number;

            $stmt->bindParam(':user_id', $user_id, PDO::PARAM_STR);
            $stmt->bindParam(':country', $country, PDO::PARAM_STR);
            $stmt->bindParam(':province', $province, PDO::PARAM_STR);
            $stmt->bindParam(':population', $population, PDO::PARAM_STR);
            $stmt->bindParam(':zip_code', $zip_code, PDO::PARAM_STR);
            $stmt->bindParam(':locality', $locality, PDO::PARAM_STR);
            $stmt->bindParam(':house_number', $house_number, PDO::PARAM_STR);

            $stmt->execute();
            return true;
        } catch (PDOException $e) {
            return $e;
        }
    }

    public function update($id)
    {
        try {

        } catch (PDOException $e) {
            return false;
        }
    }

    public function findAddressByUserId($user_id)
    {
        try {
            $sql = "SELECT * FROM ADDRESSES WHERE USER_ID = :user_id";
            $stmt = $this->db->prepare($sql);

            $stmt->bindParam(':user_id', $user_id, PDO::PARAM_STR);
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $result;
        } catch (PDOException $e) {
            return false;
        }
    }
}
