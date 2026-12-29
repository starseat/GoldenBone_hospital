// 공지사항 목록은 PHP 에서 DB 로 만듦.
// script.js 가 목록·건수·페이징을 다시 계산하지 않도록 "-db" 이름으로 출력해 두었다가,
// script.js 실행 후 원래 클래스(스타일)로 되돌림
["nt-search", "nt-board-count", "nt-board-list", "nt-board-empty", "nt-paging"].forEach(function (name) {
  var el = document.querySelector("." + name + "-db");
  if (el) el.className = name;
});

// 검색 : 새로고침 없이 건수·목록·안내문구·페이징만 교체 (보던 위치 유지)
// 실패하거나 받은 화면이 예상과 다르면 기존처럼 페이지를 이동
(function () {
  var form = document.querySelector(".nt-search");
  if (!form || !window.fetch || !window.AbortController || !window.DOMParser) return;

  var board = form.closest(".nt-board");
  var input = form.querySelector(".nt-search-input");
  var names = ["nt-board-count", "nt-board-list", "nt-board-empty", "nt-paging"];
  var shown = location.search; // 지금 화면에 보이는 검색 조건
  var request = null;

  function load(url, addHistory) {
    if (request) request.abort(); // 연속 검색은 마지막 것만 반영
    var current = request = new AbortController();

    fetch(url, { signal: current.signal, credentials: "same-origin" })
      .then(function (res) {
        if (!res.ok) throw new Error(res.status);
        return res.text();
      })
      .then(function (html) {
        if (current !== request) return;
        var doc = new DOMParser().parseFromString(html, "text/html");
        var pairs = names.map(function (name) {
          var from = doc.querySelector("." + name + "-db");
          var to = board.querySelector("." + name);
          if (!from || !to) throw new Error(name);
          return [from, to];
        });
        pairs.forEach(function (pair) {
          pair[1].innerHTML = pair[0].innerHTML;
          pair[1].hidden = pair[0].hidden;
        });
        if (addHistory) {
          history[url.search === location.search ? "replaceState" : "pushState"](null, "", url.href);
        }
        shown = url.search;
      })
      .catch(function () {
        if (current !== request) return; // 새 검색 때문에 취소된 요청
        if (addHistory) location.assign(url.href);
        else location.reload();
      });
  }

  form.addEventListener("submit", function (e) {
    e.preventDefault();
    var url = new URL(form.getAttribute("action"), location.href);
    var word = input.value.trim();
    if (word) url.searchParams.set("q", word);
    load(url, true);
  });

  // 뒤로 / 앞으로 가기
  window.addEventListener("popstate", function () {
    input.value = new URLSearchParams(location.search).get("q") || "";
    if (location.search !== shown) load(new URL(location.href), false);
    else if (request) { request.abort(); request = null; }
  });
})();
