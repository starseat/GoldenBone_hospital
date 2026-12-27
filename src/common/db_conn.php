<?php
    //header("Access-Control-Allow-Headers: X-Requested-With, X-Prototype-Version");
    
	$servername = "localhost";
	$username = "goldenbone_user";
	$password = "goldenbone_pw";
    $dbname = "goldenbonedb";
    $dbport = 3306;

    // DB 오류 : 자세한 내용은 서버 로그에만 남기고, 화면에는 안내만 표시
    function db_error($e) {
        error_log('[DB] ' . $e->getMessage());
        if (!headers_sent()) {
            header('Content-Type: text/html; charset=UTF-8');
        }
        echo ("<script>alert('일시적인 오류가 발생했습니다. 잠시 후 다시 시도해 주세요.');</script>");
        echo ('<meta http-equiv="refresh" content="0; url=/index.php" />');
        exit;
    }

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    try {
        $conn = mysqli_connect($servername, $username, $password, $dbname, $dbport);
    } catch (mysqli_sql_exception $e) {
        db_error($e);
    }
?>