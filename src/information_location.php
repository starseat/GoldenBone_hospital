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
<?php $tab = 3; require __DIR__ . '/inc/information_tab.php'; ?>
        <div class="sub-tab-cont">
          <!-- 탭3 : 오시는 길 (지도·정보 행은 index 오시는길 location- 재사용) -->
          <div class="sub-tab-panel is-active" data-tab="tab3">
            <div class="inner info-location">
              <div class="nt-intro">
                <p class="sec-eng">GOLDEN BONE LOCATION</p>
                <h3 class="sec-tit">처음 방문하는 길도<br> 쉽게 찾으실 수 있도록</h3>
              </div>

              <div class="location-map">
                <div id="locationMap" class="location-canvas" data-key=""></div>
                <div class="location-pin" aria-hidden="true">
                  <div class="location-pin-card">
                    <img src="img/favicon.png" alt="">
                    <span>황금본정형외과</span>
                  </div>
                </div>
              </div>

              <div class="location-info">
                <div class="location-block">
                  <div class="location-head">
                    <span class="location-kicker">ADDRESS</span>
                    <strong class="location-title">오시는 길</strong>
                  </div>
                  <div class="location-body">
                    <p class="location-address">대구광역시 수성구 청수로 152 2층·3층, 황금본정형외과의원</p>
                    <p class="location-point">황금네거리 3호선 황금역 1번 출구 바로 앞</p>
                  </div>
                </div>
                <div class="location-block">
                  <div class="location-head">
                    <span class="location-kicker">PUBLIC TRANSPORTATION</span>
                    <strong class="location-title">대중교통 이용</strong>
                  </div>
                  <div class="location-body">
                    <div class="info-guide">
                      <p class="info-label">[지하철 이용 시]</p>
                      <p class="info-txt">3호선 황금역 1번 출구 → 도보 약 1분</p>
                    </div>
                    <div class="info-guide">
                      <p class="info-label">[버스 이용 시]</p>
                      <p class="info-txt">황금네거리 인근 버스정류장 하차 후 도보 이동<br>황금네거리 일대에는 급행 및 일반 / 수성권 노선이 운행되고 있습니다.</p>
                    </div>
                    <ol class="info-list">
                      <li><span class="info-num">1</span>헬로 tv대구방송건너 버스 정류장에서 도보 약 1분</li>
                      <li><span class="info-num">2</span>황금네거리1 버스 정류장에서 도보 약 1분</li>
                      <li><span class="info-num">3</span>황금네거리2 버스 정류장에서 도보 약 3분</li>
                      <li><span class="info-num">4</span>SK리더스뷰앞 버스 정류장에서 도보 약 4분</li>
                    </ol>
                  </div>
                </div>
                <div class="location-block">
                  <div class="location-head">
                    <span class="location-kicker">PARKING</span>
                    <strong class="location-title">주차 안내</strong>
                  </div>
                  <div class="location-body">
                    <div class="info-park">
                      <img src="img/sub2_parking.jpg" alt="주차 안내 약도: P1 건물 내 타워주차, P2 수성 SK 리더스뷰 지하상가 주차장">
                    </div>
                    <ul class="info-list info-park-list">
                      <li><span class="info-num">P1</span>건물 내 타워주차</li>
                      <li><span class="info-num">P2</span>수성 SK 리더스뷰 지하상가 주차장 이용 가능</li>
                    </ul>
                  </div>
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
