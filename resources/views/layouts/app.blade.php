<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    <style>
        :root {
            --bg: #eef7f0;
            --panel: #ffffff;
            --panel-soft: #d8eddc;
            --primary: #2e7d32;
            --primary-dark: #1b5e20;
            --border: #9fcea7;
            --text: #14361a;
            --shadow: 0 18px 40px rgba(27, 94, 32, 0.12);
            --danger: #c62828;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background:
                radial-gradient(circle at top left, rgba(102, 187, 106, 0.25), transparent 30%),
                linear-gradient(180deg, #f5fbf6 0%, var(--bg) 100%);
            color: var(--text);
            min-height: 100vh;
        }

        .page {
            width: min(1040px, calc(100% - 32px));
            margin: 0 auto;
            padding: 32px 0 48px;
        }

        .auth-page {
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
        }

        .card {
            background: var(--panel);
            border-radius: 20px;
            border: 1px solid rgba(159, 206, 167, 0.8);
            box-shadow: var(--shadow);
        }

        .auth-card {
            width: min(440px, 100%);
            padding: 32px;
        }

        .auth-title,
        .section-title {
            margin: 0 0 8px;
            color: var(--primary-dark);
        }

        .auth-subtitle,
        .muted {
            margin: 0 0 24px;
            color: #4d7053;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 24px;
            padding: 18px 22px;
        }

        .topbar h1 {
            margin: 0;
            font-size: 1.8rem;
            color: var(--primary-dark);
        }

        .grid {
            display: grid;
            grid-template-columns: 320px 1fr;
            gap: 24px;
        }

        .panel {
            padding: 24px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--primary-dark);
        }

        input[type="text"],
        input[type="password"],
        input[type="email"] {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: #fbfffc;
            color: var(--text);
            margin-bottom: 16px;
        }

        input:focus {
            outline: 2px solid rgba(76, 175, 80, 0.25);
            border-color: #66bb6a;
        }

        .btn,
        button {
            appearance: none;
            border: 0;
            border-radius: 12px;
            padding: 12px 16px;
            background: linear-gradient(135deg, #43a047 0%, #2e7d32 100%);
            color: #fff;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-secondary {
            background: #edf7ee;
            color: var(--primary-dark);
            border: 1px solid var(--border);
        }

        .btn-danger {
            background: linear-gradient(135deg, #e57373 0%, #c62828 100%);
        }

        .btn-link {
            background: transparent;
            color: var(--primary-dark);
            padding: 0;
            border-radius: 0;
            font-weight: 600;
        }

        .button-row {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .alert,
        .error-list {
            border-radius: 12px;
            padding: 14px 16px;
            margin-bottom: 18px;
        }

        .alert {
            background: #e8f5e9;
            border: 1px solid #b7dfbb;
            color: var(--primary-dark);
        }

        .error-list {
            background: #ffebee;
            border: 1px solid #ef9a9a;
            color: #8b1e1e;
        }

        .error-list ul {
            margin: 0;
            padding-left: 18px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            overflow: hidden;
            border-radius: 16px;
            background: #fcfffc;
        }

        th,
        td {
            padding: 14px 16px;
            text-align: left;
            border-bottom: 1px solid #d8eadb;
        }

        th {
            background: var(--panel-soft);
            color: var(--primary-dark);
        }

        tr:last-child td {
            border-bottom: 0;
        }

        .table-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }

        .link {
            color: var(--primary-dark);
            text-decoration: none;
            font-weight: 600;
        }

        .inline-form {
            display: inline;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            margin-bottom: 24px;
        }

        .page-header p,
        .detail-list {
            margin: 8px 0 0;
        }

        .stack {
            display: grid;
            gap: 24px;
        }

        .form-grid {
            display: grid;
            gap: 16px;
        }

        .detail-list {
            display: grid;
            gap: 14px;
        }

        .detail-item strong {
            display: block;
            margin-bottom: 4px;
            color: var(--primary-dark);
        }

        .empty-state {
            text-align: center;
            padding: 24px;
            color: #4d7053;
        }

        @media (max-width: 860px) {
            .grid {
                grid-template-columns: 1fr;
            }

            .topbar {
                flex-direction: column;
                align-items: flex-start;
            }

            .page-header {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    @yield('content')
</body>
</html>
