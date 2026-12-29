<?php require __DIR__ . '/../common/login_check.php'; ?>
<?php
require __DIR__ . '/../common/db_conn.php';
require __DIR__ . '/../common/html_clean.php';
const NOTICE_TITLE_MAX = 60; // notice.title 은 VARCHAR(64)

// seq 가 있고 삭제되지 않은 글이면 수정, 아니면 신규 작성
$seq = (int) ($_GET['seq'] ?? 0);
$row = null;
if ($seq > 0) {
    try {
        mysqli_set_charset($conn, 'utf8mb4');
        $stmt = mysqli_prepare($conn, 'SELECT seq, title, marked, content FROM notice WHERE seq = ? AND deleted_at IS NULL');
        mysqli_stmt_bind_param($stmt, 'i', $seq);
        mysqli_stmt_execute($stmt);
        $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    } catch (mysqli_sql_exception $e) {
        db_error($e);
    }
}
$mode = $row ? '수정' : '등록';
?>
<?php $base = '../'; require __DIR__ . '/../inc/head.php'; ?>
<?php require __DIR__ . '/../inc/admin_menu.php'; ?>
    <link rel="stylesheet" href="../libs/summernote/summernote-lite.min.css" />
    <link rel="stylesheet" href="../css/notice_write.css" />

    <!-- 게시물 작성 / 수정 -->
    <main class="mng-wrap">
      <form class="mng-box mng-form" id="noticeForm" action="../common/notice_save.php" method="post">
        <input type="hidden" name="seq" value="<?= $row ? (int) $row['seq'] : 0 ?>">
        <a class="mng-back" href="notice.php">게시물 관리</a>
        <div class="mng-top">
          <h2 class="mng-tit">게시물 <?= $row ? '수정' : '작성' ?></h2>
          <button class="mng-submit" type="submit">게시물 <?= $mode ?></button>
        </div>
        <div class="mng-row">
          <label class="mng-name" for="mngTitle">제목<span class="mng-must">*</span></label>
          <div class="mng-field">
            <input class="mng-input" id="mngTitle" name="title" type="text" maxlength="<?= NOTICE_TITLE_MAX ?>" value="<?= htmlspecialchars((string) ($row['title'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
            <p class="mng-help">제목은 <?= NOTICE_TITLE_MAX ?>자까지 입력할 수 있습니다.</p>
            <label class="mng-notice"><input class="mng-check" name="marked" type="checkbox" value="1"<?= ($row['marked'] ?? '0') === '1' ? ' checked' : '' ?>>상단 공지로 설정</label>
            <p class="mng-help">상단 공지는 최신순으로 5개까지 표시됩니다.</p>
          </div>
        </div>
        <div class="mng-row">
          <span class="mng-name">본문<span class="mng-must">*</span></span>
          <div class="mng-field">
            <textarea id="noticeContent" name="content"><?= htmlspecialchars(clean_html($row['content'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
          </div>
        </div>
      </form>
    </main>
    <!-- 게시물 작성 / 수정 끝 -->

<?php require __DIR__ . '/../inc/logout_popup.php'; ?>
<?php
$page_scripts = [
    '../libs/summernote/summernote-lite.min.js',
    '../libs/summernote/lang/summernote-ko-KR.min.js',
    '../js/admin.js',
    '../js/notice_write.js',
];
require __DIR__ . '/../inc/tail.php';
?>
