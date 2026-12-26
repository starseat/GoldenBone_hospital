<?php require __DIR__ . '/inc/head.php'; ?>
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
<?php $tab = 2; require __DIR__ . '/inc/notice_tab.php'; ?>
        <div class="sub-tab-cont">
          <!-- 탭2 : 진료 예약 안내 -->
          <div class="sub-tab-panel is-active" data-tab="tab2">
            <div class="inner">
              <div class="nt-intro">
                <p class="sec-eng">GOLDEN BONE RESERVATION</p>
                <h3 class="sec-tit">편안한 진료의 시작,<br/>예약부터 내원까지 쉽게 안내해 드립니다</h3>
                <p class="nt-desc">전화 또는 네이버 예약으로 진료 가능 일정과 예약 방법을 확인하실 수 있습니다.</p>
              </div>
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
