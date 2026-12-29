    <!-- [공통] 푸터 -->
    <footer class="footer">
      <div class="footer-inner">
        <div class="footer-logo"><img src="img/logo_footer.svg" alt="황금본정형외과의원"></div>
        <div class="footer-txt">
          <address>
            <em class="lb">황금본정형외과</em><span class="bar">|</span><em class="lb">대표자</em> 김범수<span class="bar">|</span><em class="lb">사업자등록번호</em> 642-98-01611<br>
            <em class="lb">TEL.</em> 053-248-8899<span class="bar">|</span><em class="lb">FAX.</em> 053-248-8898<span class="bar">|</span>대구광역시 수성구 청수로 152 2-3층
          </address>
          <p class="copy">COPYRIGHT © 2026 GOLDEN BONE ORTHOPEDIC CLINIC.<br class="mo"> ALL RIGHTS RESERVED.</p>
          <ul class="footer-links">
            <li><a class="privacy-open" href="#privacyPop">개인정보처리방침</a></li>
<?php if (!empty($_SESSION['is_login'])): ?>
            <li class="admin"><a href="common/logout.php">관리자 로그아웃</a></li>
<?php else: ?>
            <li class="admin"><a class="admin-open" href="#adminPop">관리자 페이지</a></li>
<?php endif; ?>
          </ul>
        </div>
      </div>
    </footer>
    <!-- [공통] 푸터 끝-->
<?php require __DIR__ . '/popup.php'; ?>
