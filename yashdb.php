<?php
// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "yashdb";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} 
echo "Connected successfully!<br>";

/* -------------------------
   CREATE (INSERT)
-------------------------- */

// Insert multiple rows
$sql = "INSERT INTO user (name, email) VALUES
       ('kiran', 'kiran@examplemail.com'),
       ('sam', 'sam@examplemail.com')";

if ($conn->query($sql) === TRUE) {
    echo "New records inserted!<br>";
} else {
    echo "INSERT ERROR: " . $conn->error . "<br>";
}

/* -------------------------
   READ (SELECT)
-------------------------- */

$sql = "SELECT * FROM user WHERE id = 1";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "ID: " . $row["id"] . " - Name: " . $row["name"] . 
             " - Email: " . $row["email"] . "<br>";
    }
} else {
    echo "No result<br>";
}

/* -------------------------
   UPDATE
-------------------------- */

$new_email = "abc@example1.com";
$sql = "UPDATE user SET email='$new_email' WHERE id = 1";

if ($conn->query($sql) === TRUE) {
    echo "Record updated successfully!<br>";
} else {
    echo "UPDATE ERROR: " . $conn->error . "<br>";
}

/* -------------------------
   DELETE
-------------------------- */

$sql = "DELETE FROM user WHERE id = 1";

if ($conn->query($sql) === TRUE) {
    echo "Record deleted!<br>";
} else {
    echo "DELETE ERROR: " . $conn->error . "<br>";
}

$conn->close();
?>
