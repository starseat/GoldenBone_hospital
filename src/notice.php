<?php
require __DIR__ . '/inc/posts.php';
try {
    $posts = post_numbered(post_all());
} catch (Throwable $e) {
    error_log($e->getMessage());
    $posts = [];
}
require __DIR__ . '/inc/head.php';
?>
    <!-- [공통] 메뉴-->
    <?php require __DIR__ . '/inc/menu.php'; ?>
    <!-- [공통] 메뉴 끝-->

    <!-- [공통] 서브메인 시작 -->
    <main id="container" class="aa-temp">

      <!-- [공통] 서브 비주얼 -->
      <section class="sub-visual visual-notice">
        <div class="sub-visual-txt">
          <p class="sub-visual-eng">NOTICE</p>
          <h2 class="sub-visual-tit">이용 안내</h2>
        </div>
      </section>  
      <!-- [공통] 서브 비주얼 끝 -->

      <!-- [공통] 서브탭 시작 -->
      <section class="sub-tab">
<?php $tab = 1; require __DIR__ . '/inc/notice_tab.php'; ?>
        <div class="sub-tab-cont">
          <!-- 탭1 : 공지사항 -->
          <div class="sub-tab-panel is-active" data-tab="tab1">
            <div class="inner">
              <div class="nt-intro">
                <p class="sec-eng">GOLDEN BONE NOTICE</p>
                <h3 class="sec-tit">병원 소식과 진료 일정,<br> 방문 전에 확인하세요</h3>
                <p class="nt-desc">휴진·진료시간 변경·병원 소식 등을 확인할 수 있습니다.</p>
              </div>

              <!-- 공지사항 목록 -->
              <div class="nt-board">
                <div class="nt-board-top">
                  <p class="nt-board-total">총 <span class="nt-board-count"><?= count($posts) ?></span>건</p>
                  <form class="nt-search" action="#" role="search">
                    <label class="blind" for="ntSearch">공지사항 검색</label>
                    <input class="nt-search-input" id="ntSearch" type="search" placeholder="검색어를 입력하세요.">
                    <button class="nt-search-btn" type="submit"><span class="blind">검색</span></button>
                  </form>
                </div>
                <!-- 목록: 공지(nt-board-badge)는 매 페이지 위에 최대 5개, 나머지 칸은 일반 글로 채워 한 페이지 10개 -->
                <ul class="nt-board-list">
<?php foreach ($posts as $post): ?>
                  <li>
                    <a class="nt-board-link" href="#notice-<?= (int) $post['id'] ?>">
<?php if ($post['is_notice']): ?>
                      <span class="nt-board-badge">공지</span>
<?php else: ?>
                      <span class="nt-board-num"><?= h($post['num']) ?></span>
<?php endif; ?>
                      <strong class="nt-board-tit"><?= h($post['title']) ?></strong>
                      <span class="nt-board-date"><?= h(post_date($post)) ?></span>
                    </a>
                    <div class="nt-board-cont" hidden><?= $post['body'] ?></div>
                  </li>
<?php endforeach; ?>
                </ul>

                <!-- 게시물이 없는 경우 (검색 결과가 없을 때도 사용) : hidden 지우면 확인 가능 -->
                <div class="nt-board-empty" hidden>게시물이 없습니다</div>

                <!-- 페이징 : 스크립트가 글 수에 맞춰 버튼 생성 -->
                <div class="nt-paging" aria-label="페이지 이동"></div>
              </div>

              <!-- 공지사항 뷰어 (목록 글을 누르면 목록 대신 보임) -->
              <article class="nt-view" hidden>
                <div class="nt-view-head">
                  <span class="nt-view-mark"></span>
                  <strong class="nt-view-tit"></strong>
                  <span class="nt-view-date"></span>
                </div>
                <div class="nt-view-body"></div>
                <div class="nt-view-nav">
                  <a class="nt-view-prev" href="#">이전 게시글</a>
                  <button class="nt-view-list" type="button">목록 보기</button>
                  <a class="nt-view-next" href="#">다음 게시글</a>
                </div>
              </article>
            </div>
          </div>
        </div>
      </section>
      <!-- [공통] 서브탭 끝 -->
      
    </main>
    <!-- [공통] 서브메인 끝 -->
    
    <!-- [공통] 퀵메뉴 -->
    <?php require __DIR__ . '/inc/quick.php'; ?>
    <!-- [공통] 퀵메뉴 끝-->

    <!-- [공통] 진료시간 · 진료예약 -->
    <?php require __DIR__ . '/inc/ft_info.php'; ?>

    <!-- [공통] 푸터 -->
    <?php require __DIR__ . '/inc/footer.php'; ?>
