//내비게이션 시작
(function () {
  var wrap = document.querySelector(".menu-wrap");
  // 관리자 페이지(01_admin_pc)는 헤더에 메뉴(.menu-nav)가 없음
  if (!wrap || !wrap.querySelector(".menu-nav")) return;

  var toggle = wrap.querySelector(".menu-toggle");
  var closeBtn = wrap.querySelector(".menu-close");
  var dim = wrap.querySelector(".menu-dim");
  var nav = wrap.querySelector(".menu-nav");
  var drawerQuery = window.matchMedia("(max-width: 1464px)");
  var reducedQuery = window.matchMedia("(prefers-reduced-motion: reduce)");
  var SLIDE_MS = 420;
  var motionId = 0;

  function syncDrawer() {
    var closedDrawer = drawerQuery.matches && !wrap.classList.contains("menu-active");
    nav.setAttribute("aria-hidden", closedDrawer ? "true" : "false");
    nav.inert = closedDrawer;
  }

  function clearMotion() {
    nav.getAnimations().forEach(function (anim) {
      anim.cancel();
    });
    dim.getAnimations().forEach(function (anim) {
      anim.cancel();
    });
    nav.style.transform = "";
    dim.classList.remove("menu-slide");
  }

  function slideDrawer(open) {
    if (!drawerQuery.matches) {
      clearMotion();
      return;
    }

    var id = ++motionId;
    clearMotion();
    dim.classList.add("menu-slide");

    var duration = reducedQuery.matches ? 0 : SLIDE_MS;
    var easing = "cubic-bezier(0.22, 1, 0.36, 1)";
    var navAnim = nav.animate(
      [
        { transform: open ? "translateX(100%)" : "translateX(0)" },
        { transform: open ? "translateX(0)" : "translateX(100%)" }
      ],
      { duration: duration, easing: easing, fill: "both" }
    );
    dim.animate(
      [
        { opacity: open ? 0 : 1 },
        { opacity: open ? 1 : 0 }
      ],
      { duration: duration, easing: "ease", fill: "both" }
    );

    navAnim.onfinish = function () {
      if (id !== motionId) return;
      clearMotion();
      if (open) dim.classList.add("menu-slide");
    };
  }

  function slideDrop(item, open) {
    var drop = item.querySelector(".menu-drop");
    if (!drop || !drop.children.length || !drawerQuery.matches) return;

    var token = (Number(drop.dataset.motion) || 0) + 1;
    drop.dataset.motion = String(token);
    drop.getAnimations().forEach(function (anim) {
      anim.cancel();
    });

    drop.style.display = "block";
    drop.style.overflow = "hidden";
    var from = drop.getBoundingClientRect().height;
    drop.style.height = "auto";
    var full = drop.scrollHeight;
    var to = open ? full : 0;
    drop.style.height = from + "px";

    var anim = drop.animate(
      [{ height: from + "px" }, { height: to + "px" }],
      { duration: reducedQuery.matches ? 0 : 320, easing: "ease", fill: "forwards" }
    );

    anim.onfinish = function () {
      if (drop.dataset.motion !== String(token)) return;
      drop.style.height = open ? "auto" : "0px";
      anim.cancel();
    };
  }

  function showDrop(item) {
    if (item.classList.contains("menu-over")) return;
    wrap.querySelectorAll(".menu-item.menu-over").forEach(function (openItem) {
      openItem.classList.remove("menu-over");
    });
    item.classList.add("menu-over");

    var drop = item.querySelector(".menu-drop");
    if (!drop || !drop.children.length) return;
    drop.animate(
      [
        { opacity: 0, transform: "translateY(-8px)" },
        { opacity: 1, transform: "translateY(0)" }
      ],
      { duration: reducedQuery.matches ? 0 : 180, easing: "ease-out" }
    );
  }

  function setOpen(open) {
    var wasOpen = wrap.classList.contains("menu-active");
    if (wasOpen === open) {
      syncDrawer();
      return;
    }

    wrap.classList.toggle("menu-active", open);
    toggle.setAttribute("aria-expanded", open ? "true" : "false");
    document.body.classList.toggle("menu-lock", open);
    if (!open) {
      wrap.querySelectorAll(".menu-item").forEach(function (item) {
        item.classList.remove("menu-active");
        item.classList.remove("menu-over");
        var button = item.querySelector(".menu-more");
        if (button) button.setAttribute("aria-expanded", "false");
      });
    }
    syncDrawer();
    slideDrawer(open);

    if (open) closeBtn.focus();
    else toggle.focus();
  }

  function onTap(el, handler) {
    var touched = false;
    el.addEventListener("touchend", function (event) {
      touched = true;
      event.preventDefault();
      handler();
    });
    el.addEventListener("click", function () {
      if (touched) {
        touched = false;
        return;
      }
      handler();
    });
  }

  wrap.querySelectorAll(".menu-item").forEach(function (item) {
    var drop = item.querySelector(".menu-drop");
    if (!drop || !drop.children.length) return;

    item.addEventListener("mouseover", function (event) {
      if (drawerQuery.matches) return;
      if (item.contains(event.relatedTarget)) return;
      showDrop(item);
    });

    item.addEventListener("mouseout", function (event) {
      if (drawerQuery.matches) return;
      if (item.contains(event.relatedTarget)) return;
      item.classList.remove("menu-over");
    });
  });

  onTap(toggle, function () {
    setOpen(true);
  });
  onTap(closeBtn, function () {
    setOpen(false);
  });
  onTap(dim, function () {
    setOpen(false);
  });

  document.addEventListener("keydown", function (event) {
    if (event.key === "Escape" && wrap.classList.contains("menu-active")) {
      setOpen(false);
    }
  });

  wrap.querySelectorAll(".menu-link, .menu-anchor").forEach(function (link) {
    link.addEventListener("click", function (event) {
      if (!drawerQuery.matches) return;
      var item = link.closest(".menu-item");
      var drop = item && item.querySelector(".menu-drop");
      if (link.classList.contains("menu-link") && drop && drop.children.length) {
        event.preventDefault();
        toggleDrop(item);
        return;
      }
      setOpen(false);
    });
  });

  function closeDrop(item) {
    if (!item.classList.contains("menu-active")) return;
    item.classList.remove("menu-active");
    var button = item.querySelector(".menu-more");
    if (button) button.setAttribute("aria-expanded", "false");
    slideDrop(item, false);
  }

  function openDrop(item) {
    item.classList.add("menu-active");
    item.classList.add("menu-over");
    var button = item.querySelector(".menu-more");
    if (button) button.setAttribute("aria-expanded", "true");
    slideDrop(item, true);
  }

  function toggleDrop(item) {
    var willOpen = !item.classList.contains("menu-over");
    wrap.querySelectorAll(".menu-item").forEach(function (other) {
      if (other !== item) {
        other.classList.remove("menu-over");
        closeDrop(other);
      }
    });
    if (willOpen) openDrop(item);
    else {
      item.classList.remove("menu-over");
      closeDrop(item);
    }
  }

  wrap.querySelectorAll(".menu-more").forEach(function (button) {
    button.addEventListener("click", function (event) {
      event.preventDefault();
      event.stopPropagation();
      if (!drawerQuery.matches) return;

      var item = button.closest(".menu-item");
      var drop = item.querySelector(".menu-drop");
      if (!drop || !drop.children.length) return;
      toggleDrop(item);
    });
  });

  drawerQuery.addEventListener("change", function () {
    wrap.querySelectorAll(".menu-over").forEach(function (item) {
      item.classList.remove("menu-over");
    });
    if (!drawerQuery.matches) setOpen(false);
    else syncDrawer();
  });

  syncDrawer();
})();
//내비게이션 끝

//오시는길 지도
(function () {
  var canvas = document.getElementById("locationMap");
  if (!canvas) return;

  var key = canvas.dataset.key || "";

  function createMap() {
    var hospital = new naver.maps.LatLng(35.8394617, 128.6245928);
    var map = new naver.maps.Map(canvas, {
      center: hospital,
      zoom: 16,
      minZoom: 11,
      zoomControl: true,
      zoomControlOptions: {
        position: naver.maps.Position.TOP_RIGHT
      },
      draggable: true,
      pinchZoom: true,
      scrollWheel: true,
      keyboardShortcuts: true,
      disableDoubleClickZoom: false
    });

    window.addEventListener("resize", function () {
      var center = map.getCenter();
      naver.maps.Event.trigger(map, "resize");
      map.setCenter(center);
    });
  }

  if (window.naver && window.naver.maps) {
    createMap();
    return;
  }

  if (!key) return;

  window.initLocationMap = createMap;
  var script = document.createElement("script");
  script.src = "https://oapi.map.naver.com/openapi/v3/maps.js?ncpKeyId=" + encodeURIComponent(key) + "&callback=initLocationMap";
  document.head.appendChild(script);
})();
//오시는길 지도 끝

//서브탭
(function () {
  var tab = document.querySelector(".sub-tab");
  if (!tab) return;

  var items = tab.querySelectorAll(".sub-tab-item");
  var panels = tab.querySelectorAll(".sub-tab-panel");
  if (!items.length || !panels.length) return;

  function panelById(id) {
    for (var i = 0; i < panels.length; i++) {
      if (panels[i].getAttribute("data-tab") === id) return panels[i];
    }
    return null;
  }

  function show(id) {
    if (!panelById(id)) return;
    items.forEach(function (item) {
      var link = item.querySelector(".sub-tab-link");
      var on = !!(link && link.getAttribute("href") === "#" + id);
      item.classList.toggle("is-active", on);
    });
    panels.forEach(function (panel) {
      panel.classList.toggle("is-active", panel.getAttribute("data-tab") === id);
    });
    // 숨겨져 있던 탭 안 지도(오시는길) 크기 다시 계산
    window.dispatchEvent(new Event("resize"));
  }

  tab.addEventListener("click", function (e) {
    var link = e.target.closest(".sub-tab-link");
    if (!link || !tab.contains(link)) return;
    var id = (link.getAttribute("href") || "").replace(/^#/, "");
    if (!panelById(id)) return;
    e.preventDefault();
    show(id);
  });

  var hash = (location.hash || "").replace(/^#/, "");
  if (panelById(hash)) show(hash);

  // 같은 페이지에서 상단 하위 메뉴를 누르면 새로고침 없이 해당 탭 열기
  document.querySelectorAll(".menu-anchor").forEach(function (anchor) {
    anchor.addEventListener("click", function (e) {
      if (anchor.pathname !== location.pathname || !panelById(anchor.hash.slice(1))) return;
      var link = tab.querySelector('.sub-tab-link[href="' + anchor.hash + '"]');
      if (!link) return;
      e.preventDefault();
      link.click();
      window.scrollTo(0, 0);
    });
  });
})();
//서브탭 끝

//공지사항 (검색, 뷰어 열기/닫기)
(function () {
  var board = document.querySelector(".nt-board");
  if (!board) return;

  var view = document.querySelector(".nt-view");
  var form = board.querySelector(".nt-search");
  var input = board.querySelector(".nt-search-input");
  var list = board.querySelector(".nt-board-list");
  var items = board.querySelectorAll(".nt-board-list li");
  var count = board.querySelector(".nt-board-count");
  var empty = board.querySelector(".nt-board-empty");
  var paging = board.querySelector(".nt-paging");
  var PER_PAGE = 10; // 한 페이지 글 수
  var MAX_NOTICE = 5; // 공지 최대 노출 수
  var notices = [];
  var posts = [];
  var page = 1;

  // 공지(뱃지 있는 글)와 일반 글 나누기
  function filter(word) {
    notices = [];
    posts = [];
    items.forEach(function (li) {
      var tit = li.querySelector(".nt-board-tit");
      var on = !word || (tit && tit.textContent.toLowerCase().indexOf(word) > -1);
      if (!on) return;
      if (li.querySelector(".nt-board-badge")) {
        if (notices.length < MAX_NOTICE) notices.push(li);
      } else {
        posts.push(li);
      }
    });
  }

  // 공지는 매 페이지 위에 고정, 남은 칸만큼 일반 글 보이기
  function render() {
    var slot = Math.max(PER_PAGE - notices.length, 1);
    var pages = Math.max(Math.ceil(posts.length / slot), 1);
    if (page > pages) page = pages;
    var start = (page - 1) * slot;

    items.forEach(function (li) { li.hidden = true; });
    notices.forEach(function (li) { li.hidden = false; });
    posts.slice(start, start + slot).forEach(function (li) { li.hidden = false; });

    var total = notices.length + posts.length;
    if (count) count.textContent = total;
    if (list) list.hidden = total === 0;
    if (empty) empty.hidden = total > 0;

    if (!paging) return;
    paging.innerHTML = "";
    paging.hidden = total === 0;
    for (var p = 1; p <= pages; p++) {
      var btn = document.createElement("button");
      btn.type = "button";
      btn.textContent = p;
      btn.setAttribute("data-page", p);
      if (p === page) {
        btn.className = "is-active";
        btn.setAttribute("aria-current", "page");
      }
      paging.appendChild(btn);
    }
  }

  if (paging) {
    paging.addEventListener("click", function (e) {
      var btn = e.target.closest("button");
      if (!btn) return;
      page = Number(btn.getAttribute("data-page"));
      render();
    });
  }

  // 검색: 제목에 검색어가 들어간 글만 보이기
  if (form && input) {
    form.addEventListener("submit", function (e) {
      e.preventDefault();
      filter(input.value.trim().toLowerCase());
      page = 1;
      render();
    });
  }

  filter("");
  render();

  // 뷰어: 목록 글을 누르면 소개, 목록 대신 뷰어 보이기
  if (!view) return;
  var intro = board.parentNode.querySelector(".nt-intro");
  var links = board.querySelectorAll(".nt-board-link");
  var vMark = view.querySelector(".nt-view-mark");
  var vTit = view.querySelector(".nt-view-tit");
  var vDate = view.querySelector(".nt-view-date");
  var vPrev = view.querySelector(".nt-view-prev");
  var vNext = view.querySelector(".nt-view-next");
  var vBody = view.querySelector(".nt-view-body");
  var demoBody = vBody ? vBody.innerHTML : "";
  var current = 0;

  function openView(i) {
    var link = links[i];
    if (!link) return;
    current = i;
    var mark = link.querySelector(".nt-board-badge, .nt-board-num");
    vMark.innerHTML = "";
    if (mark) vMark.appendChild(mark.cloneNode(true));
    vTit.textContent = link.querySelector(".nt-board-tit").textContent;
    vDate.textContent = link.querySelector(".nt-board-date").textContent;
    // 본문: 글 안에 .nt-board-cont(hidden)가 있으면 그 내용, 없으면 데모 본문 + 글 제목
    if (vBody) {
      var cont = link.parentNode.querySelector(".nt-board-cont");
      vBody.innerHTML = cont ? cont.innerHTML : demoBody;
      var p = vBody.querySelector("p");
      if (!cont && p) p.textContent = vTit.textContent + " 데모 본문입니다.";
    }
    // 목록은 최신글이 위: 이전 게시글 = 아래 글, 다음 게시글 = 위 글
    vPrev.classList.toggle("is-disabled", i >= links.length - 1);
    vNext.classList.toggle("is-disabled", i <= 0);
    if (intro) intro.hidden = true;
    board.hidden = true;
    view.hidden = false;
  }

  function closeView() {
    // 보던 글이 있는 페이지로 목록 맞추기
    var li = links[current] && links[current].parentNode;
    var idx = posts.indexOf(li);
    if (idx > -1) {
      page = Math.floor(idx / Math.max(PER_PAGE - notices.length, 1)) + 1;
      render();
    }
    if (intro) intro.hidden = false;
    board.hidden = false;
    view.hidden = true;
  }

  links.forEach(function (link, i) {
    link.addEventListener("click", function (e) {
      e.preventDefault();
      openView(i);
    });
  });

  vPrev.addEventListener("click", function (e) {
    e.preventDefault();
    openView(current + 1);
    view.scrollIntoView({ behavior: "smooth", block: "start" });
  });

  vNext.addEventListener("click", function (e) {
    e.preventDefault();
    openView(current - 1);
    view.scrollIntoView({ behavior: "smooth", block: "start" });
  });

  // 목록 보기 버튼
  var vList = view.querySelector(".nt-view-list");
  if (vList) {
    vList.addEventListener("click", function () {
      closeView();
      (intro || board).scrollIntoView({ behavior: "smooth", block: "start" });
    });
  }

  // 공지사항 탭을 다시 누르면 목록으로
  document.querySelectorAll('.sub-tab-link[href="#tab1"]').forEach(function (tabLink) {
    tabLink.addEventListener("click", closeView);
  });
})();
//공지사항 끝

//리스트 순차 등장 (증상 리스트, 체크 리스트)
(function () {
  if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;

  var GAP_MS = 180; // 항목 사이 간격
  var LINE = 0.88; // 화면 높이의 88% 지점을 넘으면 등장

  // 화면에 들어오면 나타나고, 벗어나면 사라짐 (스크롤 위아래 모두 반복)
  function motionList(list) {
    var items = Array.prototype.slice.call(list.querySelectorAll("li"));
    var nextTime = 0;
    var ticking = false;

    function update() {
      ticking = false;
      // offsetTop은 transform의 영향을 받지 않아 모션 중에도 위치 판정이 흔들리지 않음
      var base = list.getBoundingClientRect().top - list.offsetTop;
      var line = window.innerHeight * LINE;
      var enter = [];

      items.forEach(function (item) {
        var top = base + item.offsetTop;
        var inView = top < line && top + item.offsetHeight > 0;
        if (!inView) item.classList.remove("is-show");
        else if (!item.classList.contains("is-show")) enter.push(item);
      });
      if (!list.querySelector(".is-show")) nextTime = 0;

      enter.forEach(function (item) {
        var now = performance.now();
        var start = Math.max(now, nextTime);
        nextTime = start + GAP_MS;
        item.style.setProperty("--delay", Math.round(start - now) + "ms");
        item.classList.add("is-show");
      });
    }

    function requestUpdate() {
      if (ticking) return;
      ticking = true;
      requestAnimationFrame(update);
    }

    list.classList.add("is-motion");
    window.addEventListener("scroll", requestUpdate, { passive: true });
    window.addEventListener("resize", requestUpdate);
    window.addEventListener("load", requestUpdate);
    requestUpdate();
  }

  document.querySelectorAll(".sp-symptom-list, .sp-check-list, .tr-symptom-list").forEach(motionList);
})();
//리스트 순차 등장 끝

//원장님 인사말 문구 순차 등장 (첫 번째 줄 → 두 번째 줄, 스크롤 위아래 모두 반복)
(function () {
  if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;

  var quote = document.querySelector(".gt-quote");
  if (!quote) return;

  var GAP_MS = 250; // 줄 사이 간격
  var LINE = 0.88; // 화면 높이의 88% 지점을 넘으면 등장
  var lines = quote.querySelectorAll("span");
  var header = document.querySelector(".menu-wrap");
  var ticking = false;

  lines.forEach(function (line, i) {
    line.style.setProperty("--delay", i * GAP_MS + "ms");
  });

  // 두 줄을 한 묶음으로 판정해 스크롤을 올릴 때도 첫 번째 줄부터 등장
  function update() {
    ticking = false;
    var rect = quote.getBoundingClientRect();
    var top = header ? Math.max(header.getBoundingClientRect().bottom, 0) : 0;
    var line = window.innerHeight * LINE;
    // 나타날 때: 문구 전체가 헤더 아래로 들어왔을 때 / 사라질 때: 화면을 벗어났을 때
    if (rect.bottom <= top || rect.top >= line) quote.classList.remove("is-show");
    else if (rect.top >= top) quote.classList.add("is-show");
  }

  function requestUpdate() {
    if (ticking) return;
    ticking = true;
    requestAnimationFrame(update);
  }

  quote.classList.add("is-motion");
  window.addEventListener("scroll", requestUpdate, { passive: true });
  window.addEventListener("resize", requestUpdate);
  window.addEventListener("load", requestUpdate);
  requestUpdate();
})();
//원장님 인사말 문구 순차 등장 끝

//치료 프로그램 탭
(function () {
  var wrap = document.querySelector(".sp-program");
  if (!wrap) return;

  var btns = wrap.querySelectorAll(".sp-program-btn");
  var panels = wrap.querySelectorAll(".sp-program-panel");
  var prev = wrap.querySelector(".arrow-prev");
  var next = wrap.querySelector(".arrow-next");
  if (!btns.length || !panels.length) return;
  var current = 0;

  function show(index) {
    current = (index + btns.length) % btns.length;
    var id = btns[current].getAttribute("data-tab");
    btns.forEach(function (btn, i) {
      var on = i === current;
      btn.classList.toggle("is-active", on);
      btn.setAttribute("aria-selected", on ? "true" : "false");
    });
    panels.forEach(function (panel) {
      panel.classList.toggle("is-active", panel.getAttribute("data-tab") === id);
    });
  }

  btns.forEach(function (btn, i) {
    btn.addEventListener("click", function () {
      show(i);
    });
  });
  if (prev) prev.addEventListener("click", function () { show(current - 1); });
  if (next) next.addEventListener("click", function () { show(current + 1); });

  var tab = wrap.querySelector(".sp-program-tab");
  if (!tab) return;

  // 터치는 브라우저 기본 스크롤(관성 포함)을 그대로 쓰고, 아래 끌기는 마우스에서만 동작
  var mobileQuery = window.matchMedia("(max-width: 767px)");
  var dragging = false;
  var moved = false;
  var startX = 0;
  var startScroll = 0;

  function onMove(e) {
    if (!dragging) return;
    var dx = e.clientX - startX;
    if (Math.abs(dx) <= 6) return;
    moved = true;
    tab.scrollLeft = startScroll - dx;
    e.preventDefault();
  }

  function endDrag() {
    dragging = false;
    tab.classList.remove("is-dragging");
    document.removeEventListener("pointermove", onMove);
    document.removeEventListener("pointerup", endDrag);
    document.removeEventListener("pointercancel", endDrag);
  }

  tab.addEventListener("pointerdown", function (e) {
    moved = false;
    if (e.pointerType !== "mouse" || !mobileQuery.matches || e.button > 0) return;
    dragging = true;
    startX = e.clientX;
    startScroll = tab.scrollLeft;
    tab.classList.add("is-dragging");
    document.addEventListener("pointermove", onMove);
    document.addEventListener("pointerup", endDrag);
    document.addEventListener("pointercancel", endDrag);
  });
  tab.addEventListener("click", function (e) {
    if (!moved) return;
    e.preventDefault();
    e.stopPropagation();
    moved = false;
  }, true);
})();
//치료 프로그램 탭 끝

//레이어 팝업 (개인정보처리방침, 관리자 로그인, 확인 팝업)
(function () {
  var tablet = window.matchMedia("(max-width: 1464px)");

  // name: 클래스 앞부분 (privacy, admin, delete, logout) / focusSel: 열었을 때 포커스 / pcOnly: 태블릿 이하에서는 열지 않음
  function layerPop(name, focusSel, pcOnly) {
    var pop = document.getElementById(name + "Pop");
    if (!pop) return;
    // 관리자 페이지 팝업(.mng-pop)은 창 너비와 상관없이 열림
    if (pop.classList.contains("mng-pop")) pcOnly = false;

    // 확인 팝업(.confirm-pop)은 닫기·dim 클래스를 같이 씀
    var closeBtn = pop.querySelector("." + name + "-close, .confirm-close");
    var dim = pop.querySelector("." + name + "-dim, .confirm-dim");
    var lastFocus = null;

    function openPop(e) {
      if (e) e.preventDefault();
      if (pcOnly && tablet.matches) return;
      lastFocus = document.activeElement;
      pop.hidden = false;
      document.body.classList.add("is-pop");
      var target = pop.querySelector(focusSel);
      if (target) target.focus();
    }

    function closePop() {
      if (pop.hidden) return;
      pop.hidden = true;
      document.body.classList.remove("is-pop");
      if (lastFocus) lastFocus.focus();
    }

    document.querySelectorAll("." + name + "-open").forEach(function (link) {
      link.addEventListener("click", openPop);
    });
    if (closeBtn) closeBtn.addEventListener("click", closePop);
    if (dim) dim.addEventListener("click", closePop);
    document.addEventListener("keydown", function (e) {
      if (e.key === "Escape") closePop();
    });

    // PC 전용 팝업은 태블릿 해상도로 바뀌면 닫기
    if (pcOnly) {
      var onChange = function () { if (tablet.matches) closePop(); };
      if (tablet.addEventListener) tablet.addEventListener("change", onChange);
      else if (tablet.addListener) tablet.addListener(onChange);
    }

    return { open: openPop, close: closePop };
  }

  layerPop("privacy", ".privacy-close", false);
  layerPop("admin", ".admin-input", true);
  // 확인 팝업: .delete-open / .logout-open 링크로 열기 (확인 버튼 동작은 개발 연결)
  layerPop("delete", ".confirm-btn", true);
  layerPop("logout", ".confirm-btn", true);

  // 로그아웃 확인 : 바로 메인으로 이동 (로그아웃 처리는 개발 연결)
  var logoutBtn = document.querySelector("#logoutPop .confirm-btn");
  if (logoutBtn) logoutBtn.addEventListener("click", function () { location.href = "index.html"; });

  // 게시물 작성 : 상단 공지가 이미 5개면 체크를 막고 안내 팝업
  var limitPop = layerPop("limit", ".confirm-btn", true);
  var check = document.querySelector(".mng-check");
  if (limitPop && check) {
    document.querySelector("#limitPop .confirm-btn").addEventListener("click", limitPop.close);
    check.addEventListener("change", function () {
      if (!check.checked || Number(check.dataset.count) < 5) return;
      check.checked = false;
      limitPop.open();
    });
  }
})();
//레이어 팝업 끝

//원장님 인사말 논문 리스트 (연도 버튼 누르면 펼치기/닫기, 하나만 열림)
(function () {
  var btns = document.querySelectorAll(".gt-year-btn");
  if (!btns.length) return;

  // 높이·아래 여백·투명도를 함께 움직임 (여백이 남으면 닫힐 때 끝에서 뚝 끊김)
  function slideList(list, open) {
    var reduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    var closed = { height: "0px", paddingBottom: "0px", opacity: 0 };
    var from = closed;

    if (!list.hidden) {
      var now = window.getComputedStyle(list);
      from = { height: now.height, paddingBottom: now.paddingBottom, opacity: now.opacity };
    }
    list.getAnimations().forEach(function (anim) {
      anim.cancel();
    });

    list.hidden = false;
    var full = window.getComputedStyle(list);
    var to = open ? { height: full.height, paddingBottom: full.paddingBottom, opacity: 1 } : closed;

    // 아래쪽 기준으로 붙여서 회색 박스 하단이 잘리지 않고 버튼 밑으로 접힘
    list.style.overflow = "hidden";
    list.style.justifyContent = "flex-end";

    var anim = list.animate([from, to], {
      duration: reduced ? 0 : 420,
      easing: "cubic-bezier(0.4, 0, 0.2, 1)",
      fill: "forwards"
    });

    // 도중에 다시 누르면 cancel되어 onfinish는 실행되지 않음
    anim.onfinish = function () {
      list.hidden = !open;
      list.style.overflow = "";
      list.style.justifyContent = "";
      anim.cancel();
    };
  }

  function setOpen(year, open) {
    var btn = year.querySelector(".gt-year-btn");
    var list = year.querySelector(".gt-year-list");
    year.classList.toggle("is-open", open);
    if (btn) btn.setAttribute("aria-expanded", open ? "true" : "false");
    if (list) slideList(list, open);
  }

  btns.forEach(function (btn) {
    btn.addEventListener("click", function () {
      var year = btn.closest(".gt-year");
      var open = !year.classList.contains("is-open");
      // 같은 리스트(국제/국내)에서 열려 있던 연도는 닫기
      if (open) {
        year.parentNode.querySelectorAll(".gt-year.is-open").forEach(function (other) {
          if (other !== year) setOpen(other, false);
        });
      }
      setOpen(year, open);
    });
  });
})();
//원장님 인사말 논문 리스트 끝

//진료 안내 - 병원 둘러보기 (층 전환, 좌우 버튼·썸네일로 사진 이동)
(function () {
  var tour = document.querySelector(".ci-tour");
  if (!tour) return;

  var floorBtns = tour.querySelectorAll(".ci-floor .sp-program-btn");
  var galleries = tour.querySelectorAll(".ci-gallery");

  galleries.forEach(function (gallery) {
    var photo = gallery.querySelector(".ci-photo");
    var list = gallery.querySelector(".ci-photo-list");
    var thumbs = gallery.querySelectorAll(".ci-thumb-btn");
    var total = thumbs.length;
    var current = 0;
    var touchX = null;

    function go(i) {
      current = (i + total) % total;
      list.style.transform = "translateX(" + -100 * current + "%)";
      thumbs.forEach(function (thumb, n) {
        thumb.classList.toggle("is-active", n === current);
      });
    }

    gallery.querySelector(".ci-prev").addEventListener("click", function () { go(current - 1); });
    gallery.querySelector(".ci-next").addEventListener("click", function () { go(current + 1); });
    thumbs.forEach(function (thumb, n) {
      thumb.addEventListener("click", function () { go(n); });
    });

    // 모바일: 사진을 좌우로 밀어서 넘기기
    photo.addEventListener("touchstart", function (e) { touchX = e.touches[0].clientX; }, { passive: true });
    photo.addEventListener("touchend", function (e) {
      if (touchX === null) return;
      var dx = e.changedTouches[0].clientX - touchX;
      touchX = null;
      if (Math.abs(dx) > 40) go(current + (dx < 0 ? 1 : -1));
    });
  });

  floorBtns.forEach(function (btn) {
    btn.addEventListener("click", function () {
      var floor = btn.getAttribute("data-floor");
      floorBtns.forEach(function (other) {
        other.classList.toggle("is-active", other === btn);
      });
      galleries.forEach(function (gallery) {
        var on = gallery.getAttribute("data-floor") === floor;
        gallery.classList.toggle("is-active", on);
        gallery.hidden = !on;
      });
    });
  });
})();
//진료 안내 - 병원 둘러보기 끝

//진료 안내 - 검사·치료 장비 (무한 롤링, 왼쪽 첫 칸이 선택 영역)
(function () {
  var slider = document.querySelector(".ci-slider");
  if (!slider) return;

  var track = slider.querySelector(".ci-track");
  var origin = Array.prototype.slice.call(track.children);
  var total = origin.length;
  if (!total) return;

  // 앞뒤로 한 벌씩 복제해서 3벌로 이어 붙이기 (가운데 벌이 원본)
  origin.forEach(function (card) {
    var clone = card.cloneNode(true);
    clone.setAttribute("aria-hidden", "true");
    track.appendChild(clone);
  });
  for (var i = total - 1; i >= 0; i--) {
    var clone = origin[i].cloneNode(true);
    clone.setAttribute("aria-hidden", "true");
    track.insertBefore(clone, track.firstChild);
  }
  var cards = Array.prototype.slice.call(track.children);

  var active = total;   // 선택 영역(파란 카드)에 있는 카드 번호
  var step = 0;         // 카드 한 칸 이동 거리 (기본 카드 너비 + 간격)
  var drag = 0;         // 드래그 중 이동량
  var SWIPE_MIN = 8;    // 터치로 이만큼(px)만 밀어도 다음 카드로 이동
  var startX = 0;
  var startY = 0;
  var swipe = 0;        // 터치로 민 거리
  var base = 0;         // 이동 애니메이션 중에 터치했을 때 남아 있던 거리
  var pointerId = null;
  var isDown = false;
  var moved = false;
  var resetTimer = null;
  var sliderWidth = 0;
  var wheelSum = 0;
  var wheelLock = false;

  // 선택 카드보다 앞쪽 카드는 모두 기본 너비라서 선택 카드 위치 = 번호 x 한 칸
  function measure() {
    var sample = cards[(active + Math.floor(cards.length / 2)) % cards.length];
    var gap = parseFloat(getComputedStyle(track).columnGap) || 0;
    step = sample.offsetWidth + gap;
  }

  function render(anim) {
    if (!step) measure();
    track.classList.toggle("is-anim", !!anim);
    track.style.transform = "translateX(" + (-active * step + drag) + "px)";
  }

  function setActive(i) {
    active = i;
    cards.forEach(function (card, n) {
      card.classList.toggle("is-active", n === active);
    });
  }

  // 원본 벌을 벗어나면 같은 모양의 원본 카드로 몰래 옮기기
  function normalize() {
    if (active >= total && active < total * 2) return;
    track.classList.add("is-reset");
    setActive(active < total ? active + total : active - total);
    render(false);
    void track.offsetWidth;
    track.classList.remove("is-reset");
  }

  // 이동이 끝난 뒤에 원본 카드로 옮기기
  function settle() {
    clearTimeout(resetTimer);
    resetTimer = setTimeout(function () {
      if (!isDown) normalize();
    }, 550);
  }

  function go(i) {
    setActive(i);
    drag = 0;
    render(true);
    settle();
  }

  // 화면에 지금 보이는 위치와 선택 카드 위치의 차이
  function remain() {
    var matrix = getComputedStyle(track).transform.match(/matrix\(([^)]+)\)/);
    return matrix ? parseFloat(matrix[1].split(",")[4]) + active * step : 0;
  }

  // 마우스: 끄는 만큼 이동, 반 칸 넘으면 선택 카드 변경 / 터치: 살짝만 밀어도 한 번에 한 칸
  slider.addEventListener("pointerdown", function (e) {
    if (!e.isPrimary || (e.pointerType === "mouse" && e.button !== 0)) return;
    isDown = true;
    moved = false;
    pointerId = e.pointerId;
    startX = e.clientX;
    startY = e.clientY;
    swipe = 0;
    clearTimeout(resetTimer);
    // 터치는 이어 붙인 카드가 모자랄 때만 옮기기 (연속으로 밀 때 이동이 끊기지 않게)
    var view = Math.ceil(window.innerWidth / step) + 1;
    if (e.pointerType === "mouse") {
      normalize();
    } else if (active < 2 || active > cards.length - view) {
      drag = remain();
      normalize();
      drag = 0;
      render(true);
    }
  });

  slider.addEventListener("pointermove", function (e) {
    if (!isDown || e.pointerId !== pointerId) return;
    var isMouse = e.pointerType === "mouse";
    var dx = e.clientX - startX;
    if (!moved) {
      var dy = Math.abs(e.clientY - startY);
      if (!isMouse && dy >= SWIPE_MIN && dy > Math.abs(dx)) {
        // 세로로 밀면 화면 스크롤이므로 카드는 그대로
        isDown = false;
        settle();
        return;
      }
      if (Math.abs(dx) < (isMouse ? 6 : SWIPE_MIN)) return;
      moved = true;
      base = isMouse ? 0 : remain();
      slider.classList.add("is-dragging");
      slider.setPointerCapture(e.pointerId);
    }
    if (!isMouse) {
      swipe = Math.max(-step, Math.min(step, dx));
      drag = base + swipe;
      render(false);
      return;
    }
    drag = dx;
    while (drag < -step / 2) {
      setActive(active + 1);
      drag += step;
      startX -= step;
    }
    while (drag > step / 2) {
      setActive(active - 1);
      drag -= step;
      startX += step;
    }
    if (active < 1 || active > cards.length - 2) normalize();
    render(false);
  });

  function release(e) {
    if (!isDown || e.pointerId !== pointerId) return;
    isDown = false;
    slider.classList.remove("is-dragging");
    if (!moved) {
      settle();
      return;
    }
    // 터치는 민 방향으로 한 칸, 처음 자리로 되돌아왔으면 그대로
    var move = 0;
    if (e.pointerType !== "mouse" && Math.abs(swipe) >= SWIPE_MIN) move = swipe < 0 ? 1 : -1;
    go(active + move);
  }
  slider.addEventListener("pointerup", release);
  slider.addEventListener("pointercancel", release);

  // 카드를 누르면 그 카드가 선택 영역으로 이동
  track.addEventListener("click", function (e) {
    if (moved) {
      e.preventDefault();
      return;
    }
    var card = e.target.closest(".ci-card");
    if (!card) return;
    var idx = cards.indexOf(card);
    if (idx !== active) go(idx);
  });

  // 가로 스크롤(트랙패드 좌우, Shift + 휠)로 한 칸씩 이동
  slider.addEventListener("wheel", function (e) {
    var delta = Math.abs(e.deltaX) > Math.abs(e.deltaY) ? e.deltaX : (e.shiftKey ? e.deltaY : 0);
    if (!delta) return;
    e.preventDefault();
    if (wheelLock) return;
    wheelSum += delta;
    if (Math.abs(wheelSum) < 30) return;
    go(active + (wheelSum > 0 ? 1 : -1));
    wheelSum = 0;
    wheelLock = true;
    setTimeout(function () { wheelLock = false; }, 450);
  }, { passive: false });

  // 크기 바뀌면(탭 전환 포함) 한 칸 거리 다시 계산 (해상도 바뀔 때 크기 전환 애니메이션은 끄고 재기)
  // 모바일 주소창이 접히고 펴질 때처럼 너비가 그대로면 건너뛰기
  window.addEventListener("resize", function () {
    if (slider.offsetWidth === sliderWidth) return;
    sliderWidth = slider.offsetWidth;
    track.classList.add("is-reset");
    measure();
    render(false);
    void track.offsetWidth;
    track.classList.remove("is-reset");
  });

  setActive(active);
  render(false);
})();
//진료 안내 - 검사·치료 장비 끝

//퀵메뉴 멈추는 위치 시작
(function () {
  var quick = document.querySelector(".quick-wrap");
  var info = document.querySelector(".ft-info");
  var reserve = document.querySelector(".ft-info-reserve");
  if (!quick || !info || !reserve) return;
  var tabletQuery = window.matchMedia("(max-width: 1464px)");

  // 태블릿·모바일: .ft-info-reserve 위에서 멈추도록 거리만큼 내리기 / PC: 끝까지 따라다니므로 0
  function setStop() {
    var gap = tabletQuery.matches ? reserve.getBoundingClientRect().top - info.getBoundingClientRect().top : 0;
    quick.style.marginTop = gap + "px";
    quick.style.marginBottom = -gap + "px";
  }

  // 해상도나 글자 줄 수가 바뀌면 다시 계산
  new ResizeObserver(setStop).observe(info);
  setStop();
})();
//퀵메뉴 멈추는 위치 끝

//관리자 게시물 작성 - 본문 편집 시작 (글씨 굵게, 정렬, 이미지 추가)
(function () {
  var body = document.querySelector(".mng-body");
  if (!body) return;
  var bold = document.querySelector(".mng-bold");
  var align = document.querySelector(".mng-align");
  var file = document.querySelector(".mng-image input");
  var range = null;

  // 정렬·이미지 선택 창을 여는 동안 본문의 커서 위치를 기억
  document.addEventListener("selectionchange", function () {
    var sel = window.getSelection();
    if (!sel.rangeCount || !body.contains(sel.anchorNode)) return;
    range = sel.getRangeAt(0).cloneRange();
    var on = document.queryCommandState("bold");
    bold.classList.toggle("is-active", on);
    bold.setAttribute("aria-pressed", String(on));
  });

  function run(command, value) {
    var saved = range;
    body.focus();
    if (saved) {
      var sel = window.getSelection();
      sel.removeAllRanges();
      sel.addRange(saved);
    }
    document.execCommand(command, false, value);
    range = window.getSelection().getRangeAt(0).cloneRange();
  }

  bold.addEventListener("mousedown", function (e) { e.preventDefault(); });
  bold.addEventListener("click", function () { run("bold"); });
  align.addEventListener("change", function () {
    run(align.value);
    align.value = "";
  });
  // 이미지는 미리보기로만 본문에 넣음 (서버 업로드는 개발 연결)
  file.addEventListener("change", function () {
    if (!file.files[0]) return;
    var reader = new FileReader();
    reader.onload = function () { run("insertImage", reader.result); };
    reader.readAsDataURL(file.files[0]);
    file.value = "";
  });
})();
//관리자 게시물 작성 - 본문 편집 끝
