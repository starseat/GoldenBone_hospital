<?php
// 보기 화면 공통 : ?seq= 의 삭제되지 않은 글을 $notice 에 담음. 없으면 $notice = null
require_once __DIR__ . '/db_conn.php';
require_once __DIR__ . '/html_clean.php';

$notice = null;
$seq = (int) ($_GET['seq'] ?? 0);
if ($seq > 0) {
    try {
        mysqli_set_charset($conn, 'utf8mb4');
        $stmt = mysqli_prepare($conn, 'SELECT seq, title, marked, content, created_at FROM notice WHERE seq = ? AND deleted_at IS NULL');
        mysqli_stmt_bind_param($stmt, 'i', $seq);
        mysqli_stmt_execute($stmt);
        $notice = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    } catch (mysqli_sql_exception $e) {
        db_error($e);
    }
}
