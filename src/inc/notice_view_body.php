<?php /* 게시글 보기 본문 (common/notice_find.php 의 $notice 사용) */ ?>
                <div class="nt-view-head">
                  <span class="nt-view-mark"><?php if ($notice['marked'] === '1'): ?><span class="nt-board-badge">공지</span><?php elseif (isset($notice_num)): ?><span class="nt-board-badge nt-view-num"><?= sprintf('%02d', $notice_num) ?></span><?php endif; ?></span>
                  <strong class="nt-view-tit"><?= htmlspecialchars((string) $notice['title'], ENT_QUOTES, 'UTF-8') ?></strong>
                  <span class="nt-view-date"><?= date('Y.m.d', strtotime($notice['created_at'])) ?></span>
                </div>
                <div class="nt-view-body"><?= clean_html($notice['content']) /* 에디터에서 작성한 HTML */ ?></div>
