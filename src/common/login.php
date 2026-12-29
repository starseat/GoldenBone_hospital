<?php

session_start();

include('./db_conn.php');
include('./common.php');

header('Content-Type: text/html; charset=UTF-8');

$login_id = mysqli_real_escape_string($conn, $_POST['login_id'] ?? '');
$login_pw = mysqli_real_escape_string($conn, $_POST['login_pw'] ?? '');

$sql  = "SELECT ";
$sql .= "seq, user_id, name, member_type, password ";
$sql .= "FROM members ";
$sql .= "WHERE user_id = '" . $login_id . "'";

try {
    $result = mysqli_query($conn, $sql);
} catch (mysqli_sql_exception $e) {
    db_error($e);
}
$user_count = mysqli_num_rows($result);

if ($user_count == 0) {
    mysqli_close($conn);
    redirectWithAlert(returnPage(), '아이디가 존재하지 않습니다.');
}

$row = mysqli_fetch_array($result);
//$hashed_password = password_encrypt($login_pw);
$dbPassword = $row['password'];
if (password_matches($login_pw, $dbPassword) == 0) {
    mysqli_close($conn);
    redirectWithAlert(returnPage(), '비밀번호가 잘못되었습니다.');
}

// 세션 고정 공격 방지 : 로그인에 성공하면 세션 ID 를 새로 발급
session_regenerate_id(true);

$sessionSavedUserInfo = [
    'seq' => $row['seq'], 
    'user_id' => $row['user_id'],
    'name' => $row['name'],
    'member_type' => $row['member_type']
];

$_SESSION['login_user_info'] = serialize($sessionSavedUserInfo);
$_SESSION['is_login'] = 1;


$result->free();
mysqli_close($conn);

// 로그인에 성공하면 게시물 관리 목록으로 이동
redirectWithAlert('/admin/notice.php', $row['user_id'] . '님 환영합니다.');
?>
