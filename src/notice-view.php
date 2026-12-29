<?php require __DIR__ . '/common/notice_find.php'; ?>
<?php require __DIR__ . '/inc/head.php'; ?>
<?php
if (!$notice) {
    echo ("<script>alert('존재하지 않는 게시물입니다.'); location.replace('notice.php');</script></body></html>");
    exit;
}
?>
<?php require __DIR__ . '/inc/menu.php'; ?>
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
