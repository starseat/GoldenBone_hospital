<?php

// 로그인이 필요한 페이지의 맨 위(화면 출력 전)에서 include
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

header('Content-Type: text/html; charset=UTF-8');

//var_dump($_SESSION['is_login']);
if (!isset($_SESSION['is_login']) || empty($_SESSION['is_login'])) {
    echo ("<script>alert('로그인정보가 없습니다.');</script>");
    echo ('<meta http-equiv="refresh" content="0; url=/index.php" />');
    exit;
} else if ($_SESSION['is_login'] != 1) {
    echo ("<script>alert('로그인이 필요합니다.');</script>");
    echo ('<meta http-equiv="refresh" content="0; url=/index.php" />');
    exit;
}

?>