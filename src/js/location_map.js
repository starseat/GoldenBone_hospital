// 오시는 길 : 네이버 지도 (Client ID 는 inc/location_map.php)
(function () {
  var canvas = document.getElementById("naverMap");
  if (!canvas) return;

  function createMap() {
    if (!window.naver || !window.naver.maps) return;

    var hospital = new naver.maps.LatLng(35.8394617, 128.6245928);

    var map = new naver.maps.Map(canvas, {
      center: hospital,
      zoom: 16,
      minZoom: 11,
      zoomControl: true,
      zoomControlOptions: { position: naver.maps.Position.TOP_RIGHT }
    });

    var marker = new naver.maps.Marker({
      position: hospital,
      map: map,
      title: "황금본정형외과의원 (네이버 지도에서 보기)"
    });

    function openNaverMap() {
      window.open(canvas.dataset.link, "_blank", "noopener");
    }

    // 마커 위에 병원 이름 표시 (말풍선을 눌러도 네이버 지도)
    var label = document.createElement("button");
    label.type = "button";
    label.textContent = "황금본정형외과의원";
    label.title = "네이버 지도에서 보기";
    label.style.cssText = "display:block;padding:8px 12px;border:0;background:transparent;font-family:inherit;font-size:14px;font-weight:700;line-height:1.4;white-space:nowrap;cursor:pointer;";
    label.addEventListener("click", openNaverMap);
    new naver.maps.InfoWindow({ content: label }).open(map, marker);

    naver.maps.Event.addListener(marker, "click", openNaverMap);

    // 탭 전환, 화면 크기 변경으로 영역 크기가 바뀌면 다시 맞춤
    new ResizeObserver(function () {
      if (!canvas.clientWidth) return; // 숨겨진 탭
      naver.maps.Event.trigger(map, "resize");
      map.setCenter(hospital);
    }).observe(canvas);
  }

  var script = document.createElement("script");
  script.src = "https://oapi.map.naver.com/openapi/v3/maps.js?ncpKeyId=" + encodeURIComponent(canvas.dataset.key);
  // callback= 은 naver 객체가 준비되기 전에 불릴 수 있어, 스크립트 실행이 끝난 뒤(onload) 생성
  script.onload = createMap;
  document.head.appendChild(script);
})();
