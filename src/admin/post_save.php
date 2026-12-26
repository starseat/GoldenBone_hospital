<?php
// 게시물 등록 / 수정 (js/admin.js 에서 호출, JSON 응답)
require __DIR__ . '/../inc/posts.php';

function reply(int $status, string $message = ''): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok' => $status === 200, 'message' => $message], JSON_UNESCAPED_UNICODE);
    exit;
}

if (!is_post()) reply(405, '잘못된 요청입니다.');
if (!is_admin()) reply(401, '로그인이 만료되었습니다. 새 창에서 다시 로그인한 뒤 등록해 주세요.');
if (empty($_POST) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
    reply(413, '이미지 용량이 너무 큽니다. 크기를 줄여 다시 등록해 주세요.');
}
if (!csrf_ok()) reply(403, '보안 토큰이 만료되었습니다. 새로고침 후 다시 시도해 주세요.');

$id = (int) ($_POST['id'] ?? 0);
$title = is_string($_POST['title'] ?? null) ? trim($_POST['title']) : '';
$raw = is_string($_POST['body'] ?? null) ? $_POST['body'] : '';
$notice = empty($_POST['notice']) ? 0 : 1;

if ($title === '') reply(422, '제목을 입력해 주세요.');
if (mb_strlen($title) > 200) reply(422, '제목은 200자까지 입력할 수 있습니다.');

$saved = [];
$discard = function () use (&$saved) {
    foreach ($saved as $path) @unlink(__DIR__ . '/../' . $path);
};

try {
    $old = $id ? post_find($id) : null;
    if ($id && !$old) reply(404, '이미 삭제된 게시물입니다.');

    $body = clean_body($raw, $saved);
    $text = trim(str_replace("\u{00A0}", ' ', html_entity_decode(strip_tags($body), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
    if ($text === '' && !str_contains($body, '<img')) {
        $discard();
        reply(422, '본문을 입력해 주세요.');
    }
    if (strlen($body) > 16000000) {
        $discard();
        reply(422, '본문이 너무 깁니다.');
    }

    $pdo = db();
    $pdo->beginTransaction();
    if ($notice) {
        $st = $pdo->prepare('SELECT id FROM posts WHERE is_notice = 1 AND id <> ? FOR UPDATE');
        $st->execute([$id]);
        if (count($st->fetchAll()) >= MAX_NOTICE) {
            $pdo->rollBack();
            $discard();
            reply(422, '상단 공지는 최대 ' . MAX_NOTICE . '개까지 설정할 수 있습니다.');
        }
    }
    $now = date('Y-m-d H:i:s');
    if ($id) {
        $pdo->prepare('UPDATE posts SET title = ?, body = ?, is_notice = ?, updated_at = ? WHERE id = ?')
            ->execute([$title, $body, $notice, $now, $id]);
    } else {
        $pdo->prepare('INSERT INTO posts (title, body, is_notice, created_at, updated_at) VALUES (?, ?, ?, ?, ?)')
            ->execute([$title, $body, $notice, $now, $now]);
    }
    $pdo->commit();

    if ($old) delete_unused_images(array_diff(image_paths($old['body']), image_paths($body)));
} catch (InvalidArgumentException $e) {
    $discard();
    reply(422, $e->getMessage());
} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
    $discard();
    error_log((string) $e);
    reply(500, '저장 중 오류가 발생했습니다.');
}
reply(200);
