<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="CampusConnect university student management dashboard">
    <title>CampusConnect | University Management</title>

    <style>
        :root {
            --purple: #553555;
            --purple-dark: #3f293f;
            --purple-soft: #755b69;
            --purple-pale: #f3edf2;
            --ink: #1d1b20;
            --muted: #746d76;
            --muted-light: #9b929d;
            --line: #e8e3e8;
            --surface: #ffffff;
            --canvas: #f7f5f7;
            --success: #18794e;
            --success-soft: #eaf8f1;
            --danger: #bd3039;
            --danger-soft: #fdecef;
            --warning: #9a6700;
            --warning-soft: #fff7df;
            --sidebar-width: 252px;
            --topbar-height: 76px;
            --radius: 16px;
            --shadow: 0 10px 30px rgba(39, 25, 38, 0.06);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            min-height: 100vh;
            background: var(--canvas);
            color: var(--ink);
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            line-height: 1.5;
        }

        button,
        input,
        select {
            font: inherit;
        }

        button,
        a,
        input,
        select {
            -webkit-tap-highlight-color: transparent;
        }

        button {
            border: 0;
        }

        svg {
            display: block;
        }

        .app-shell {
            min-height: 100vh;
        }

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 40;
            width: var(--sidebar-width);
            display: flex;
            flex-direction: column;
            background: var(--purple);
            color: #fff;
            transition: transform 0.25s ease;
        }

        .sidebar-brand {
            height: var(--topbar-height);
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 24px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .brand-mark {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            flex: 0 0 auto;
            background: #fff;
            color: var(--purple);
            border-radius: 11px;
        }

        .brand-mark svg {
            width: 21px;
            height: 21px;
        }

        .brand-name {
            display: block;
            font-size: 16px;
            font-weight: 750;
            letter-spacing: -0.02em;
        }

        .brand-subtitle {
            display: block;
            margin-top: 1px;
            color: #d9cad5;
            font-size: 10px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .sidebar-nav {
            display: flex;
            flex: 1;
            flex-direction: column;
            gap: 5px;
            padding: 28px 14px;
        }

        .nav-label {
            margin: 0 10px 9px;
            color: #cbbbc6;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 13px;
            color: #dbcfd8;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.2s ease, background 0.2s ease, transform 0.2s ease;
        }

        .sidebar-link:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.09);
            transform: translateX(2px);
        }

        .sidebar-link.active {
            color: #fff;
            background: rgba(255, 255, 255, 0.14);
            box-shadow: inset 3px 0 0 #fff;
        }

        .sidebar-link svg {
            width: 19px;
            height: 19px;
            flex: 0 0 auto;
        }

        .sidebar-footer {
            margin: 14px;
            padding: 16px;
            background: rgba(0, 0, 0, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
        }

        .sidebar-footer strong {
            display: block;
            font-size: 12px;
        }

        .sidebar-footer p {
            margin-top: 4px;
            color: #d2c1cd;
            font-size: 11px;
        }

        .sidebar-status {
            display: flex;
            align-items: center;
            gap: 7px;
            margin-top: 11px;
            color: #e6dce3;
            font-size: 10px;
        }

        .status-dot {
            width: 7px;
            height: 7px;
            background: #50d092;
            border-radius: 50%;
            box-shadow: 0 0 0 3px rgba(80, 208, 146, 0.14);
        }

        .main-area {
            min-height: 100vh;
            margin-left: var(--sidebar-width);
        }

        .topbar {
            position: sticky;
            top: 0;
            z-index: 30;
            height: var(--topbar-height);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            padding: 0 34px;
            background: rgba(255, 255, 255, 0.94);
            border-bottom: 1px solid var(--line);
            backdrop-filter: blur(14px);
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
        }

        .mobile-menu {
            display: none;
            width: 38px;
            height: 38px;
            place-items: center;
            color: var(--purple);
            background: var(--purple-pale);
            border-radius: 10px;
            cursor: pointer;
        }

        .mobile-menu svg {
            width: 20px;
            height: 20px;
        }

        .page-context {
            min-width: 0;
        }

        .page-context h1 {
            overflow: hidden;
            color: var(--ink);
            font-size: 19px;
            line-height: 1.2;
            letter-spacing: -0.025em;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .page-context p {
            margin-top: 3px;
            color: var(--muted);
            font-size: 11px;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .top-search {
            position: relative;
            width: 240px;
        }

        .top-search svg {
            position: absolute;
            top: 50%;
            left: 13px;
            width: 17px;
            height: 17px;
            color: var(--muted-light);
            transform: translateY(-50%);
            pointer-events: none;
        }

        .top-search input {
            width: 100%;
            height: 40px;
            padding: 0 14px 0 40px;
            color: var(--ink);
            background: #f8f6f8;
            border: 1px solid transparent;
            border-radius: 10px;
            font-size: 12px;
            outline: none;
            transition: border-color 0.2s ease, background 0.2s ease, box-shadow 0.2s ease;
        }

        .top-search input:focus {
            background: #fff;
            border-color: var(--purple);
            box-shadow: 0 0 0 3px rgba(85, 53, 85, 0.1);
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-left: 14px;
            border-left: 1px solid var(--line);
        }

        .avatar {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            color: #fff;
            background: var(--purple);
            border-radius: 12px;
            font-size: 12px;
            font-weight: 750;
        }

        .profile-copy strong,
        .profile-copy span {
            display: block;
        }

        .profile-copy strong {
            font-size: 12px;
        }

        .profile-copy span {
            margin-top: 1px;
            color: var(--muted);
            font-size: 10px;
        }

        .content {
            max-width: 1440px;
            margin: 0 auto;
            padding: 30px 34px 48px;
        }

        .welcome {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 24px;
        }

        .eyebrow {
            margin-bottom: 6px;
            color: var(--purple-soft);
            font-size: 10px;
            font-weight: 750;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .welcome h2 {
            color: var(--ink);
            font-size: clamp(26px, 3vw, 34px);
            line-height: 1.15;
            letter-spacing: -0.035em;
        }

        .welcome p {
            margin-top: 8px;
            color: var(--muted);
            font-size: 13px;
        }

        .date-pill {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 9px 12px;
            color: var(--purple);
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 10px;
            font-size: 11px;
            font-weight: 650;
            white-space: nowrap;
        }

        .date-pill svg {
            width: 16px;
            height: 16px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-card {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 20px;
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 13px 34px rgba(39, 25, 38, 0.09);
        }

        .stat-icon {
            width: 45px;
            height: 45px;
            display: grid;
            place-items: center;
            flex: 0 0 auto;
            color: var(--purple);
            background: var(--purple-pale);
            border-radius: 12px;
        }

        .stat-icon svg {
            width: 21px;
            height: 21px;
        }

        .stat-copy span {
            display: block;
            color: var(--muted);
            font-size: 11px;
            font-weight: 650;
        }

        .stat-copy strong {
            display: block;
            margin-top: 3px;
            color: var(--ink);
            font-size: 25px;
            line-height: 1.1;
            letter-spacing: -0.03em;
        }

        .stat-trend {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            margin-top: 5px;
            color: var(--success);
            font-size: 10px;
            font-weight: 650;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: minmax(300px, 0.78fr) minmax(0, 1.65fr);
            gap: 20px;
            align-items: start;
        }

        .panel {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
        }

        .registration-panel {
            padding: 24px;
        }

        .records-panel {
            overflow: hidden;
        }

        .panel-heading {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 22px;
        }

        .records-panel .panel-heading {
            padding: 24px 24px 18px;
            margin-bottom: 0;
        }

        .panel-title-wrap {
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .panel-icon {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            flex: 0 0 auto;
            color: var(--purple);
            background: var(--purple-pale);
            border-radius: 10px;
        }

        .panel-icon svg {
            width: 19px;
            height: 19px;
        }

        .panel-heading h3 {
            color: var(--ink);
            font-size: 16px;
            letter-spacing: -0.015em;
        }

        .panel-heading p {
            margin-top: 4px;
            color: var(--muted);
            font-size: 11px;
        }

        .field {
            margin-bottom: 15px;
        }

        .field label {
            display: block;
            margin-bottom: 7px;
            color: #463d47;
            font-size: 11px;
            font-weight: 700;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap svg {
            position: absolute;
            top: 50%;
            left: 13px;
            width: 17px;
            height: 17px;
            color: var(--muted-light);
            transform: translateY(-50%);
            pointer-events: none;
            transition: color 0.2s ease;
        }

        .input-wrap input,
        .input-wrap select {
            width: 100%;
            height: 43px;
            padding: 0 12px 0 40px;
            color: var(--ink);
            background: #fff;
            border: 1px solid #ddd5dc;
            border-radius: 10px;
            font-size: 12px;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }

        .input-wrap select {
            cursor: pointer;
        }

        .input-wrap input:focus,
        .input-wrap select:focus {
            border-color: var(--purple);
            box-shadow: 0 0 0 3px rgba(85, 53, 85, 0.1);
        }

        .input-wrap:focus-within svg {
            color: var(--purple);
        }

        .input-wrap input::placeholder {
            color: #aea4ae;
        }

        .field.invalid .input-wrap input,
        .field.invalid .input-wrap select {
            border-color: var(--danger);
            background: #fffafb;
            box-shadow: 0 0 0 3px rgba(189, 48, 57, 0.08);
        }

        .field.valid .input-wrap input,
        .field.valid .input-wrap select {
            border-color: var(--success);
        }

        .field-error {
            display: none;
            margin-top: 5px;
            color: var(--danger);
            font-size: 10px;
        }

        .field.invalid .field-error {
            display: block;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .btn {
            min-height: 43px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 0 16px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 700;
            transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }

        .btn svg {
            width: 17px;
            height: 17px;
        }

        .btn-primary {
            flex: 1;
            color: #fff;
            background: var(--purple);
            box-shadow: 0 7px 16px rgba(85, 53, 85, 0.19);
        }

        .btn-primary:hover {
            background: var(--purple-dark);
            transform: translateY(-1px);
            box-shadow: 0 9px 20px rgba(85, 53, 85, 0.24);
        }

        .btn-secondary {
            color: var(--purple);
            background: var(--purple-pale);
        }

        .btn-secondary:hover {
            background: #eadfe8;
        }

        .btn-danger {
            color: #fff;
            background: var(--danger);
        }

        .btn-danger:hover {
            background: #9f2530;
        }

        .btn:disabled {
            cursor: not-allowed;
            opacity: 0.65;
            transform: none;
        }

        .form-note {
            display: flex;
            align-items: center;
            gap: 7px;
            margin-top: 13px;
            color: var(--muted);
            font-size: 10px;
        }

        .form-note svg {
            width: 14px;
            height: 14px;
            color: var(--success);
        }

        .records-toolbar {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .records-search {
            position: relative;
            width: 210px;
        }

        .records-search svg {
            position: absolute;
            top: 50%;
            left: 12px;
            width: 16px;
            height: 16px;
            color: var(--muted-light);
            transform: translateY(-50%);
            pointer-events: none;
        }

        .records-search input {
            width: 100%;
            height: 38px;
            padding: 0 12px 0 36px;
            color: var(--ink);
            background: #f9f7f9;
            border: 1px solid var(--line);
            border-radius: 9px;
            font-size: 11px;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .records-search input:focus {
            border-color: var(--purple);
            box-shadow: 0 0 0 3px rgba(85, 53, 85, 0.09);
        }

        .table-wrap {
            overflow-x: auto;
            border-top: 1px solid var(--line);
        }

        table {
            width: 100%;
            min-width: 710px;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            padding: 12px 18px;
            color: var(--muted);
            background: #faf8fa;
            border-bottom: 1px solid var(--line);
            font-size: 10px;
            font-weight: 750;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        td {
            padding: 14px 18px;
            border-bottom: 1px solid #efebef;
            color: #554d56;
            font-size: 11px;
            vertical-align: middle;
        }

        tbody tr {
            transition: background 0.16s ease;
        }

        tbody tr:hover {
            background: #fcfafd;
        }

        tbody tr:last-child td {
            border-bottom: 0;
        }

        .student-cell {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .student-avatar {
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            flex: 0 0 auto;
            color: var(--purple);
            background: var(--purple-pale);
            border-radius: 9px;
            font-size: 10px;
            font-weight: 750;
        }

        .student-name {
            display: block;
            color: var(--ink);
            font-size: 12px;
            font-weight: 700;
        }

        .student-id {
            display: block;
            margin-top: 2px;
            color: var(--muted-light);
            font-size: 9px;
        }

        .course-badge,
        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 5px 8px;
            border-radius: 999px;
            font-size: 9px;
            font-weight: 750;
        }

        .course-badge {
            color: var(--purple);
            background: var(--purple-pale);
        }

        .status-badge {
            gap: 5px;
            color: var(--success);
            background: var(--success-soft);
        }

        .status-badge::before {
            content: "";
            width: 5px;
            height: 5px;
            background: currentColor;
            border-radius: 50%;
        }

        .action-group {
            display: flex;
            gap: 6px;
        }

        .action-btn {
            width: 31px;
            height: 31px;
            display: grid;
            place-items: center;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.15s ease, color 0.15s ease, transform 0.15s ease;
        }

        .action-btn svg {
            width: 15px;
            height: 15px;
        }

        .action-btn:hover {
            transform: translateY(-1px);
        }

        .edit-btn {
            color: var(--purple);
            background: var(--purple-pale);
        }

        .edit-btn:hover {
            background: #e7dae5;
        }

        .delete-btn {
            color: var(--danger);
            background: var(--danger-soft);
        }

        .delete-btn:hover {
            background: #fad8dd;
        }

        .empty {
            padding: 46px 20px;
            color: var(--muted);
            text-align: center;
        }

        .table-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 18px;
            color: var(--muted);
            background: #fff;
            border-top: 1px solid var(--line);
            font-size: 10px;
        }

        .settings-panel {
            margin-top: 20px;
            padding: 24px;
        }

        .settings-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .setting-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 15px;
            background: #faf8fa;
            border: 1px solid var(--line);
            border-radius: 12px;
        }

        .setting-row strong {
            display: block;
            color: var(--ink);
            font-size: 12px;
        }

        .setting-row p {
            margin-top: 3px;
            color: var(--muted);
            font-size: 10px;
        }

        .switch {
            position: relative;
            width: 38px;
            height: 21px;
            flex: 0 0 auto;
        }

        .switch input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .switch span {
            position: absolute;
            inset: 0;
            background: #cec5cc;
            border-radius: 999px;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .switch span::after {
            content: "";
            position: absolute;
            top: 3px;
            left: 3px;
            width: 15px;
            height: 15px;
            background: #fff;
            border-radius: 50%;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
            transition: transform 0.2s ease;
        }

        .switch input:checked + span {
            background: var(--purple);
        }

        .switch input:checked + span::after {
            transform: translateX(17px);
        }

        .compact-table table td {
            padding-top: 9px;
            padding-bottom: 9px;
        }

        .toast-stack {
            position: fixed;
            top: 92px;
            right: 24px;
            z-index: 100;
            display: flex;
            flex-direction: column;
            gap: 10px;
            pointer-events: none;
        }

        .toast {
            width: min(360px, calc(100vw - 32px));
            display: flex;
            align-items: flex-start;
            gap: 11px;
            padding: 13px 14px;
            background: #fff;
            border: 1px solid var(--line);
            border-left: 4px solid var(--success);
            border-radius: 12px;
            box-shadow: 0 14px 36px rgba(39, 25, 38, 0.14);
            opacity: 0;
            transform: translateX(24px);
            animation: toast-in 0.25s ease forwards;
            pointer-events: auto;
        }

        .toast.error {
            border-left-color: var(--danger);
        }

        .toast-icon {
            width: 26px;
            height: 26px;
            display: grid;
            place-items: center;
            flex: 0 0 auto;
            color: var(--success);
            background: var(--success-soft);
            border-radius: 8px;
        }

        .toast.error .toast-icon {
            color: var(--danger);
            background: var(--danger-soft);
        }

        .toast-icon svg {
            width: 15px;
            height: 15px;
        }

        .toast-copy {
            flex: 1;
        }

        .toast-copy strong {
            display: block;
            color: var(--ink);
            font-size: 12px;
        }

        .toast-copy p {
            margin-top: 2px;
            color: var(--muted);
            font-size: 10px;
        }

        .toast-close {
            padding: 3px;
            color: var(--muted-light);
            background: transparent;
            cursor: pointer;
        }

        .toast-close svg {
            width: 15px;
            height: 15px;
        }

        .toast.leaving {
            opacity: 0;
            transform: translateX(24px);
            transition: opacity 0.2s ease, transform 0.2s ease;
        }

        @keyframes toast-in {
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 90;
            display: none;
            place-items: center;
            padding: 20px;
            background: rgba(29, 27, 32, 0.55);
            backdrop-filter: blur(3px);
        }

        .modal-backdrop.open {
            display: grid;
        }

        .modal {
            width: min(420px, 100%);
            padding: 24px;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 24px 70px rgba(29, 27, 32, 0.25);
            animation: modal-in 0.2s ease;
        }

        @keyframes modal-in {
            from {
                opacity: 0;
                transform: translateY(8px) scale(0.98);
            }
        }

        .modal-icon {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            color: var(--danger);
            background: var(--danger-soft);
            border-radius: 12px;
        }

        .modal-icon svg {
            width: 21px;
            height: 21px;
        }

        .modal h3 {
            margin-top: 16px;
            font-size: 17px;
        }

        .modal p {
            margin-top: 7px;
            color: var(--muted);
            font-size: 12px;
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 22px;
        }

        .sidebar-overlay {
            position: fixed;
            inset: 0;
            z-index: 35;
            display: none;
            background: rgba(29, 27, 32, 0.45);
        }

        @media (max-width: 1100px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }

            .registration-panel {
                max-width: none;
            }

            .top-search {
                width: 210px;
            }
        }

        @media (max-width: 820px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .sidebar-overlay.open {
                display: block;
            }

            .main-area {
                margin-left: 0;
            }

            .mobile-menu {
                display: grid;
            }

            .topbar {
                padding: 0 20px;
            }

            .content {
                padding: 26px 20px 40px;
            }

            .profile-copy {
                display: none;
            }

            .top-search {
                width: 190px;
            }
        }

        @media (max-width: 620px) {
            :root {
                --topbar-height: 66px;
            }

            .topbar {
                gap: 10px;
                padding: 0 14px;
            }

            .page-context p,
            .profile {
                display: none;
            }

            .topbar-actions {
                gap: 8px;
            }

            .top-search {
                width: min(46vw, 190px);
            }

            .content {
                padding: 22px 14px 34px;
            }

            .welcome {
                align-items: flex-start;
                flex-direction: column;
            }

            .welcome h2 {
                font-size: 27px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .stat-card {
                padding: 17px;
            }

            .registration-panel,
            .settings-panel {
                padding: 20px;
            }

            .records-panel .panel-heading {
                align-items: stretch;
                flex-direction: column;
                padding: 20px;
            }

            .records-toolbar,
            .records-search {
                width: 100%;
            }

            .settings-grid {
                grid-template-columns: 1fr;
            }

            .toast-stack {
                top: 78px;
                right: 16px;
            }

            .form-actions {
                flex-direction: column;
            }

            .form-actions .btn {
                width: 100%;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }

            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>

<body>
    <div class="app-shell">
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-brand">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M12 3 2.5 7.7 12 12.4l7.5-3.7v5.1h2V7.7L12 3Z" fill="currentColor"/>
                        <path d="M6 10.5v4.8c0 2.1 2.7 3.7 6 3.7s6-1.6 6-3.7v-4.8l-6 3-6-3Z" fill="currentColor"/>
                    </svg>
                </span>
                <span>
                    <span class="brand-name">CampusConnect</span>
                    <span class="brand-subtitle">University Suite</span>
                </span>
            </div>

            <nav class="sidebar-nav" aria-label="Primary navigation">
                <p class="nav-label">Workspace</p>
                <a class="sidebar-link active" href="#dashboard" data-section="dashboard">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="3" width="7" height="7" rx="1"/>
                        <rect x="14" y="3" width="7" height="7" rx="1"/>
                        <rect x="3" y="14" width="7" height="7" rx="1"/>
                        <rect x="14" y="14" width="7" height="7" rx="1"/>
                    </svg>
                    Dashboard
                </a>
                <a class="sidebar-link" href="#students" data-section="students">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                    Students
                </a>
                <a class="sidebar-link" href="#settings" data-section="settings">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="3"/>
                        <path d="M19.4 15a1.7 1.7 0 0 0 .34 1.88l.06.06-2.83 2.83-.06-.06a1.7 1.7 0 0 0-1.88-.34 1.7 1.7 0 0 0-1.03 1.56V21h-4v-.08A1.7 1.7 0 0 0 9 19.37a1.7 1.7 0 0 0-1.88.34l-.06.06-2.83-2.83.06-.06A1.7 1.7 0 0 0 4.63 15a1.7 1.7 0 0 0-1.56-1.03H3v-4h.08A1.7 1.7 0 0 0 4.63 9a1.7 1.7 0 0 0-.34-1.88l-.06-.06 2.83-2.83.06.06A1.7 1.7 0 0 0 9 4.63a1.7 1.7 0 0 0 1.03-1.56V3h4v.08A1.7 1.7 0 0 0 15 4.63a1.7 1.7 0 0 0 1.88-.34l.06-.06 2.83 2.83-.06.06A1.7 1.7 0 0 0 19.37 9a1.7 1.7 0 0 0 1.56 1.03H21v4h-.08A1.7 1.7 0 0 0 19.4 15Z"/>
                    </svg>
                    Settings
                </a>
            </nav>

            <div class="sidebar-footer">
                <strong>Campus system</strong>
                <p>Student records and admissions workspace</p>
                <div class="sidebar-status">
                    <span class="status-dot"></span>
                    All systems operational
                </div>
            </div>
        </aside>

        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <div class="main-area">
            <header class="topbar">
                <div class="topbar-left">
                    <button class="mobile-menu" id="mobileMenu" type="button" aria-label="Open navigation">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <div class="page-context">
                        <h1 id="pageTitle">Dashboard</h1>
                        <p>CampusConnect administration</p>
                    </div>
                </div>

                <div class="topbar-actions">
                    <div class="top-search">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="7"/>
                            <path d="m21 21-4.35-4.35"/>
                        </svg>
                        <input type="search" id="topSearch" placeholder="Search students..." aria-label="Search students">
                    </div>

                    <div class="profile">
                        <span class="avatar">CA</span>
                        <span class="profile-copy">
                            <strong>Campus Admin</strong>
                            <span>Administrator</span>
                        </span>
                    </div>
                </div>
            </header>

            <main class="content" id="dashboard">
                <section class="welcome">
                    <div>
                        <p class="eyebrow">University overview</p>
                        <h2>Good day, Campus Admin</h2>
                        <p>Manage student registrations and keep your campus records current.</p>
                    </div>
                    <span class="date-pill">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="3" y="5" width="18" height="16" rx="2"/>
                            <path d="M16 3v4M8 3v4M3 10h18"/>
                        </svg>
                        <span id="currentDate"></span>
                    </span>
                </section>

                <section class="stats-grid" aria-label="Dashboard statistics">
                    <article class="stat-card">
                        <span class="stat-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                                <circle cx="9" cy="7" r="4"/>
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
                            </svg>
                        </span>
                        <div class="stat-copy">
                            <span>Total Students</span>
                            <strong id="totalStudents">0</strong>
                            <small class="stat-trend">Live campus record</small>
                        </div>
                    </article>

                    <article class="stat-card">
                        <span class="stat-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/>
                                <path d="m9 12 2 2 4-4"/>
                            </svg>
                        </span>
                        <div class="stat-copy">
                            <span>Registered Today</span>
                            <strong id="registeredToday">0</strong>
                            <small class="stat-trend">Current day activity</small>
                        </div>
                    </article>

                    <article class="stat-card">
                        <span class="stat-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/>
                            </svg>
                        </span>
                        <div class="stat-copy">
                            <span>Available Courses</span>
                            <strong>4</strong>
                            <small class="stat-trend">MCA, BCS, BCA, MBA</small>
                        </div>
                    </article>
                </section>

                <div class="dashboard-grid">
                    <section class="panel registration-panel" id="registration">
                        <div class="panel-heading">
                            <div class="panel-title-wrap">
                                <span class="panel-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="M15 19c0-2.2-1.8-4-4-4H5c-2.2 0-4 1.8-4 4"/>
                                        <circle cx="8" cy="7" r="4"/>
                                        <path d="M19 8v6M16 11h6"/>
                                    </svg>
                                </span>
                                <div>
                                    <h3 id="formTitle">Register Student</h3>
                                    <p>Add a student to the campus directory.</p>
                                </div>
                            </div>
                        </div>

                        <form id="studentForm" novalidate>
                            <input type="hidden" id="studentId">

                            <div class="field" data-field="name">
                                <label for="name">Full name</label>
                                <div class="input-wrap">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <circle cx="12" cy="8" r="4"/>
                                        <path d="M4 21a8 8 0 0 1 16 0"/>
                                    </svg>
                                    <input type="text" id="name" name="name" maxlength="100" placeholder="Enter full name" required>
                                </div>
                                <small class="field-error"></small>
                            </div>

                            <div class="field" data-field="email">
                                <label for="email">Email address</label>
                                <div class="input-wrap">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <rect x="3" y="5" width="18" height="14" rx="2"/>
                                        <path d="m3 7 9 6 9-6"/>
                                    </svg>
                                    <input type="email" id="email" name="email" maxlength="254" placeholder="student@example.com" required>
                                </div>
                                <small class="field-error"></small>
                            </div>

                            <div class="field" data-field="phone">
                                <label for="phone">Phone number</label>
                                <div class="input-wrap">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.9.32 1.78.59 2.63a2 2 0 0 1-.45 2.11L8 9.72a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.85.27 1.73.47 2.63.59A2 2 0 0 1 22 16.92Z"/>
                                    </svg>
                                    <input type="tel" id="phone" name="phone" inputmode="numeric" pattern="[0-9]{10}" maxlength="10" placeholder="10-digit mobile number" required>
                                </div>
                                <small class="field-error"></small>
                            </div>

                            <div class="field" data-field="course">
                                <label for="course">Course</label>
                                <div class="input-wrap">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/>
                                    </svg>
                                    <select id="course" name="course" required>
                                        <option value="">Select course</option>
                                        <option value="MCA">MCA</option>
                                        <option value="BCS">BCS</option>
                                        <option value="BCA">BCA</option>
                                        <option value="MBA">MBA</option>
                                    </select>
                                </div>
                                <small class="field-error"></small>
                            </div>

                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary" id="submitBtn">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M12 5v14M5 12h14"/>
                                    </svg>
                                    <span>Register Student</span>
                                </button>
                                <button type="button" class="btn btn-secondary" id="cancelBtn" style="display:none;" onclick="resetForm()">Cancel</button>
                            </div>

                            <p class="form-note">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/>
                                    <path d="m9 12 2 2 4-4"/>
                                </svg>
                                Student data is validated before saving.
                            </p>
                        </form>
                    </section>

                    <section class="panel records-panel" id="students">
                        <div class="panel-heading">
                            <div class="panel-title-wrap">
                                <span class="panel-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="M4 6h16M4 12h16M4 18h16"/>
                                        <path d="M7 3v6M17 9v6M7 15v6"/>
                                    </svg>
                                </span>
                                <div>
                                    <h3>Student Records</h3>
                                    <p>View, search, edit, and manage registrations.</p>
                                </div>
                            </div>

                            <div class="records-toolbar">
                                <div class="records-search">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="11" cy="11" r="7"/>
                                        <path d="m21 21-4.35-4.35"/>
                                    </svg>
                                    <input type="search" id="search" placeholder="Search records..." aria-label="Search student records">
                                </div>
                            </div>
                        </div>

                        <div class="table-wrap">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Student</th>
                                        <th>Course</th>
                                        <th>Email</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="studentList"></tbody>
                            </table>
                        </div>

                        <div class="table-footer">
                            <span id="recordCount">Showing 0 students</span>
                            <span>Campus records</span>
                        </div>
                    </section>
                </div>

                <section class="panel settings-panel" id="settings">
                    <div class="panel-heading">
                        <div class="panel-title-wrap">
                            <span class="panel-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <circle cx="12" cy="12" r="3"/>
                                    <path d="M19.4 15a1.7 1.7 0 0 0 .34 1.88l.06.06-2.83 2.83-.06-.06a1.7 1.7 0 0 0-1.88-.34 1.7 1.7 0 0 0-1.03 1.56V21h-4v-.08A1.7 1.7 0 0 0 9 19.37a1.7 1.7 0 0 0-1.88.34l-.06.06-2.83-2.83.06-.06A1.7 1.7 0 0 0 4.63 15a1.7 1.7 0 0 0-1.56-1.03H3v-4h.08A1.7 1.7 0 0 0 4.63 9a1.7 1.7 0 0 0-.34-1.88l-.06-.06 2.83-2.83.06.06A1.7 1.7 0 0 0 9 4.63a1.7 1.7 0 0 0 1.03-1.56V3h4v.08A1.7 1.7 0 0 0 15 4.63a1.7 1.7 0 0 0 1.88-.34l.06-.06 2.83 2.83-.06.06A1.7 1.7 0 0 0 19.37 9a1.7 1.7 0 0 0 1.56 1.03H21v4h-.08A1.7 1.7 0 0 0 19.4 15Z"/>
                                </svg>
                            </span>
                            <div>
                                <h3>Dashboard Settings</h3>
                                <p>Personalize your campus workspace.</p>
                            </div>
                        </div>
                    </div>

                    <div class="settings-grid">
                        <div class="setting-row">
                            <div>
                                <strong>Compact student table</strong>
                                <p>Reduce row spacing for denser records.</p>
                            </div>
                            <label class="switch">
                                <input type="checkbox" id="compactSetting">
                                <span></span>
                            </label>
                        </div>

                        <div class="setting-row">
                            <div>
                                <strong>Success notifications</strong>
                                <p>Show toast messages after actions.</p>
                            </div>
                            <label class="switch">
                                <input type="checkbox" id="notificationSetting" checked>
                                <span></span>
                            </label>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </div>

    <div class="toast-stack" id="toastStack" aria-live="polite"></div>

    <div class="modal-backdrop" id="deleteModal" role="dialog" aria-modal="true" aria-labelledby="deleteTitle">
        <div class="modal">
            <span class="modal-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 11v5M14 11v5"/>
                </svg>
            </span>
            <h3 id="deleteTitle">Delete student record?</h3>
            <p>This action cannot be undone. The student will be removed from the campus directory.</p>
            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" id="cancelDelete">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDelete">Delete Student</button>
            </div>
        </div>
    </div>

    <script>
        const API = 'api.php';
        let studentData = [];
        let pendingDeleteId = null;

        const studentForm = document.getElementById('studentForm');
        const studentList = document.getElementById('studentList');
        const searchInput = document.getElementById('search');
        const topSearch = document.getElementById('topSearch');
        const submitBtn = document.getElementById('submitBtn');
        const cancelBtn = document.getElementById('cancelBtn');
        const deleteModal = document.getElementById('deleteModal');

        function escapeHTML(value) {
            return String(value).replace(/[&<>"']/g, char => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;'
            })[char]);
        }

        function getInitials(name) {
            return String(name)
                .trim()
                .split(/\s+/)
                .slice(0, 2)
                .map(part => part.charAt(0).toUpperCase())
                .join('') || 'S';
        }

        function showToast(message, type = 'success') {
            const notificationsEnabled = document.getElementById('notificationSetting').checked;

            if (!notificationsEnabled && type === 'success') return;

            const toast = document.createElement('div');
            toast.className = `toast ${type === 'error' ? 'error' : ''}`;
            toast.innerHTML = `
                <span class="toast-icon" aria-hidden="true">
                    ${type === 'error'
                        ? '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v6M12 17h.01"/></svg>'
                        : '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m5 12 4 4L19 6"/></svg>'}
                </span>
                <span class="toast-copy">
                    <strong>${type === 'error' ? 'Something went wrong' : 'Action completed'}</strong>
                    <p>${escapeHTML(message)}</p>
                </span>
                <button type="button" class="toast-close" aria-label="Close notification">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 6l12 12M18 6 6 18"/></svg>
                </button>
            `;

            document.getElementById('toastStack').appendChild(toast);

            const removeToast = () => {
                toast.classList.add('leaving');
                setTimeout(() => toast.remove(), 220);
            };

            toast.querySelector('.toast-close').addEventListener('click', removeToast);
            setTimeout(removeToast, 4200);
        }

        function getTodayRegistrationCount() {
            const today = new Date().toISOString().slice(0, 10);
            try {
                const stored = JSON.parse(localStorage.getItem('campusTodayRegistrations') || '{}');
                return stored.date === today ? Number(stored.count) || 0 : 0;
            } catch {
                return 0;
            }
        }

        function incrementTodayRegistration() {
            const today = new Date().toISOString().slice(0, 10);
            const count = getTodayRegistrationCount() + 1;
            localStorage.setItem('campusTodayRegistrations', JSON.stringify({ date: today, count }));
            document.getElementById('registeredToday').textContent = count;
        }

        function updateStats() {
            document.getElementById('totalStudents').textContent = studentData.length;
            document.getElementById('registeredToday').textContent = getTodayRegistrationCount();
        }

        async function loadStudents() {
            try {
                const response = await fetch(API);
                const result = await response.json();

                if (!response.ok) {
                    throw new Error(result.message || 'Unable to load students');
                }

                studentData = Array.isArray(result.data) ? result.data : [];
                updateStats();
                displayStudents(studentData);
            } catch (error) {
                showToast(error.message || 'Unable to load student records', 'error');
                displayStudents([]);
            }
        }

        function displayStudents(data) {
            studentList.innerHTML = '';

            if (data.length === 0) {
                studentList.innerHTML = '<tr><td colspan="5" class="empty">No student records found.</td></tr>';
                document.getElementById('recordCount').textContent = 'Showing 0 students';
                return;
            }

            data.forEach(student => {
                const safeName = escapeHTML(student.name);
                const safeCourse = escapeHTML(student.course);
                const safeEmail = escapeHTML(student.email);

                studentList.innerHTML += `
                    <tr>
                        <td>
                            <div class="student-cell">
                                <span class="student-avatar">${escapeHTML(getInitials(student.name))}</span>
                                <span>
                                    <span class="student-name">${safeName}</span>
                                    <span class="student-id">Student #${student.id}</span>
                                </span>
                            </div>
                        </td>
                        <td><span class="course-badge">${safeCourse}</span></td>
                        <td>${safeEmail}</td>
                        <td><span class="status-badge">Active</span></td>
                        <td>
                            <div class="action-group">
                                <button type="button" class="action-btn edit-btn" onclick="editStudent(${student.id})" aria-label="Edit ${safeName}">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="M12 20h9M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"/>
                                    </svg>
                                </button>
                                <button type="button" class="action-btn delete-btn" onclick="requestDelete(${student.id})" aria-label="Delete ${safeName}">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 11v5M14 11v5"/>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            });

            document.getElementById('recordCount').textContent =
                `Showing ${data.length} ${data.length === 1 ? 'student' : 'students'}`;
        }

        function filterStudents(keyword) {
            const normalized = keyword.trim().toLowerCase();

            const filtered = studentData.filter(student =>
                String(student.name).toLowerCase().includes(normalized) ||
                String(student.email).toLowerCase().includes(normalized) ||
                String(student.course).toLowerCase().includes(normalized)
            );

            displayStudents(filtered);
        }

        function setFieldState(fieldName, message = '') {
            const field = document.querySelector(`[data-field="${fieldName}"]`);
            const input = document.getElementById(fieldName);

            field.classList.remove('invalid', 'valid');

            if (message) {
                field.classList.add('invalid');
                field.querySelector('.field-error').textContent = message;
            } else if (input.value.trim()) {
                field.classList.add('valid');
                field.querySelector('.field-error').textContent = '';
            }
        }

        function validateForm() {
            const values = {
                name: document.getElementById('name').value.trim(),
                email: document.getElementById('email').value.trim(),
                phone: document.getElementById('phone').value.trim(),
                course: document.getElementById('course').value
            };

            let valid = true;

            if (!values.name) {
                setFieldState('name', 'Full name is required.');
                valid = false;
            } else if (values.name.length > 100) {
                setFieldState('name', 'Name must be 100 characters or fewer.');
                valid = false;
            } else {
                setFieldState('name');
            }

            if (!values.email) {
                setFieldState('email', 'Email address is required.');
                valid = false;
            } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(values.email)) {
                setFieldState('email', 'Enter a valid email address.');
                valid = false;
            } else {
                setFieldState('email');
            }

            if (!/^[0-9]{10}$/.test(values.phone)) {
                setFieldState('phone', 'Enter exactly 10 digits.');
                valid = false;
            } else {
                setFieldState('phone');
            }

            if (!values.course) {
                setFieldState('course', 'Please select a course.');
                valid = false;
            } else {
                setFieldState('course');
            }

            return valid ? values : null;
        }

        studentForm.addEventListener('submit', async event => {
            event.preventDefault();

            const student = validateForm();
            if (!student) {
                showToast('Please review the highlighted fields.', 'error');
                return;
            }

            const id = document.getElementById('studentId').value;
            const method = id ? 'PUT' : 'POST';
            const url = id ? `${API}?id=${id}` : API;

            submitBtn.disabled = true;
            submitBtn.querySelector('span').textContent = id ? 'Updating...' : 'Registering...';

            try {
                const response = await fetch(url, {
                    method,
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(student)
                });

                const result = await response.json();

                if (!response.ok) {
                    throw new Error(result.message || 'Unable to save student');
                }

                const isCreate = !id;
                resetForm();
                await loadStudents();

                if (isCreate) incrementTodayRegistration();

                showToast(result.message || (isCreate ? 'Student registered.' : 'Student updated.'));
            } catch (error) {
                showToast(error.message || 'Server connection failed', 'error');
            } finally {
                submitBtn.disabled = false;
                submitBtn.querySelector('span').textContent =
                    document.getElementById('studentId').value ? 'Update Student' : 'Register Student';
            }
        });

        function editStudent(id) {
            const student = studentData.find(item => item.id === id);
            if (!student) return;

            document.getElementById('studentId').value = student.id;
            document.getElementById('name').value = student.name;
            document.getElementById('email').value = student.email;
            document.getElementById('phone').value = student.phone;
            document.getElementById('course').value = student.course;

            document.getElementById('formTitle').textContent = 'Update Student';
            submitBtn.querySelector('span').textContent = 'Update Student';
            cancelBtn.style.display = 'inline-flex';

            document.querySelectorAll('.field').forEach(field => field.classList.remove('invalid', 'valid'));
            document.getElementById('registration').scrollIntoView({ behavior: 'smooth', block: 'start' });
            setTimeout(() => document.getElementById('name').focus(), 350);
        }

        function resetForm() {
            studentForm.reset();
            document.getElementById('studentId').value = '';
            document.getElementById('formTitle').textContent = 'Register Student';
            submitBtn.querySelector('span').textContent = 'Register Student';
            cancelBtn.style.display = 'none';
            document.querySelectorAll('.field').forEach(field => {
                field.classList.remove('invalid', 'valid');
                field.querySelector('.field-error').textContent = '';
            });
        }

        function requestDelete(id) {
            pendingDeleteId = id;
            deleteModal.classList.add('open');
            document.getElementById('confirmDelete').focus();
        }

        function closeDeleteModal() {
            pendingDeleteId = null;
            deleteModal.classList.remove('open');
        }

        document.getElementById('cancelDelete').addEventListener('click', closeDeleteModal);
        deleteModal.addEventListener('click', event => {
            if (event.target === deleteModal) closeDeleteModal();
        });

        document.getElementById('confirmDelete').addEventListener('click', async () => {
            if (!pendingDeleteId) return;

            const id = pendingDeleteId;
            closeDeleteModal();

            try {
                const response = await fetch(`${API}?id=${id}`, { method: 'DELETE' });
                const result = await response.json();

                if (!response.ok) {
                    throw new Error(result.message || 'Unable to delete student');
                }

                await loadStudents();
                showToast(result.message || 'Student deleted.');
            } catch (error) {
                showToast(error.message || 'Unable to delete student', 'error');
            }
        });

        searchInput.addEventListener('input', function() {
            topSearch.value = this.value;
            filterStudents(this.value);
        });

        topSearch.addEventListener('input', function() {
            searchInput.value = this.value;
            filterStudents(this.value);
        });

        ['name', 'email', 'phone', 'course'].forEach(fieldName => {
            const input = document.getElementById(fieldName);
            const validateField = () => {
                const field = document.querySelector(`[data-field="${fieldName}"]`);
                if (field.classList.contains('invalid')) setFieldState(fieldName);
            };

            input.addEventListener('input', validateField);
            input.addEventListener('change', validateField);
        });

        document.querySelectorAll('.sidebar-link').forEach(link => {
            link.addEventListener('click', () => {
                document.querySelectorAll('.sidebar-link').forEach(item => item.classList.remove('active'));
                link.classList.add('active');
                document.getElementById('pageTitle').textContent =
                    link.dataset.section === 'dashboard' ? 'Dashboard' :
                    link.dataset.section === 'students' ? 'Students' : 'Settings';
                closeSidebar();
            });
        });

        function closeSidebar() {
            document.getElementById('sidebar').classList.remove('open');
            document.getElementById('sidebarOverlay').classList.remove('open');
        }

        document.getElementById('mobileMenu').addEventListener('click', () => {
            document.getElementById('sidebar').classList.add('open');
            document.getElementById('sidebarOverlay').classList.add('open');
        });

        document.getElementById('sidebarOverlay').addEventListener('click', closeSidebar);

        document.getElementById('compactSetting').addEventListener('change', function() {
            document.getElementById('students').classList.toggle('compact-table', this.checked);
            localStorage.setItem('campusCompactTable', this.checked ? 'true' : 'false');
        });

        document.getElementById('notificationSetting').addEventListener('change', function() {
            localStorage.setItem('campusNotifications', this.checked ? 'true' : 'false');
        });

        function loadPreferences() {
            const compact = localStorage.getItem('campusCompactTable') === 'true';
            const notifications = localStorage.getItem('campusNotifications') !== 'false';

            document.getElementById('compactSetting').checked = compact;
            document.getElementById('notificationSetting').checked = notifications;
            document.getElementById('students').classList.toggle('compact-table', compact);
        }

        document.getElementById('currentDate').textContent =
            new Intl.DateTimeFormat('en', {
                weekday: 'short',
                month: 'short',
                day: 'numeric'
            }).format(new Date());

        loadPreferences();
        loadStudents();
    </script>
</body>
</html>
