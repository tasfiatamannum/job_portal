<?php

class JobModel{

    private $conn;

    public function __construct($connection){

        $this->conn = $connection;

    }

    public function getJobs($id){

        $stmt = $this->conn->prepare(
        "SELECT * FROM jobs
         WHERE employer_id=?"
        );

        $stmt->bind_param("i", $id);

        $stmt->execute();

        return $stmt->get_result();
    }

}

?>