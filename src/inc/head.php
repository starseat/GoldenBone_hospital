<?php
// 푸터에서 로그인 여부를 확인하려면 화면 출력 전에 세션을 시작해야 함
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
// 로그인·로그아웃 알림은 한 번만 표시 (tail.php 에서 출력)
$flash_message = $_SESSION['flash_message'] ?? '';
unset($_SESSION['flash_message']);
?>
<!DOCTYPE html>
<html lang="ko">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, height=device-height, maximum-scale=1.0" />
    <title>황금본정형외과의원 | 대구 수성구 정형외과</title>
    <meta name="title" content="황금본정형외과의원 | 대구 수성구 정형외과" />
    <meta name="keywords" content="수성구정형외과,황금동정형외과,황금본정형외과의원" />
    <meta name="description" content="김범수 정형외과 전문의 진료. 척추·관절, 스포츠손상·외상, 도수·재활, 비수술 통증치료를 안내합니다." />
    <meta property="fb:app_id" content="" />
    <meta property="og:image" content="img/shareImage.png" />
    <meta property="og:url" content="myoun.com/" />
    <meta property="og:type" content="website" />
    <meta property="og:locale" content="ko_KR" />
    <meta property="og:title" content="황금본정형외과의원 | 당신의 황금기를 위하여" />
    <meta property="og:description" content="김범수 정형외과 전문의 진료. 척추·관절, 스포츠손상·외상, 도수·재활, 비수술 통증치료를 안내합니다." />
    <meta name="format-detection" content="telephone=no">
    <meta name="naver-site-verification" content="2512de1bca3d91c7f537b5bede39e5dca79e0d0d" />
    <link rel="icon" href="<?= $base ?? '' ?>img/favicon.ico" type="image/x-icon" />
    <script src="<?= $base ?? '' ?>libs/jquery-3.7.1.min.js"></script>
    <!-- css style -->
    <link rel="stylesheet" href="<?= $base ?? '' ?>css/style.css" />
  </head>
  <body>
