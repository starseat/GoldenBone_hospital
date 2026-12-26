<?php require __DIR__ . '/inc/head.php'; ?>
    <!-- [공통] 메뉴-->
    <?php require __DIR__ . '/inc/menu.php'; ?>
    <!-- [공통] 메뉴 끝-->

    <!-- [공통] 서브메인 시작 -->
    <main id="container" class="aa-temp">

      <!-- [공통] 서브 비주얼 -->
      <section class="sub-visual visual-pediatric">
        <div class="sub-visual-txt">
          <p class="sub-visual-eng">PEDIATRIC ORTHOPEDICS</p>
          <h2 class="sub-visual-tit">소아 정형외과 클리닉</h2>
        </div>
      </section>  
      <!-- [공통] 서브 비주얼 끝 -->

      <!-- 인트로 (척추관절 sp-intro 재사용) -->
      <section class="sp-intro">
        <div class="inner">
          <div class="sp-intro-txt">
            <p class="sec-eng">PEDIATRIC ORTHOPEDICS</p>
            <h3 class="sec-tit">아이의 성장은<br> 키만으로 설명되지 않습니다</h3>
            <p class="sp-intro-desc">성장기에는 키뿐 아니라 뼈와 관절, 자세와 움직임도 달라집니다.<br class="tm"> 성장상태와 반복되는 통증을 함께 살펴봅니다.</p>
          </div>
          <picture class="sp-intro-img">
            <source media="(max-width: 767px)" srcset="img/m/sub10_01.jpg" />
            <source media="(max-width: 1464px)" srcset="img/t/sub10_01.jpg" />
            <img src="img/pc/sub10_01.jpg" alt="">
          </picture>
        </div>
      </section>

      <!-- 이런 고민이 있으신가요? (스포츠외상 sp-check 재사용, 말풍선 위치만 pd-check) -->
      <section class="sp-check pd-check">
        <div class="inner">
          <p class="sec-eng">Do you have these concerns?</p>
          <h3 class="sec-tit">이런 고민이 있으신가요?</h3>
          <ul class="sp-check-list">
            <li>키 성장 · 성장판 상태</li>
            <li>자세 · 체형</li>
            <li>걷고 뛰는 모습</li>
            <li>운동 중 부상</li>
            <li>무릎 · 발목 등 반복 통증</li>
          </ul>
        </div>
      </section>

      <!-- 소아 치료 프로그램 -->
      <section class="pd-program">
        <div class="inner">
          <p class="sec-eng">Treatment Programs</p>
          <h3 class="sec-tit">소아 치료 프로그램</h3>
          <ul class="pd-program-list">
            <li>
              <div class="pd-program-img"><img src="img/pediatric_program01.jpg" alt="다리를 진찰받는 아이의 모습"></div>
              <div class="pd-program-info">
                <strong class="pd-program-tit">성장 상태 상담</strong>
                <p class="pd-program-desc">연령 · 성장 경과 확인</p>
              </div>
            </li>
            <li>
              <div class="pd-program-img"><img src="img/pediatric_program02.jpg" alt="엑스레이 사진을 확인하는 모습"></div>
              <div class="pd-program-info">
                <strong class="pd-program-tit">성장판 관련 검사</strong>
                <p class="pd-program-desc">필요 시 검사 시행</p>
              </div>
            </li>
            <li>
              <div class="pd-program-img"><img src="img/pediatric_program03.jpg" alt="교정 깔창 위에 선 발의 모습"></div>
              <div class="pd-program-info">
                <strong class="pd-program-tit">자세 · 체형 · 움직임</strong>
                <p class="pd-program-desc">관절·근골격계 상태 확인</p>
              </div>
            </li>
            <li>
              <div class="pd-program-img"><img src="img/pediatric_program04.jpg" alt="무릎을 진찰받는 모습"></div>
              <div class="pd-program-info">
                <strong class="pd-program-tit">성장기 통증 · 스포츠손상</strong>
                <p class="pd-program-desc">반복 통증 · 운동 외상 진료</p>
              </div>
            </li>
            <li>
              <div class="pd-program-img"><img src="img/pediatric_program05.jpg" alt="팔에 주사를 맞는 모습"></div>
              <div class="pd-program-info">
                <strong class="pd-program-tit">성장호르몬 주사</strong>
                <p class="pd-program-desc">의학적 적응증 확인 후 결정</p>
              </div>
            </li>
            <li>
              <div class="pd-program-img"><img src="img/pediatric_program06.jpg" alt="스트레칭 운동을 하는 아이의 모습"></div>
              <div class="pd-program-info">
                <strong class="pd-program-tit">운동 · 교정 치료</strong>
                <p class="pd-program-desc">상태에 따라 필요한 경우 시행</p>
              </div>
            </li>
          </ul>
        </div>
      </section>
    </main>
    <!-- [공통] 서브메인 끝 -->
    
    <!-- [공통] 퀵메뉴 -->
    <?php require __DIR__ . '/inc/quick.php'; ?>
    <!-- [공통] 퀵메뉴 끝-->

    <!-- [공통] 진료시간 · 진료예약 -->
    <?php require __DIR__ . '/inc/ft_info.php'; ?>

    <!-- [공통] 푸터 -->
    <?php require __DIR__ . '/inc/footer.php'; ?>
