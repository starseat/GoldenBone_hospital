<?php require __DIR__ . '/common/notice_find.php'; ?>
<?php require __DIR__ . '/common/notice_nav.php'; ?>
<?php require __DIR__ . '/inc/head.php'; ?>
<?php
if (!$notice) {
    echo ("<script>alert('존재하지 않는 게시물입니다.'); location.replace('notice.php');</script></body></html>");
    exit;
}
?>
<?php require __DIR__ . '/inc/menu.php'; ?>
    <link rel="stylesheet" href="css/notice_view.css?v=3" />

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
          <div class="nt-view-nav">
            <?php notice_nav_link($notice_prev, 'notice-view.php', 'nt-view-prev', '이전 게시글'); ?>
            <div class="notice-view-buttons">
              <form action="notice.php"><button class="nt-view-list" type="submit">목록 보기</button></form>
<?php if (!empty($_SESSION['is_login'])): ?>
              <a class="mng-edit style01" href="admin/notice_write.php?seq=<?= (int) $notice['seq'] ?>">수정하기</a>
<?php endif; ?>
            </div>
            <?php notice_nav_link($notice_next, 'notice-view.php', 'nt-view-next', '다음 게시글'); ?>
          </div>
        </article>
      </div>
    </main>

<?php require __DIR__ . '/inc/quick.php'; ?>
<?php require __DIR__ . '/inc/ft_info.php'; ?>
<?php require __DIR__ . '/inc/footer.php'; ?>
<?php require __DIR__ . '/inc/tail.php'; ?>
