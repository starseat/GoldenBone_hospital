<?php
// 공지 삭제 : 로그인한 경우만. 행은 남기고 deleted_at 에 삭제 일시를 기록
require __DIR__ . '/login_check.php';
require __DIR__ . '/db_conn.php';

$seq = (int) ($_POST['seq'] ?? 0);
$page = max((int) ($_POST['page'] ?? 1), 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $seq > 0) {
    try {
        $stmt = mysqli_prepare($conn, 'UPDATE notice SET deleted_at = NOW() WHERE seq = ? AND deleted_at IS NULL');
        mysqli_stmt_bind_param($stmt, 'i', $seq);
        mysqli_stmt_execute($stmt);
    } catch (mysqli_sql_exception $e) {
        db_error($e);
    }
}

// 보던 페이지의 목록을 새로 불러옴
header('Location: /admin/notice.php?page=' . $page);
