<?php

class ApplicationModel{

    private $conn;

    public function __construct($connection){

        $this->conn = $connection;

    }

    public function getApplications(){

        $query = "SELECT * FROM applications";

        return $this->conn->query($query);
    }

}

?>