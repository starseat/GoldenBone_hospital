<?php /* 공지 페이지네이션 (common/notice_list.php 의 값 사용) */ ?>
<?php
$block_start = intdiv($notice_page - 1, NOTICE_PAGE_BLOCK) * NOTICE_PAGE_BLOCK + 1;
$block_end = min($block_start + NOTICE_PAGE_BLOCK - 1, $notice_pages);
?>
                <form class="<?= $paging_class ?? 'nt-paging' ?>" action="notice.php" method="get" aria-label="페이지 이동"<?= $notice_total ? '' : ' hidden' ?>>
<?php if (($notice_keyword ?? '') !== ''): ?>
                  <input type="hidden" name="q" value="<?= htmlspecialchars($notice_keyword, ENT_QUOTES, 'UTF-8') ?>">
<?php endif; ?>
<?php if ($block_start > 1): ?>
                  <button type="submit" name="page" value="<?= $block_start - 1 ?>" aria-label="이전 페이지">&lt;</button>
<?php endif; ?>
<?php for ($p = $block_start; $p <= $block_end; $p++): ?>
                  <button type="submit" name="page" value="<?= $p ?>"<?= $p === $notice_page ? ' class="is-active" aria-current="page"' : '' ?>><?= $p ?></button>
<?php endfor; ?>
<?php if ($block_end < $notice_pages): ?>
                  <button type="submit" name="page" value="<?= $block_end + 1 ?>" aria-label="다음 페이지">&gt;</button>
<?php endif; ?>
                </form>
