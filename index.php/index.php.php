<?php
// 🔧 نظام الخلفية المدمج (يعمل تلقائياً)
if (isset($_GET['action']) || $_SERVER['REQUEST_METHOD'] === 'POST') {
    header("Content-Type: application/json; charset=utf-8");
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
    header("Access-Control-Allow-Headers: Content-Type");

    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') exit;

    $file = __DIR__ . "/iraq_fire_data.json";
    $data = file_exists($file) ? json_decode(file_get_contents($file), true) : [];
    $action = $_GET['action'] ?? (json_decode(file_get_contents("php://input"), true)['action'] ?? '');
    $input = json_decode(file_get_contents("php://input"), true);

    if ($action === 'get') {
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
    } elseif ($action === 'add' && $input) {
        $data[] = $input;
        file_put_contents($file, json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
        echo json_encode(['status' => 'ok']);
    } elseif ($action === 'update' && $input) {
        foreach ($data as &$row) {
            if ($row['id'] == $input['id']) {
                $row = array_merge($row, $input);
                break;
            }
        }
        unset($row);
        file_put_contents($file, json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
        echo json_encode(['status' => 'ok']);
    } elseif ($action === 'delete' && $input) {
        $data = array_values(array_filter($data, fn($r) => $r['id'] != $input['id']));
        file_put_contents($file, json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
        echo json_encode(['status' => 'ok']);
    }
    exit; // منع تحميل واجهة HTML عند طلبات الـ API
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>⚔️ قيادة عمليات بغداد | IRAQ FIRE — COMMAND SYSTEM</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;900&family=Share+Tech+Mono&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --bg: #030603; --surface: rgba(6, 14, 8, 0.9);
            --gold: #d4af37; --gold-light: #f4e4a6; --gold-dark: #8b6914;
            --text: #e8e6d8; --text-muted: #7a7a6a;
            --border: rgba(212, 175, 55, 0.3); --danger: #b71c1c;
            --font-main: 'Cairo', sans-serif; --font-mono: 'Share Tech Mono', monospace;
            --shadow-deep: 0 20px 60px rgba(0,0,0,0.8);
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        ::selection { background:var(--gold); color:var(--bg); }
        body { font-family:var(--font-main); background:var(--bg); color:var(--text); min-height:100vh; overflow-x:hidden; }

        #hackerCanvas { position:fixed; top:0; left:0; width:100%; height:100%; z-index:0; opacity:0.3; pointer-events:none; }
        .scanlines { position:fixed; top:0; left:0; width:100%; height:100%; z-index:1; pointer-events:none; background:repeating-linear-gradient(0deg,transparent,transparent 2px,rgba(5,8,5,0.15) 2px,rgba(5,8,5,0.15) 4px); }
        .vignette { position:fixed; top:0; left:0; width:100%; height:100%; z-index:2; pointer-events:none; background:radial-gradient(ellipse at center,transparent 0%,rgba(3,6,3,0.85) 70%,var(--bg) 100%); }

        .motto-bar { position:fixed; top:0; left:0; width:100%; z-index:9999; background:linear-gradient(90deg,var(--bg),rgba(8,12,8,0.97),var(--bg)); border-bottom:1px solid var(--border); padding:10px 0; display:flex; justify-content:center; gap:30px; align-items:center; font-size:0.9rem; font-weight:800; letter-spacing:4px; color:var(--gold); text-shadow:0 0 15px rgba(212,175,55,0.5); }
        .motto-bar span { display:flex; align-items:center; gap:8px; }
        .motto-bar i { animation:mPulse 2.5s infinite; }
        @keyframes mPulse { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:0.4;transform:scale(0.85)} }

        .loader { position:fixed; top:0; left:0; width:100%; height:100%; background:var(--bg); z-index:10000; display:flex; flex-direction:column; align-items:center; justify-content:center; gap:25px; transition:opacity 1s ease, visibility 1s ease; }
        .loader.hidden { opacity:0; visibility:hidden; }
        .loader-shield { width:100px; height:100px; position:relative; display:flex; align-items:center; justify-content:center; }
        .loader-shield i { font-size:3rem; color:var(--gold); z-index:2; text-shadow:0 0 40px rgba(212,175,55,0.6); animation:lPulse 2s infinite; }
        .loader-shield::before { content:''; position:absolute; width:100px; height:100px; border:2px solid rgba(212,175,55,0.3); border-radius:50%; animation:spin 4s linear infinite; }
        .loader-shield::after { content:''; position:absolute; width:130px; height:130px; border:1px dashed rgba(212,175,55,0.15); border-radius:50%; animation:spin 6s linear infinite reverse; }
        @keyframes lPulse { 0%,100%{text-shadow:0 0 30px rgba(212,175,55,0.4)} 50%{text-shadow:0 0 60px rgba(212,175,55,0.8)} }
        @keyframes spin { to{transform:rotate(360deg)} }
        .loader-text { font-family:var(--font-mono); color:var(--gold); font-size:0.85rem; letter-spacing:5px; }
        .loader-line { width:200px; height:2px; background:rgba(212,175,55,0.1); border-radius:2px; overflow:hidden; }
        .loader-fill { height:100%; width:0%; background:linear-gradient(90deg,var(--gold-dark),var(--gold-light)); animation:lLoad 2.5s ease forwards; }
        @keyframes lLoad { to{width:100%} }

        #loginPage { position:relative; z-index:10; min-height:100vh; display:flex; align-items:center; justify-content:center; padding:20px; padding-top:70px; }
        .login-fortress { width:100%; max-width:520px; animation:fortressIn 1.2s ease; position:relative; }
        @keyframes fortressIn { from{opacity:0;transform:translateY(50px) scale(0.95)} to{opacity:1;transform:translateY(0) scale(1)} }
        .login-fortress::before { content:''; position:absolute; top:50%; left:50%; transform:translate(-50%,-50%); width:600px; height:600px; background:radial-gradient(circle,rgba(212,175,55,0.06) 0%,transparent 60%); z-index:-1; animation:rayPulse 4s ease-in-out infinite; }
        @keyframes rayPulse { 0%,100%{transform:translate(-50%,-50%) scale(1);opacity:1} 50%{transform:translate(-50%,-50%) scale(1.15);opacity:0.6} }
        .login-box { background:linear-gradient(180deg,rgba(10,20,12,0.95) 0%,rgba(5,10,5,0.97) 100%); border:1px solid rgba(212,175,55,0.35); border-radius:24px; padding:45px 35px; backdrop-filter:blur(25px); box-shadow:0 30px 80px rgba(0,0,0,0.9),0 0 50px rgba(212,175,55,0.1); position:relative; overflow:hidden; }
        .login-box::before { content:''; position:absolute; top:-2px; left:20%; right:20%; height:2px; background:linear-gradient(90deg,transparent,var(--gold-light),transparent); }
        .login-box::after { content:''; position:absolute; bottom:-2px; left:30%; right:30%; height:2px; background:linear-gradient(90deg,transparent,var(--gold),transparent); }
        .military-divider { display:flex; align-items:center; gap:15px; margin:20px 0; }
        .military-divider::before, .military-divider::after { content:''; flex:1; height:1px; background:linear-gradient(90deg,transparent,rgba(212,175,55,0.3),transparent); }
        .military-divider i { color:var(--gold); font-size:0.9rem; }
        .login-emblem { width:130px; height:130px; margin:0 auto 20px; position:relative; display:flex; align-items:center; justify-content:center; }
        .login-emblem i { font-size:3.5rem; color:var(--gold); text-shadow:0 0 50px rgba(212,175,55,0.6); z-index:2; }
        .login-emblem::before { content:''; position:absolute; width:130px; height:130px; border:2px solid rgba(212,175,55,0.25); border-radius:50%; animation:emblemSpin 12s linear infinite; }
        .login-emblem::after { content:''; position:absolute; width:150px; height:150px; border:1px dashed rgba(212,175,55,0.12); border-radius:50%; animation:emblemSpin 18s linear infinite reverse; }
        .login-emblem .ring3 { position:absolute; width:170px; height:170px; border:1px solid rgba(212,175,55,0.06); border-radius:50%; animation:emblemSpin 25s linear infinite; }
        @keyframes emblemSpin { to{transform:rotate(360deg)} }
        .login-title { text-align:center; font-size:clamp(1.6rem,5vw,2.2rem); font-weight:900; color:var(--gold); letter-spacing:3px; text-shadow:0 0 30px rgba(212,175,55,0.4); margin-bottom:8px; }
        .login-title-en { text-align:center; font-family:var(--font-mono); font-size:0.7rem; color:rgba(212,175,55,0.5); letter-spacing:6px; text-transform:uppercase; margin-bottom:25px; }
        .access-level { text-align:center; margin-bottom:30px; }
        .access-level-tag { display:inline-flex; align-items:center; gap:8px; padding:8px 20px; background:rgba(212,175,55,0.08); border:1px solid rgba(212,175,55,0.2); border-radius:30px; font-size:0.8rem; color:rgba(245,245,230,0.6); letter-spacing:2px; }
        .access-level-tag .dot { width:8px; height:8px; border-radius:50%; background:var(--gold); animation:dotPulse 1.5s infinite; }
        @keyframes dotPulse { 0%,100%{box-shadow:0 0 5px var(--gold)} 50%{box-shadow:0 0 15px var(--gold)} }
        .input-group { margin-bottom:25px; }
        .input-group label { display:block; font-size:0.85rem; color:rgba(212,175,55,0.7); margin-bottom:10px; font-weight:700; letter-spacing:2px; text-transform:uppercase; }
        .input-wrap { position:relative; }
        .input-wrap input { width:100%; padding:16px 20px; background:rgba(0,0,0,0.5); border:1px solid rgba(212,175,55,0.2); border-radius:12px; color:var(--text); font-family:var(--font-mono); font-size:1.3rem; font-weight:700; text-align:center; letter-spacing:10px; transition:0.3s; }
        .input-wrap input:focus { outline:none; border-color:var(--gold); box-shadow:0 0 30px rgba(212,175,55,0.2), inset 0 0 30px rgba(212,175,55,0.05); background:rgba(0,0,0,0.7); }
        .login-btn { width:100%; padding:16px; background:linear-gradient(135deg,var(--gold-dark),var(--gold)); color:var(--bg); border:none; border-radius:12px; font-family:var(--font-main); font-size:1.1rem; font-weight:900; cursor:pointer; transition:0.4s; letter-spacing:3px; text-transform:uppercase; position:relative; overflow:hidden; margin-top:10px; }
        .login-btn:hover { transform:translateY(-3px); box-shadow:0 15px 40px rgba(212,175,55,0.4); }
        .login-btn::after { content:''; position:absolute; top:0; left:-100%; width:100%; height:100%; background:linear-gradient(90deg,transparent,rgba(255,255,255,0.3),transparent); transition:0.6s; }
        .login-btn:hover::after { left:100%; }
        .error-msg { color:#ff6b6b; text-align:center; margin-top:15px; font-size:0.85rem; font-weight:600; display:none; animation:shake 0.4s; }
        @keyframes shake { 0%,100%{transform:translateX(0)} 25%{transform:translateX(-10px)} 75%{transform:translateX(10px)} }
        .security-badge { margin-top:25px; padding:12px; background:rgba(183,28,28,0.08); border:1px solid rgba(183,28,28,0.2); border-radius:10px; display:flex; align-items:center; justify-content:center; gap:10px; font-size:0.75rem; color:rgba(245,245,230,0.4); letter-spacing:1px; }
        .security-badge i { color:#ff6b6b; animation:sPulse 2s infinite; }
        @keyframes sPulse { 0%,100%{opacity:1} 50%{opacity:0.4} }

        #dashboard { position:relative; z-index:10; display:none; padding-top:60px; min-height:100vh; }
        .top-bar { background:rgba(3,6,3,0.95); border-bottom:1px solid var(--border); padding:15px 30px; display:flex; justify-content:space-between; align-items:center; backdrop-filter:blur(20px); position:sticky; top:0; z-index:90; box-shadow:0 8px 30px rgba(0,0,0,0.5); }
        .top-title { font-size:1.3rem; font-weight:900; color:var(--gold); display:flex; align-items:center; gap:12px; letter-spacing:1px; text-shadow:0 0 15px rgba(212,175,55,0.3); }
        .sync-status { font-size:0.75rem; display:flex; align-items:center; gap:6px; padding:4px 10px; border-radius:20px; background:rgba(212,175,55,0.1); border:1px solid var(--border); }
        .sync-status .dot { width:6px; height:6px; border-radius:50%; background:#555; }
        .sync-status.connected .dot { background:#4caf50; box-shadow:0 0 8px #4caf50; }
        .sync-status.syncing .dot { background:#ff9800; animation:blink 0.5s infinite; }
        .sync-status.error .dot { background:#f44336; }
        @keyframes blink { 0%,100%{opacity:1} 50%{opacity:0.3} }

        .role-badge { padding:5px 14px; border-radius:20px; font-size:0.72rem; font-weight:800; letter-spacing:2px; text-transform:uppercase; }
        .role-admin { background:linear-gradient(135deg,var(--danger),#7a1515); color:#fff; border:1px solid #ff4444; box-shadow:0 0 15px rgba(183,28,28,0.3); }
        .role-member { background:rgba(100,149,237,0.12); color:#a4c4f4; border:1px solid #6495ED; }
        .logout-btn { padding:8px 18px; background:transparent; border:1px solid rgba(255,107,107,0.3); color:#ff6b6b; border-radius:8px; font-family:var(--font-main); font-weight:700; cursor:pointer; transition:0.3s; display:flex; align-items:center; gap:8px; font-size:0.85rem; }
        .logout-btn:hover { background:rgba(255,107,107,0.12); border-color:#ff6b6b; transform:translateY(-2px); }

        .command-header { text-align:center; padding:35px 20px 20px; background:linear-gradient(180deg, rgba(15,25,18,0.9), transparent); border-bottom:1px solid rgba(212,175,55,0.2); margin-bottom:25px; }
        .cmd-icon { font-size:2.5rem; color:var(--gold); margin-bottom:10px; text-shadow:0 0 25px rgba(212,175,55,0.4); animation:cmdPulse 3s infinite; }
        @keyframes cmdPulse { 0%,100%{transform:scale(1)} 50%{transform:scale(1.05)} }
        .commander-name { font-size:clamp(2rem,5vw,3.2rem); font-weight:900; color:var(--gold); text-shadow:0 0 35px rgba(212,175,55,0.5), 0 4px 8px rgba(0,0,0,0.8); margin:0; letter-spacing:2px; line-height:1.2; }
        .commander-title { font-size:clamp(1rem,2.5vw,1.4rem); color:var(--gold-light); opacity:0.9; letter-spacing:4px; font-weight:700; margin:10px 0 15px; text-transform:uppercase; }
        .cmd-divider { width:180px; height:2px; margin:0 auto; background:linear-gradient(90deg,transparent,var(--gold),transparent); position:relative; }
        .cmd-divider::before { content:'⚔️'; position:absolute; top:-14px; left:50%; transform:translateX(-50%); font-size:1.3rem; background:var(--bg); padding:0 12px; }

        .main { padding:0 30px 30px; max-width:1400px; margin:0 auto; }
        .stats { display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:20px; margin-bottom:25px; }
        .stat-card { background:linear-gradient(180deg,rgba(10,18,12,0.9),rgba(5,10,5,0.95)); border:1px solid rgba(212,175,55,0.2); border-radius:16px; padding:25px 18px; text-align:center; backdrop-filter:blur(20px); transition:0.4s; position:relative; overflow:hidden; box-shadow:0 15px 40px rgba(0,0,0,0.5); }
        .stat-card::before { content:''; position:absolute; top:0; left:0; width:100%; height:3px; background:linear-gradient(90deg,transparent,var(--gold),transparent); }
        .stat-card:hover { transform:translateY(-6px); border-color:var(--gold); box-shadow:0 20px 50px rgba(0,0,0,0.6), 0 0 30px rgba(212,175,55,0.15); }
        .stat-card.active { border-color:var(--gold) !important; box-shadow:0 0 35px rgba(212,175,55,0.4) !important; }
        .stat-card[data-filter] { cursor:pointer; }
        .stat-card[data-filter]::after { content:'🔍'; position:absolute; top:12px; left:12px; font-size:0.7rem; opacity:0.3; }
        .stat-card.active[data-filter]::after { content:'✅'; opacity:1; }
        .stat-icon { font-size:2rem; color:var(--gold); margin-bottom:10px; text-shadow:0 0 20px rgba(212,175,55,0.3); }
        .stat-num { font-size:2.5rem; font-weight:900; color:var(--gold); line-height:1; text-shadow:0 0 15px rgba(212,175,55,0.2); }
        .stat-label { font-size:0.82rem; color:var(--text-muted); margin-top:8px; font-weight:600; letter-spacing:1px; }

        .open-form-btn { padding: 14px 30px; background: linear-gradient(135deg, var(--gold-dark), var(--gold)); color: var(--bg); border: none; border-radius: 14px; font-family: var(--font-main); font-weight: 900; cursor: pointer; transition: 0.3s; letter-spacing: 2px; display: flex; align-items: center; justify-content: center; gap: 12px; margin: 0 auto 30px; box-shadow: 0 8px 30px rgba(212,175,55,0.25); font-size: 1rem; text-transform: uppercase; }
        .open-form-btn:hover { transform: translateY(-4px); box-shadow: 0 15px 40px rgba(212,175,55,0.4); }

        .form-view { display: none; animation: formPageIn 0.6s ease; }
        .form-view.active { display: block; }
        @keyframes formPageIn { from { opacity: 0; transform: translateY(30px) scale(0.98); } to { opacity: 1; transform: translateY(0) scale(1); } }
        .form-panel { background: linear-gradient(180deg, rgba(12, 22, 14, 0.95), rgba(5, 10, 5, 0.98)); border: 1px solid rgba(212,175,55,0.3); border-radius: 20px; backdrop-filter: blur(25px); box-shadow: 0 25px 60px rgba(0,0,0,0.7), 0 0 40px rgba(212,175,55,0.1); max-width: 600px; margin: 0 auto; overflow: hidden; }
        .form-panel-header { background: rgba(0,0,0,0.35); padding: 20px 25px; border-bottom: 1px solid rgba(212,175,55,0.2); display: flex; align-items: center; justify-content: space-between; }
        .form-panel-header h2 { color: var(--gold); font-size: 1.2rem; font-weight: 900; letter-spacing: 1px; display: flex; align-items: center; gap: 12px; }
        .close-form-btn { padding: 8px 18px; background: rgba(183,28,28,0.15); border: 1px solid rgba(255,107,107,0.4); color: #ff6b6b; border-radius: 10px; cursor: pointer; transition: 0.3s; font-family: var(--font-main); font-weight: 700; font-size: 0.85rem; display: flex; align-items: center; gap: 8px; }
        .close-form-btn:hover { background: rgba(183,28,28,0.3); border-color: #ff6b6b; }
        .form-panel-body { padding: 30px; }
        .form-row { margin-bottom: 20px; }
        .form-row label { display: block; font-size: 0.85rem; color: rgba(212,175,55,0.8); margin-bottom: 8px; font-weight: 700; letter-spacing: 1px; }
        .form-row input, .form-row select { width: 100%; padding: 14px 16px; background: rgba(0,0,0,0.4); border: 1px solid rgba(212,175,55,0.2); border-radius: 10px; color: var(--text); font-family: var(--font-main); transition: 0.3s; }
        .form-row input:focus, .form-row select:focus { outline: none; border-color: var(--gold); box-shadow: 0 0 18px rgba(212,175,55,0.15); }
        .form-row select option { background: var(--bg); color: var(--text); }
        .btn-submit { width: 100%; padding: 15px; background: linear-gradient(135deg, var(--gold-dark), var(--gold)); color: var(--bg); border: none; border-radius: 12px; font-family: var(--font-main); font-weight: 900; cursor: pointer; transition: 0.4s; letter-spacing: 2px; font-size: 1rem; }
        .btn-submit:hover:not(:disabled) { transform: translateY(-2px); box-shadow: 0 10px 30px rgba(212,175,55,0.4); }
        .btn-submit:disabled { opacity: 0.4; cursor: not-allowed; }

        .table-wrap { overflow-x:auto; max-height:550px; }
        .panel { background:linear-gradient(180deg,rgba(10,18,12,0.9),rgba(5,10,5,0.95)); border:1px solid rgba(212,175,55,0.2); border-radius:16px; backdrop-filter:blur(20px); overflow:hidden; box-shadow:0 15px 40px rgba(0,0,0,0.5); animation:panelIn 0.7s ease; }
        @keyframes panelIn { from{opacity:0;transform:translateY(25px)} to{opacity:1;transform:translateY(0)} }
        .panel-head { background:rgba(0,0,0,0.3); padding:16px 20px; border-bottom:1px solid rgba(212,175,55,0.15); display:flex; align-items:center; gap:12px; }
        .panel-head i { color:var(--gold); font-size:1.2rem; }
        .panel-head h2 { color:var(--gold); font-size:1rem; font-weight:800; letter-spacing:1px; }
        table { width:100%; border-collapse:collapse; min-width:700px; }
        thead th { background:rgba(0,0,0,0.5); padding:14px 16px; text-align:right; font-size:0.72rem; color:var(--gold); font-weight:800; letter-spacing:1.5px; text-transform:uppercase; position:sticky; top:0; z-index:10; border-bottom:2px solid var(--gold); }
        tbody tr { border-bottom:1px solid rgba(212,175,55,0.06); transition:0.3s; }
        tbody tr:nth-child(even) { background:rgba(212,175,55,0.02); }
        tbody tr:hover { background:rgba(212,175,55,0.08); transform:translateX(3px); }
        tbody td { padding:12px 16px; font-size:0.9rem; }
        .badge { display:inline-flex; align-items:center; gap:4px; padding:4px 12px; border-radius:20px; font-size:0.73rem; font-weight:700; border:1px solid; }
        .badge-gold { background:linear-gradient(135deg,rgba(212,175,55,0.18),rgba(212,175,55,0.06)); border-color:var(--gold); color:var(--gold-light); box-shadow:0 0 10px rgba(212,175,55,0.15); }
        .badge-blue { background:rgba(100,149,237,0.1); border-color:#6495ED; color:#a4c4f4; }
        .badge-green { background:rgba(100,200,100,0.08); border-color:#64c864; color:#8fd98f; }
        .act-btn { padding:5px 10px; border:none; border-radius:6px; cursor:pointer; font-family:var(--font-main); font-size:0.73rem; font-weight:700; margin:0 2px; transition:0.3s; display:inline-flex; align-items:center; gap:4px; }
        .act-edit { background:rgba(100,149,237,0.1); color:#6495ED; border:1px solid #6495ED; }
        .act-del { background:rgba(183,28,28,0.1); color:#ff6b6b; border:1px solid #ff6b6b; }
        .act-btn:hover { transform:scale(1.08); }
        .search-box { padding:12px 18px; border-bottom:1px solid rgba(212,175,55,0.1); background:rgba(0,0,0,0.15); }
        .search-input { width:100%; padding:11px 14px; background:rgba(0,0,0,0.3); border:1px solid rgba(212,175,55,0.15); border-radius:10px; color:var(--text); font-family:var(--font-main); transition:0.3s; }
        .search-input:focus { outline:none; border-color:var(--gold); }
        .search-input::placeholder { color:var(--text-muted); }
        .empty { text-align:center; padding:50px 20px; color:var(--text-muted); font-size:1rem; }
        .empty i { font-size:3rem; margin-bottom:15px; opacity:0.15; animation:float 3s infinite; }
        @keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-10px)} }

        .toast { position:fixed; bottom:30px; left:50%; transform:translateX(-50%) translateY(100px); background:var(--surface); border:2px solid var(--gold); color:var(--text); padding:14px 28px; border-radius:12px; backdrop-filter:blur(15px); box-shadow:var(--shadow-deep),0 0 25px rgba(212,175,55,0.2); z-index:2000; display:flex; align-items:center; gap:10px; transition:0.4s cubic-bezier(0.68,-0.55,0.265,1.55); font-weight:700; }
        .toast.show { transform:translateX(-50%) translateY(0); }
        .toast i { color:var(--gold); font-size:1.2rem; }
        .modal { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(3,6,3,0.9); z-index:500; justify-content:center; align-items:center; backdrop-filter:blur(10px); }
        .modal.active { display:flex; }
        .modal-box { background:var(--surface); border:2px solid var(--gold); border-radius:18px; padding:30px; max-width:420px; width:90%; text-align:center; box-shadow:var(--shadow-deep),0 0 50px rgba(212,175,55,0.2); animation:popIn 0.4s ease; }
        @keyframes popIn { from{transform:scale(0.85) translateY(25px);opacity:0} to{transform:scale(1) translateY(0);opacity:1} }
        .modal-box i { font-size:2.5rem; color:var(--gold); margin-bottom:15px; }
        .modal-box h3 { color:var(--gold); margin-bottom:12px; font-size:1.2rem; }
        .modal-box p { color:var(--text-muted); margin-bottom:20px; font-size:0.9rem; line-height:1.7; }
        .modal-actions { display:flex; gap:10px; justify-content:center; }
        .m-btn { padding:10px 20px; border-radius:10px; font-family:var(--font-main); font-weight:800; cursor:pointer; border:none; transition:0.3s; letter-spacing:1px; }
        .m-btn.confirm { background:var(--danger); color:#fff; }
        .m-btn.cancel { background:rgba(212,175,55,0.1); color:var(--gold); border:1px solid var(--gold); }
        .m-btn:hover { transform:translateY(-2px); }

        .footer { text-align:center; padding:40px 20px; margin-top:50px; border-top:1px solid rgba(212,175,55,0.15); background:rgba(3,6,3,0.5); position:relative; }
        .footer::before { content:''; position:absolute; top:-1px; left:20%; right:20%; height:1px; background:linear-gradient(90deg,transparent,var(--gold),transparent); }
        .footer-brand { font-size:1.1rem; font-weight:900; color:var(--gold); letter-spacing:3px; margin-bottom:6px; }
        .footer-credit { font-size:0.8rem; color:var(--text-muted); }
        .footer-credit strong { color:var(--gold); font-weight:800; }
        .footer-motto { font-size:0.72rem; color:rgba(232,230,216,0.35); letter-spacing:5px; text-transform:uppercase; margin-top:10px; }
        .hidden { display:none !important; }
    </style>
</head>
<body>
    <canvas id="hackerCanvas"></canvas>
    <div class="scanlines"></div><div class="vignette"></div>

    <div class="motto-bar">
        <span><i class="fas fa-medal"></i> شرف</span>
        <span><i class="fas fa-shield-alt"></i> ولاء</span>
        <span><i class="fas fa-fire"></i> تضحية</span>
    </div>

    <div class="loader" id="loader">
        <div class="loader-shield"><i class="fas fa-shield-alt"></i></div>
        <div class="loader-text">INITIALIZING COMMAND SYSTEM</div>
        <div class="loader-line"><div class="loader-fill"></div></div>
    </div>

    <div id="loginPage">
        <div class="login-fortress">
            <div class="login-box">
                <div style="text-align:center">
                    <div class="login-emblem"><span class="ring3"></span><i class="fas fa-chess-rook"></i></div>
                    <h1 class="login-title">قيادة عمليات بغداد</h1>
                    <p class="login-title-en">IRAQ FIRE — COMMAND CONTROL SYSTEM</p>
                </div>
                <div class="military-divider"><i class="fas fa-star"></i></div>
                <div class="access-level"><span class="access-level-tag"><span class="dot"></span> نظام عسكري محمي — تصنيف سري</span></div>
                <form id="loginForm" onsubmit="event.preventDefault(); handleLogin();">
                    <div class="input-group">
                        <label>رمز الدخول الأمني</label>
                        <div class="input-wrap"><input type="password" id="secretCode" placeholder="••••••" maxlength="10" autocomplete="off" required></div>
                    </div>
                    <button type="submit" class="login-btn"><i class="fas fa-unlock-alt"></i> الدخول إلى النظام</button>
                </form>
                <p class="error-msg" id="errorMsg">⛔ رمز الدخول غير صحيح — المحاولة مسجلة</p>
                <div class="security-badge"><i class="fas fa-lock"></i><span>ENCRYPTED MILITARY CONNECTION — 256-BIT</span></div>
            </div>
        </div>
    </div>

    <div id="dashboard">
        <div class="top-bar">
            <div style="display:flex;align-items:center;gap:12px;">
                <span class="top-title"><i class="fas fa-chess-rook"></i> قيادة عمليات بغداد</span>
                <span class="role-badge" id="roleBadge"></span>
            </div>
            <div style="display:flex;gap:15px;align-items:center;">
                <div class="sync-status" id="syncStatus"><span class="dot"></span><span>غير متصل</span></div>
                <button class="logout-btn" onclick="logout()"><i class="fas fa-sign-out-alt"></i> خروج آمن</button>
            </div>
        </div>

        <div class="command-header">
            <div class="cmd-icon"><i class="fas fa-crown"></i></div>
            <h1 class="commander-name">المشير أبو نصر الله</h1>
            <p class="commander-title">قائد قيادة عمليات بغداد</p>
            <div class="cmd-divider"></div>
        </div>

        <div class="main">
            <div id="archiveView">
                <div class="stats">
                    <div class="stat-card"><i class="fas fa-users stat-icon"></i><div class="stat-num" id="s_total">0</div><div class="stat-label">المسجلين</div></div>
                    <div class="stat-card" data-filter="generals"><i class="fas fa-star stat-icon"></i><div class="stat-num" id="s_generals">0</div><div class="stat-label">كبار القادة</div></div>
                    <div class="stat-card"><i class="fas fa-medal stat-icon"></i><div class="stat-num" id="s_officers">0</div><div class="stat-label">ضباط وجنود</div></div>
                    <div class="stat-card"><i class="fas fa-clock stat-icon"></i><div class="stat-num" id="s_hours">0</div><div class="stat-label">الساعات</div></div>
                </div>
                <button class="open-form-btn" id="openFormBtn" onclick="openForm()"><i class="fas fa-user-plus"></i> تسجيل عنصر</button>
                <div class="panel">
                    <div class="panel-head"><i class="fas fa-clipboard-list"></i><h2>الأرشيف المركزي</h2></div>
                    <div class="search-box"><input type="text" class="search-input" id="search" placeholder="🔍 بحث بالاسم، الآيدي، الرتبة، المنصب..." oninput="renderTable()"></div>
                    <div class="table-wrap">
                        <table>
                            <thead><tr><th>#</th><th>الآيدي</th><th>الاسم</th><th>الرتبة</th><th>المنصب</th><th>الساعات</th><th id="colActions" class="hidden">إجراءات</th></tr></thead>
                            <tbody id="tbody"></tbody>
                        </table>
                        <div class="empty" id="emptyState"><i class="fas fa-folder-open"></i><p>لا توجد بيانات مسجلة حالياً</p></div>
                    </div>
                </div>
            </div>

            <div class="form-view" id="formView">
                <div class="form-panel">
                    <div class="form-panel-header">
                        <h2><i class="fas fa-user-plus"></i> <span id="formTitle">تسجيل عنصر جديد</span></h2>
                        <button class="close-form-btn" onclick="closeForm()"><i class="fas fa-arrow-right"></i> العودة للأرشيف</button>
                    </div>
                    <div class="form-panel-body">
                        <div id="memberNotice" class="hidden" style="background:rgba(100,149,237,0.1);border:1px solid rgba(100,149,237,0.3);border-radius:10px;padding:14px;margin-bottom:20px;font-size:0.85rem;color:#a4c4f4;">
                            <i class="fas fa-clock"></i> صلاحية الإضافة لمرة واحدة فقط.
                        </div>
                        <form id="addForm" onsubmit="return addMember(event)">
                            <div class="form-row"><label><i class="fas fa-hashtag"></i> الآيدي العسكري</label><input type="text" id="m_id" placeholder="مثال: 104" required></div>
                            <div class="form-row"><label><i class="fas fa-user"></i> الاسم الكامل</label><input type="text" id="m_name" placeholder="مثال: أحمد العراقي" required></div>
                            <div class="form-row"><label><i class="fas fa-hourglass-half"></i> ساعات العمل</label><input type="number" id="m_hours" placeholder="مثال: 120" min="0" required></div>
                            <div class="form-row"><label><i class="fas fa-medal"></i> الرتبة العسكرية</label><select id="m_rank" required></select></div>
                            <div class="form-row"><label><i class="fas fa-briefcase"></i> المنصب / الواجب</label><input type="text" id="m_pos" placeholder="مثال: آمر سرية" required></div>
                            <button type="submit" class="btn-submit" id="addBtn"><i class="fas fa-check-circle"></i> تأكيد التسجيل</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer">
            <div class="footer-brand">IRAQ FIRE COMMAND</div>
            <div class="footer-credit">تصميم • برمجة • تدقيق: <strong>أبو تراب</strong></div>
            <div class="footer-motto">شرف • ولاء • تضحية</div>
        </div>
    </div>

    <div class="toast" id="toast"><i class="fas fa-check-circle"></i><span id="toastMsg"></span></div>
    <div class="modal" id="delModal">
        <div class="modal-box">
            <i class="fas fa-exclamation-triangle"></i><h3>تأكيد الحذف</h3>
            <p id="delMsg">هل تريد حذف هذا السجل نهائياً من الأرشيف؟</p>
            <div class="modal-actions">
                <button class="m-btn confirm" onclick="confirmDelete()">حذف نهائي</button>
                <button class="m-btn cancel" onclick="closeModal()">إلغاء</button>
            </div>
        </div>
    </div>

    <script>
        // 🔗 الربط التلقائي (لا تحتاج لتغييره)
        const API = window.location.pathname;

        let members = [];
        let currentRole = null, canAddOnce = true, activeFilter = null, delId = null;
        const RANK_CONFIG = {'مشير':{tier:'general',icon:'👑'},'فريق أول':{tier:'general',icon:'⭐'},'فريق':{tier:'general',icon:'⭐'},'لواء':{tier:'officer',icon:'🎖️'},'عميد':{tier:'officer',icon:'🎖️'},'عقيد':{tier:'officer',icon:'🎖️'},'مقدم':{tier:'officer',icon:'🎖️'},'رائد':{tier:'officer',icon:'🎖️'},'نقيب':{tier:'officer',icon:'🎖️'},'ملازم أول':{tier:'officer',icon:'🎖️'},'ملازم':{tier:'officer',icon:'🎖️'},'رئيس عرفاء':{tier:'soldier',icon:'🪖'},'عريف':{tier:'soldier',icon:'🪖'},'جندي أول':{tier:'soldier',icon:'🪖'},'جندي':{tier:'soldier',icon:'🪖'}};
        const ALL_RANKS = Object.keys(RANK_CONFIG); const MEMBER_RESTRICTED_RANKS = ['مشير','فريق أول','فريق','لواء'];
        const ROLES = {'104':{type:'member',label:'منتسب'},'71047':{type:'admin',label:'مسؤول'}};

        async function sync() {
            const s = document.getElementById('syncStatus');
            if(s) { s.className='sync-status syncing'; s.innerHTML='<span class="dot"></span><span>جاري المزامنة...</span>'; }
            try {
                const res = await fetch(`${API}?action=get`);
                members = await res.json();
                if(s) { s.className='sync-status connected'; s.innerHTML='<span class="dot"></span><span>متصل سحابياً</span>'; }
                renderTable(); updateStats();
            } catch(e) { if(s) { s.className='sync-status error'; s.innerHTML='<span class="dot"></span><span>خطأ اتصال</span>'; } }
        }

        async function push(action, payload) {
            try {
                const res = await fetch(API, { method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify({action,...payload}) });
                const j = await res.json();
                if(j.status === 'ok') { await sync(); return true; }
                showToast('⛔ فشل العملية','error'); return false;
            } catch(e) { showToast('⛔ خطأ في الاتصال','error'); return false; }
        }

        setInterval(sync, 8000);

        window.handleLogin = () => {
            const code = document.getElementById('secretCode').value.trim();
            if(ROLES[code]) {
                currentRole = ROLES[code].type;
                document.getElementById('loginPage').style.display='none'; document.getElementById('dashboard').style.display='block';
                setupUI(); sync(); showToast(`✅ مرحباً ${ROLES[code].label} — شرف • ولاء • تضحية`,'success');
            } else {
                const err = document.getElementById('errorMsg'); err.style.display='block'; document.getElementById('secretCode').style.borderColor='#ff4444';
                setTimeout(()=>{err.style.display='none';document.getElementById('secretCode').style.borderColor='';},2500);
                showToast('⛔ الرمز غير صحيح','error');
            }
        };

        window.logout = () => { currentRole=null; canAddOnce=true; activeFilter=null; document.getElementById('dashboard').style.display='none'; document.getElementById('loginPage').style.display='flex'; document.getElementById('secretCode').value=''; document.getElementById('secretCode').focus(); closeForm(); };
        window.openForm = () => { document.getElementById('archiveView').style.display='none'; document.getElementById('formView').classList.add('active'); window.scrollTo({top:0,behavior:'smooth'}); };
        window.closeForm = () => { document.getElementById('formView').classList.remove('active'); document.getElementById('archiveView').style.display='block'; renderTable(); updateStats(); };

        window.setupUI = () => {
            const badge = document.getElementById('roleBadge'); badge.textContent = ROLES[Object.keys(ROLES).find(k=>ROLES[k].type===currentRole)].label; badge.className = `role-badge ${currentRole==='admin'?'role-admin':'role-member'}`;
            document.getElementById('colActions').classList.toggle('hidden', currentRole!=='admin');
            document.getElementById('memberNotice').classList.toggle('hidden', currentRole==='admin');
            document.getElementById('formTitle').textContent = currentRole==='admin' ? 'تسجيل عنصر جديد' : 'تسجيل عنصر';
            populateRanks(currentRole==='admin' ? ALL_RANKS : ALL_RANKS.filter(r=>!MEMBER_RESTRICTED_RANKS.includes(r)));
            document.getElementById('addBtn').disabled = false; document.getElementById('addBtn').innerHTML = '<i class="fas fa-check-circle"></i> تأكيد التسجيل';
            document.querySelector('.stat-card[data-filter="generals"]').onclick = () => { activeFilter = activeFilter==='generals'?null:'generals'; showToast(activeFilter?'🎖️ عرض: مشير + فريق أول + فريق فقط':'🔄 تم عرض جميع العناصر','info'); renderTable(); document.querySelector('.stat-card[data-filter="generals"]').classList.toggle('active',!!activeFilter); };
        };
        window.populateRanks = (ranks) => { document.getElementById('m_rank').innerHTML='<option value="">— اختر الرتبة —</option>'+ranks.map(r=>`<option value="${r}">${RANK_CONFIG[r].icon} ${r}</option>`).join(''); };

        window.addMember = async (e) => {
            e.preventDefault();
            if(currentRole==='member' && !canAddOnce) { showToast('⚠️ تم استنفاد صلاحية الإضافة','error'); return false; }
            const m = { id: document.getElementById('m_id').value.trim(), name: document.getElementById('m_name').value.trim(), hours: parseInt(document.getElementById('m_hours').value) || 0, rank: document.getElementById('m_rank').value, pos: document.getElementById('m_pos').value.trim(), date: new Date().toLocaleDateString('ar-IQ',{year:'numeric',month:'short',day:'numeric'}) };
            if(members.some(x => x.id === m.id)) { showToast('⚠️ الآيدي مسجل مسبقاً','error'); return false; }
            
            const btn = document.getElementById('addBtn'); btn.disabled = true; btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري الحفظ...';
            const ok = await push('add', m);
            if(ok) { if(currentRole==='member') { canAddOnce=false; btn.innerHTML='<i class="fas fa-check"></i> تم التسجيل'; } else btn.innerHTML='<i class="fas fa-check-circle"></i> تأكيد التسجيل'; showToast('✅ تمت الإضافة بنجاح','success'); setTimeout(()=>{ closeForm(); document.getElementById('addForm').reset(); }, 800); }
            else { btn.disabled = false; btn.innerHTML='<i class="fas fa-check-circle"></i> تأكيد التسجيل'; }
            return false;
        };

        window.editMember = (tid) => {
            if(currentRole!=='admin') return;
            const m = members.find(x=>x.id===tid); if(!m) return;
            document.getElementById('m_id').value=m.id; document.getElementById('m_name').value=m.name; document.getElementById('m_hours').value=m.hours; populateRanks(ALL_RANKS); document.getElementById('m_rank').value=m.rank; document.getElementById('m_pos').value=m.pos;
            openForm(); showToast('📝 عدّل البيانات ثم اضغط تسجيل','info');
            document.getElementById('addBtn').onclick = async (e) => {
                e.preventDefault(); document.getElementById('addBtn').disabled = true; document.getElementById('addBtn').innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري التحديث...';
                const u = { id: document.getElementById('m_id').value.trim(), name: document.getElementById('m_name').value.trim(), hours: parseInt(document.getElementById('m_hours').value) || 0, rank: document.getElementById('m_rank').value, pos: document.getElementById('m_pos').value.trim() };
                const ok = await push('update', u);
                document.getElementById('addBtn').onclick = window.addMember; document.getElementById('addBtn').innerHTML='<i class="fas fa-check-circle"></i> تأكيد التسجيل';
                if(ok) closeForm(); showToast('✅ تم التحديث بنجاح','success');
            };
        };

        window.openModal = (tid) => { if(currentRole!=='admin')return; delId=tid; const m=members.find(x=>x.id===tid); document.getElementById('delMsg').innerHTML=`حذف <strong>"${m.name}"</strong> نهائياً؟<br><small style="color:var(--gold)">رتبة: ${m.rank}</small>`; document.getElementById('delModal').classList.add('active'); };
        window.confirmDelete = async () => { if(delId) { await push('delete', {id:delId}); showToast('🗑️ تم الحذف بنجاح','warning'); } closeModal(); };
        window.closeModal = () => { document.getElementById('delModal').classList.remove('active'); delId=null; };
        document.getElementById('delModal').addEventListener('click', e => { if(e.target.id==='delModal') closeModal(); });

        window.renderTable = () => {
            const t=document.getElementById('tbody'), e=document.getElementById('emptyState'), q=document.getElementById('search').value.trim().toLowerCase();
            let l=members; if(activeFilter==='generals') l=l.filter(m=>['مشير','فريق أول','فريق'].includes(m.rank)); if(q) l=l.filter(m=>m.name.includes(q)||m.id.includes(q)||m.rank.includes(q)||m.pos.includes(q));
            if(!l.length){t.innerHTML='';e.style.display='block';return;} e.style.display='none';
            t.innerHTML=l.map((m,i)=>{const c=RANK_CONFIG[m.rank]||{tier:'soldier',icon:'🪖'},cls=c.tier==='general'?'badge-gold':c.tier==='officer'?'badge-blue':'badge-green',a=currentRole==='admin'?`<td><button class="act-btn act-edit" onclick="editMember('${m.id}')"><i class="fas fa-edit"></i></button><button class="act-btn act-del" onclick="openModal('${m.id}')"><i class="fas fa-trash"></i></button></td>`:''; return `<tr><td>${i+1}</td><td style="color:var(--gold);font-weight:700">${m.id}</td><td>${m.name}</td><td><span class="badge ${cls}">${c.icon} ${m.rank}</span></td><td>${m.pos}</td><td style="font-weight:600">${m.hours} س</td>${a}</tr>`;}).join('');
        };

        window.updateStats = () => { animate('s_total',members.length); animate('s_generals',members.filter(m=>RANK_CONFIG[m.rank]?.tier==='general').length); animate('s_officers',members.length-members.filter(m=>RANK_CONFIG[m.rank]?.tier==='general').length); animate('s_hours',members.reduce((s,m)=>s+(m.hours||0),0),true); };
        window.animate = (id,t,comma=false) => { const el=document.getElementById(id),cur=parseInt(el.textContent.replace(/\D/g,''))||0,diff=t-cur;let s=0;const t=setInterval(()=>{s++;const v=cur+(diff*(s/25));el.textContent=comma?Math.floor(v).toLocaleString('ar-IQ'):Math.floor(v);if(s>=25){el.textContent=comma?t.toLocaleString('ar-IQ'):t;clearInterval(t);}},20); };
        window.showToast = (msg,type='success') => { const i={success:'fa-check-circle',error:'fa-exclamation-circle',warning:'fa-exclamation-triangle',info:'fa-info-circle'};document.getElementById('toast').querySelector('i').className=`fas ${i[type]}`;document.getElementById('toastMsg').textContent=msg;document.getElementById('toast').classList.add('show');setTimeout(()=>document.getElementById('toast').classList.remove('show'),3500); };
        window.addEventListener('load',()=>{setTimeout(()=>{document.getElementById('loader').classList.add('hidden');document.getElementById('secretCode').focus();},2500);});
    </script>
</body>
</html>