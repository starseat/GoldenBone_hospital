<?php
/**
 * 공통 스크립트 + </body></html>
 * include 전에 선택적으로 지정:
 *   $page_scripts : 추가 JS 경로 배열 (script.js 다음에 순서대로 로드)
 */
$page_scripts = $page_scripts ?? [];
?>
    <script src="<?= $base ?? '' ?>js/script.js"></script>
<?php foreach ($page_scripts as $script): ?>
    <script src="<?= htmlspecialchars($script, ENT_QUOTES, 'UTF-8') ?>"></script>
<?php endforeach; ?>
<?php if (!empty($flash_message)): ?>
    <script>window.addEventListener("load", function () { setTimeout(function () { alert(<?= json_encode($flash_message, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>); }, 50); });</script>
<?php endif; ?>
  </body>
</html>
