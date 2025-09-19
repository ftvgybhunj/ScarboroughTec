<?php


$name = $_POST["name"];
$message = $_POST["message"];
$priority = filter_input(INPUT_POST, "priority", FILTER_VALIDATE_INT);
$type = filter_input(INPUT_POST, "type", FILTER_VALIDATE_INT);
$terms = filter_input(INPUT_POST, "terms", FILTER_VALIDATE_BOOL);

if ( ! $terms) {
    echo("Terms must be accepted.");
    header( "refresh:3;url=index.html" );
    die (" You will be redirected in about 3 secs. If not, please click <a href=index.html>here</a>.");
}


$host = "localhost";
$dbname = "message_db";
$username = "root";
$password = "";

$conn = mysqli_connect(hostname: $host,
                        username: $username,
                        password: $password,
                        database: $dbname);

if (mysqli_connect_errno()) {
    die("Connection error: " . mysqli_connect_error());
}

$sql = "INSERT INTO message (name, body, priority, type)
        VALUES (?, ?, ?, ?)";


#VALUES ('$name', '$message', $priority, $type)


$stmt = mysqli_stmt_init($conn);

if ( ! mysqli_stmt_prepare($stmt, $sql)) {
    die(mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "ssii",
                        $name,
                        $message,
                        $priority,
                        $type);

mysqli_stmt_execute($stmt);

echo "Record saved.";

header( "refresh:3;url=index.html" );
echo ' You will be redirected in about 3 seconds. If not, please click <a href="index.html">here</a>.';

#echo "Connection successful";

#var_dump($name, $message, $priority, $type, $terms);

#print_r($_POST);