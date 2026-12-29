<?php require __DIR__ . '/inc/head.php'; ?>
<?php require __DIR__ . '/inc/menu.php'; ?>

    <!-- [공통] 서브메인 시작 -->
    <main id="container" class="aa-temp">

      <!-- [공통] 서브 비주얼 -->
      <section class="sub-visual visual-sports">
        <div class="sub-visual-txt">
          <p class="sub-visual-eng">SPORTS INJURY CLINIC</p>
          <h2 class="sub-visual-tit">스포츠 외상 클리닉</h2>
        </div>
      </section>  
      <!-- [공통] 서브 비주얼 끝 -->

      <!-- 인트로 (척추관절 sp-intro 재사용) -->
      <section class="sp-intro">
        <div class="inner">
          <div class="sp-intro-txt">
            <p class="sec-eng">SPORTS INJURY CLINIC</p>
            <h3 class="sec-tit">운동 중 생긴 통증,<br> 계속 움직여도 될까요?</h3>
            <p class="sp-intro-desc">넘어지거나 부딪힌 뒤의 통증, 반복되는 운동 중 불편함까지.<br/>골절·염좌·근육·인대·힘줄 손상 여부를 진찰과 필요한 검사로 살펴봅니다.</p>
          </div>
          <picture class="sp-intro-img">
            <source media="(max-width: 767px)" srcset="img/m/sub6_01.jpg" />
            <source media="(max-width: 1464px)" srcset="img/t/sub6_01.jpg" />
            <img src="img/pc/sub6_01.jpg" alt="">
          </picture>
        </div>
      </section>

      <!-- 이런 경우 확인해보세요 -->
      <section class="sp-check">
        <div class="inner">
          <p class="sec-eng">What to Look For</p>
          <h3 class="sec-tit">이런 경우 확인해보세요</h3>
          <ul class="sp-check-list">
            <li>운동 중 갑작스러운 통증</li>
            <li>관절 부종·움직임 제한</li>
            <li>반복되는 통증</li>
            <li>골절·인대 손상 의심</li>
          </ul>
        </div>
      </section>

      <!-- 치료 프로그램 (척추관절 sp-program 마크업·스타일·스크립트 재사용) -->
      <section class="sp-program">
        <div class="inner">
          <p class="sec-eng">Treatment Programs</p>
          <h3 class="sec-tit">치료 프로그램</h3>
          <ul class="sp-program-tab" role="tablist">
            <li><button class="sp-program-btn is-active" type="button" role="tab" aria-selected="true" data-tab="program01">신장분사 치료</button></li>
            <li><button class="sp-program-btn" type="button" role="tab" aria-selected="false" data-tab="program02">이온삼투치료</button></li>
            <li><button class="sp-program-btn" type="button" role="tab" aria-selected="false" data-tab="program03">보호 · 고정</button></li>
            <li><button class="sp-program-btn" type="button" role="tab" aria-selected="false" data-tab="program04">운동 · 재활치료</button></li>
          </ul>
          <div class="sp-program-cont">
            <div class="sp-program-panel is-active" role="tabpanel" data-tab="program01">
              <div class="sp-program-img"><img src="img/sports_program01.jpg" alt="통증 부위에 극저온 가스를 분사하는 신장분사 치료 모습"></div>
              <div class="sp-program-info">
                <strong class="sp-program-tit">신장분사 치료</strong>
                <div class="sp-program-desc">
                  <p>이산화탄소를 이용해 통증 부위에 극저온 가스를 분사하여 <br class="tablet"/>혈관을 수축시키고 통증 유발 신경 섬유의 작용을 차단하여 <br class="tablet"/>염증과 통증을 완화시키는 방법입니다.</p>
                </div>
              </div>
            </div>
            <div class="sp-program-panel" role="tabpanel" data-tab="program02">
              <div class="sp-program-img"><img src="img/sports_program02.jpg" alt="전기 자극 기기로 이온삼투치료를 하는 모습"></div>
              <div class="sp-program-info">
                <strong class="sp-program-tit">이온삼투치료</strong>
                <div class="sp-program-desc">
                  <p>전기 자극을 이용해 특정 약물의 이온을 <br class="tablet"/>피부를 통해 원하는 부위에 효과적으로 침투시키는 치료법입니다.</p>
                  <p>신장분사 치료와 병행할 경우 치료 효과를 더 더욱 배가시킬 수 있습니다.</p>
                </div>
              </div>
            </div>
            <div class="sp-program-panel" role="tabpanel" data-tab="program03">
              <div class="sp-program-img"><img src="img/sports_program03.jpg" alt="발목에 붕대를 감아 고정하는 모습"></div>
              <div class="sp-program-info">
                <strong class="sp-program-tit">보호 · 고정</strong>
                <div class="sp-program-desc">
                  <p>움직여도 되는지, 보호가 필요한지 확인합니다.<br> 손상 정도에 따라 보조기·고정 등을 사용할 수 있습니다.</p>
                </div>
              </div>
            </div>
            <div class="sp-program-panel" role="tabpanel" data-tab="program04">
              <div class="sp-program-img"><img src="img/sports_program04.jpg" alt="밴드를 이용해 재활운동을 하는 모습"></div>
              <div class="sp-program-info">
                <strong class="sp-program-tit">운동 · 재활치료</strong>
                <div class="sp-program-desc">
                  <p>다시 움직이고 싶다면, 현재 움직임부터 확인합니다.<br> 손상 이후 나타나는 기능 제한과 회복 단계를 살펴보고 <br class="tablet"/>재활치료를 시행합니다.</p>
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
