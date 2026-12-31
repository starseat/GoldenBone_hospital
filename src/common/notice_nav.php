<?php
// 보기 화면 공통 : 글 번호($notice_num)와 이전·다음 글($notice_prev, $notice_next). common/notice_find.php 다음에 require
$notice_num = null;
$notice_prev = $notice_next = null;
if ($notice) {
    try {
        // 공지가 아닌 글의 번호 : 목록(notice.php)의 번호와 같음 (오래된 글이 1번)
        if ($notice['marked'] !== '1') {
            $stmt = mysqli_prepare($conn, 'SELECT COUNT(*) FROM notice WHERE deleted_at IS NULL AND (created_at < ? OR (created_at = ? AND seq <= ?))');
            mysqli_stmt_bind_param($stmt, 'ssi', $notice['created_at'], $notice['created_at'], $notice['seq']);
            mysqli_stmt_execute($stmt);
            $notice_num = (int) mysqli_fetch_row(mysqli_stmt_get_result($stmt))[0];
        }
        // 이전 게시글 = 목록에서 아래(오래된) 글, 다음 게시글 = 위(최신) 글. 없으면 null
        foreach (['notice_prev' => ['<', 'DESC'], 'notice_next' => ['>', 'ASC']] as $name => [$op, $dir]) {
            $stmt = mysqli_prepare($conn, "SELECT seq FROM notice WHERE deleted_at IS NULL AND (created_at $op ? OR (created_at = ? AND seq $op ?)) ORDER BY created_at $dir, seq $dir LIMIT 1");
            mysqli_stmt_bind_param($stmt, 'ssi', $notice['created_at'], $notice['created_at'], $notice['seq']);
            mysqli_stmt_execute($stmt);
            $$name = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        }
    } catch (mysqli_sql_exception $e) {
        db_error($e);
    }
}

// 이전·다음 게시글 링크. 글이 없으면 자리는 두고 숨김(is-disabled)
function notice_nav_link($row, $page, $class, $label)
{
    $href = $row ? $page . '?seq=' . (int) $row['seq'] : '#';
    echo '<a class="' . $class . ($row ? '' : ' is-disabled') . '" href="' . $href . '">' . $label . '</a>' . "\n";
}
