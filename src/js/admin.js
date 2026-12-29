// 사이트 최상위 주소 (이 파일이 있는 js/ 의 상위). admin/ 안의 페이지에서도 동작
var adminRoot = new URL("../", document.currentScript.src).href;

// 로그아웃 확인 : script.js 의 index.html 이동 대신 common/logout.php 호출
document.addEventListener("click", function (e) {
  if (!e.target.closest("#logoutPop .confirm-btn")) return;
  e.stopPropagation();
  location.href = adminRoot + "common/logout.php";
}, true);

// 게시물 삭제 : 누른 글 번호를 기억했다가 확인 팝업의 "삭제" 를 누르면 전송
(function () {
  var form = document.getElementById("deleteForm");
  if (!form) return;
  document.querySelectorAll(".delete-open").forEach(function (button) {
    button.addEventListener("click", function () {
      form.elements.seq.value = button.dataset.seq;
    });
  });
  document.querySelector("#deletePop .confirm-btn").addEventListener("click", function () {
    form.submit();
  });
})();
