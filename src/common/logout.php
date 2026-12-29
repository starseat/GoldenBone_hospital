<?php

session_start();

include(__DIR__ . '/common.php');

header('Content-Type: text/html; charset=UTF-8');

$_SESSION['is_login'] = 0;

session_unset();
session_destroy();

// echo json_encode(1, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE);

// 알림을 전달할 새 세션
session_start();
session_regenerate_id(true);
redirectWithAlert(returnPage(), '로그아웃되었습니다.');

?>