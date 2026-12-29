// 공지사항 목록은 PHP 에서 DB 로 만듦.
// script.js 가 목록·건수·페이징을 다시 계산하지 않도록 "-db" 이름으로 출력해 두었다가,
// script.js 실행 후 원래 클래스(스타일)로 되돌림
["nt-search", "nt-board-count", "nt-board-list", "nt-board-empty", "nt-paging"].forEach(function (name) {
  var el = document.querySelector("." + name + "-db");
  if (el) el.className = name;
});
