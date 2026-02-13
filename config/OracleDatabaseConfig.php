<?php

class Connection
{
    private $host = "localhost";
    private $port = "1521";
    private $sid = "XE";
    private $username = "HR";
    private $password = "daniel123164";
    private $connection;

    public function connect()
    {
        try {
            $dsn = "oci:dbname=(DESCRIPTION = 
                    (ADDRESS = (PROTOCOL = TCP)(HOST = {$this->host})
                    (PORT = {$this->port}))
                    (CONNECT_DATA = (SERVER = DEDICATED)
                    (SERVICE_NAME = {$this->sid})
                    )
                    )";
            $this->connection = new PDO($dsn, $this->username, $this->password);
            $this->connection->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );
            return $this->connection;
        } catch (PDOException $e) {
            echo "Error al conectar a base de datos: " . $e->getMessage();
            $this->connection = null;
        }
    }
    public function getConnection()
    {
        return $this->connection;
    }

    public function close()
    {
        $this->connection = null;
        echo "Conexión cerrada.";
    }
}
