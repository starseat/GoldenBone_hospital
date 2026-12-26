<?php require __DIR__ . '/inc/head.php'; ?>
    <!-- [공통] 메뉴-->
    <?php require __DIR__ . '/inc/menu.php'; ?>
    <!-- [공통] 메뉴 끝-->

    <!-- [공통] 서브메인 시작 -->
    <main id="container" class="aa-temp">

      <!-- [공통] 서브 비주얼 -->
      <section class="sub-visual visual-info">
        <div class="sub-visual-txt">
          <p class="sub-visual-eng">INFORMATION</p>
          <h2 class="sub-visual-tit">병원 소개</h2>
        </div>
      </section>  
      <!-- [공통] 서브 비주얼 끝 -->

      <!-- [공통] 서브탭 시작 -->
      <section class="sub-tab">
<?php $tab = 2; require __DIR__ . '/inc/information_tab.php'; ?>
        <div class="sub-tab-cont">
          <!-- 탭2 : 진료 안내 및 보유 장비 -->
          <div class="sub-tab-panel is-active" data-tab="tab2">
            <!-- 진료시간 · 전화번호 -->
            <div class="ci-intro">
              <div class="inner">
                <div class="ci-head">
                  <p class="sec-eng">GOLDEN BONE INFORMATION</p>
                  <h3 class="sec-tit">진료부터 검사·치료까지,<br>필요한 정보를 한눈에</h3>
                </div>
                <div class="ci-info">
                  <div class="ci-row">
                    <div class="ci-label">
                      <p class="ci-eng">Time</p>
                      <h4 class="ci-tit">진료시간 안내</h4>
                    </div>
                    <dl class="ci-time">
                      <div><dt>평일</dt><dd>09:00 - 19:00</dd></div>
                      <div><dt>토요일</dt><dd>09:00 - 13:00</dd></div>
                      <div><dt>점심시간</dt><dd>13:00 - 14:00 <span class="ci-note">( 토요일 점심시간 X )</span></dd></div>
                    </dl>
                  </div>
                  <div class="ci-row">
                    <div class="ci-label">
                      <p class="ci-eng">Tel</p>
                      <h4 class="ci-tit">전화번호</h4>
                    </div>
                    <div class="ci-tel">
                      <a class="ci-num" href="tel:053-248-8899">053-248-8899</a>
                      <a class="ci-reserve" href="#" target="_blank" title="새 창 열림"><img src="img/icon_naver.svg" alt="">네이버 예약</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- 병원 둘러보기 (층 버튼: 사진 묶음 전환 / 좌우 버튼·썸네일: 사진 이동) -->
            <div class="ci-tour">
              <div class="inner">
                <p class="sec-eng">GOLDEN BONE Clinic Tour</p>
                <h3 class="sec-tit">병원 둘러보기</h3>
                <ul class="sp-program-tab ci-floor">
                  <li><button class="sp-program-btn is-active" type="button" data-floor="2f">2F | 접수 안내 · 진료 센터</button></li>
                  <li><button class="sp-program-btn" type="button" data-floor="3f">3F | 도수 · 물리 치료 센터</button></li>
                </ul>
                <div class="ci-gallery is-active" data-floor="2f">
                  <div class="ci-photo">
                    <ul class="ci-photo-list">
                      <li class="ci-photo-item"><img src="img/info_tour01.jpg" alt="2층 출입구"></li>
                      <li class="ci-photo-item"><img src="img/info_tour02.jpg" alt="2층 접수·대기 공간"></li>
                      <li class="ci-photo-item"><img src="img/info_tour03.jpg" alt="2층 대기 공간"></li>
                      <li class="ci-photo-item"><img src="img/info_tour04.jpg" alt="2층 진료실"></li>
                      <li class="ci-photo-item"><img src="img/info_tour05.jpg" alt="2층 검사실"></li>
                      <li class="ci-photo-item"><img src="img/info_tour06.jpg" alt="2층 치료실"></li>
                    </ul>
                    <button class="arrow-btn arrow-prev ci-prev" type="button" aria-label="이전 사진"></button>
                    <button class="arrow-btn arrow-next ci-next" type="button" aria-label="다음 사진"></button>
                  </div>
                  <ul class="ci-thumb">
                    <li><button class="ci-thumb-btn is-active" type="button" aria-label="1번 사진 보기"><img src="img/info_tour01.jpg" alt=""></button></li>
                    <li><button class="ci-thumb-btn" type="button" aria-label="2번 사진 보기"><img src="img/info_tour02.jpg" alt=""></button></li>
                    <li><button class="ci-thumb-btn" type="button" aria-label="3번 사진 보기"><img src="img/info_tour03.jpg" alt=""></button></li>
                    <li><button class="ci-thumb-btn" type="button" aria-label="4번 사진 보기"><img src="img/info_tour04.jpg" alt=""></button></li>
                    <li><button class="ci-thumb-btn" type="button" aria-label="5번 사진 보기"><img src="img/info_tour05.jpg" alt=""></button></li>
                    <li><button class="ci-thumb-btn" type="button" aria-label="6번 사진 보기"><img src="img/info_tour06.jpg" alt=""></button></li>
                  </ul>
                </div>
                <div class="ci-gallery" data-floor="3f" hidden>
                  <div class="ci-photo">
                    <ul class="ci-photo-list">
                      <li class="ci-photo-item"><img src="img/info_tour07.jpg" alt="3층 도수·물리 치료 센터 1"></li>
                      <li class="ci-photo-item"><img src="img/info_tour08.jpg" alt="3층 도수·물리 치료 센터 2"></li>
                      <li class="ci-photo-item"><img src="img/info_tour09.jpg" alt="3층 도수·물리 치료 센터 3"></li>
                      <li class="ci-photo-item"><img src="img/info_tour10.jpg" alt="3층 도수·물리 치료 센터 4"></li>
                      <li class="ci-photo-item"><img src="img/info_tour11.jpg" alt="3층 도수·물리 치료 센터 5"></li>
                      <li class="ci-photo-item"><img src="img/info_tour12.jpg" alt="3층 도수·물리 치료 센터 6"></li>
                    </ul>
                    <button class="arrow-btn arrow-prev ci-prev" type="button" aria-label="이전 사진"></button>
                    <button class="arrow-btn arrow-next ci-next" type="button" aria-label="다음 사진"></button>
                  </div>
                  <ul class="ci-thumb">
                    <li><button class="ci-thumb-btn is-active" type="button" aria-label="1번 사진 보기"><img src="img/info_tour07.jpg" alt=""></button></li>
                    <li><button class="ci-thumb-btn" type="button" aria-label="2번 사진 보기"><img src="img/info_tour08.jpg" alt=""></button></li>
                    <li><button class="ci-thumb-btn" type="button" aria-label="3번 사진 보기"><img src="img/info_tour09.jpg" alt=""></button></li>
                    <li><button class="ci-thumb-btn" type="button" aria-label="4번 사진 보기"><img src="img/info_tour10.jpg" alt=""></button></li>
                    <li><button class="ci-thumb-btn" type="button" aria-label="5번 사진 보기"><img src="img/info_tour11.jpg" alt=""></button></li>
                    <li><button class="ci-thumb-btn" type="button" aria-label="6번 사진 보기"><img src="img/info_tour12.jpg" alt=""></button></li>
                  </ul>
                </div>
              </div>
            </div>

            <!-- 검사 · 치료 장비 (무한 롤링, 왼쪽 파란 카드 자리가 선택 영역) -->
            <div class="ci-equip">
              <div class="inner">
                <p class="sec-eng">GOLDEN BONE EQUIPMENT</p>
                <h3 class="sec-tit">검사 · 치료 장비</h3>
                <div class="ci-slider">
                  <ul class="ci-track">
                    <li class="ci-card">
                      <strong class="ci-card-tit">X-RAY</strong>
                      <p class="ci-card-txt">뼈와 관절의 형태와 정렬을 살펴봅니다. 골절 및 일부 퇴행성 변화 등을 확인하는 기본 영상검사입니다.</p>
                      <div class="ci-card-img"><img src="img/info_equip01.png" alt="X-RAY 장비"></div>
                    </li>
                    <li class="ci-card">
                      <strong class="ci-card-tit">골밀도검사</strong>
                      <p class="ci-card-txt">뼈의 밀도를 측정해 골 건강을 살펴봅니다. 골감소증 및 골다공증 등을 평가하는 검사입니다.</p>
                      <div class="ci-card-img"><img src="img/info_equip02.png" alt="골밀도검사 장비"></div>
                    </li>
                    <li class="ci-card">
                      <strong class="ci-card-tit">C-ARM</strong>
                      <p class="ci-card-txt">치료가 필요한 위치를 영상으로 확인합니다. 일부 신경·관절 관련 주사치료에서 영상으로 치료 위치를 확인하는 데 활용합니다.</p>
                      <div class="ci-card-img"><img src="img/info_equip03.png" alt="C-ARM 장비"></div>
                    </li>
                    <li class="ci-card">
                      <strong class="ci-card-tit">근골격계 초음파</strong>
                      <p class="ci-card-txt">근육·인대·힘줄의 상태를 실시간으로 살펴봅니다. 관절 주변 연부조직 검사와 일부 초음파 유도하 치료에 활용합니다.</p>
                      <div class="ci-card-img"><img src="img/info_equip04.png" alt="근골격계 초음파 장비"></div>
                    </li>
                    <li class="ci-card">
                      <strong class="ci-card-tit">견인치료</strong>
                      <p class="ci-card-txt">목과 허리의 불편함에 따라 적용하는 물리치료입니다. 기계적인 견인력을 이용하며 환자의 진료 결과에 따라 적용 여부를 결정합니다.</p>
                      <div class="ci-card-img"><img src="img/info_equip05.png" alt="견인치료 장비"></div>
                    </li>
                    <li class="ci-card">
                      <strong class="ci-card-tit">체외충격파</strong>
                      <p class="ci-card-txt">몸 밖에서 고에너지 충격파를 전달하는 치료입니다. 일부 근골격계 질환에 적용할 수 있으며 개인 상태에 따라 결정합니다.</p>
                      <div class="ci-card-img"><img src="img/info_equip06.png" alt="체외충격파 장비"></div>
                    </li>
                    <li class="ci-card">
                      <strong class="ci-card-tit">신장분사 치료</strong>
                      <p class="ci-card-txt">통증 부위에 극저온 가스를 분사하는 치료입니다. 혈관을 수축시키고 통증 유발 신경 섬유의 작용을 차단하여 염증과 통증을 완화시킵니다.</p>
                      <div class="ci-card-img"><img src="img/info_equip07.png" alt="신장분사 치료 장비"></div>
                    </li>
                    <li class="ci-card">
                      <strong class="ci-card-tit">이온삼투요법</strong>
                      <p class="ci-card-txt">미세전류를 이용해 약물 성분을 전달합니다. 이온화된 약물을 피부를 통해 전달하는 물리치료 방법입니다.</p>
                      <div class="ci-card-img"><img src="img/info_equip08.png" alt="이온삼투요법 장비"></div>
                    </li>
                  </ul>
                </div>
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
