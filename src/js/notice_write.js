// 공지 작성 / 수정 : Summernote 에디터, 사진 자동 축소, 저장
$(function () {
  var MAX_WIDTH = 1200;               // 이보다 넓은 사진은 줄여서 넣음
  var MAX_BYTES = 7.5 * 1024 * 1024;  // PHP post_max_size(8M) 안에서 전송

  var $content = $("#noticeContent");
  var form = document.getElementById("noticeForm");
  var submit = form.querySelector(".mng-submit");
  var isNew = !Number(form.elements.seq.value);
  if (isNew) form.classList.add("is-new"); // 새 글만 기본 가운데 정렬

  function insertImage(file) {
    var reader = new FileReader();
    reader.onload = function () {
      var img = new Image();
      img.onload = function () {
        var src = reader.result;
        // GIF 는 줄이면 움직임이 사라지므로 그대로
        if (img.width > MAX_WIDTH && file.type !== "image/gif") {
          var canvas = document.createElement("canvas");
          canvas.width = MAX_WIDTH;
          canvas.height = Math.round(img.height * MAX_WIDTH / img.width);
          canvas.getContext("2d").drawImage(img, 0, 0, canvas.width, canvas.height);
          src = canvas.toDataURL(file.type === "image/png" ? "image/png" : "image/jpeg", 0.85);
        }
        $content.summernote("insertImage", src, function ($image) {
          $image.css("max-width", "100%");
        });
      };
      img.onerror = function () { alert("사진을 불러올 수 없습니다. JPG, PNG, GIF 파일을 사용해 주세요."); };
      img.src = reader.result;
    };
    reader.readAsDataURL(file);
  }

  $content.summernote({
    lang: "ko-KR",
    height: 700,
    placeholder: "내용을 입력하세요.",
    toolbar: [
      ["font", ["bold", "underline", "clear"]],
      ["fontsize", ["fontsize"]],
      ["color", ["color"]],
      ["para", ["paragraph"]],
      ["insert", ["picture", "link"]],
      ["history", ["undo", "redo"]]
    ],
    // 이미지 팝업에서 정렬(float) 버튼만 제외. popover 는 통째로 덮어쓰므로 나머지도 함께 지정
    popover: {
      image: [
        ["resize", ["resizeFull", "resizeHalf", "resizeQuarter", "resizeNone"]],
        ["remove", ["removeMedia"]]
      ],
      link: [["link", ["linkDialogShow", "unlink"]]],
      table: [
        ["add", ["addRowDown", "addRowUp", "addColLeft", "addColRight"]],
        ["delete", ["deleteRow", "deleteCol", "deleteTable"]]
      ]
    },
    callbacks: {
      onImageUpload: function (files) {
        Array.prototype.forEach.call(files, insertImage);
      }
    }
  });

  form.addEventListener("submit", function (e) {
    e.preventDefault();
    var data = new FormData(form);
    var html = $content.summernote("isEmpty") ? "" : $content.summernote("code");
    // 보기 화면에서도 가운데로 보이도록 새 글은 정렬을 본문에 함께 저장
    if (isNew && html) html = '<div style="text-align: center;">' + html + "</div>";
    data.set("content", html);
    if (new Blob([html]).size > MAX_BYTES) {
      alert("사진 용량이 너무 큽니다. 사진 수를 줄여 주세요.");
      return;
    }
    submit.disabled = true;

    fetch(form.getAttribute("action"), { method: "POST", body: data })
      .then(function (res) { return res.json(); })
      .then(function (result) {
        if (result.ok) {
          location.href = "notice.php";
          return;
        }
        alert(result.message);
        submit.disabled = false;
      })
      .catch(function () {
        alert("저장하지 못했습니다. 로그인 상태를 확인한 뒤 다시 시도해 주세요.");
        submit.disabled = false;
      });
  });
});
