<?php
$notice_keyword = is_string($_GET['q'] ?? null) ? $_GET['q'] : '';
require __DIR__ . '/common/notice_list.php';
?>
<?php require __DIR__ . '/inc/head.php'; ?>
<?php require __DIR__ . '/inc/menu.php'; ?>
    <link rel="stylesheet" href="css/notice.css" />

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
        <div class="sub-tab-inner">
          <ul class="sub-tab-list">
            <li class="sub-tab-item is-active">
              <a class="sub-tab-link" href="#tab1">공지사항</a>
            </li>
            <li class="sub-tab-item">
              <a class="sub-tab-link" href="#tab2">진료 예약 안내</a>
            </li>
            <li class="sub-tab-item">
              <a class="sub-tab-link" href="#tab3">비급여 안내</a>
            </li>
          </ul>
        </div>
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
                  <p class="nt-board-total">총 <span class="nt-board-count-db"><?= $notice_total ?></span>건
<?php if (!empty($_SESSION['is_login'])): ?>
                    <a class="mng-write" href="admin/notice.php">게시물 관리</a>
<?php endif; ?>
                  </p>
                  <form class="nt-search-db" action="notice.php" method="get" role="search">
                    <label class="blind" for="ntSearch">공지사항 검색</label>
                    <input class="nt-search-input" id="ntSearch" type="search" name="q" maxlength="60" value="<?= htmlspecialchars($notice_keyword, ENT_QUOTES, 'UTF-8') ?>" placeholder="검색어를 입력하세요.">
                    <button class="nt-search-btn" type="submit"><span class="blind">검색</span></button>
                  </form>
                </div>
                <!-- 목록: 상단 고정(marked = 1) 최대 5개 + 전체 글 10개 -->
                <ul class="nt-board-list-db"<?= $notice_total || $notice_pinned ? '' : ' hidden' ?>>
<?php foreach ($notice_pinned as $row): ?>
                  <li>
                    <a class="nt-board-link" href="notice-view.php?seq=<?= (int) $row['seq'] ?>">
                      <span class="nt-board-badge">공지</span>
                      <strong class="nt-board-tit"><?= htmlspecialchars((string) $row['title'], ENT_QUOTES, 'UTF-8') ?></strong>
                      <span class="nt-board-date"><?= date('Y.m.d', strtotime($row['created_at'])) ?></span>
                    </a>
                  </li>
<?php endforeach; ?>
<?php foreach ($notice_posts as $i => $row): ?>
                  <li>
                    <a class="nt-board-link" href="notice-view.php?seq=<?= (int) $row['seq'] ?>">
                      <span class="nt-board-num"><?= $notice_total - ($notice_page - 1) * NOTICE_PER_PAGE - $i ?></span>
                      <strong class="nt-board-tit"><?= htmlspecialchars((string) $row['title'], ENT_QUOTES, 'UTF-8') ?></strong>
                      <span class="nt-board-date"><?= date('Y.m.d', strtotime($row['created_at'])) ?></span>
                    </a>
                  </li>
<?php endforeach; ?>
                </ul>

                <!-- 게시물이 없는 경우 -->
                <div class="nt-board-empty-db"<?= $notice_total ? ' hidden' : '' ?>><?= $notice_keyword !== '' ? '검색 결과가 없습니다' : '게시물이 없습니다' ?></div>

                <!-- 페이징 -->
<?php $paging_class = 'nt-paging-db'; require __DIR__ . '/inc/notice_paging.php'; ?>
              </div>

            </div>
          </div>

          <!-- 탭2 : 진료 예약 안내 -->
          <div class="sub-tab-panel" data-tab="tab2">
            <div class="inner">
              <div class="nt-intro">
                <p class="sec-eng">GOLDEN BONE RESERVATION</p>
                <h3 class="sec-tit">편안한 진료의 시작,<br/>예약부터 내원까지 쉽게 안내해 드립니다</h3>
                <p class="nt-desc">전화 또는 네이버 예약으로 진료 가능 일정과 예약 방법을 확인하실 수 있습니다.</p>
              </div>
            </div>
          </div>

          <!-- 탭3 : 비급여 안내 -->
          <div class="sub-tab-panel" data-tab="tab3">
            <div class="inner">
              <div class="nt-intro">
                <p class="sec-eng">GOLDEN BONE NON-COVERED SERVICES</p>
                <h3 class="sec-tit">비급여 진료비용을<br> 미리 확인하세요</h3>
                <p class="nt-desc">황금본정형외과의 비급여 항목과 비용을 안내합니다. 병원 내 고지 자료와 동일한 내용을 게시합니다.</p>
              </div>
              <div class="nt-fee">
                <picture class="nt-fee-picture">
                  <source media="(max-width: 767px)" srcset="img/m/notice_chart01.jpg">
                  <source media="(max-width: 1464px)" srcset="img/t/notice_chart01.jpg">
                  <img src="img/pc/notice_chart01.jpg" alt="비급여 항목별 비용 안내표. * 약제비 포함, ** 부위별 정밀도에 따른 비용 차이">
                </picture>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- [공통] 서브탭 끝 -->
      
    </main>
    <!-- [공통] 서브메인 끝 -->

<?php require __DIR__ . '/inc/quick.php'; ?>
<?php require __DIR__ . '/inc/ft_info.php'; ?>
<?php require __DIR__ . '/inc/footer.php'; ?>
<?php $page_scripts = ['js/notice.js']; require __DIR__ . '/inc/tail.php'; ?>
