<?php
// 관리자 계정 생성 / 비밀번호 재설정 (서버 터미널 전용)
// 사용법: php admin/inc/create_admin.php 아이디
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require __DIR__ . '/../../inc/bootstrap.php';

$username = trim($argv[1] ?? '');
if ($username === '') {
    fwrite(STDERR, "사용법: php admin/inc/create_admin.php 아이디\n");
    exit(1);
}
fwrite(STDOUT, '비밀번호(8자 이상): ');
$password = rtrim((string) fgets(STDIN), "\r\n");
if (strlen($password) < 8) {
    fwrite(STDERR, "비밀번호는 8자 이상이어야 합니다.\n");
    exit(1);
}
// MySQL · MariaDB 공통 문법 (VALUES() 함수와 행 별칭은 쓰지 않음)
$hash = password_hash($password, PASSWORD_DEFAULT);
$st = db()->prepare(
    'INSERT INTO admins (username, password_hash) VALUES (?, ?)
     ON DUPLICATE KEY UPDATE password_hash = ?, fail_count = 0, locked_until = NULL'
);
$st->execute([$username, $hash, $hash]);
fwrite(STDOUT, "저장했습니다: {$username}\n");
