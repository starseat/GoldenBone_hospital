<?php
/* 오시는 길 네이버 지도 (메인, 병원 소개 공통). 말풍선을 누르면 네이버 지도 새 창
 * Client ID 는 브라우저에 전달되는 값. 콘솔의 Web 서비스 URL 에 등록한 도메인에서만 동작
 * Client Secret 은 여기에 넣지 않음 */
$naver_map_client_id = 'jbhnidw845';
$naver_map_link = 'https://naver.me/xJcjfEgp';
?>
    <link rel="stylesheet" href="css/location_map.css?v=2" />
              <div class="location-map">
                <div id="naverMap" class="location-canvas" data-key="<?= $naver_map_client_id ?>" data-link="<?= $naver_map_link ?>"></div>
                <script src="js/location_map.js?v=4" defer></script>
              </div>
