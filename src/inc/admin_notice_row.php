<?php /* 관리자 목록의 한 줄 : $no(번호 또는 공지 뱃지), $row */ ?>
              <tr>
                <td><?= $no ?></td>
                <td class="mng-subject"><a href="notice_view.php?seq=<?= (int) $row['seq'] ?>"><?= htmlspecialchars((string) $row['title'], ENT_QUOTES, 'UTF-8') ?></a></td>
                <td class="mng-date"><?= date('Y.m.d', strtotime($row['created_at'])) ?></td>
                <td>
                  <div class="mng-control">
                    <a class="mng-edit" href="notice_write.php?seq=<?= (int) $row['seq'] ?>">수정</a>
                    <button class="mng-delete delete-open" type="button" data-seq="<?= (int) $row['seq'] ?>">삭제</button>
                  </div>
                </td>
              </tr>
