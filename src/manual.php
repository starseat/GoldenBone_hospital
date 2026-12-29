<?php require __DIR__ . '/inc/head.php'; ?>
<?php require __DIR__ . '/inc/menu.php'; ?>

    <!-- [공통] 서브메인 시작 -->
    <main id="container" class="aa-temp">

      <!-- [공통] 서브 비주얼 -->
      <section class="sub-visual visual-manual">
        <div class="sub-visual-txt">
          <p class="sub-visual-eng">MANUAL &amp; REHABILITATION</p>
          <h2 class="sub-visual-tit">도수 재활 클리닉</h2>
        </div>
      </section>  
      <!-- [공통] 서브 비주얼 끝 -->

      <!-- 인트로 (척추관절 sp-intro 재사용) -->
      <section class="sp-intro">
        <div class="inner">
          <div class="sp-intro-txt">
            <p class="sec-eng">MANUAL &amp; REHABILITATION</p>
            <h3 class="sec-tit">아프지 않은 것과,<br class="pc"><br class="ta"> 편하게<br class="mo"> 움직이는 것은 다릅니다</h3>
            <p class="sp-intro-desc">통증이 줄었어도 목·허리·어깨·무릎의 움직임이 불편할 수 있습니다.<br class="pc"><br class="ta"> 의료진의 진단과 처방에 따라 기능과 움직임을 <br class="mobile"/>살피며 치료합니다.</p>
          </div>
          <picture class="sp-intro-img">
            <source media="(max-width: 767px)" srcset="img/m/sub7_01.jpg" />
            <source media="(max-width: 1464px)" srcset="img/t/sub7_01.jpg" />
            <img src="img/pc/sub7_01.jpg" alt="">
          </picture>
        </div>
      </section>

      <!-- 이런 불편함이 있으신가요? (스포츠외상 sp-check 재사용) -->
      <section class="sp-check">
        <div class="inner">
          <p class="sec-eng">Experiencing These Symptoms?</p>
          <h3 class="sec-tit">이런 불편함이 있으신가요?</h3>
          <ul class="sp-check-list">
            <li>움직임 제한</li>
            <li>특정 동작의 반복 통증</li>
            <li>외상 후 기능 불편</li>
            <li>재활치료 필요</li>
          </ul>
        </div>
      </section>

      <!-- 치료 프로그램 (척추관절 sp-program 마크업·스타일·스크립트 재사용) -->
      <section class="sp-program">
        <div class="inner">
          <p class="sec-eng">Treatment Programs</p>
          <h3 class="sec-tit">치료 프로그램</h3>
          <ul class="sp-program-tab" role="tablist">
            <li><button class="sp-program-btn is-active" type="button" role="tab" aria-selected="true" data-tab="program01">1:1 도수 치료</button></li>
            <li><button class="sp-program-btn" type="button" role="tab" aria-selected="false" data-tab="program02">운동치료</button></li>
            <li><button class="sp-program-btn" type="button" role="tab" aria-selected="false" data-tab="program03">체외충격파치료</button></li>
            <li><button class="sp-program-btn" type="button" role="tab" aria-selected="false" data-tab="program04">물리치료</button></li>
          </ul>
          <div class="sp-program-cont">
            <div class="sp-program-panel is-active" role="tabpanel" data-tab="program01">
              <div class="sp-program-img"><img src="img/manual_program01.jpg" alt="치료사가 손으로 다리 관절을 치료하는 모습"></div>
              <div class="sp-program-info">
                <strong class="sp-program-tit">1:1 도수 치료</strong>
                <div class="sp-program-desc">
                  <p>어떻게 움직이고 어디가 불편한지 확인합니다.</p>
                  <p>의료진의 진단과 처방에 따라 치료사가 손을 이용해 관절·연부조직 상태를 살피며 시행합니다.</p>
                </div>
              </div>
            </div>
            <div class="sp-program-panel" role="tabpanel" data-tab="program02">
              <div class="sp-program-img"><img src="img/manual_program02.jpg" alt="아령을 들고 재활운동을 하는 모습"></div>
              <div class="sp-program-info">
                <strong class="sp-program-tit">운동치료</strong>
                <div class="sp-program-desc">
                  <p>지금의 움직임과 기능을 살펴봅니다.<br> 관절 움직임과 근육의 기능, 회복 단계를 확인하고 운동·재활치료를 시행합니다.</p>
                </div>
              </div>
            </div>
            <div class="sp-program-panel" role="tabpanel" data-tab="program03">
              <div class="sp-program-img"><img src="img/manual_program03.jpg" alt="다리에 체외충격파치료를 하는 모습"></div>
              <div class="sp-program-info">
                <strong class="sp-program-tit">체외충격파치료</strong>
                <div class="sp-program-desc">
                  <p>근육·힘줄 관련 증상에 따라 고려합니다.<br> 체외충격파 치료는 일부 근골격계 질환에 적용할 수 있으며 개인 상태에 따라 결정합니다.</p>
                </div>
              </div>
            </div>
            <div class="sp-program-panel" role="tabpanel" data-tab="program04">
              <div class="sp-program-img"><img src="img/manual_program04.jpg" alt="전기 패드를 붙이고 물리치료를 하는 모습"></div>
              <div class="sp-program-info">
                <strong class="sp-program-tit">물리치료</strong>
                <div class="sp-program-desc">
                  <p>현재 증상에 필요한 치료방법을 적용합니다.<br> 열·전기 등 물리적 방법을 의료진의 판단과 환자 상태에 따라 활용합니다.</p>
                </div>
              </div>
            </div>
            <div class="sp-program-nav">
              <button class="arrow-btn arrow-prev" type="button"><span class="blind">이전 프로그램</span></button>
              <button class="arrow-btn arrow-next" type="button"><span class="blind">다음 프로그램</span></button>
            </div>
          </div>
        </div>
      </section>

    </main>
    <!-- [공통] 서브메인 끝 -->

<?php require __DIR__ . '/inc/quick.php'; ?>
<?php require __DIR__ . '/inc/ft_info.php'; ?>
<?php require __DIR__ . '/inc/footer.php'; ?>
<?php require __DIR__ . '/inc/tail.php'; ?>
