<?php
// 공지 등록 / 수정 : 로그인한 경우만. js/notice_write.js 에서 호출, JSON 응답
require __DIR__ . '/login_check.php';
require __DIR__ . '/db_conn.php';
require __DIR__ . '/html_clean.php';
require __DIR__ . '/notice_limit.php';

function reply($message = '') {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok' => $message === '', 'message' => $message], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') reply('잘못된 요청입니다.');

$seq = (int) ($_POST['seq'] ?? 0);
$title = trim((string) ($_POST['title'] ?? ''));
$marked = empty($_POST['marked']) ? '0' : '1';
$content = clean_html($_POST['content'] ?? '');

if ($title === '') reply('제목을 입력해 주세요.');
if (mb_strlen($title, 'UTF-8') > 60) reply('제목은 60자까지 입력할 수 있습니다.');
if (strpos($content, '<img') === false && trim(str_replace('&nbsp;', ' ', strip_tags($content))) === '') reply('본문을 입력해 주세요.');
if (strlen($content) > 16777215) reply('본문이 너무 큽니다. 사진 수를 줄여 주세요.'); // MEDIUMTEXT

$user = unserialize($_SESSION['login_user_info'], ['allowed_classes' => false]);
$writer = (int) $user['seq'];

try {
    mysqli_set_charset($conn, 'utf8mb4');

    $exists = false;
    $was_marked = false;
    if ($seq > 0) {
        $stmt = mysqli_prepare($conn, 'SELECT marked FROM notice WHERE seq = ? AND deleted_at IS NULL');
        mysqli_stmt_bind_param($stmt, 'i', $seq);
        mysqli_stmt_execute($stmt);
        $current = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        $exists = (bool) $current;
        $was_marked = $exists && $current['marked'] === '1';
    }

    // 새로 상단 공지로 설정할 때만 개수 확인 (이미 상단 공지인 글의 수정은 허용)
    if ($marked === '1' && !$was_marked && notice_marked_count($conn, $seq) >= NOTICE_MARKED_MAX) {
        reply('상단 공지는 최대 ' . NOTICE_MARKED_MAX . '개까지 설정할 수 있습니다.');
    }

    if ($exists) {
        $stmt = mysqli_prepare($conn, 'UPDATE notice SET title = ?, marked = ?, content = ?, updated_at = NOW() WHERE seq = ?');
        mysqli_stmt_bind_param($stmt, 'sssi', $title, $marked, $content, $seq);
    } else {
        $stmt = mysqli_prepare($conn, 'INSERT INTO notice (writer_seq, title, marked, content) VALUES (?, ?, ?, ?)');
        mysqli_stmt_bind_param($stmt, 'isss', $writer, $title, $marked, $content);
    }
    mysqli_stmt_execute($stmt);
} catch (mysqli_sql_exception $e) {
    error_log('[DB] ' . $e->getMessage());
    reply('저장하지 못했습니다. 사진이 많으면 줄여서 다시 시도해 주세요.');
}
reply();
