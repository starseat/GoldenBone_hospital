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
<?php $tab = 3; require __DIR__ . '/inc/notice_tab.php'; ?>
        <div class="sub-tab-cont">
          <!-- 탭3 : 비급여 안내 -->
          <div class="sub-tab-panel is-active" data-tab="tab3">
            <div class="inner">
              <div class="nt-intro">
                <p class="sec-eng">GOLDEN BONE NON-COVERED SERVICES</p>
                <h3 class="sec-tit">비급여 진료비용을<br> 미리 확인하세요</h3>
                <p class="nt-desc">황금본정형외과의 비급여 항목과 비용을 안내합니다. 병원 내 고지 자료와 동일한 내용을 게시합니다.</p>
              </div>
              <div class="nt-fee">
                <div class="nt-fee-scroll">
                  <table class="nt-fee-table">
                    <caption class="blind">비급여 항목별 비용</caption>
                    <colgroup><col class="nt-fee-col1"><col class="nt-fee-col2"><col><col class="nt-fee-col4"></colgroup>
                    <thead>
                      <tr><th scope="col" colspan="2">구분</th><th scope="col">명칭</th><th scope="col">비용 (원)</th></tr>
                    </thead>
                    <tbody>
                      <tr><th scope="rowgroup" rowspan="13">행위료</th><th scope="rowgroup" rowspan="8">영양주사</th><td>티옥트산 주사</td><td>40,000</td></tr>
                      <tr><td>글루타티온 주사</td><td>40,000</td></tr>
                      <tr><td>글리시리진 주사</td><td>50,000</td></tr>
                      <tr><td>아미노산, 리피드 주사 *</td><td>50,000~100,000</td></tr>
                      <tr><td>푸르설티아민 주사</td><td>40,000</td></tr>
                      <tr><td>비타민 주사</td><td>30,000</td></tr>
                      <tr><td>자하거추출물 주사</td><td>30,000</td></tr>
                      <tr><td>기타 영양주사 *</td><td>30,000~100,000</td></tr>
                      <tr><th scope="rowgroup" rowspan="3">초음파 검사료</th><td>단순초음파</td><td>30,000</td></tr>
                      <tr><td>근골격, 연부-관절 초음파</td><td>50,000~70,000</td></tr>
                      <tr><td>근골격, 연부-연부조직 초음파 (일반/정밀) **</td><td>30,000~70,000</td></tr>
                      <tr><th scope="rowgroup">이학요법료</th><td>신장분사치료 **</td><td>40,000~120,000</td></tr>
                      <tr><th scope="rowgroup">처치 및 수술료 (근골)</th><td>체외충격파치료</td><td>50,000~160,000</td></tr>
                      <tr><th scope="rowgroup" colspan="2" rowspan="12">치료재료대</th><td>mallet finger</td><td>6,000</td></tr>
                      <tr><td>DR-ELBOW(DR-E001)</td><td>20,000</td></tr>
                      <tr><td>엠에스 스타키넷</td><td>15,000</td></tr>
                      <tr><td>울트라 임실링</td><td>80,000</td></tr>
                      <tr><td>목보호대</td><td>10,000</td></tr>
                      <tr><td>뒤꿈치보호대</td><td>5,000</td></tr>
                      <tr><td>소독 드레싱 포셉 키트 (비)</td><td>2,000</td></tr>
                      <tr><td>multifinger</td><td>6,000</td></tr>
                      <tr><td>목발-알루미늄 클러치</td><td>25,000</td></tr>
                      <tr><td>수성칼라슈즈</td><td>8,000</td></tr>
                      <tr><td>코반밴드</td><td>3,000</td></tr>
                      <tr><td>팔걸이</td><td>5,000</td></tr>
                      <tr><th scope="rowgroup" colspan="2" rowspan="16">약제비</th><td>리포타손주(덱사메타손팔미테이트)_(4mg/1mL)</td><td>50,000</td></tr>
                      <tr><td>프리피펜주(아세트아미노펜)_(1g/100mL)</td><td>100,000</td></tr>
                      <tr><td>뻬독신주(염산피리독신)</td><td>10,000</td></tr>
                      <tr><td>대한엘아르기닌염산염주10%(L-아르기닌염산염)</td><td>50,000</td></tr>
                      <tr><td>히코발주(히드록소코발라민)</td><td>10,000</td></tr>
                      <tr><td>비타벨라프리필드주사(콜레칼시페롤)_(5mg/1mL)</td><td>30,000</td></tr>
                      <tr><td>하이디알주(폴리데옥시리보뉴클레오티드나트륨)</td><td>80,000</td></tr>
                      <tr><td>비브라운아미노플라즈마5%E주</td><td>100,000</td></tr>
                      <tr><td>리포라제주(히알우로니다제)</td><td>30,000</td></tr>
                      <tr><td>메리트씨주사(아스코르빈산)(수출명:VITABONC10ginjection)_(5g/10mL)</td><td>20,000</td></tr>
                      <tr><td>아모부로펜주(이부프로펜)_(0.4g/4mL)</td><td>50,000</td></tr>
                      <tr><td>생리식염키트주사</td><td>2,000</td></tr>
                      <tr><td>리도케어카타플라스마(리도카인)_(10X14cm²/1매)</td><td>5,000</td></tr>
                      <tr><td>메가네슘주10%(황산마그네슘수화물)_(0.5g/5mL)</td><td>10,000</td></tr>
                      <tr><td>지씨카르틴주(L-카르니틴)_(1g/5mL)</td><td>10,000</td></tr>
                      <tr><td>지씨비타오주(D-판테놀)_(0.5g/2mL)</td><td>20,000</td></tr>
                      <tr><th scope="rowgroup" colspan="2" rowspan="21">제증명수수료</th><td>영문진단서-일반</td><td>20,000</td></tr>
                      <tr><td>진단서-일반</td><td>20,000</td></tr>
                      <tr><td>의사 소견서</td><td>15,000</td></tr>
                      <tr><td>채용 신체검사서-공무원</td><td>40,000</td></tr>
                      <tr><td>채용 신체검사서-일반</td><td>30,000</td></tr>
                      <tr><td>상해진단서-3주 미만</td><td>100,000</td></tr>
                      <tr><td>상해진단서-3주 이상</td><td>150,000</td></tr>
                      <tr><td>사망진단서</td><td>10,000</td></tr>
                      <tr><td>장애 정도 심사용 진단서-신체적장애</td><td>15,000</td></tr>
                      <tr><td>장애 정도 심사용 진단서-정신적장애</td><td>40,000</td></tr>
                      <tr><td>후유장애진단서</td><td>100,000</td></tr>
                      <tr><td>병무용진단서</td><td>20,000</td></tr>
                      <tr><td>확인서-통원</td><td>3,000</td></tr>
                      <tr><td>확인서-진료</td><td>3,000</td></tr>
                      <tr><td>국민연금 장애심사용 진단서</td><td>15,000</td></tr>
                      <tr><td>진료기록영상-CD</td><td>10,000</td></tr>
                      <tr><td>진료기록사본-1~5매</td><td>1,000</td></tr>
                      <tr><td>진료기록사본-6매 이상</td><td>100</td></tr>
                      <tr><td>향후진료비추정서-천만원 미만</td><td>50,000</td></tr>
                      <tr><td>향후진료비추정서-천만원 이상</td><td>100,000</td></tr>
                      <tr><td>제증명서 사본</td><td>1,000</td></tr>
                    </tbody>
                  </table>
                </div>
                <ul class="nt-fee-note">
                  <li>* 약제비 포함</li>
                  <li>** 부위별 정밀도에 따른 비용 차이</li>
                </ul>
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
