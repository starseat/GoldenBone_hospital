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

    // 검색어가 있으면 제목 또는 본문(태그를 뺀 글자)에 포함된 글만. 상단 고정은 검색과 상관없이 유지
    $notice_keyword = trim((string) ($notice_keyword ?? ''));
    $where = 'deleted_at IS NULL';
    $params = [];
    if ($notice_keyword !== '') {
        $text = "REGEXP_REPLACE(content, '<[^>]*>', '')";
        foreach (['&nbsp;' => ' ', '&lt;' => '<', '&gt;' => '>', '&amp;' => '&'] as $entity => $char) {
            $text = "REPLACE($text, '$entity', '$char')";
        }
        $where .= " AND (title LIKE ? OR $text LIKE ?)";
        $like = '%' . addcslashes($notice_keyword, '%_\\') . '%';
        $params = [$like, $like];
    }
    $select = function ($sql) use ($conn, $params) {
        $stmt = mysqli_prepare($conn, $sql);
        if ($params) {
            mysqli_stmt_bind_param($stmt, 'ss', ...$params);
        }
        mysqli_stmt_execute($stmt);
        return mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
    };

    $notice_total = (int) $select("SELECT COUNT(*) AS cnt FROM notice WHERE $where")[0]['cnt'];
    $notice_pages = max((int) ceil($notice_total / NOTICE_PER_PAGE), 1);
    $notice_page = min(max((int) ($_GET['page'] ?? 1), 1), $notice_pages);
    $offset = ($notice_page - 1) * NOTICE_PER_PAGE;

    $notice_pinned = mysqli_fetch_all(mysqli_query($conn,
        "SELECT seq, title, created_at FROM notice WHERE deleted_at IS NULL AND marked = '1'
         ORDER BY created_at DESC, seq DESC LIMIT " . NOTICE_PINNED_MAX), MYSQLI_ASSOC);

    $notice_posts = $select(
        "SELECT seq, title, created_at FROM notice WHERE $where
         ORDER BY created_at DESC, seq DESC LIMIT " . $offset . ', ' . NOTICE_PER_PAGE);
} catch (mysqli_sql_exception $e) {
    db_error($e);
}
