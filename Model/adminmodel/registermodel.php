<?php

require_once "../../database/db.php";

class model {

    private $conn;

    public function __construct() {
        $db = new db();
        $this->conn = $db->connect();
    }

    public function register($name, $email, $phone, $password, $role) {

        $sql = "Insert into users (`full_name`, `email`, `phone`, `password`, `role`)
              values (?, ?, ?, ?, ?)";

        $stat = $this->conn->prepare($sql);

        $passhash = password_hash($password, PASSWORD_DEFAULT);

        $stat->bind_param("sssss",$name,$email, $phone,$passhash, $role);

        if ($stat->execute()) {
            $stat->close();
            return true;
       
        }
        $stat->close();
        return false;
  
    }
    public function checkEmail($email) {

        $sql = "Select * from users where email = ?";

        $stat = $this->conn->prepare($sql);
        $stat->bind_param("s", $email);
        $stat->execute();

        $result = $stat->get_result();

        if ($result->num_rows > 0) {
            $stat->close();
            return true;
        }
        $stat->close();
        return false;
    }
    public function loginCheck($email, $password) {

    $sql = "Select * from users where email = ?";

    $stat = $this->conn->prepare($sql);
    $stat->bind_param("s", $email);
    $stat->execute();

    $result = $stat->get_result();

    if ($result->num_rows > 0) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user["password"])) {

            $role = $user["role"];

            $stat->close();

            return $role;
        }
    }

    $stat->close();

    return false;
}
}

?>