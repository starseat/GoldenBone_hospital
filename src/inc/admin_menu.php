    <!-- [공통] 메뉴-->
    <div class="menu-wrap">
      <div class="menu-inner">
        <h1 class="menu-logo">
          <a class="menu-home" href="<?= $base ?? '' ?>index.php">
            <img src="<?= $base ?? '' ?>img/logo.svg" alt="황금본정형외과의원">
          </a>
        </h1>
        <p class="mng-label">관리자</p>
        <ul class="mng-util">
          <li><a href="<?= $base ?? '' ?>index.php">홈페이지</a></li>
          <li><a href="<?= $base ?? '' ?>notice.php">공지 사항</a></li>
          <li><a class="logout-open" href="#logoutPop">로그아웃</a></li>
        </ul>
      </div>
    </div>
    <!-- [공통] 메뉴 끝-->
