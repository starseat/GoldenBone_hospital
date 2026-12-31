<?php require __DIR__ . '/../common/login_check.php'; ?>
<?php require __DIR__ . '/../common/notice_find.php'; ?>
<?php require __DIR__ . '/../common/notice_nav.php'; ?>
<?php $base = '../'; require __DIR__ . '/../inc/head.php'; ?>
<?php
if (!$notice) {
    echo ("<script>alert('존재하지 않는 게시물입니다.'); location.replace('notice.php');</script></body></html>");
    exit;
}
?>
<?php require __DIR__ . '/../inc/admin_menu.php'; ?>
    <link rel="stylesheet" href="../css/notice_view.css?v=3" />

    <!-- 게시물 보기 -->
    <main class="mng-wrap">
      <section class="mng-box">
        <a class="mng-back" href="notice.php">게시물 관리</a>
        <article>
<?php require __DIR__ . '/../inc/notice_view_body.php'; ?>
        </article>
        <div class="nt-view-nav">
          <?php notice_nav_link($notice_prev, 'notice_view.php', 'nt-view-prev', '이전 게시글'); ?>
          <div class="notice-view-buttons">
            <a class="mng-edit" href="notice_write.php?seq=<?= (int) $notice['seq'] ?>">수정하기</a>
            <button class="mng-delete delete-open" type="button" data-seq="<?= (int) $notice['seq'] ?>">삭제하기</button>
          </div>
          <?php notice_nav_link($notice_next, 'notice_view.php', 'nt-view-next', '다음 게시글'); ?>
        </div>
      </section>
    </main>
    <!-- 게시물 보기 끝 -->

    <!-- [공통] 확인 팝업 (PC 전용) : 게시물 삭제 -->
    <div class="confirm-pop mng-pop" id="deletePop" role="dialog" aria-modal="true" aria-labelledby="deleteTit" hidden>
      <div class="confirm-dim"></div>
      <div class="confirm-box">
        <button class="confirm-close" type="button"><span class="blind">닫기</span></button>
        <h2 class="confirm-tit" id="deleteTit">게시물을 삭제하시겠습니까?</h2>
        <button class="confirm-btn" type="button">삭제</button>
      </div>
    </div>

    <form id="deleteForm" action="../common/notice_delete.php" method="post" hidden>
      <input type="hidden" name="seq" value="">
      <input type="hidden" name="page" value="1">
    </form>

<?php require __DIR__ . '/../inc/logout_popup.php'; ?>
<?php $page_scripts = ['../js/admin.js']; require __DIR__ . '/../inc/tail.php'; ?>
