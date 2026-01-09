<?php
    function connectToDatabase() {
        define("DB_HOST", "localhost");
        define("DB_USER", "root");
        define("DB_PASS", "");
        define("DB_NAME", "odms");

        // Create a database connection
        $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        // Check the connection
        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        } 

        return $conn;
    }

?>