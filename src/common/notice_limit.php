<?php
// 상단 공지(marked = 1) 개수 제한. 작성 화면(admin/notice_write.php)과 저장(notice_save.php)에서 사용
const NOTICE_MARKED_MAX = 5;

// 삭제되지 않은 상단 공지 수. $exclude_seq 글(수정 중인 글)은 빼고 셈
function notice_marked_count($conn, $exclude_seq)
{
    $stmt = mysqli_prepare($conn, "SELECT COUNT(*) FROM notice WHERE deleted_at IS NULL AND marked = '1' AND seq <> ?");
    mysqli_stmt_bind_param($stmt, 'i', $exclude_seq);
    mysqli_stmt_execute($stmt);
    return (int) mysqli_fetch_row(mysqli_stmt_get_result($stmt))[0];
}
