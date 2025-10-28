<?php
$host = "127.0.0.1";
$port = "5504";
$dbname = "training";
$user = "root";
$password = "ti123@";

$conn_string = "host={$host} port={$port} dbname={$dbname} user={$user} password={$password}";

// 연결 시도
$conn = new mysqli($host, $user, $password, $dbname, $port);

// if ($conn->connect_error) {
//     die("데이터베이스 연결에 실패했습니다: " . $conn->connect_error);
// } else {
//     echo "데이터베이스에 성공적으로 연결되었습니다.";
// }

$id = $_POST['username'];
$password = $_POST['password'];

# ID / Password 로그인 검증
$user = $conn->query("SELECT * FROM users WHERE username = '$id' AND password = '$password'");

if ($user->num_rows > 0) {
    echo "<script>alert('로그인 성공! 게시판으로 이동합니다.'); window.location.href = 'board.html';</script>";
} else {
    echo "<script>alert('아이디 또는 비밀번호가 잘못되었습니다.'); window.location.href = 'login.html';</script>";
}
?>