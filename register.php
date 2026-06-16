<?php

include "db.php";

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

$check =
$conn->prepare(
"SELECT id FROM users WHERE email=?"
);

$check->bind_param(
"s",
$email
);

$check->execute();

$result =
$check->get_result();

if($result->num_rows > 0){

echo "Email already exists";
exit();

}

$hashedPassword =
password_hash(
$password,
PASSWORD_DEFAULT
);

$stmt =
$conn->prepare(
"INSERT INTO users(name,email,password)
VALUES(?,?,?)"
);

$stmt->bind_param(
"sss",
$name,
$email,
$hashedPassword
);

$stmt->execute();

header("Location: login.php");

?>