<?php
$host = "127.0.0.1";
$port = "5504";
$dbname = "training";
$user = "root";
$password = "ti123@";

$conn_string = "host={$host} port={$port} dbname={$dbname} user={$user} password={$password}";

// 연결 시도
$conn = new mysqli($host, $user, $password, $dbname, $port);

$username = $_POST['username'];
$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

$sql = "INSERT INTO users (username, name, email, password) VALUES ('$username', '$name', '$email', '$password')";
if ($conn->query($sql) === TRUE) {
    echo "회원가입이 완료되었습니다.";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>