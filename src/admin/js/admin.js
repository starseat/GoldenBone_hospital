// 관리자 화면 : 로그아웃, 게시물 저장·삭제 (script.js 다음에 불러옴)
(function () {
  // 로그아웃 : script.js 의 메인 이동보다 먼저 가로채서 서버 로그아웃 처리
  document.addEventListener("click", function (e) {
    if (!e.target.closest("#logoutPop .confirm-btn")) return;
    e.stopPropagation();
    document.getElementById("logoutForm").submit();
  }, true);

  // 삭제 : 누른 글 번호를 기억했다가 확인 팝업에서 전송
  var deleteForm = document.getElementById("deleteForm");
  if (deleteForm) {
    document.querySelectorAll(".delete-open").forEach(function (button) {
      button.addEventListener("click", function () {
        deleteForm.elements.id.value = button.dataset.id;
      });
    });
    document.querySelector("#deletePop .confirm-btn").addEventListener("click", function () {
      deleteForm.submit();
    });
  }

  // 저장 : 실패해도 작성한 내용이 남도록 화면 이동 없이 전송
  var form = document.querySelector(".mng-form");
  if (!form) return;
  var submit = form.querySelector(".mng-submit");

  form.addEventListener("submit", function (e) {
    e.preventDefault();
    var data = new FormData(form);
    data.set("body", form.querySelector(".mng-body").innerHTML);
    submit.disabled = true;

    fetch(form.getAttribute("action"), { method: "POST", body: data, credentials: "same-origin" })
      .then(function (res) { return res.json(); })
      .then(function (result) {
        if (result.ok) {
          location.href = "admin_pc.php";
          return;
        }
        alert(result.message);
        submit.disabled = false;
      })
      .catch(function () {
        alert("저장하지 못했습니다. 이미지 용량과 네트워크를 확인해 주세요.");
        submit.disabled = false;
      });
  });
})();
