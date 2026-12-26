<?php
// 게시물 : 본문 정리(XSS 방지), 이미지 저장, 조회
require_once __DIR__ . '/bootstrap.php';

const MAX_NOTICE = 5;                    // 상단 공지 최대 개수
const MAX_IMAGE_BYTES = 5 * 1024 * 1024; // 이미지 1장 최대 크기
const UPLOAD_DIR = __DIR__ . '/../uploads';
const UPLOAD_PATTERN = '#^uploads/[a-f0-9]{32}\.(jpg|png|gif|webp)$#';

function post_find(int $id): ?array
{
    $st = db()->prepare('SELECT * FROM posts WHERE id = ?');
    $st->execute([$id]);
    return $st->fetch() ?: null;
}

// 공지 먼저, 그다음 최신순
function post_all(): array
{
    return db()->query('SELECT * FROM posts ORDER BY is_notice DESC, created_at DESC, id DESC')->fetchAll();
}

// 목록 표시용 번호를 붙임 (일반 글만, 오래된 글이 01)
function post_numbered(array $posts): array
{
    $num = count(array_filter($posts, fn($p) => !$p['is_notice']));
    foreach ($posts as &$p) {
        $p['num'] = $p['is_notice'] ? null : str_pad((string) $num--, 2, '0', STR_PAD_LEFT);
    }
    return $posts;
}

function notice_count(int $exceptId = 0): int
{
    $st = db()->prepare('SELECT COUNT(*) FROM posts WHERE is_notice = 1 AND id <> ?');
    $st->execute([$exceptId]);
    return (int) $st->fetchColumn();
}

function post_date(array $post): string
{
    return date('Y.m.d', strtotime($post['created_at']));
}

// 편집기 HTML 을 허용한 태그만 남겨 다시 만듦. 새로 저장한 이미지 파일은 $saved 에 담음
function clean_body(string $html, array &$saved): string
{
    if (trim($html) === '') return '';
    $doc = new DOMDocument();
    $prev = libxml_use_internal_errors(true);
    $doc->loadHTML('<?xml encoding="utf-8"?><html><body>' . $html . '</body></html>');
    libxml_clear_errors();
    libxml_use_internal_errors($prev);
    $body = $doc->getElementsByTagName('body')->item(0);
    return $body ? trim(clean_children($body, $saved)) : '';
}

function clean_children(DOMNode $node, array &$saved): string
{
    $out = '';
    foreach ($node->childNodes as $child) {
        if ($child instanceof DOMText) {
            $out .= htmlspecialchars($child->nodeValue, ENT_NOQUOTES | ENT_SUBSTITUTE, 'UTF-8');
            continue;
        }
        if (!$child instanceof DOMElement) continue;

        $tag = strtolower($child->nodeName);
        if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed', 'template', 'noscript', 'svg', 'math'], true)) continue;
        if ($tag === 'br') { $out .= '<br>'; continue; }
        if ($tag === 'img') { $out .= clean_image($child, $saved); continue; }

        $inner = clean_children($child, $saved);
        if (!in_array($tag, ['p', 'div', 'b', 'strong', 'i', 'em', 'u', 'span'], true)) {
            $out .= $inner; // 허용하지 않는 태그는 글자만 남김
            continue;
        }

        $styles = [];
        $style = $child->getAttribute('style');
        $align = $child->getAttribute('align');
        if (preg_match('/(?:^|;)\s*text-align\s*:\s*(left|center|right|justify)\b/i', $style, $m)
            || preg_match('/^(left|center|right|justify)$/i', $align, $m)) {
            $styles[] = 'text-align: ' . strtolower($m[1]);
        }
        if (preg_match('/(?:^|;)\s*font-weight\s*:\s*(bold|normal|[1-9]00)\b/i', $style, $m)) {
            $styles[] = 'font-weight: ' . strtolower($m[1]);
        }
        $attr = $styles ? ' style="' . implode('; ', $styles) . '"' : '';
        $out .= "<{$tag}{$attr}>{$inner}</{$tag}>";
    }
    return $out;
}

function clean_image(DOMElement $img, array &$saved): string
{
    // 관리자 편집기(admin/)에서 온 ../uploads/ 경로는 uploads/ 로 되돌림
    $src = preg_replace('#^\.\./(?=uploads/)#', '', $img->getAttribute('src'));
    if (str_starts_with($src, 'data:')) {
        $src = save_data_image($src);
        $saved[] = $src;
    } elseif (!preg_match(UPLOAD_PATTERN, $src)) {
        return ''; // 외부 주소 이미지는 저장하지 않음
    }
    return '<img src="' . h($src) . '" alt="' . h($img->getAttribute('alt')) . '" loading="lazy">';
}

function save_data_image(string $dataUrl): string
{
    if (!preg_match('#^data:image/[a-z+.-]+;base64,#i', $dataUrl, $m)) {
        throw new InvalidArgumentException('지원하지 않는 이미지 형식입니다.');
    }
    $bin = base64_decode(substr($dataUrl, strlen($m[0])), true);
    if ($bin === false || strlen($bin) > MAX_IMAGE_BYTES) {
        throw new InvalidArgumentException('이미지는 1장당 5MB 이하만 올릴 수 있습니다.');
    }
    $types = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_GIF => 'gif', IMAGETYPE_WEBP => 'webp'];
    $info = @getimagesizefromstring($bin);
    if (!$info || !isset($types[$info[2]])) {
        throw new InvalidArgumentException('JPG, PNG, GIF, WEBP 이미지만 올릴 수 있습니다.');
    }
    $name = bin2hex(random_bytes(16)) . '.' . $types[$info[2]];
    if (!is_dir(UPLOAD_DIR) || file_put_contents(UPLOAD_DIR . '/' . $name, $bin) === false) {
        throw new RuntimeException('uploads 폴더에 저장할 수 없습니다.');
    }
    return 'uploads/' . $name;
}

function image_paths(string $body): array
{
    preg_match_all('#src="(uploads/[a-f0-9]{32}\.(?:jpg|png|gif|webp))"#', $body, $m);
    return array_unique($m[1]);
}

// 어떤 게시물에도 남아 있지 않은 이미지만 삭제
function delete_unused_images(array $paths): void
{
    $st = db()->prepare('SELECT COUNT(*) FROM posts WHERE body LIKE ?');
    foreach ($paths as $path) {
        if (!preg_match(UPLOAD_PATTERN, $path)) continue;
        $st->execute(['%' . $path . '%']);
        if ((int) $st->fetchColumn() === 0) @unlink(__DIR__ . '/../' . $path);
    }
}
