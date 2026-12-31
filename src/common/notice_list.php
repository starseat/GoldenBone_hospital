<?php
// 공지사항 목록 : 삭제되지 않은 글(deleted_at IS NULL)만 조회
// 결과 : $notice_total(총 게시글 수), $notice_posts(현재 페이지 목록), $notice_list_total(목록 전체 줄 수),
//        $notice_page, $notice_pages(전체 페이지 수)
// 상단 공지(marked = 1)는 목록 맨 앞에 정렬되어 1페이지에만 나옴 (개수 제한은 notice_limit.php)
require_once __DIR__ . '/db_conn.php';

const NOTICE_PER_PAGE = 10;   // 한 페이지 글 수
const NOTICE_PAGE_BLOCK = 10; // 페이지 번호 표시 수

try {
    mysqli_set_charset($conn, 'utf8mb4');

    // 검색어가 있으면 제목 또는 본문(태그를 뺀 글자)에 포함된 글만. 상단 공지는 검색과 상관없이 유지
    $notice_keyword = trim((string) ($notice_keyword ?? ''));
    $where = 'deleted_at IS NULL';
    $list_where = $where; // 목록에 나오는 줄 : 검색 중이면 검색 결과 + 상단 공지
    $params = [];
    if ($notice_keyword !== '') {
        $text = "REGEXP_REPLACE(content, '<[^>]*>', '')";
        foreach (['&nbsp;' => ' ', '&lt;' => '<', '&gt;' => '>', '&amp;' => '&'] as $entity => $char) {
            $text = "REPLACE($text, '$entity', '$char')";
        }
        $where .= " AND (title LIKE ? OR $text LIKE ?)";
        $list_where .= " AND (marked = '1' OR title LIKE ? OR $text LIKE ?)";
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
    $notice_list_total = $notice_keyword === '' ? $notice_total
        : (int) $select("SELECT COUNT(*) AS cnt FROM notice WHERE $list_where")[0]['cnt'];
    $notice_pages = max((int) ceil($notice_list_total / NOTICE_PER_PAGE), 1);
    $notice_page = min(max((int) ($_GET['page'] ?? 1), 1), $notice_pages);
    $offset = ($notice_page - 1) * NOTICE_PER_PAGE;

    $notice_posts = $select(
        "SELECT seq, title, marked, created_at FROM notice WHERE $list_where
         ORDER BY marked DESC, seq DESC LIMIT " . $offset . ', ' . NOTICE_PER_PAGE);
} catch (mysqli_sql_exception $e) {
    db_error($e);
}
