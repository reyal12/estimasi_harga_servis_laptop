<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Estimasi Biaya Servis Laptop')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo-icon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #123b70;
            --primary-light: #1d5ca6;
            --accent: #3478d4;
            --accent-soft: #eaf3ff;
            --ink: #1d2b3a;
            --muted: #718096;
            --canvas: #f4f7fb;
            --line: #e1e9f2;
            --murah: #16834a;
            --sedang: #3478d4;
            --mahal: #dc3545;
        }
        * { box-sizing: border-box; }
        body { min-height:100vh; margin:0; overflow-x:hidden; background:var(--canvas); color:var(--ink); font-family:Poppins,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif; font-size:14px; -webkit-font-smoothing:antialiased; }
        h1,h2,h3,h4,h5,h6,.topbar-title,.sidebar-brand strong { font-family:Poppins,sans-serif; }
        a { transition:color .18s ease, background-color .18s ease, border-color .18s ease, transform .18s ease; }
        .app-shell { min-height:100vh;display:flex; }
        .app-sidebar { position:fixed;inset:0 auto 0 0;z-index:1045;width:270px;height:100vh;padding:22px 15px 16px;color:#fff;background:linear-gradient(160deg,#102a49 0%,#15477f 54%,#236fba 100%);border:0;transform:translateX(-100%);visibility:hidden;transition:transform .24s ease,visibility .24s ease; }
        .app-sidebar.is-open { transform:translateX(0);visibility:visible; }
        .sidebar-backdrop { position:fixed;inset:0;z-index:1040;width:100%;height:100%;border:0;background:rgba(13,31,51,.48);opacity:0;visibility:hidden;transition:opacity .2s ease,visibility .2s ease; }
        .sidebar-backdrop.is-open { opacity:1;visibility:visible; }
        body.sidebar-open { overflow:hidden; }
        .sidebar-body { height:100%;display:flex;flex-direction:column; }
        .sidebar-close-btn { display:grid;place-items:center;width:34px;height:34px;border:1px solid rgba(255,255,255,.2);border-radius:9px;background:rgba(255,255,255,.08);color:#fff;font-size:17px; }
        .sidebar-brand { display:flex; align-items:center; gap:11px; margin:0 5px 30px; color:#fff; text-decoration:none; }
        .sidebar-brand-icon { width:42px;height:42px;display:block;flex:none;object-fit:contain; }
        .sidebar-brand strong { display:block;font-size:14px;letter-spacing:-.2px; }
        .sidebar-brand small { display:block;margin-top:2px;color:rgba(255,255,255,.58);font-size:10px;letter-spacing:.08em;text-transform:uppercase; }
        .sidebar-section { margin:0 10px 8px;color:rgba(255,255,255,.48);font-size:10px;font-weight:700;letter-spacing:.12em;text-transform:uppercase; }
        .sidebar-nav { display:grid;gap:5px; }
        .sidebar-link { display:flex;align-items:center;gap:11px;padding:11px 12px;border-radius:10px;color:rgba(255,255,255,.74);font-size:13px;font-weight:500;text-decoration:none; }
        .sidebar-link i { width:18px;font-size:16px;text-align:center; }
        .sidebar-link:hover,.sidebar-link.active { color:#fff;background:rgba(111,174,248,.18); }
        .sidebar-link.active { box-shadow:inset 3px 0 #7db7ff; }
        .sidebar-link.active i { color:#9bc8ff; }
        .sidebar-bottom { margin-top:auto;padding-top:18px; }
        .sidebar-user { display:flex;align-items:center;gap:10px;padding:12px 9px;border-top:1px solid rgba(255,255,255,.12); }
        .user-avatar { width:38px;height:38px;display:grid;place-items:center;flex:none;border:1px solid rgba(255,255,255,.24);border-radius:12px;background:linear-gradient(145deg,rgba(117,178,255,.32),rgba(40,196,219,.2));color:#d9ecff;font-size:17px; }
        .sidebar-user-name { min-width:0;color:#fff;font-size:12px;font-weight:600;overflow:hidden;text-overflow:ellipsis;white-space:nowrap; }
        .sidebar-user-role { color:rgba(255,255,255,.55);font-size:10px; }
        .sidebar-logout { width:100%;border:1px solid rgba(191,219,254,.22);border-radius:9px;padding:10px 11px;background:rgba(255,255,255,.045);color:rgba(255,255,255,.82);text-align:center;font-size:12px; }
        .sidebar-logout:hover { border-color:rgba(191,219,254,.45);background:rgba(125,183,255,.14);color:#fff; }
        .app-main { width:calc(100% - 270px);min-width:0;min-height:100vh;margin-left:270px;display:flex;flex:0 0 calc(100% - 270px);flex-direction:column; }
        .app-topbar { position:sticky;top:0;z-index:20;min-height:72px;display:flex;align-items:center;justify-content:space-between;gap:18px;padding:12px 12px 12px clamp(20px,4vw,48px);background:rgba(255,255,255,.94);border-bottom:1px solid var(--line);backdrop-filter:blur(12px); }
        .topbar-kicker { color:var(--muted);font-size:10px;font-weight:700;letter-spacing:.12em;text-transform:uppercase; }
        .topbar-title { margin-top:2px;color:var(--ink);font-size:15px;font-weight:700;line-height:1.35; }
        .topbar-actions { display:flex;align-items:center;gap:12px; }
        .topbar-notification { width:44px;height:44px;display:grid;place-items:center;border:1px solid var(--line);border-radius:13px;background:#fff;color:var(--primary);font-size:20px;text-decoration:none;transition:background-color .18s ease,border-color .18s ease,color .18s ease; }
        .topbar-notification:hover,.topbar-notification.active { border-color:#cfe0f5;background:var(--accent-soft);color:var(--primary-light); }
        .topbar-notification:focus-visible { outline:3px solid rgba(52,120,212,.28);outline-offset:2px; }
        .mobile-menu-btn { width:40px;height:40px;display:grid;place-items:center;border:1px solid var(--line);border-radius:10px;background:#fff;color:var(--primary);font-size:19px; }
        .page-content { width:100%;max-width:1600px;margin:0 auto;padding:30px 24px 40px clamp(20px,4vw,48px);flex:1; }
        .app-footer { padding:16px clamp(20px,4vw,48px);border-top:1px solid var(--line);color:var(--muted);font-size:11px; }
        .card { border:1px solid var(--line);border-radius:16px;background:#fff;box-shadow:0 5px 20px rgba(31,42,52,.035); }
        .card-header { border-bottom:1px solid var(--line);background:#fff; }
        .btn { border-radius:9px;font-weight:600; }
        .btn-primary { background:var(--primary);border-color:var(--primary); }
        .btn-primary:hover,.btn-primary:focus { background:var(--primary-light);border-color:var(--primary-light); }
        .btn-accent { background:linear-gradient(135deg,#3478d4,#2563b8);border-color:#3478d4;color:#fff;box-shadow:0 5px 12px rgba(37,99,184,.16); }
        .btn-accent:hover,.btn-accent:focus { background:linear-gradient(135deg,#286bc4,#1d559f);border-color:#286bc4;color:#fff; }
        .btn-outline-primary { color:var(--primary);border-color:#cdd7df; }
        .btn-outline-primary:hover { background:var(--primary);border-color:var(--primary); }
        .form-control,.form-select { min-height:43px;border-color:#dedbd6;border-radius:9px;color:var(--ink); }
        .form-control:focus,.form-select:focus { border-color:#79a9e7;box-shadow:0 0 0 .2rem rgba(52,120,212,.13); }
        .estimation-form .form-select,.estimation-form .form-select option { font-size:14px; }
        .form-label { color:#344250;font-size:12px; }
        .number-input-group { width:168px;flex-wrap:nowrap; }
        .number-step-input { min-width:42px!important;padding-right:3px;padding-left:3px;text-align:center;font-size:14px; }
        .number-step-button { display:grid;place-items:center;min-width:28px;padding:4px 6px;border:1px solid #dedbd6;background:#f8fafc;color:var(--primary);font-size:13px; }
        .number-input-group .input-group-text { padding:.375rem .55rem;font-size:13px; }
        .number-step-button:hover { background:var(--accent-soft);color:var(--primary-light); }
        .number-step-button:focus-visible { z-index:3;outline:2px solid var(--accent);outline-offset:1px; }
        .number-step-button:active { background:#dcecff; }
        .number-step-button:first-child { border-radius:9px 0 0 9px; }
        .number-step-button:last-of-type { border-left:0;border-radius:0; }
        .number-step-input::-webkit-inner-spin-button,.number-step-input::-webkit-outer-spin-button { margin:0;-webkit-appearance:none; }
        .number-step-input { -moz-appearance:textfield; }
        .page-heading { display:flex;align-items:flex-end;justify-content:space-between;gap:16px;margin-bottom:22px; }
        .page-heading > div { min-width:0; }
        .detail-page-heading { justify-content:flex-start;align-items:center; }
        .detail-heading-content { display:flex;align-items:center;gap:14px;min-width:0; }
        .detail-back-link { width:40px;height:40px;display:grid;place-items:center;flex:none;border:1px solid var(--line);border-radius:12px;background:#fff;color:var(--muted);font-size:22px;text-decoration:none;transition:background-color .18s ease,border-color .18s ease,color .18s ease; }
        .detail-back-link:hover { border-color:#cfe0f5;background:var(--accent-soft);color:var(--primary); }
        .detail-back-link:focus-visible { outline:3px solid rgba(52,120,212,.28);outline-offset:2px; }
        .page-heading h1 { margin:0;color:var(--ink);font-size:clamp(22px,2.4vw,29px);font-weight:750;letter-spacing:-.7px;line-height:1.25;overflow-wrap:anywhere; }
        .page-heading p,.section-description { max-width:650px;margin:6px 0 0;color:var(--muted);font-size:12px;line-height:1.65; }
        .eyebrow { color:var(--accent);font-size:10px;font-weight:800;letter-spacing:.14em;text-transform:uppercase; }
        .section-title { margin:0;color:var(--ink);font-size:15px;font-weight:700;line-height:1.4;overflow-wrap:anywhere; }
        .text-muted { color:var(--muted)!important; }
        .table { --bs-table-bg:transparent; --bs-table-color:var(--ink); }
        .table thead th { padding-top:13px;padding-bottom:13px;border-bottom-color:var(--line);color:#77828b;font-size:10px;font-weight:700;letter-spacing:.07em;text-transform:uppercase;white-space:nowrap; }
        .table tbody td { padding-top:13px;padding-bottom:13px;border-bottom-color:#f0ede9;font-size:12px; }
        .badge-murah  { background-color: var(--murah); }
        .badge-sedang { background-color: var(--sedang); }
        .badge-mahal  { background-color: var(--mahal); }
        .text-murah  { color: var(--murah); }
        .text-sedang { color: var(--sedang); }
        .text-mahal  { color: var(--mahal); }
        .alert-perkiraan { background:#eef6ff;border:1px solid #d5e7fb;border-left:4px solid var(--accent);color:#395a7d; }
        .auth-page { min-height:100vh;background:radial-gradient(circle at 12% 8%,#dcecff 0,transparent 30%),linear-gradient(140deg,#f7faff 0%,#edf3fb 100%); }
        .auth-main { min-height:100vh;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:32px 16px; }
        .auth-main-split { padding:20px 22px; }
        .auth-main-split .auth-brand { display:none; }
        .auth-main-register { padding-top:12px;padding-bottom:12px; }
        .auth-brand { display:block;margin-bottom:20px;text-decoration:none; }
        .auth-brand img { display:block;width:min(228px,70vw);height:auto; }
        .auth-card { width:100%;max-width:510px;border-radius:18px;box-shadow:0 18px 55px rgba(35,45,54,.09); }
        .auth-card .form-control { min-height:46px; }
        .brand-mark { width:48px;height:48px;display:grid;place-items:center;border-radius:14px;background:var(--accent-soft);color:var(--accent);font-size:21px; }
        .auth-split-layout { width:min(1120px,100%);display:grid;grid-template-columns:1fr 1fr;overflow:hidden;border:1px solid rgba(207,222,239,.9);border-radius:24px;background:#fff;box-shadow:0 24px 70px rgba(25,57,91,.13); }
        .auth-hero { position:relative;isolation:isolate;display:flex;min-width:0;min-height:570px;flex-direction:column;justify-content:space-between;overflow:hidden;padding:38px;background:linear-gradient(150deg,#102a49 0%,#15477f 56%,#3478d4 100%);color:#fff; }
        .auth-hero:before,.auth-hero:after { position:absolute;z-index:-1;border:1px solid rgba(255,255,255,.13);border-radius:50%;content:""; }
        .auth-hero:before { top:-150px;right:-110px;width:390px;height:390px; }
        .auth-hero:after { right:-30px;bottom:-220px;width:440px;height:440px; }
        .auth-inline-brand { display:inline-flex;align-items:center;gap:12px;color:#fff;text-decoration:none; }
        .auth-inline-brand img { width:46px;height:46px;object-fit:contain; }
        .auth-inline-brand strong,.auth-inline-brand small { display:block; }
        .auth-inline-brand strong { font-family:Poppins,sans-serif;font-size:15px;letter-spacing:-.2px; }
        .auth-inline-brand small { margin-top:2px;color:rgba(255,255,255,.7);font-size:10px;letter-spacing:.1em;text-transform:uppercase; }
        .auth-hero-copy { position:relative;z-index:1;max-width:390px;margin:auto 0; }
        .auth-hero-kicker { color:#bcd8ff;font-size:10px;font-weight:800;letter-spacing:.15em; }
        .auth-hero-copy h1 { margin:12px 0;color:#fff;font-family:Poppins,sans-serif;font-size:clamp(30px,3vw,38px);font-weight:750;letter-spacing:-1.1px;line-height:1.16; }
        .auth-main-split:not(.auth-main-register) .auth-hero-copy { transform:translateY(-56px); }
        .auth-hero-footer { position:relative;z-index:1;display:flex;align-items:center;gap:10px;padding-top:18px;border-top:1px solid rgba(255,255,255,.18);color:rgba(255,255,255,.78);font-size:11px;font-weight:600; }
        .auth-hero-footer span+span:before { margin-right:10px;color:rgba(255,255,255,.45);content:"·"; }
        .auth-form-panel { display:flex;min-width:0;flex-direction:column;justify-content:center;padding:54px clamp(30px,5vw,64px); }
        .auth-form-heading { margin-bottom:30px; }
        .auth-form-heading h2 { margin:0;color:var(--ink);font-family:Poppins,sans-serif;font-size:28px;font-weight:750;letter-spacing:-.7px; }
        .auth-form-heading p { margin:7px 0 0;color:var(--muted);font-size:12px;line-height:1.6; }
        .auth-form-panel .form-control { min-height:46px; }
        .auth-login-form .form-control { font-size:14px; }
        .auth-form-panel .form-label { margin-bottom:7px; }
        .auth-form-panel .form-check-label { color:#66758a;font-size:12px; }
        .password-input-wrap { display:grid;grid-template-columns:minmax(0,1fr);position:relative; }
        .password-input-wrap .form-control { grid-area:1/1;padding-right:3rem;font-size:14px; }
        .password-toggle { z-index:1;grid-area:1/1;justify-self:end;align-self:stretch;width:44px;display:grid;place-items:center;border:0;border-radius:0 9px 9px 0;background:transparent;color:var(--muted);font-size:16px; }
        .password-toggle:hover,.password-toggle:focus-visible { color:var(--primary); }
        .password-toggle:focus-visible { outline:2px solid rgba(52,120,212,.45);outline-offset:-4px; }
        .auth-submit { min-height:46px;box-shadow:0 7px 16px rgba(18,59,112,.17); }
        .auth-register-panel { padding:28px clamp(30px,5vw,56px); }
        .auth-register-panel .auth-form-heading { margin-bottom:18px; }
        .auth-register-panel .auth-form-heading h2 { font-size:25px; }
        .auth-register-panel .auth-submit { min-height:42px; }
        .auth-register-form .form-control { min-height:40px;font-size:14px; }
        .auth-register-form .form-label { margin-bottom:4px; }
        .auth-register-form .mb-3 { margin-bottom:.65rem!important; }
        .auth-register-form .mb-4 { margin-bottom:.75rem!important; }
        .auth-register-footer { margin-top:14px!important; }
        .auth-main-register .auth-hero-copy { transform:translateY(-48px); }
        .auth-main-register .auth-hero-copy h1 { max-width:330px;font-size:clamp(26px,2.6vw,32px); }
        .range-slider { accent-color: var(--primary); }
        .hero-panel { position:relative;overflow:hidden;display:grid;grid-template-columns:minmax(0,1.45fr) minmax(150px,.55fr);align-items:center;gap:24px;padding:34px 38px;border:1px solid #d8e6f5;border-radius:20px;background:linear-gradient(115deg,#e8f2ff 0%,#f8fbff 60%,#fff 100%);box-shadow:0 8px 25px rgba(31,60,91,.045); }
        .hero-panel:after { position:absolute;right:-60px;top:-110px;width:300px;height:300px;border:1px solid rgba(52,120,212,.16);border-radius:50%;content:""; }
        .hero-panel h1 { max-width:680px;margin:8px 0 10px;color:var(--ink);font-size:clamp(23px,3vw,36px);font-weight:780;letter-spacing:-1.1px;line-height:1.2;overflow-wrap:anywhere; }
        .hero-panel p { max-width:570px;margin:0 0 20px;color:#6d7881;font-size:12px;line-height:1.7; }
        .dashboard-hero p { margin-bottom:0; }
        .hero-visual { position:relative;z-index:1;display:grid;justify-items:center;gap:5px;min-height:145px;color:var(--primary); }
        .hero-laptop-image { display:block;width:min(100%,300px);height:auto; }
        .admin-hero-panel { grid-template-columns:minmax(0,1.5fr) minmax(140px,.5fr);padding:24px 30px; }
        .admin-hero-panel .eyebrow { font-size:11px; }
        .admin-hero-panel h1 { font-size:clamp(26px,2.6vw,34px); }
        .admin-hero-panel p { margin-bottom:0;font-size:13px; }
        .admin-hero-panel .hero-visual { min-height:110px; }
        .admin-hero-panel .hero-laptop-image { width:min(100%,240px); }
        .stat-card { height:100%;padding:20px; }
        .stat-card-compact { padding:16px; }
        .stat-card-compact .stat-icon { width:36px;height:36px;font-size:16px; }
        .stat-card-compact .stat-value { margin-top:10px;font-size:24px; }
        .stat-card-compact .stat-label { font-size:11px; }
        .stat-icon { width:40px;height:40px;display:grid;place-items:center;border-radius:12px;background:var(--accent-soft);color:var(--accent);font-size:18px; }
        .stat-value { margin-top:16px;color:var(--ink);font-size:27px;font-weight:750;letter-spacing:-.7px; }
        .stat-label { margin-top:2px;color:var(--muted);font-size:12px;line-height:1.5; }
        .step-card { height:100%;padding:18px;border:1px solid var(--line);border-radius:13px;background:#fff; }
        .step-number { width:30px;height:30px;display:grid;place-items:center;border-radius:10px;background:var(--accent-soft);color:var(--accent);font-size:12px;font-weight:800; }
        .step-card h3 { margin:14px 0 5px;font-size:13px;font-weight:700; }
        .step-card p { margin:0;color:var(--muted);font-size:12px;line-height:1.6; }
        .input-hint { margin-top:8px;padding:10px 12px;border:1px solid #e5edf6;border-radius:9px;background:#f7faff;color:#64748b;font-size:12px;line-height:1.6; }
        .input-hint strong { color:#45515c; }
        .rule-description { min-width:330px;white-space:normal;line-height:1.6; }
        .metric-icon { width:42px;height:42px;display:grid;place-items:center;border-radius:12px;background:var(--accent-soft);color:var(--accent);font-size:18px; }
        .result-price { color:var(--primary);font-size:clamp(38px,6vw,58px);font-weight:800;letter-spacing:-2px;line-height:1.1; }
        .empty-state { padding:52px 20px;text-align:center; }
        .empty-state-icon { width:58px;height:58px;display:grid;place-items:center;margin:0 auto 15px;border-radius:18px;background:var(--accent-soft);color:var(--accent);font-size:25px; }
        .notification-item { display:flex;align-items:center;gap:15px;padding:18px 24px;color:inherit;text-decoration:none;transition:background-color .18s ease; }
        .notification-item:hover { background:#f8fbff;color:inherit; }
        .notification-item+.notification-item { border-top:1px solid var(--line); }
        .notification-icon { width:44px;height:44px;display:grid;place-items:center;flex:none;border-radius:13px;background:var(--accent-soft);color:var(--accent);font-size:18px; }
        .notification-title { margin:0;color:var(--ink);font-size:13px;font-weight:700; }
        .notification-copy { margin:5px 0 0;color:var(--muted);font-size:12px; }
        .notification-time { color:var(--muted);font-size:11px;white-space:nowrap; }
        @media (min-width:992px) {
            .app-sidebar { transform:none;visibility:visible; }
            .sidebar-backdrop { display:none; }
        }
        @media (max-width:991.98px) {
            .app-main { width:100%;margin-left:0;flex:1; }
            .app-sidebar { height:100vh; }
            .app-topbar { min-height:64px;padding:10px 18px; }
            .page-content { padding:23px 18px 32px; }
            .app-footer { padding:14px 18px; }
        }
        @media (max-width:640px) {
            .hero-panel { grid-template-columns:minmax(0,1fr);padding:25px 22px; }
            .hero-visual { display:none; }
            .page-heading { align-items:flex-start;flex-direction:column; }
            .page-heading .btn { width:100%; }
            .result-price { letter-spacing:-1.2px; }
        }
        @media (max-width:767.98px) {
            .auth-main-split { padding:18px 14px; }
            .auth-split-layout { grid-template-columns:minmax(0,1fr);max-width:560px; }
            .auth-hero { min-height:300px;padding:26px; }
            .auth-hero-copy { margin:0; }
            .auth-main-split:not(.auth-main-register) .auth-hero-copy { transform:none; }
            .auth-main-register .auth-hero-copy { transform:none; }
            .auth-form-panel { padding:34px 30px; }
        }
        @media (max-width:575.98px) {
            .app-topbar { flex-wrap:wrap;gap:8px; }
            .app-topbar > .d-flex { min-width:0; }
            .topbar-title { font-size:14px; }
            .topbar-actions { width:100%;justify-content:flex-end; }
            .page-content { padding-right:14px;padding-left:14px; }
            .page-heading { gap:10px;margin-bottom:18px; }
            .page-heading p { max-width:none; }
            .card-body.p-4 { padding:1rem!important; }
            .card-header.px-4 { padding-right:1rem!important;padding-left:1rem!important; }
            .hero-panel { padding:23px 18px; }
            .stat-card { padding:16px; }
            .auth-hero { min-height:0;gap:28px;padding:23px; }
            .auth-hero-copy { margin:0; }
            .auth-hero-copy h1 { max-width:360px;font-size:30px; }
            .auth-hero-footer { padding-top:14px;font-size:10px; }
            .auth-form-panel { padding:28px 22px; }
            .auth-form-heading { margin-bottom:22px; }
            .auth-form-heading h2 { font-size:25px; }
        }
        @media (max-width:430px) {
            .topbar-profile-copy { display:none; }
            .topbar-profile { padding:4px; }
            .topbar-actions { gap:7px; }
            .page-heading h1 { font-size:22px; }
            .input-hint { padding:9px 10px; }
            .number-input-group { width:168px; }
        }
        :root {
            --primary:#153a58;
            --primary-light:#205d7d;
            --accent:#0f9694;
            --accent-soft:#e5f6f4;
            --ink:#172b3b;
            --muted:#6b7d8e;
            --canvas:#f3f7fa;
            --line:#e1eaf0;
            --murah:#17834f;
            --sedang:#2876c7;
            --mahal:#d8544c;
        }
        body { background:radial-gradient(ellipse at 86% 0%,rgba(15,150,148,.055),transparent 30%),var(--canvas); }
        ::selection { background:rgba(15,150,148,.2);color:var(--ink); }
        .app-sidebar { background:linear-gradient(155deg,#10283e 0%,#153d5b 62%,#106b70 125%); }
        .sidebar-link:hover,.sidebar-link.active { background:rgba(255,255,255,.105); }
        .sidebar-link.active { box-shadow:inset 3px 0 #53d2c3; }
        .sidebar-link.active i { color:#75e0d2; }
        .app-topbar { border-bottom-color:rgba(210,224,233,.8); }
        .topbar-profile { background:#e9f5f4; }
        .topbar-profile:hover { background:#d9efed;color:#116f72; }
        .topbar-avatar { background:linear-gradient(145deg,#d9f3f0,#cce4f5);color:#167c80; }
        .mobile-menu-btn { color:#167c80; }
        .card { border-color:#e1eaf0;border-radius:18px;box-shadow:0 8px 26px rgba(28,57,76,.045);transition:transform .2s ease,box-shadow .2s ease,border-color .2s ease; }
        .card:hover { border-color:#d4e4e9;box-shadow:0 12px 30px rgba(28,57,76,.075); }
        .card-header { border-radius:17px 17px 0 0!important; }
        .btn { border-radius:11px;transition:transform .18s ease,box-shadow .18s ease,background-color .18s ease; }
        .btn:hover { transform:translateY(-1px); }
        .btn-primary { background:linear-gradient(135deg,#153a58,#205d7d);border-color:#153a58; }
        .btn-primary:hover,.btn-primary:focus { background:#205d7d;border-color:#205d7d; }
        .btn-accent { background:linear-gradient(135deg,#0f9694,#087c83);border-color:#0f9694;box-shadow:0 7px 16px rgba(15,150,148,.2); }
        .btn-accent:hover,.btn-accent:focus { background:linear-gradient(135deg,#0c8584,#086e75);border-color:#0c8584;box-shadow:0 9px 18px rgba(15,150,148,.25); }
        .btn-outline-primary { color:#205d7d;border-color:#c7d7df; }
        .btn-outline-primary:hover { background:#153a58;border-color:#153a58;color:#fff; }
        .form-control,.form-select { border-color:#d8e3e9;border-radius:11px;background-color:#fff; }
        .form-control:focus,.form-select:focus { border-color:#43aaa5;box-shadow:0 0 0 .22rem rgba(15,150,148,.13); }
        .page-heading h1 { letter-spacing:-.9px; }
        .eyebrow { color:#0a8382; }
        .section-title { letter-spacing:-.15px; }
        .table thead th { color:#607488; }
        .table tbody tr:last-child td { border-bottom:0; }
        .alert-perkiraan { background:#eaf6f5;border-color:#d1ebe7;border-left-color:#0f9694;color:#315d62; }
        .auth-page { background:radial-gradient(ellipse at 10% 12%,rgba(15,150,148,.12),transparent 32%),linear-gradient(145deg,#f2f7fa 0%,#e9f1f5 100%); }
        .auth-split-layout { border-color:rgba(208,224,231,.9);border-radius:26px;box-shadow:0 28px 80px rgba(20,54,75,.16); }
        .auth-hero { background:radial-gradient(ellipse at 85% 85%,rgba(28,176,168,.36),transparent 35%),linear-gradient(150deg,#10283e 0%,#174466 58%,#11747a 125%); }
        .auth-hero-kicker { color:#9ce3dc; }
        .auth-hero-footer { border-top-color:rgba(255,255,255,.2); }
        .auth-form-heading h2 { letter-spacing:-.9px; }
        .auth-submit { background:linear-gradient(135deg,#153a58,#205d7d);border-color:#153a58;box-shadow:0 8px 18px rgba(21,58,88,.19); }
        .auth-submit:hover,.auth-submit:focus { background:#205d7d;border-color:#205d7d; }
        .hero-panel { isolation:isolate;border-color:#d5e6e9;background:linear-gradient(118deg,#112c45 0%,#174967 62%,#117b7d 125%);box-shadow:0 16px 38px rgba(19,58,80,.15); }
        .hero-panel:after { z-index:-1;top:-145px;right:-40px;width:340px;height:340px;border-color:rgba(180,245,237,.18); }
        .hero-panel .eyebrow { color:#98e3dc; }
        .hero-panel h1 { color:#fff; }
        .hero-panel p { color:rgba(239,248,250,.76); }
        .hero-panel .btn-outline-primary { border-color:rgba(222,243,247,.55);background:rgba(255,255,255,.07);color:#fff; }
        .hero-panel .btn-outline-primary:hover { border-color:#fff;background:#fff;color:#153a58; }
        .hero-visual { filter:drop-shadow(0 14px 20px rgba(5,28,47,.16)); }
        .stat-card { position:relative;overflow:hidden; }
        .stat-card:after { position:absolute;top:0;right:0;left:0;height:3px;background:linear-gradient(90deg,#0f9694,#62cbbd);content:"";opacity:.8; }
        .stat-icon,.metric-icon,.step-number,.empty-state-icon { background:#e5f6f4;color:#0b8383; }
        .stat-value { letter-spacing:-1px; }
        .step-card { border-color:#e2ebef;border-radius:16px;box-shadow:0 5px 16px rgba(28,57,76,.035);transition:transform .2s ease,border-color .2s ease,box-shadow .2s ease; }
        .step-card:hover { transform:translateY(-3px);border-color:#c7e6e2;box-shadow:0 12px 24px rgba(28,86,89,.08); }
        .step-card h3 { letter-spacing:-.1px; }
        .input-hint { border-color:#e0eeed;border-left:3px solid #53bcb4;background:#f4faf9; }
        .result-price { color:#145b6b; }
        .number-step-button { border-color:#d8e3e9; }
        .number-step-button:hover { background:#e5f6f4;color:#087c83; }
        @media (prefers-reduced-motion:reduce) {
            *,*::before,*::after { scroll-behavior:auto!important;transition:none!important; }
        }
    </style>
    @stack('styles')
</head>
<body class="{{ request()->routeIs('login', 'register') ? 'auth-page' : 'app-page' }}">
@if(request()->routeIs('login', 'register'))
    <main class="auth-main {{ request()->routeIs('login', 'register') ? 'auth-main-split' : '' }} {{ request()->routeIs('register') ? 'auth-main-register' : '' }}">
        <a class="auth-brand" href="{{ route('login') }}">
            <img src="{{ asset('images/logo-horizontal.svg') }}" alt="Servis Laptop — Estimasi Cerdas">
        </a>
        @yield('content')
    </main>
@else
    @auth
    <div class="app-shell">
        <button type="button" class="sidebar-backdrop" id="sidebarBackdrop" aria-label="Tutup menu navigasi" tabindex="-1"></button>
        <aside class="app-sidebar" id="appSidebar" aria-label="Navigasi aplikasi">
            <div class="d-flex d-lg-none align-items-center justify-content-between px-2 pb-3">
                <span class="text-white fw-semibold" id="appSidebarLabel">Menu navigasi</span>
                <button type="button" class="sidebar-close-btn" id="sidebarClose" aria-label="Tutup menu"><i class="bi bi-x-lg"></i></button>
            </div>
            <div class="sidebar-body">
                <a class="sidebar-brand" href="{{ route('dashboard') }}">
                    <img class="sidebar-brand-icon" src="{{ asset('images/logo-icon.svg') }}" alt="">
                    <span><strong>Servis Laptop</strong><small>Estimasi cerdas</small></span>
                </a>
                <div class="sidebar-section">Menu utama</div>
                <nav class="sidebar-nav" aria-label="Navigasi utama">
                    @if(auth()->user()->isAdmin())
                    <a class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-grid-1x2"></i><span>Dashboard</span>
                    </a>
                    @else
                    <a class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <i class="bi bi-grid-1x2"></i><span>Dashboard</span>
                    </a>
                    <a class="sidebar-link {{ request()->routeIs('estimasi.*') ? 'active' : '' }}" href="{{ route('estimasi.form') }}">
                        <i class="bi bi-calculator"></i><span>Buat estimasi</span>
                    </a>
                    @endif
                    <a class="sidebar-link {{ request()->routeIs('riwayat.*') ? 'active' : '' }}" href="{{ route('riwayat.index') }}">
                        <i class="bi bi-clock-history"></i><span>Riwayat estimasi</span>
                    </a>
                    @if(auth()->user()->isAdmin())
                    <a class="sidebar-link {{ request()->routeIs('admin.model') ? 'active' : '' }}" href="{{ route('admin.model') }}">
                        <i class="bi bi-diagram-3"></i><span>Model fuzzy</span>
                    </a>
                    @endif
                    <a class="sidebar-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.edit') }}">
                        <i class="bi bi-person-gear"></i><span>Profil</span>
                    </a>
                </nav>
                <div class="sidebar-bottom">
                    @unless(auth()->user()->isAdmin())
                    <div class="sidebar-user">
                        <span class="user-avatar" aria-hidden="true"><i class="bi bi-person-fill"></i></span>
                        <div class="min-w-0">
                            <div class="sidebar-user-name">{{ auth()->user()->name }}</div>
                            <div class="sidebar-user-role">Pelanggan</div>
                        </div>
                    </div>
                    @endunless
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="sidebar-logout" type="submit"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button>
                    </form>
                </div>
            </div>
        </aside>

        <div class="app-main">
            <header class="app-topbar">
                <div class="d-flex align-items-center gap-3">
                    <button class="mobile-menu-btn d-lg-none" type="button" id="sidebarToggle" aria-controls="appSidebar" aria-expanded="false" aria-label="Buka menu">
                        <i class="bi bi-list"></i>
                    </button>
                    <div>
                        <div class="topbar-kicker">Sistem pendukung keputusan</div>
                        <div class="topbar-title">Estimasi servis laptop</div>
                    </div>
                </div>
                <div class="topbar-actions">
                    <a href="{{ route('notifikasi.index') }}" class="topbar-notification {{ request()->routeIs('notifikasi.*') ? 'active' : '' }}" aria-label="Buka notifikasi" title="Notifikasi" @if(request()->routeIs('notifikasi.*')) aria-current="page" @endif>
                        <i class="bi bi-bell" aria-hidden="true"></i>
                    </a>
                </div>
            </header>
            <main class="page-content">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                        <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
    @endauth
@endif
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(() => {
    const sidebar = document.getElementById('appSidebar');
    const toggle = document.getElementById('sidebarToggle');
    const close = document.getElementById('sidebarClose');
    const backdrop = document.getElementById('sidebarBackdrop');
    if (!sidebar || !toggle || !close || !backdrop) return;

    const setOpen = open => {
        sidebar.classList.toggle('is-open', open);
        backdrop.classList.toggle('is-open', open);
        toggle.setAttribute('aria-expanded', String(open));
        document.body.classList.toggle('sidebar-open', open);
    };

    toggle.addEventListener('click', () => setOpen(!sidebar.classList.contains('is-open')));
    close.addEventListener('click', () => setOpen(false));
    backdrop.addEventListener('click', () => setOpen(false));
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') setOpen(false);
    });
    window.addEventListener('resize', () => {
        if (window.innerWidth >= 992) setOpen(false);
    });
})();
</script>
<script>
document.querySelectorAll('[data-password-toggle]').forEach(button => {
    const input = document.getElementById(button.getAttribute('aria-controls'));
    const icon = button.querySelector('i');
    if (!input || !icon) return;

    button.addEventListener('click', () => {
        const showPassword = input.type === 'password';
        input.type = showPassword ? 'text' : 'password';
        icon.classList.toggle('bi-eye', !showPassword);
        icon.classList.toggle('bi-eye-slash', showPassword);
        button.setAttribute('aria-label', showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        button.setAttribute('aria-pressed', String(showPassword));
        input.focus();
    });
});
</script>
@stack('scripts')
</body>
</html>
