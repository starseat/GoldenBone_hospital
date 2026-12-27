<?php
// 공지사항 목록 : 삭제되지 않은 글(deleted_at IS NULL)만 조회
// 결과 : $notice_total(총 게시글 수), $notice_pinned(상단 고정), $notice_posts(본문 목록),
//        $notice_page, $notice_pages(전체 페이지 수)
require_once __DIR__ . '/db_conn.php';

const NOTICE_PER_PAGE = 10;   // 한 페이지 글 수
const NOTICE_PINNED_MAX = 5;  // 상단 고정 수
const NOTICE_PAGE_BLOCK = 10; // 페이지 번호 표시 수

try {
    mysqli_set_charset($conn, 'utf8mb4');

    $row = mysqli_fetch_assoc(mysqli_query($conn, 'SELECT COUNT(*) AS cnt FROM notice WHERE deleted_at IS NULL'));
    $notice_total = (int) $row['cnt'];
    $notice_pages = max((int) ceil($notice_total / NOTICE_PER_PAGE), 1);
    $notice_page = min(max((int) ($_GET['page'] ?? 1), 1), $notice_pages);
    $offset = ($notice_page - 1) * NOTICE_PER_PAGE;

    $notice_pinned = mysqli_fetch_all(mysqli_query($conn,
        "SELECT seq, title, created_at FROM notice WHERE deleted_at IS NULL AND marked = '1'
         ORDER BY created_at DESC, seq DESC LIMIT " . NOTICE_PINNED_MAX), MYSQLI_ASSOC);

    $notice_posts = mysqli_fetch_all(mysqli_query($conn,
        'SELECT seq, title, created_at FROM notice WHERE deleted_at IS NULL
         ORDER BY created_at DESC, seq DESC LIMIT ' . $offset . ', ' . NOTICE_PER_PAGE), MYSQLI_ASSOC);
} catch (mysqli_sql_exception $e) {
    db_error($e);
}
