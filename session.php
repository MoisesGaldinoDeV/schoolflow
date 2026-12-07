<?php
const IDLE_LIMIT = 600;
ini_set('session.gc_maxlifetime', '1800');
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
$dir = sys_get_temp_dir().DIRECTORY_SEPARATOR.'edugestao-'.hash('sha256', __DIR__);
if (!is_dir($dir) && !@mkdir($dir, 0700, true) && !is_dir($dir)) { http_response_code(503); exit('Não foi possível criar a pasta de sessões.'); }
session_save_path($dir);
// Isola cookies de outras aplicações PHP e instalações em caminhos distintos.
$cookiePath=rtrim(str_replace('\\','/',dirname($_SERVER['SCRIPT_NAME']??'/index.php')),'/').'/';
session_name('EDUGESTAO'.substr(hash('sha256',$cookiePath),0,12));
session_set_cookie_params(['lifetime'=>0,'path'=>rtrim(str_replace('\\','/',dirname($_SERVER['SCRIPT_NAME']??'/index.php')),'/').'/','httponly'=>true,'secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS']!=='off','samesite'=>'Lax']);
session_start();
header('Cache-Control: no-store');
$heartbeat = isset($_GET['activity']);
if (isset($_SESSION['uid'])) {
    $now=time();
    if ($now-($_SESSION['last_activity']??$now)>=IDLE_LIMIT) {
        $_SESSION=[]; session_regenerate_id(true);
        $_SESSION['msg']='Sessão encerrada após 10 minutos de inatividade. Entre novamente.';
    } elseif (!$heartbeat) { $_SESSION['last_activity']=$now; }
}
if ($heartbeat) {
    header('Content-Type: application/json');
    if (!isset($_SESSION['uid'])) { http_response_code(401); echo '{"active":false}'; }
    elseif ($_SERVER['REQUEST_METHOD']!=='POST' || !hash_equals($_SESSION['csrf']??'', $_POST['csrf']??'')) { http_response_code(403); echo '{"active":false}'; }
    else { if (($_POST['touch']??'')==='1') $_SESSION['last_activity']=time(); echo json_encode(['active'=>true,'remaining'=>max(0,IDLE_LIMIT-(time()-($_SESSION['last_activity']??time())))]); }
    session_write_close(); exit;
}
