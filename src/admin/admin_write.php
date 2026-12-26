<?php
require __DIR__ . '/../inc/posts.php';
$base = '../'; // 상위 폴더 기준 경로
require_admin();
$id = (int) ($_GET['id'] ?? 0);
$post = $id ? post_find($id) : null;
if ($id && !$post) {
    header('Location: admin_pc.php');
    exit;
}
$heading = $post ? '게시물 수정' : '게시물 작성';
?>
<?php require __DIR__ . '/../inc/head.php'; ?>
    <?php require __DIR__ . '/inc/admin_header.php'; ?>
    <!-- 게시물 작성 -->
    <main class="mng-wrap">
      <form class="mng-box mng-form" action="post_save.php" method="post">
        <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
        <input type="hidden" name="id" value="<?= $post ? (int) $post['id'] : 0 ?>">
        <a class="mng-back" href="admin_pc.php">게시물 관리</a>
        <div class="mng-top">
          <h2 class="mng-tit"><?= h($heading) ?></h2>
          <button class="mng-submit" type="submit"><?= $post ? '수정 완료' : '게시물 등록' ?></button>
        </div>
        <div class="mng-row">
          <label class="mng-name" for="mngTitle">제목<span class="mng-must">*</span></label>
          <div class="mng-field">
            <input class="mng-input" id="mngTitle" name="title" type="text" maxlength="200" value="<?= h($post['title'] ?? '') ?>" required>
            <!-- data-count : 현재 등록된 상단 공지 개수 (개발에서 넣어주세요). 5 이상이면 체크 불가 + #limitPop 노출 -->
            <label class="mng-notice"><input class="mng-check" name="notice" type="checkbox" data-count="<?= notice_count($id) ?>"<?= !empty($post['is_notice']) ? ' checked' : '' ?>>상단 공지로 설정</label>
          </div>
        </div>
        <div class="mng-row">
          <span class="mng-name" id="mngBody">본문<span class="mng-must">*</span></span>
          <div class="mng-field mng-editor">
            <div class="mng-tool">
              <button class="mng-bold" type="button" aria-label="글씨 굵게" aria-pressed="false">B</button>
              <select class="mng-align" aria-label="정렬">
                <option value="" hidden selected>정렬</option>
                <option value="justifyLeft">왼쪽 정렬</option>
                <option value="justifyCenter">중앙 정렬</option>
              </select>
              <label class="mng-image">이미지 추가<input class="blind" type="file" accept="image/*"></label>
            </div>
            <div class="mng-body" contenteditable="true" role="textbox" aria-multiline="true" aria-labelledby="mngBody"><?= str_replace('src="uploads/', 'src="../uploads/', $post['body'] ?? '') ?></div>
          </div>
        </div>
      </form>
    </main>
    <!-- 게시물 작성 끝 -->
    <!-- 확인 팝업 (PC 전용) : 상단 공지 5개 제한 -->
    <div class="confirm-pop mng-pop limit-pop" id="limitPop" role="dialog" aria-modal="true" aria-labelledby="limitTit" hidden>
      <div class="confirm-dim"></div>
      <div class="confirm-box">
        <button class="confirm-close" type="button"><span class="blind">닫기</span></button>
        <h2 class="confirm-tit" id="limitTit">상단 공지는 최대 5개까지<br>설정할 수 있습니다.</h2>
        <button class="confirm-btn" type="button">확인</button>
      </div>
    </div>
    <?php require __DIR__ . '/inc/admin_footer.php'; ?>
