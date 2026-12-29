<?php require __DIR__ . '/common/notice_find.php'; ?>
<?php require __DIR__ . '/inc/head.php'; ?>
<?php
if (!$notice) {
    echo ("<script>alert('존재하지 않는 게시물입니다.'); location.replace('notice.php');</script></body></html>");
    exit;
}
?>
<?php require __DIR__ . '/inc/menu.php'; ?>
<?php
// 공지가 아닌 글에 표시할 번호 : 목록(notice.php)의 번호와 같음 (오래된 글이 1번)
if ($notice['marked'] !== '1') {
    try {
        $stmt = mysqli_prepare($conn, 'SELECT COUNT(*) FROM notice WHERE deleted_at IS NULL AND (created_at < ? OR (created_at = ? AND seq <= ?))');
        mysqli_stmt_bind_param($stmt, 'ssi', $notice['created_at'], $notice['created_at'], $notice['seq']);
        mysqli_stmt_execute($stmt);
        $notice_num = (int) mysqli_fetch_row(mysqli_stmt_get_result($stmt))[0];
    } catch (mysqli_sql_exception $e) {
        db_error($e);
    }
}
?>
    <link rel="stylesheet" href="css/notice_view.css" />

    <main id="container">
      <section class="sub-visual visual-notice">
        <div class="sub-visual-txt">
          <p class="sub-visual-eng">NOTICE</p>
          <h2 class="sub-visual-tit">이용 안내</h2>
        </div>
      </section>

      <div class="inner">
        <article class="nt-view">
<?php require __DIR__ . '/inc/notice_view_body.php'; ?>
          <div class="notice-view-buttons">
            <a class="nt-view-list" href="notice.php">목록 보기</a>
<?php if (!empty($_SESSION['is_login'])): ?>
            <a class="mng-edit" href="admin/notice_write.php?seq=<?= (int) $notice['seq'] ?>">수정하기</a>
<?php endif; ?>
          </div>
        </article>
      </div>
    </main>

<?php require __DIR__ . '/inc/quick.php'; ?>
<?php require __DIR__ . '/inc/ft_info.php'; ?>
<?php require __DIR__ . '/inc/footer.php'; ?>
<?php require __DIR__ . '/inc/tail.php'; ?>
