<?php require __DIR__ . '/inc/head.php'; ?>
<?php require __DIR__ . '/inc/menu.php'; ?>

    <!-- [공통] 서브메인 시작 -->
    <main id="container" class="aa-temp">

      <!-- [공통] 서브 비주얼 -->
      <section class="sub-visual visual-therapy">
        <div class="sub-visual-txt">
          <p class="sub-visual-eng">IV THERAPY CLINIC</p>
          <h2 class="sub-visual-tit">수액 클리닉</h2>
        </div>
      </section>  
      <!-- [공통] 서브 비주얼 끝 -->

      <!-- 인트로 (척추관절 sp-intro 재사용) -->
      <section class="sp-intro">
        <div class="inner">
          <div class="sp-intro-txt">
            <p class="sec-eng">IV THERAPY CLINIC</p>
            <h3 class="sec-tit">요즘 유난히 지친다면,<br> 먼저 내 몸의 상태부터</h3>
            <p class="sp-intro-desc">피곤하다고 모두에게 같은 수액이 필요한 것은 아닙니다.<br> 건강상태와 복용 약물, 알레르기 등 개인별 상태를 확인한 후,<br> 황금본정형외과는 의료진의 판단에 따라 필요한 경우<br class="mo"> 수액·주사치료를 시행합니다.</p>
          </div>
          <picture class="sp-intro-img">
            <source media="(max-width: 767px)" srcset="img/m/sub9_01.jpg" />
            <source media="(max-width: 1464px)" srcset="img/t/sub9_01.jpg" />
            <img src="img/pc/sub9_01.jpg" alt="">
          </picture>
        </div>
      </section>

      <!-- 진료 과정 -->
      <section class="th-process">
        <div class="inner">
          <p class="sec-eng">Care Process</p>
          <h3 class="sec-tit">진료 과정</h3>
          <ol class="th-process-list">
            <li>
              <span class="th-process-num">1</span>
              <div class="th-process-img"><img src="img/therapy_process01.jpg" alt="의사가 환자의 건강상태를 기록하는 모습"></div>
              <strong class="th-process-tit">건강상태 확인</strong>
            </li>
            <li>
              <span class="th-process-num">2</span>
              <div class="th-process-img"><img src="img/therapy_process02.jpg" alt="복용 중인 약을 확인하는 모습"></div>
              <strong class="th-process-tit">복용약 · 주의사항 확인</strong>
            </li>
            <li>
              <span class="th-process-num">3</span>
              <div class="th-process-img"><img src="img/therapy_process03.jpg" alt="수액 성분을 검토하는 모습"></div>
              <strong class="th-process-tit">성분 · 적응증 검토</strong>
            </li>
            <li>
              <span class="th-process-num">4</span>
              <div class="th-process-img"><img src="img/therapy_process04.jpg" alt="팔에 수액을 맞는 모습"></div>
              <strong class="th-process-tit">의료진 판단 후 시행</strong>
            </li>
          </ol>
        </div>
      </section>

      <!-- 치료 프로그램 (척추관절 sp-program 마크업·스타일·스크립트 재사용) -->
      <section class="sp-program">
        <div class="inner">
          <p class="sec-eng">Treatment Programs</p>
          <h3 class="sec-tit">치료 프로그램</h3>
          <ul class="sp-program-tab th-tab" role="tablist">
            <li><button class="sp-program-btn is-active" type="button" role="tab" aria-selected="true" data-tab="program01">황금본 프리미엄 시그니처 수액 클리닉</button></li>
            <li><button class="sp-program-btn" type="button" role="tab" aria-selected="false" data-tab="program02">통증 극복 케어 수액</button></li>
            <li><button class="sp-program-btn" type="button" role="tab" aria-selected="false" data-tab="program03">면역 증강 및 건강회복 케어 수액</button></li>
            <li><button class="sp-program-btn" type="button" role="tab" aria-selected="false" data-tab="program04">피로회복 및 활력충전케어 수액</button></li>
            <li><button class="sp-program-btn" type="button" role="tab" aria-selected="false" data-tab="program05">뷰티 및 다이어트 수액</button></li>
          </ul>
          <div class="sp-program-cont">
            <div class="sp-program-panel is-active" role="tabpanel" data-tab="program01">
              <div class="sp-program-img"><img src="img/therapy_program01.jpg" alt="수액 주사기와 약병 이미지"></div>
              <div class="sp-program-info">
                <strong class="sp-program-tit">황금본 프리미엄 시그니처 수액 클리닉</strong>
                <div class="sp-program-desc">
                  <p>이것저것 따로 맞을 필요 없이<br> 황금본 프리미엄 시그니처 수액 클리닉으로 한 번에 케어</p>
                  <strong class="sp-program-sub">수액 클리닉 주요 성분 안내</strong>
                  <p>태반 / 마늘 / 신데렐라 / 감초 / 아미노산 / 마그네슘 / 고함량 비타민</p>
                  <strong class="sp-program-sub">수액 클리닉 효과</strong>
                  <ul class="sp-program-check">
                    <li>항산화 케어</li>
                    <li>간 건강 관련 상담</li>
                    <li>노화 관련 건강관리</li>
                    <li>갱년기 컨디션 관리</li>
                    <li>피로·컨디션 관리</li>
                    <li>대사 건강관리</li>
                  </ul>
                </div>
              </div>
            </div>
            <div class="sp-program-panel" role="tabpanel" data-tab="program02">
              <div class="sp-program-img"><img src="img/therapy_program02.jpg" alt="팔에 수액을 맞는 모습"></div>
              <div class="sp-program-info">
                <strong class="sp-program-tit">통증 극복 케어 수액</strong>
                <div class="sp-program-desc">
                  <p>일상까지 방해하는 통증과 염증 케어</p>
                  <strong class="sp-program-sub">급·만성 통증 관련 주사</strong>
                  <ul class="sp-program-dot">
                    <li>급·만성 관절통 및 근육통 관련 치료</li>
                    <li>신경 관련 증상에 따른 주사치료</li>
                    <li>염증 및 통증 상태를 고려한 치료</li>
                  </ul>
                  <strong class="sp-program-sub">마늘주사</strong>
                  <ul class="sp-program-dot">
                    <li>비타민B군 등 영양 성분 관련 상담</li>
                    <li>피로감 및 영양상태 확인</li>
                  </ul>
                </div>
              </div>
            </div>
            <div class="sp-program-panel" role="tabpanel" data-tab="program03">
              <div class="sp-program-img"><img src="img/therapy_program03.jpg" alt="바이러스를 막는 방패 이미지"></div>
              <div class="sp-program-info">
                <strong class="sp-program-tit">면역 증강 및 건강회복 케어 수액</strong>
                <div class="sp-program-desc">
                  <p>면역 저하로 무너진 신체 방어력 UP!</p>
                  <strong class="sp-program-sub">명품 아미노 테라피</strong>
                  <ul class="sp-program-dot">
                    <li>아미노산 및 영양 성분 공급 / 식사·영양상태를 고려한 수액 상담</li>
                  </ul>
                  <strong class="sp-program-sub">감기몸살 관련 수액</strong>
                  <ul class="sp-program-dot">
                    <li>감기몸살 관련 증상 평가 / 수분 및 영양 공급 필요성 확인</li>
                  </ul>
                  <strong class="sp-program-sub">올인원 해독주사</strong>
                  <ul class="sp-program-dot">
                    <li>사용 성분 및 투여 목적 확인</li>
                    <li>환자의 증상과 건강상태에 따른 상담</li>
                  </ul>
                </div>
              </div>
            </div>
            <div class="sp-program-panel" role="tabpanel" data-tab="program04">
              <div class="sp-program-img"><img src="img/therapy_program04.jpg" alt="야외에서 기지개를 켜는 모습"></div>
              <div class="sp-program-info">
                <strong class="sp-program-tit">피로회복 및 활력충전케어 수액</strong>
                <div class="sp-program-desc">
                  <p>자도 자도 피곤하고 기운이 없다면!</p>
                  <strong class="sp-program-sub">급·만성 통증 관련 주사</strong>
                  <ul class="sp-program-dot">
                    <li>비타민C 및 관련 영양 성분 / 피로감과 영양상태를 고려한 상담</li>
                  </ul>
                  <strong class="sp-program-sub">프리미엄 태반주사</strong>
                  <ul class="sp-program-dot">
                    <li>중장년층 건강 관련 상담 / 태반주사제 적응증 및 주의사항 확인</li>
                  </ul>
                  <strong class="sp-program-sub">비타민D 주사</strong>
                  <ul class="sp-program-dot">
                    <li>비타민D 상태 확인 및 보충 상담</li>
                    <li>골감소증·골다공증 관련 진료 연계</li>
                  </ul>
                </div>
              </div>
            </div>
            <div class="sp-program-panel" role="tabpanel" data-tab="program05">
              <div class="sp-program-img"><img src="img/therapy_program05.jpg" alt="허리에 주사 시술을 받는 모습"></div>
              <div class="sp-program-info">
                <strong class="sp-program-tit">뷰티 및 다이어트 수액</strong>
                <div class="sp-program-desc">
                  <p>가벼운 몸, 생기 있는 피부를 위한 뷰티 케어</p>
                  <strong class="sp-program-sub">체지방 분해 다이어트 주사</strong>
                  <ul class="sp-program-dot">
                    <li>체중 및 체지방 관련 상담 / 사용 약제와 치료 적응증 확인</li>
                  </ul>
                  <strong class="sp-program-sub">백옥주사</strong>
                  <ul class="sp-program-dot sp-program-line">
                    <li>글루타티온 등 실제 사용 성분 안내</li>
                    <li>피부 관련 관심사항 및 주의사항 상담</li>
                  </ul>
                  <strong class="sp-program-sub">신데렐라주사</strong>
                  <ul class="sp-program-dot sp-program-line">
                    <li>실제 사용 성분과 특성 안내</li>
                    <li>영양상태 및 투여 시 주의사항 확인</li>
                  </ul>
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

      <!-- 치료 전 알려주세요 -->
      <section class="th-notice">
        <div class="inner">
          <p class="sec-eng">What to Tell Us Before Treatment</p>
          <h3 class="sec-tit">치료 전 알려주세요</h3>
          <ul class="th-notice-list">
            <li><span class="th-notice-icon"><img src="img/therapy_notice01.svg" alt=""></span>임신, 수유</li>
            <li><span class="th-notice-icon"><img src="img/therapy_notice02.svg" alt=""></span>만성질환</li>
            <li><span class="th-notice-icon"><img src="img/therapy_notice03.svg" alt=""></span>복용약</li>
            <li><span class="th-notice-icon"><img src="img/therapy_notice04.svg" alt=""></span>알레르기</li>
            <li><span class="th-notice-icon"><img src="img/therapy_notice05.svg" alt=""></span>이전 이상반응</li>
          </ul>
        </div>
      </section>

    </main>
    <!-- [공통] 서브메인 끝 -->

<?php require __DIR__ . '/inc/quick.php'; ?>
<?php require __DIR__ . '/inc/ft_info.php'; ?>
<?php require __DIR__ . '/inc/footer.php'; ?>
<?php require __DIR__ . '/inc/tail.php'; ?>
