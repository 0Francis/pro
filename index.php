<?php
echo "Today is " .date("l, F j, Y");
echo "<br>";
echo "The time is " .date("h:i:sa");
echo "<br>";
echo "The current Unix timestamp is " .time();
echo "<br>";
echo "The current script name is " .$_SERVER['PHP_SELF'];
echo "<br>";

    $servername = "localhost";
    $username = "root";
    $password = "123456";   
    $dbname = "pro";

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    echo "Connected successfully";
?>