<?php require __DIR__ . '/../common/login_check.php'; ?>
<?php require __DIR__ . '/../common/notice_list.php'; ?>
<?php $base = '../'; require __DIR__ . '/../inc/head.php'; ?>
<?php require __DIR__ . '/../inc/admin_menu.php'; ?>
    <!-- 게시물 관리 -->
    <main class="mng-wrap">
      <section class="mng-box">
        <div class="mng-top">
          <h2 class="mng-tit">게시물 관리</h2>
          <a class="mng-write" href="notice_write.php">게시물 작성</a>
        </div>
        <table class="mng-table">
          <caption class="blind">게시물 목록</caption>
          <colgroup>
            <col class="mng-col1">
            <col>
            <col class="mng-col3">
            <col class="mng-col4">
          </colgroup>
          <thead>
            <tr>
              <th scope="col">번호</th>
              <th class="mng-subject" scope="col">제목</th>
              <th class="mng-date" scope="col">등록일</th>
              <th scope="col">관리</th>
            </tr>
          </thead>
          <tbody>
<?php foreach ($notice_pinned as $row): ?>
<?php $no = '<span class="mng-badge">공지</span>'; require __DIR__ . '/../inc/admin_notice_row.php'; ?>
<?php endforeach; ?>
<?php foreach ($notice_posts as $i => $row): ?>
<?php $no = $notice_total - ($notice_page - 1) * NOTICE_PER_PAGE - $i; require __DIR__ . '/../inc/admin_notice_row.php'; ?>
<?php endforeach; ?>
<?php if (!$notice_total): ?>
              <tr><td colspan="4">게시물이 없습니다</td></tr>
<?php endif; ?>
          </tbody>
        </table>
<?php require __DIR__ . '/../inc/notice_paging.php'; ?>
      </section>
    </main>
    <!-- 게시물 관리 끝 -->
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
      <input type="hidden" name="page" value="<?= $notice_page ?>">
    </form>

<?php require __DIR__ . '/../inc/logout_popup.php'; ?>
<?php $page_scripts = ['../js/admin.js']; require __DIR__ . '/../inc/tail.php'; ?>
