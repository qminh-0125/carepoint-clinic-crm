<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'CarePoint Clinic CRM') ?></title>
    <style>
        :root {
            --bg: #eef4f6;
            --surface: #ffffff;
            --surface-soft: #f7faf9;
            --text: #182833;
            --muted: #667684;
            --line: #d8e4e6;
            --primary: #0f6f75;
            --primary-dark: #0a4f56;
            --primary-soft: #e2f3f1;
            --green: #167449;
            --red: #b3261e;
            --yellow: #a15c00;
            --blue: #2458a6;
            --shadow: 0 16px 34px rgba(20, 45, 55, .08);
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background:
                linear-gradient(180deg, #e7f1f2 0, #eef4f6 280px, #f7faf9 100%);
            color: var(--text);
            line-height: 1.5;
        }
        a { color: var(--primary); text-decoration: none; }
        a:hover { text-decoration: underline; }
        .topbar {
            background: rgba(255, 255, 255, .94);
            border-bottom: 1px solid var(--line);
            position: sticky;
            top: 0;
            z-index: 2;
            backdrop-filter: blur(12px);
        }
        .nav {
            max-width: 1220px;
            margin: 0 auto;
            min-height: 68px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            padding: 0 22px;
        }
        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-weight: 800;
            color: var(--text);
            letter-spacing: 0;
        }
        .brand-mark {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--primary);
            color: #ffffff;
            font-weight: 800;
        }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .nav-links a, .link-button {
            border: 0;
            border-radius: 7px;
            background: transparent;
            color: var(--muted);
            font: inherit;
            cursor: pointer;
            padding: 8px 10px;
        }
        .nav-links a:hover, .link-button:hover {
            background: var(--primary-soft);
            color: var(--primary-dark);
            text-decoration: none;
        }
        .nav-links a.active {
            background: var(--primary);
            color: #ffffff;
        }
        .user-chip {
            border-left: 1px solid var(--line);
            color: var(--text);
            padding-left: 14px;
            margin-left: 4px;
            font-weight: 700;
        }
        .shell {
            max-width: 1220px;
            margin: 0 auto;
            padding: 30px 22px 52px;
        }
        .page-head {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            align-items: flex-end;
            margin-bottom: 18px;
        }
        .page-kicker {
            margin: 0 0 4px;
            color: var(--primary);
            font-size: 13px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .04em;
        }
        h1 { margin: 0; font-size: 30px; line-height: 1.18; }
        h2 { margin: 0; font-size: 20px; line-height: 1.25; }
        .page-desc { margin: 6px 0 0; color: var(--muted); }
        .panel {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 18px;
            box-shadow: var(--shadow);
        }
        .panel-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 16px;
        }
        .toolbar {
            display: grid;
            grid-template-columns: minmax(230px, 1.35fr) repeat(3, minmax(150px, .7fr)) auto auto;
            gap: 12px;
            align-items: end;
            margin-bottom: 14px;
        }
        .appointments-toolbar {
            grid-template-columns: minmax(220px, 1.3fr) repeat(4, minmax(140px, .7fr)) auto auto;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
        }
        .stat {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 17px;
            box-shadow: var(--shadow);
        }
        .stat span {
            display: block;
            color: var(--muted);
            font-size: 14px;
        }
        .stat strong {
            display: block;
            margin-top: 8px;
            font-size: 34px;
            line-height: 1;
        }
        .stat small {
            display: block;
            margin-top: 10px;
            color: var(--primary);
            font-weight: 700;
        }
        .hero {
            display: grid;
            grid-template-columns: minmax(0, 1.2fr) minmax(320px, .8fr);
            gap: 22px;
            align-items: stretch;
        }
        .hero-main {
            min-height: 330px;
            background:
                linear-gradient(135deg, rgba(15, 111, 117, .96), rgba(20, 118, 92, .9)),
                linear-gradient(45deg, #e2f3f1, #ffffff);
            color: #ffffff;
            border-radius: 8px;
            padding: 34px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: var(--shadow);
        }
        .hero-main h1 {
            max-width: 680px;
            font-size: 38px;
        }
        .hero-main .page-kicker {
            color: rgba(255, 255, 255, .78);
        }
        .hero-main .page-desc {
            max-width: 620px;
            color: rgba(255, 255, 255, .86);
            font-size: 17px;
        }
        .hero-metrics {
            display: flex;
            gap: 26px;
            flex-wrap: wrap;
            margin-top: 28px;
        }
        .hero-metrics span {
            display: block;
            color: rgba(255, 255, 255, .72);
            font-size: 13px;
        }
        .hero-metrics strong {
            display: block;
            color: #ffffff;
            font-size: 20px;
        }
        .hero-side {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 22px;
            box-shadow: var(--shadow);
        }
        .feature-list {
            display: grid;
            gap: 12px;
            margin-top: 18px;
        }
        .feature-item {
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 13px 14px;
            background: var(--surface-soft);
        }
        .feature-item strong { display: block; margin-bottom: 3px; }
        .clinic-card {
            margin-top: 22px;
            display: grid;
            gap: 10px;
        }
        .clinic-card > div {
            border-top: 1px solid var(--line);
            padding-top: 12px;
        }
        .clinic-card-label {
            display: block;
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 3px;
        }
        .clinic-card strong {
            display: block;
            color: var(--text);
        }
        .login-wrap {
            max-width: 960px;
            margin: 22px auto 0;
            display: grid;
            grid-template-columns: minmax(0, .85fr) minmax(360px, 1fr);
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 8px;
            overflow: hidden;
            box-shadow: var(--shadow);
        }
        .login-info {
            background:
                linear-gradient(145deg, rgba(15, 111, 117, .96), rgba(22, 116, 73, .88));
            color: #ffffff;
            padding: 28px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .login-info p { color: rgba(255, 255, 255, .86); }
        .login-form { padding: 28px; }
        label {
            display: block;
            font-weight: 700;
            margin-bottom: 6px;
            font-size: 14px;
        }
        input, select, textarea {
            width: 100%;
            min-height: 42px;
            border: 1px solid var(--line);
            border-radius: 7px;
            padding: 10px 11px;
            font: inherit;
            background: #ffffff;
            color: var(--text);
            outline: none;
        }
        input:focus, select:focus, textarea:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(15, 111, 117, .13);
        }
        textarea { min-height: 104px; resize: vertical; }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }
        .form-wide { grid-column: 1 / -1; }
        .field-error {
            color: var(--red);
            margin-top: 5px;
            font-size: 13px;
        }
        .actions {
            display: flex;
            gap: 10px;
            align-items: center;
            margin-top: 18px;
            flex-wrap: wrap;
        }
        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            border: 1px solid var(--primary);
            background: var(--primary);
            color: #ffffff;
            border-radius: 7px;
            padding: 9px 16px;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            white-space: nowrap;
        }
        .button:hover { background: var(--primary-dark); text-decoration: none; }
        .button.secondary {
            color: var(--primary-dark);
            border-color: var(--line);
            background: #ffffff;
        }
        .button.secondary:hover {
            background: var(--primary-soft);
            border-color: var(--primary-soft);
        }
        .button.danger {
            border-color: var(--red);
            background: var(--red);
        }
        .table-wrap {
            border: 1px solid var(--line);
            border-radius: 8px;
            overflow: hidden;
            background: #ffffff;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #ffffff;
        }
        th, td {
            padding: 13px 14px;
            border-bottom: 1px solid var(--line);
            text-align: left;
            vertical-align: top;
        }
        th {
            background: #edf6f5;
            font-size: 13px;
            font-weight: 800;
            color: #36515b;
            text-transform: uppercase;
            letter-spacing: .02em;
        }
        tbody tr:hover { background: #f8fbfb; }
        tr:last-child td { border-bottom: 0; }
        .badge {
            display: inline-flex;
            align-items: center;
            border-radius: 99px;
            padding: 4px 10px;
            font-size: 12px;
            font-weight: 800;
            background: #eef4f8;
            color: var(--primary-dark);
            white-space: nowrap;
        }
        .badge.done, .badge.closed, .badge.scheduled, .badge.confirmed { background: #e2f6ec; color: var(--green); }
        .badge.cancelled { background: #fdeceb; color: var(--red); }
        .badge.pending, .badge.new { background: #fff3d8; color: var(--yellow); }
        .badge.contacted { background: #e7effc; color: var(--blue); }
        .flash {
            border-radius: 8px;
            padding: 12px 14px;
            margin-bottom: 14px;
            border: 1px solid var(--line);
            background: #ffffff;
        }
        .flash.success { border-color: #9bd3b5; color: var(--green); background: #f0fbf5; }
        .flash.error { border-color: #f3b3ad; color: var(--red); background: #fff5f4; }
        .pagination {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
            margin-top: 14px;
        }
        .pagination a, .pagination span {
            border: 1px solid var(--line);
            background: #ffffff;
            border-radius: 7px;
            padding: 8px 11px;
            font-weight: 700;
        }
        .pagination span {
            background: var(--primary);
            color: #ffffff;
            border-color: var(--primary);
        }
        .hidden-field {
            position: absolute;
            left: -9999px;
            width: 1px;
            height: 1px;
            overflow: hidden;
        }
        .muted { color: var(--muted); }
        .table-actions {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
        }
        .table-actions a, .table-actions .link-button {
            padding: 4px 8px;
            border-radius: 6px;
            color: var(--primary-dark);
            font-weight: 700;
        }
        .table-actions .link-button { color: var(--red); }
        .meta-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin: 12px 0;
            flex-wrap: wrap;
        }
        .public-wrap {
            display: grid;
            grid-template-columns: minmax(280px, .75fr) minmax(0, 1.25fr);
            gap: 18px;
            align-items: start;
        }
        .info-panel {
            min-height: 480px;
            background:
                linear-gradient(150deg, rgba(15, 111, 117, .98), rgba(18, 129, 96, .92));
            color: #ffffff;
            border-radius: 8px;
            padding: 24px;
            box-shadow: var(--shadow);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .info-panel p { color: rgba(255, 255, 255, .86); }
        .visit-card {
            margin-top: 26px;
            display: grid;
            gap: 14px;
        }
        .visit-card > div {
            border-top: 1px solid rgba(255, 255, 255, .28);
            padding-top: 14px;
        }
        .visit-card span {
            display: block;
            color: rgba(255, 255, 255, .72);
            font-size: 13px;
            margin-bottom: 4px;
        }
        .visit-card strong {
            display: block;
            color: #ffffff;
            font-size: 17px;
        }
        @media (max-width: 1020px) {
            .toolbar, .appointments-toolbar { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .hero, .login-wrap, .public-wrap { grid-template-columns: 1fr; }
            .stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 720px) {
            .shell { padding: 22px 14px 38px; }
            .nav { align-items: flex-start; flex-direction: column; padding-top: 12px; padding-bottom: 12px; }
            .page-head, .panel-header { display: block; }
            .toolbar, .appointments-toolbar, .form-grid, .stats-grid { grid-template-columns: 1fr; }
            .hero-main { padding: 24px; min-height: 280px; }
            .hero-main h1 { font-size: 31px; }
            .table-wrap { overflow-x: auto; }
        }
    </style>
</head>
<body>
<header class="topbar">
    <?php partial('nav'); ?>
</header>
<main class="shell">
    <?= $content ?>
</main>
</body>
</html>
