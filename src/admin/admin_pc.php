<?php
require __DIR__ . '/../inc/posts.php';
$base = '../'; // 상위 폴더 기준 경로
require_admin();
$posts = post_numbered(post_all());
?>
<?php require __DIR__ . '/../inc/head.php'; ?>
    <?php require __DIR__ . '/inc/admin_header.php'; ?>
    <!-- 게시물 관리 -->
    <main class="mng-wrap">
      <section class="mng-box">
        <div class="mng-top">
          <h2 class="mng-tit">게시물 관리</h2>
          <a class="mng-write" href="admin_write.php">게시물 작성</a>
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
<?php foreach ($posts as $post): ?>
              <tr>
                <td><?php if ($post['is_notice']): ?><span class="mng-badge">공지</span><?php else: ?><?= h($post['num']) ?><?php endif; ?></td>
                <td class="mng-subject"><?= h($post['title']) ?></td>
                <td class="mng-date"><?= h(post_date($post)) ?></td>
                <td>
                  <div class="mng-control">
                    <a class="mng-edit" href="admin_write.php?id=<?= (int) $post['id'] ?>">수정</a>
                    <button class="mng-delete delete-open" type="button" data-id="<?= (int) $post['id'] ?>">삭제</button>
                  </div>
                </td>
              </tr>
<?php endforeach; ?>
<?php if (!$posts): ?>
              <tr><td colspan="4">게시물이 없습니다</td></tr>
<?php endif; ?>
          </tbody>
        </table>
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
    <form id="deleteForm" action="post_delete.php" method="post" hidden>
      <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
      <input type="hidden" name="id" value="">
    </form>
    <?php require __DIR__ . '/inc/admin_footer.php'; ?>
