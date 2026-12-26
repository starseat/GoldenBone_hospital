    <!-- [공통] 확인 팝업 (PC 전용) : 로그아웃 -->
    <div class="confirm-pop mng-pop" id="logoutPop" role="dialog" aria-modal="true" aria-labelledby="logoutTit" hidden>
      <div class="confirm-dim"></div>
      <div class="confirm-box">
        <button class="confirm-close" type="button"><span class="blind">닫기</span></button>
        <h2 class="confirm-tit" id="logoutTit">로그아웃 하시겠습니까?</h2>
        <button class="confirm-btn" type="button">확인</button>
      </div>
    </div>
    <!-- [공통] 확인 팝업 끝 -->
    <form id="logoutForm" action="logout.php" method="post" hidden>
      <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
    </form>

    <script src="<?= $base ?? '' ?>js/script.js"></script>
    <script src="js/admin.js"></script>
  </body>
</html>
