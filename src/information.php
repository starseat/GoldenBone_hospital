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
<?php $tab = 1; require __DIR__ . '/inc/information_tab.php'; ?>
        <div class="sub-tab-cont">
          <!-- 탭1 : 원장님 인사말 -->
          <div class="sub-tab-panel is-active" data-tab="tab1">
            <div class="inner gt-greet">
              <div class="nt-intro">
                <p class="sec-eng">GOLDEN BONE DOCTOR</p>
                <h3 class="sec-tit gt-tit">안녕하세요. <span class="gt-tit-name">황금본정형외과</span><br><span class="gt-point">대표원장 김범수입니다</span></h3>
              </div>
              <div class="gt-photo">
                <picture>
                  <source media="(max-width: 767px)" srcset="img/m/sub2_doctor.png">
                  <source media="(max-width: 1464px)" srcset="img/t/sub2_doctor.png">
                  <img class="gt-photo-img" src="img/pc/sub2_doctor.png" alt="황금본정형외과 대표원장 김범수">
                </picture>
                <img class="gt-mark" src="img/icon_quote.svg" alt="">
                <p class="gt-quote">
                  <span>진료의 깊이는</span><span><i>쌓아온 경험에서</i> 시작됩니다</span>
                  </p>
              </div>
              <div class="gt-text">
                <p class="gt-desc">몸이 불편해지면 평소에는 당연했던 움직임도 달라집니다. 걷고, 일하고, 운동하고, <br>가족과 시간을 보내는 평범한 일상까지 통증 때문에 불편해질 수 있습니다.</p>
                <p class="gt-desc">같은 부위가 아프더라도 통증이 시작된 이유와 현재 상태는 환자마다 다를 수 있습니다. <br>그래서 황금본정형외과는 치료방법을 먼저 정하기보다 환자가 어디에서, 언제부터, <br>어떻게 불편한지 듣는 것에서 진료를 시작합니다.</p>
                <p class="gt-desc">정형외과 전문의로서 쌓아온 임상 경험을 바탕으로, 아픈 곳뿐만 아니라 그 불편함이 <br>영향을 주는 일상까지 생각하며 진료하겠습니다.</p>
                <ul class="gt-career">
                  <li>- 계명대학교 의과대학 의학 학사/석사/박사</li>
                  <li>- 고려대학교 구로병원 중증외상수련센터 임상강사</li>
                  <li>- 분당차병원 정형외과 수부센터 전임의</li>
                  <li>- 스위스, AO Trauma Fellowship Zurich University Hospital 연수</li>
                  <li>- 계명대학교 의과대학 정형외과 교수</li>
                  <li>- 더열린병원 진료원장</li>
                </ul>
              </div>
            </div>

            <!-- 학술 · 수상 · 저서 -->
            <div class="gt-history">
              <div class="inner">
                <div class="gt-history-col">
                  <h4 class="gt-sub">학술 및 대외 활동</h4>
                  <ul class="gt-list">
                    <li>- 대한정형외과학회·대한골절학회·대한외상학회 정회원</li>
                    <li>- 대한골절학회 하지골절위원회·비구골반골절위원회 활동</li>
                    <li>- 대한골절학회 보험위원 및 학회지 심사위원 활동</li>
                    <li>- AO Trauma Korea National Faculty</li>
                    <li>- FIOTA 국제위원 활동</li>
                    <li>- 근로복지공단 상시 자문의사 활동</li>
                    <li>- 국민연금공단 자문의사(장애평가위원) 활동</li>
                    <li>- 건강보험심사평가원 비상근 심사위원 활동</li>
                    <li>- 대한외상학회 수련평가위원회 활동</li>
                    <li>- 대한의학회 임상진료지침 평가위원 활동</li>
                    <li>- 대구경북 정형외과 의사회 학술이사</li>
                  </ul>
                </div>
                <div class="gt-history-col">
                  <h4 class="gt-sub">수상 경력</h4>
                  <dl class="gt-award">
                    <div><dt>2018.4</dt><dd>대한골절학회 학술대회 최우수 구연 학술상</dd></div>
                    <div><dt>2019.4</dt><dd>대한골절학회 최우수 연구상</dd></div>
                    <div><dt>2020.1</dt><dd>대한정형외과학회 SICOT’93 Seoul 학술장려상</dd></div>
                    <div><dt>2021.11</dt><dd>대한수부외과학회 Young Investigator’s Camp 우수상</dd></div>
                    <div><dt>2021.1</dt><dd>대한정형외과학회 학술장려상(임상)</dd></div>
                    <div><dt>2022.4</dt><dd>대한골절학회 국제학술상(최다논문상)</dd></div>
                    <div><dt>2022.12</dt><dd>대구지방검찰청 표창장</dd></div>
                    <div><dt>2024.4</dt><dd>대한골절학회 최우수 구연상</dd></div>
                  </dl>
                  <h4 class="gt-sub">저서 및 편찬</h4>
                  <ul class="gt-list">
                    <li>2025 대한정형외과 골절 교과서 골절학 3판 편찬/편집위원</li>
                  </ul>
                </div>
              </div>
            </div>

            <!-- 학술 논문 (연도 버튼을 누르면 논문 목록 펼침) -->
            <div class="gt-paper">
              <div class="inner">
                <div class="gt-paper-col">
                  <div class="gt-paper-head">
                    <h4 class="gt-paper-tit">국제 학술 논문</h4>
                    <p class="gt-paper-total"><strong>39</strong><span>개</span></p>
                  </div>
                  <ul class="gt-year-wrap">
                    <li class="gt-year">
                      <button class="gt-year-btn" type="button" aria-expanded="false" aria-controls="paperIntl2023"><span class="gt-year-num">2023</span><span class="gt-year-count">(3)</span></button>
                      <ul class="gt-year-list" id="paperIntl2023" hidden>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Structure-mechanical analysis of various fixation constructs for basicervical fractures of the proximal femur and clinical implications; finite element analysis</strong>
                          <p class="gt-paper-info">Joon-Woo Kim, Chang-Wug Oh, <b>Beom-Soo Kim</b>, Se-Lin Jeong, Gu-Hee Jung, Dong-Hyun Lee. Injury. 54(2), 370–378 (2023.02)</p>
                        </li>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">The Clinical Efficacy of Contouring Periarticular Plates on a 3D Printed Bone Model</strong>
                          <p class="gt-paper-info">Seung-yeob Sakong, Jae-Woo Cho, <b>Beom-Soo Kim</b>, Sung-Jun Park, Eic-Ju Lim, Jong-Keon Oh. J Pers Med. 13(7), 1145 (2023.07)</p>
                        </li>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Clinical outcome of rim-plate-augmented separate vertical wiring with supplementary fixation for the treatment of patellar fracture associated comminuted inferior pole</strong>
                          <p class="gt-paper-info">Won-Tae Cho, Seungyeob Sakong, Jung Sunwoo, Wonseok Choi, Yun-Ki Ryu, Jeong-Seok Choi, Jong-Keon Oh, <b>Beom-Soo Kim</b>, Jae-Woo Cho. Sci Rep. 13(1), 13430 (2023.08)</p>
                        </li>
                      </ul>
                    </li>
                    <li class="gt-year">
                      <button class="gt-year-btn" type="button" aria-expanded="false" aria-controls="paperIntl2022"><span class="gt-year-num">2022</span><span class="gt-year-count">(5)</span></button>
                      <ul class="gt-year-list" id="paperIntl2022" hidden>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Is Device Removal Necessary after Fixed-Angle Locking Plate Osteosynthesis of Proximal Humerus Fractures?</strong>
                          <p class="gt-paper-info"><b>Beom-Soo Kim</b>, Du-Han Kim, Jung-Hoon Choi, Byung-Chan Choi, Chul-Hyun Cho. Medicina (Kaunas). 58(3), 382 (2022.03)</p>
                        </li>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Posterior Displacement and Angulation of Displaced Lateral Clavicle Fractures: Response</strong>
                          <p class="gt-paper-info">Chul-Hyun Cho, <b>Beom-Soo Kim</b>, Du-Han Kim, Gu-Hee Jung. The Orthopaedic Journal of Sports Medicine. 10(3) (2022.03)</p>
                        </li>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Comparison of Locking Plate Osteosynthesisversus Coracoclavicular Stabilization for Neer Type IIB Lateral Clavicle Fractures</strong>
                          <p class="gt-paper-info"><b>Beom-Soo Kim</b>, Du-Han Kim, Byung-Chan Choi, Chul-Hyun Cho. Clin Orthop Surg. 14(3), 319–327 (2022.09)</p>
                        </li>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Pathomechanism of Triangular Fibrocartilage Complex Injuries in Patients with Distal-Radius Fractures: A Magnetic-Resonance Imaging Study</strong>
                          <p class="gt-paper-info"><b>Beom-Soo Kim</b>, Chul-Hyun Cho, Kyung-Jae Lee, Si-Wook Lee, Seok-Ho Byun. Journal of Clinical Medicine. 11(20), 6168 (2022.10)</p>
                        </li>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Three-dimensional morphologic features of Asian atypical femur and clinical implications of cephalomedullary nail fixation: Computational measurement at actual size</strong>
                          <p class="gt-paper-info">Kyung-Jae Lee, <b>Beom-Soo Kim</b>, Kun-Tae Kim, Gu-Hee Jung. Injury. 53(12), 4090–4098 (2022.12)</p>
                        </li>
                      </ul>
                    </li>
                    <li class="gt-year">
                      <button class="gt-year-btn" type="button" aria-expanded="false" aria-controls="paperIntl2021"><span class="gt-year-num">2021</span><span class="gt-year-count">(6)</span></button>
                      <ul class="gt-year-list" id="paperIntl2021" hidden>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Progression of Asymptomatic Contralateral Femur in Patients with Complete Atypical Femoral Fracture, According to Initial Radiographic Findings</strong>
                          <p class="gt-paper-info">Kyung-Jae Lee, Byung-Woo Min, Ki-Cheor Bae, Chul-Hyun Cho, Si-Wook Lee, <b>Beom-Soo Kim</b>. The Journal of Bone and Joint Surgery. 103(2), 123–130 (2021.01)</p>
                        </li>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Simultaneous bilateral acromial base fractures after staged reverse total shoulder arthroplasty: A case report</strong>
                          <p class="gt-paper-info">Du-Han Kim, <b>Beom-Soo Kim</b>, Chul-Hyun Cho. World Journal of Clinical Cases. 9(1), 284–290 (2021.01)</p>
                        </li>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Characteristics of Elbow Dislocation in Patients with Preexisting Cubitus Varus</strong>
                          <p class="gt-paper-info">Chul-Hyun Cho, Du-Han Kim, Sam-Guk Park, Dongju Shin, <b>Beom-Soo Kim</b>. Clinics in Orthopedic Surgery. 13(1), 83–87 (2021.03)</p>
                        </li>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Mapping of Acetabular Posterior Wall Fractures using a Three-dimensional Virtual Reconstruction Software</strong>
                          <p class="gt-paper-info">Jae-Woo Cho, Won-Tae Cho, Seungyeob Sakong, Eic Ju Lim, Wonseok Choi, Seonghyun Kang, <b>Beom-Soo Kim</b>, Jin-Kak Kim, Chang-Wug Oh, Jong-Keon Oh. Injury. 52(6), 1403–1409 (2021.06)</p>
                        </li>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Multifragmentary patellar fracture has a distinct fracture pattern which makes coronal split, inferior pole, or satellite fragments</strong>
                          <p class="gt-paper-info">Jae-Woo Cho, Zepa Yang, Eic Ju Lim, Seungyeob Sakong, Wonseok Choi, Whee Sung Son, Hanju Kim, An Seong Chang, Do-Young Lim, Youngwoo Kim, <b>Beom-Soo Kim</b>, Jong-Keon Oh. Scientific Reports. 11(1), 1–10 (2021.11)</p>
                        </li>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">3D-printed, bioactive ceramic scaffold with rhBMP-2 in treating critical femoral bone defects in rabbits using the induced membrane technique</strong>
                          <p class="gt-paper-info">Jae-Woo Cho, <b>Beom-Soo Kim</b>, Do-Hyun Yeo, Eic Ju Lim, Seungyeob Sakong, Junyoung Lim, SungNam Park, Yong-Hoon Jeong, Tae-Gon Jung, Hyuk Choi, Chang-Wug Oh, Hak Jun Kim, Jong Woong Park, Jong-Keon Oh. J Orthop Res. 39(12), 2671–2680 (2021.12)</p>
                        </li>
                      </ul>
                    </li>
                    <li class="gt-year">
                      <button class="gt-year-btn" type="button" aria-expanded="false" aria-controls="paperIntl2020"><span class="gt-year-num">2020</span><span class="gt-year-count">(13)</span></button>
                      <ul class="gt-year-list" id="paperIntl2020" hidden>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Salvage treatment of failed internal fixation of intertrochanteric fractures: What factors determine the failure of treatment?</strong>
                          <p class="gt-paper-info">Byung-Woo Min, Kyung-Jae Lee, Jong-Keon Oh, Chul-Hyun Cho, Jae-Woo Cho, <b>Beom-Soo Kim</b>. Injury. 51(2), 367–371 (2020)</p>
                        </li>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Is frozen shoulder completely resolved at 2 years after the onset of disease</strong>
                          <p class="gt-paper-info">Du Hwan Kim, Young Soo Kim, <b>Beom-Soo Kim</b>, Duk Hyun Sung, Kwang-Soon Song, Chul-Hyun Cho. J Orthop Sci. 25(2), 224–228 (2020)</p>
                        </li>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Bone-Graft Resorption Reduced by the Induced Membrane Technique and Factors Affecting Volumetric Changes</strong>
                          <p class="gt-paper-info">Jae-Woo Cho, William T. Kent, Chang-Wug Oh, <b>Beom-Soo Kim</b>, Won-Tae Cho, Jong-Keon Oh. Journal of Bone and Joint Surgery. 102(14), 1269–1278 (2020)</p>
                        </li>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Clinical Characteristics of Mitochondrial DNA Copy Number in Osteonecrosis of the Femoral Head</strong>
                          <p class="gt-paper-info">Si-Wook Lee, Kyung-Jae Lee, <b>Beom-Soo Kim</b>, Hyuk-Jun Kwon, Jae-Ho Lee. Medicina (Kaunas, Lithuania). 56(5), 239 (2020)</p>
                        </li>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Recovery pattern after arthroscopic treatment for calcific tendinitis of the shoulder</strong>
                          <p class="gt-paper-info">Chul-Hyun Cho, Ki-Cheor Bae, <b>Beom-Soo Kim</b>, Hyung-Joo Kim, Du-Han Kim. Orthopaedics &amp; Traumatology: Surgery &amp; Research. 106(4), 687–691 (2020)</p>
                        </li>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Current Concepts for Classification and Treatment of Distal Clavicle Fractures</strong>
                          <p class="gt-paper-info">Dong-Wan Kim, Du-Han Kim, <b>Beom-Soo Kim</b>, Chul-Hyun Cho. Clinics in Orthopedic Surgery. 12(2), 135–144 (2020)</p>
                        </li>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">The Valid Diagnostic Parameters in Bilateral CT Scan to Predict Unstable Syndesmotic Injury with Ankle Fracture</strong>
                          <p class="gt-paper-info">Si-Wook Lee, Kyung-Jae Lee, Chul Hyun Park, Hyuk-Jun Kwon, <b>Beom-Soo Kim</b>. Diagnostics. 10(10), 1–10 (2020)</p>
                        </li>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">High Failure Rates of Locking Compression Plate Osteosynthesis with Transverse Fracture around a Well-Fixed Stem Tip for Periprosthetic Femoral Fracture</strong>
                          <p class="gt-paper-info">Byung-Woo Min, Kyung-Jae Lee, Chul-Hyun Cho, In-Gyu Lee, <b>Beom-Soo Kim</b>. Journal of Clinical Medicine. 1–11 (2020)</p>
                        </li>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Clinical outcome of AO/OTA type C fracture of the distal humerus using the expanded paratricipital approach and cadaveric comparison of the exposure of the paratricipital and expanded paratricipital approaches to the distal humerus</strong>
                          <p class="gt-paper-info">Jae-Woo Cho, <b>Beom-Soo Kim</b>, Do-Hyun Yeo, Seong Hyun Kang, Eic Ju Lim, Seungyeob Sankong, Won-Tae Cho, Jong-Keon Oh. J Shoulder Elbow Surg. 29(8), 1554–1563 (2020)</p>
                        </li>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Common Extensor Complex Is a predictor to Determine the Stability in Simple Posterolateral Elbow Dislocation: Analysis of MR Images of Stable vs. Unstable Dislocation</strong>
                          <p class="gt-paper-info">Chul-Hyun Cho, <b>Beom-Soo Kim</b>, Jaehyuck Yi, Hoseok Lee, Du Han Kim. 9(10), 1–9 (2020)</p>
                        </li>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Does the Coronoid Always Need to Be Fixed in Terrible Triad Injuries of the Elbow? Mid-Term Posteoperative Outcomes Following a Standardized Protocol</strong>
                          <p class="gt-paper-info"><b>Beom-Soo Kim</b>, Du-Han Kim, Seok-Ho Byun, Chul-Hyun Cho. Journal of Clinical Medicine. 9(11), 1–11 (2020)</p>
                        </li>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Posterior Displacement and Angulation of Displaced Lateral Clavicle Fractures: A 3-Dimensional Analysis</strong>
                          <p class="gt-paper-info">Chul-Hyun Cho, <b>Beom-Soo Kim</b>, Du-Han Kim, Gu-Hee Jung. Orthop J Sports Med. 8(11), 2325967120964485 (2020)</p>
                        </li>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Trans-Olecranon Fracture-Dislocations of the Elbow: A Systematic Review</strong>
                          <p class="gt-paper-info">Chul-Hyun Cho, Du-Han Kim, Sang Soo Na, Byung-Chan Choi, <b>Beom-Soo Kim</b>. Diagnostics. 10(12), 1–10 (2020)</p>
                        </li>
                      </ul>
                    </li>
                    <li class="gt-year">
                      <button class="gt-year-btn" type="button" aria-expanded="false" aria-controls="paperIntl2019"><span class="gt-year-num">2019</span><span class="gt-year-count">(3)</span></button>
                      <ul class="gt-year-list" id="paperIntl2019" hidden>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Fragment specific fixation technique using 2.7 mm VALCP for comminuted posterior wall acetabular fractures: a novel surgical technique</strong>
                          <p class="gt-paper-info">Jae-Woo Cho, Hoe Jeong Chung, <b>Beom-Soo Kim</b>, Do-Hyun Yeo, Jong-Hyeop Song, Chang-Wug Oh, Cyril Mauffrey, Won-Tae Cho, Jong-Keon Oh. Archives of Orthopaedic and Trauma Surgery. 139(11), 1587–1597 (2019)</p>
                        </li>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">The Treatment Strategies for Failed Fixation of Intertrochanteric Fractures</strong>
                          <p class="gt-paper-info">Byung-Woo Min, Kyung-Jae Lee, Jong-Keon Oh, Chul-Hyun Cho, Jae-Woo Cho, <b>Beom-Soo Kim</b>. Injury. 50(7), 1339–1346 (2019)</p>
                        </li>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Miniplate Augmented Tension-Band Wiring for Comminuted Patella Fractures</strong>
                          <p class="gt-paper-info">Jae-Woo Cho, William T. Kent, Won-Tae Cho, Jin-Kak Kim, Ki-Ho Moon, Do-Hyun Yeo, <b>Beom-Soo Kim</b>, Chang-Wug Oh, Jong-Keon Oh. J Orthop Trauma. 33(4), e143–e150 (2019)</p>
                        </li>
                      </ul>
                    </li>
                    <li class="gt-year">
                      <button class="gt-year-btn" type="button" aria-expanded="false" aria-controls="paperIntl2018"><span class="gt-year-num">2018</span><span class="gt-year-count">(4)</span></button>
                      <ul class="gt-year-list" id="paperIntl2018" hidden>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Biological Aspect of Pathophysiology for Frozen Shoulder</strong>
                          <p class="gt-paper-info">Chul-Hyun Cho, Kwang-Soon Song, <b>Beom-Soo Kim</b>, Du Hwan Kim, Yun-Mee Lho. Biomed Res Int. 2018, 7274517 (2018)</p>
                        </li>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Distal Clavicle Fractures: A New Classification System</strong>
                          <p class="gt-paper-info">Chul-Hyun Cho, <b>Beom-Soo Kim</b>, Du-Han Kim, Chang-Hyuk Choi, Jinmyoung Dan, Ho Min Lee. Orthop Traumatol Surg Res. 104(8), 1231–1235 (2018)</p>
                        </li>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Posteromedial Elbow Dislocations without Relevant Osseous Lesions Clinical Characteristics, Soft-Tissue Injury Patterns, Treatments, and Outcomes</strong>
                          <p class="gt-paper-info">Chul-Hyun Cho, <b>Beom-Soo Kim</b>, In Hyeok Rhyou, Sam-Guk Park, Sung Choi, Jong Pil Yoon, Chang-Hyuk Choi, Jinmyoung Dan. J Bone Joint Surg Am. 100(23), 2066–2072 (2018)</p>
                        </li>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Is the pectoralis major tendon a reliable reference for restoration of humeral length with fracture hemiarthroplasty?</strong>
                          <p class="gt-paper-info"><b>Beom-Soo Kim</b>, Du-Han Kim, Kwang-Soon Song, Byung-Woo Min, Ki-Cheor Bae, Chul-Hyun Cho. J Shoulder Elbow Surg. 27(2), e45–e49 (2018)</p>
                        </li>
                      </ul>
                    </li>
                    <li class="gt-year">
                      <button class="gt-year-btn" type="button" aria-expanded="false" aria-controls="paperIntl2017"><span class="gt-year-num">2017</span><span class="gt-year-count">(3)</span></button>
                      <ul class="gt-year-list" id="paperIntl2017" hidden>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Radiographic and Clinical Results of Tension Suture Fixation Using Two Washers With PHILOS Plate for Proximal Humeral Fractures</strong>
                          <p class="gt-paper-info">Chul-Hyun Cho, Du Han Kim, <b>Beom-Soo Kim</b>. Injury. 48(2), 464–468 (2017)</p>
                        </li>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Coracoclavicular Stabilization Using a Suture Button Device for Neer Type IIB Lateral Clavicle Fractures</strong>
                          <p class="gt-paper-info">Chul-Hyun Cho, Jae-Hoon Jung, <b>Beom-Soo Kim</b>. J Shoulder Elbow Surg. 26(5), 804–808 (2017)</p>
                        </li>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Radiocapitellar Impingement After a Pediatric Type II Capitellar Fracture</strong>
                          <p class="gt-paper-info">Chul-Hyun Cho, Du Han Kim, <b>Beom-Soo Kim</b>. J Hand Surg Asian Pac. 22(1), 122–124 (2017)</p>
                        </li>
                      </ul>
                    </li>
                    <li class="gt-year">
                      <button class="gt-year-btn" type="button" aria-expanded="false" aria-controls="paperIntl2016"><span class="gt-year-num">2016</span><span class="gt-year-count">(1)</span></button>
                      <ul class="gt-year-list" id="paperIntl2016" hidden>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Importance of Additional Temporary Pin Fixation Combined Coracoclavicular Augmentation Using a Suture Button Device for Acute Acromioclavicular Joint Dislocation</strong>
                          <p class="gt-paper-info">Chul-Hyun Cho, <b>Beom-Soo Kim</b>, Doo-Hyun Kwon. Arch Orthop Trauma Surg. 136(6), 763–770 (2016)</p>
                        </li>
                      </ul>
                    </li>
                    <li class="gt-year">
                      <button class="gt-year-btn" type="button" aria-expanded="false" aria-controls="paperIntl2015"><span class="gt-year-num">2015</span><span class="gt-year-count">(1)</span></button>
                      <ul class="gt-year-list" id="paperIntl2015" hidden>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Percutaneous Leverage Reduction for Severely Displaced Radial Neck Fractures in Children</strong>
                          <p class="gt-paper-info">Kwang Soon Song, <b>Beom Soo Kim</b>, Si Wook Lee. J Pediatr Orthop. 35(4), e26–e30 (2015)</p>
                        </li>
                      </ul>
                    </li>
                  </ul>
                </div>
                <div class="gt-paper-col">
                  <div class="gt-paper-head">
                    <h4 class="gt-paper-tit">국내 학술 논문</h4>
                    <p class="gt-paper-total"><strong>21</strong><span>개</span></p>
                  </div>
                  <ul class="gt-year-wrap">
                    <li class="gt-year">
                      <button class="gt-year-btn" type="button" aria-expanded="false" aria-controls="paperDom2023"><span class="gt-year-num">2023</span><span class="gt-year-count">(1)</span></button>
                      <ul class="gt-year-list" id="paperDom2023" hidden>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Fracture-Related Complication: Fat Embolism Syndrome</strong>
                          <p class="gt-paper-info"><b>Beom-Soo Kim</b>. J Korean Fract Soc. 36(3), 95–102 (2023)</p>
                        </li>
                      </ul>
                    </li>
                    <li class="gt-year">
                      <button class="gt-year-btn" type="button" aria-expanded="false" aria-controls="paperDom2021"><span class="gt-year-num">2021</span><span class="gt-year-count">(4)</span></button>
                      <ul class="gt-year-list" id="paperDom2021" hidden>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Clinical Outcomes and Radiologic Characteristics of Insufficiency Femoral Neck Fracture in Elderly Patients</strong>
                          <p class="gt-paper-info">Hee-Uk Ye, Kyung-Jae Lee, Byung-Woo Min, Kyung-Hwan Lim, <b>Beom-Soo Kim</b>, Young-Hoon Kim. J Korean Fract Soc. 34(1), 1–7 (2021)</p>
                        </li>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Decision-Making and Principle of Management in Periprosthetic Femoral Fracture after Total Hip Arthroplasty</strong>
                          <p class="gt-paper-info"><b>Beom-Soo Kim</b>, Kyung-Jae Lee, Byung-Woo Min. J Korean Orthop Assoc. 56(3), 200–207 (2021)</p>
                        </li>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Avulsion fracture of the tibial eminence associated with Stener-like lesion of the medial collateral ligament in an adult: a case report and review of the literature</strong>
                          <p class="gt-paper-info">Du-Han Kim, Ki-Cheor Bae, <b>Beom-Soo Kim</b>, Kyung-Hwan Lim. Arthroscopy and Orthopedic SportsMedicine. 8(1), 15–19 (2021)</p>
                        </li>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">The Characteristics of Nonmotorized and Electric Kickboard Injury: Retrospective Analysis from a Single Tertiary Institution</strong>
                          <p class="gt-paper-info">Du-Han Kim, Ki-Cheor Bae, <b>Beom-Soo Kim</b>, Ji-Hoon Kim, Byung-Chan Choi, Chul-Hyun Cho. The Korean Journal of Sports Medicine. 39(4), 154–159 (2021)</p>
                        </li>
                      </ul>
                    </li>
                    <li class="gt-year">
                      <button class="gt-year-btn" type="button" aria-expanded="false" aria-controls="paperDom2020"><span class="gt-year-num">2020</span><span class="gt-year-count">(4)</span></button>
                      <ul class="gt-year-list" id="paperDom2020" hidden>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Primary Total Elbow Replacement for Treatment of Complex Distal Humerus Fracture: Outcomes of Short-term Follow-up</strong>
                          <p class="gt-paper-info">Du-Han Kim, <b>Beom-Soo Kim</b>, Chung-Sin Baek, Chul-Hyun Cho. Clinics in Shoulder. 23(1), 20–26 (2020)</p>
                        </li>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Radial head resection versus replacement for unreconstructable radial head fractures</strong>
                          <p class="gt-paper-info"><b>Beom-Soo Kim</b>, Chul-Hyun Cho. Clinics in Shoulder. 23(3), 117–118 (2020)</p>
                        </li>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Combined anterior cruciate ligament and anterolateral ligament reconstruction technique in a skeletally immature adolescent: a technical note</strong>
                          <p class="gt-paper-info">Si-Wook Lee, <b>Beom-Soo Kim</b>, Chul-Hyun Cho, Ki-Cheor Bae, Du-Han Kim. Arthrosc Orthop Sports. 7(2), 35–38 (2020)</p>
                        </li>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Short-to mid-term outcomes of radial head replacement for complex radial head fractures</strong>
                          <p class="gt-paper-info">Chung-Sin Baek, <b>Beom-Soo Kim</b>, Du-Han Kim, Chul-Hyun Cho. Clinics in Shoulder and Elbow. 23(4), 183–189 (2020)</p>
                        </li>
                      </ul>
                    </li>
                    <li class="gt-year">
                      <button class="gt-year-btn" type="button" aria-expanded="false" aria-controls="paperDom2019"><span class="gt-year-num">2019</span><span class="gt-year-count">(4)</span></button>
                      <ul class="gt-year-list" id="paperDom2019" hidden>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Mnimally Invasive Stabilization with Percutaneous Screws Fixation of APC-3 Pelvic Ring Injury</strong>
                          <p class="gt-paper-info"><b>Beom-Soo Kim</b>, Jong-Keon Oh, Jae-Woo Cho, Do-Hyun Yeo, Jun-Min Cho. Journal of Trauma and Injury. 32(1), 60–65 (2019)</p>
                        </li>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Total Ankylosis by Heterotopic Ossification in an Adolescent Anterior Trans-olecranon Fracture Dislocation: A Case Report</strong>
                          <p class="gt-paper-info"><b>Beom-Soo Kim</b>, Kwang-Soon Song, Ki-Cheor Bae, Si-Wook Lee, Sang-Hyun Um, Chul-Hyun Cho. Clinics in Shoulder and Elbow. 22(3), 154–158 (2019)</p>
                        </li>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Management and Outcome of Patients with Acetabular Fractures: Associated Injuries and Prognostic Factors</strong>
                          <p class="gt-paper-info">Do-Hyun Yeo, Jong-Keon Oh, Jae-Woo Cho, <b>Beom-Soo Kim</b>. J Trauma Inj. 32(1), 32–39 (2019)</p>
                        </li>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Analysis of Risk Factors for Infection in Orthopedic Trauma Patients</strong>
                          <p class="gt-paper-info">Gi Ho Moon, Jae-Woo Cho, <b>Beom Soo Kim</b>, Do Hyun Yeo, Jong-Keon Oh. J Trauma Inj. 32(1), 40–46 (2019)</p>
                        </li>
                      </ul>
                    </li>
                    <li class="gt-year">
                      <button class="gt-year-btn" type="button" aria-expanded="false" aria-controls="paperDom2018"><span class="gt-year-num">2018</span><span class="gt-year-count">(2)</span></button>
                      <ul class="gt-year-list" id="paperDom2018" hidden>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Surgical Treatment of Ipsilateral Multi-Level Femoral Fracture Treated Using Antegrade Intramedullary Nail</strong>
                          <p class="gt-paper-info"><b>Beom-Soo Kim</b>, Jae-Woo Cho, Do-Hyun Yeo, Jong-Keon Oh. Journal of Trauma and Injury. 31(2), 96–102 (2018)</p>
                        </li>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Clinical Features and Characteristics of Greater Tuberosity Fractures with or without Shoulder Dislocation</strong>
                          <p class="gt-paper-info">Dong-Wan Kim, Young-Jae Lim, Ki-Cheor Bae, <b>Beom-Soo Kim</b>, Yong-Ho Lee, Chul-Hyun Cho. J Korean Fract Soc. 31(4), 139–144 (2018)</p>
                        </li>
                      </ul>
                    </li>
                    <li class="gt-year">
                      <button class="gt-year-btn" type="button" aria-expanded="false" aria-controls="paperDom2017"><span class="gt-year-num">2017</span><span class="gt-year-count">(3)</span></button>
                      <ul class="gt-year-list" id="paperDom2017" hidden>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Compartment Syndrome of the Upper Extremity Induced by Extravasation of Contrast Media after Computed Tomography: A Case Report</strong>
                          <p class="gt-paper-info">Jae-Won Jung, Young-Jae Lim, <b>Beom-Soo Kim</b>, Chul-Hyun Cho. Clin Should Elbow. 20(4), 240–243 (2017)</p>
                        </li>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Proximal Tibia Fracture after Proximal Tibia Autograft Harvest</strong>
                          <p class="gt-paper-info">Jin-Kak Kim, Jong-Hyeop Song, Kyungbum Lee, Jae-Woo Cho, Ki-Ho Moon, Do-Hyun Yeo <b>Beom-Soo Kim</b>, Jong-Keon Oh. 30(4), 247–252 (2017)</p>
                        </li>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Posterior Dual Plating for Distal Shaft Fractures of the Humerus</strong>
                          <p class="gt-paper-info">Chul-Hyun Cho, Kwang-Yeung Jeong, <b>Beom-Soo Kim</b>. J Korean Fract Soc. 30(3), 117–123 (2017)</p>
                        </li>
                      </ul>
                    </li>
                    <li class="gt-year">
                      <button class="gt-year-btn" type="button" aria-expanded="false" aria-controls="paperDom2013"><span class="gt-year-num">2013</span><span class="gt-year-count">(2)</span></button>
                      <ul class="gt-year-list" id="paperDom2013" hidden>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Two-Stage Revision Using a Modified Articulating Spacer in Infected Total Knee Arthroplasty</strong>
                          <p class="gt-paper-info">Young Soo Kim, Ki Cheor Bae, Chul Hyun Cho, Kyung Jae Lee, Eun Seok Sohn, <b>Beom Soo Kim</b>. Knee Surg Relat Res. 25(4), 180–185 (2013)</p>
                        </li>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Surgical Treatment of Atypical Femoral Fracture</strong>
                          <p class="gt-paper-info">Kyung-Jae Lee, Yong-Wook Kwon, Yong Chan Ha, Young-Kyun Lee, <b>Beom-Soo Kim</b>, Byung-Woo Min. J Korean Orthop Assoc. 48(3), 185–189 (2013)</p>
                        </li>
                      </ul>
                    </li>
                    <li class="gt-year">
                      <button class="gt-year-btn" type="button" aria-expanded="false" aria-controls="paperDom2012"><span class="gt-year-num">2012</span><span class="gt-year-count">(1)</span></button>
                      <ul class="gt-year-list" id="paperDom2012" hidden>
                        <li class="gt-paper-box">
                          <strong class="gt-paper-name">Attritional Rupture of Ulnar Nerve in a Patient with Rheumatoid Arthritis</strong>
                          <p class="gt-paper-info">Chul Hyun Cho, <b>Beom Soo Kim</b>, Ki Cheor Bae, Jin Nyeong Chae, Sang Hyon Kim. J Rheum Dis. 19(6), 348–350 (2012)</p>
                        </li>
                      </ul>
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
