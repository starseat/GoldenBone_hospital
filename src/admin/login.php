<?php
// 관리자 로그인 화면 및 처리
require __DIR__ . '/../inc/bootstrap.php';

const MAX_FAIL = 5;     // 연속 실패 허용 횟수
const LOCK_MINUTES = 10; // 잠금 시간(분)

function back(string $code): never
{
    header('Location: login.php?login=' . $code);
    exit;
}

function try_login(): never
{
    // 다른 사이트에서 보낸 로그인 요청은 거절
    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
    if ($origin !== '') {
        $p = parse_url($origin);
        $host = ($p['host'] ?? '') . (isset($p['port']) ? ':' . $p['port'] : '');
        if (strcasecmp($host, $_SERVER['HTTP_HOST'] ?? '') !== 0) back('fail');
    }

    $username = is_string($_POST['adminId'] ?? null) ? trim($_POST['adminId']) : '';
    $password = is_string($_POST['adminPw'] ?? null) ? $_POST['adminPw'] : '';
    if ($username === '' || $password === '') back('fail');

    try {
        $st = db()->prepare('SELECT * FROM admins WHERE username = ?');
        $st->execute([$username]);
        $admin = $st->fetch();
        if (!$admin) back('fail');

        $now = date('Y-m-d H:i:s');
        if ($admin['locked_until'] !== null && $admin['locked_until'] > $now) back('locked');

        if (!password_verify($password, $admin['password_hash'])) {
            $fail = $admin['fail_count'] + 1;
            $lock = $fail >= MAX_FAIL ? date('Y-m-d H:i:s', time() + LOCK_MINUTES * 60) : null;
            db()->prepare('UPDATE admins SET fail_count = ?, locked_until = ? WHERE id = ?')
                ->execute([$lock ? 0 : $fail, $lock, $admin['id']]);
            back($lock ? 'locked' : 'fail');
        }
        db()->prepare('UPDATE admins SET fail_count = 0, locked_until = NULL WHERE id = ?')->execute([$admin['id']]);
    } catch (PDOException $e) {
        error_log($e->getMessage());
        back('error');
    }

    start_session();
    session_regenerate_id(true);
    $_SESSION['admin_id'] = (int) $admin['id'];
    header('Location: admin_pc.php');
    exit;
}

if (is_admin()) {
    header('Location: admin_pc.php');
    exit;
}
if (is_post()) try_login();

$messages = [
    'fail' => '아이디 또는 비밀번호가 올바르지 않습니다.',
    'locked' => '로그인에 여러 번 실패해 잠시 잠겼습니다. 10분 뒤에 다시 시도해 주세요.',
    'required' => '관리자 로그인이 필요합니다.',
    'error' => '로그인 처리 중 오류가 발생했습니다.',
];
$code = is_string($_GET['login'] ?? null) ? $_GET['login'] : '';
$message = $messages[$code] ?? '';

$base = '../'; // 상위 폴더 기준 경로
require __DIR__ . '/../inc/head.php';
?>
    <link rel="stylesheet" href="../css/admin_login.css">
    <main class="login-wrap">
      <div class="admin-box">
        <h1 class="admin-tit">관리자 로그인</h1>
        <p class="admin-desc">관리자 전용 로그인입니다.</p>
        <form class="admin-form" action="login.php" method="post">
          <label class="blind" for="adminId">아이디</label>
          <input class="admin-input admin-id" id="adminId" name="adminId" type="text" placeholder="아이디 입력" autocomplete="username" required autofocus>
          <label class="blind" for="adminPw">비밀번호</label>
          <input class="admin-input admin-pw" id="adminPw" name="adminPw" type="password" placeholder="비밀번호 입력" autocomplete="current-password" required>
          <button class="admin-btn" type="submit">로그인</button>
        </form>
<?php if ($message !== ''): ?>
        <p class="login-error" role="alert"><?= h($message) ?></p>
<?php endif; ?>
      </div>
    </main>
  </body>
</html>
