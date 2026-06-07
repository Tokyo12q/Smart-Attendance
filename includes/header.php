<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Attendance Pro</title>
    <link rel="manifest" href="manifest.json">
    <meta name="theme-color" content="#6366f1">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script>
      if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
          navigator.serviceWorker.register('/smart_attendance/service-worker.js');
        });
      }
    </script>
    <style>
        *, *::before, *::after { box-sizing: border-box; }

        :root {
            --bg-primary: #0a0e1a;
            --bg-secondary: #111827;
            --bg-card: rgba(17, 24, 39, 0.6);
            --bg-card-solid: #1a2236;
            --border-glass: rgba(99, 102, 241, 0.15);
            --border-subtle: rgba(255,255,255,0.06);
            --text-primary: #f1f5f9;
            --text-secondary: #94a3b8;
            --text-muted: #475569;
            --accent: #6366f1;
            --accent-light: #818cf8;
            --accent-glow: rgba(99, 102, 241, 0.4);
            --gradient-1: linear-gradient(135deg, #6366f1 0%, #8b5cf6 50%, #06b6d4 100%);
            --gradient-2: linear-gradient(135deg, #6366f1 0%, #ec4899 100%);
            --radius: 1rem;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-primary);
            color: var(--text-primary);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* === ANIMATED MESH BACKGROUND === */
        .mesh-bg {
            position: fixed; inset: 0; z-index: 0; pointer-events: none;
            background:
                radial-gradient(ellipse 80% 60% at 10% 20%, rgba(99,102,241,0.12) 0%, transparent 60%),
                radial-gradient(ellipse 60% 80% at 80% 80%, rgba(139,92,246,0.1) 0%, transparent 60%),
                radial-gradient(ellipse 50% 50% at 50% 50%, rgba(6,182,212,0.06) 0%, transparent 60%);
        }

        .orb {
            position: fixed; border-radius: 50%; filter: blur(80px); pointer-events: none; z-index: 0;
            animation: orbFloat 20s ease-in-out infinite;
        }
        .orb-1 { width: 500px; height: 500px; top: -10%; left: -5%; background: rgba(99,102,241,0.15); animation-delay: 0s; }
        .orb-2 { width: 400px; height: 400px; bottom: -10%; right: -5%; background: rgba(139,92,246,0.12); animation-delay: -7s; }
        .orb-3 { width: 300px; height: 300px; top: 50%; left: 50%; background: rgba(6,182,212,0.08); animation-delay: -14s; }

        @keyframes orbFloat {
            0%, 100% { transform: translate(0, 0) scale(1); }
            25% { transform: translate(30px, -40px) scale(1.05); }
            50% { transform: translate(-20px, 20px) scale(0.95); }
            75% { transform: translate(40px, 30px) scale(1.02); }
        }

        /* === GLASSMORPHISM CARDS === */
        .glass {
            background: rgba(17, 24, 39, 0.5);
            backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--border-glass);
            border-radius: var(--radius);
            box-shadow: 0 8px 32px rgba(0,0,0,0.3), inset 0 1px 0 rgba(255,255,255,0.05);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .glass:hover {
            border-color: rgba(99, 102, 241, 0.3);
            box-shadow: 0 16px 48px rgba(0,0,0,0.4), inset 0 1px 0 rgba(255,255,255,0.08), 0 0 0 1px rgba(99,102,241,0.1);
            transform: translateY(-2px);
        }
        .glass-static {
            background: rgba(17, 24, 39, 0.5);
            backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--border-glass);
            border-radius: var(--radius);
            box-shadow: 0 8px 32px rgba(0,0,0,0.3), inset 0 1px 0 rgba(255,255,255,0.05);
        }

        /* === GRADIENT BORDER CARD === */
        .gradient-border {
            position: relative;
            background: var(--bg-secondary);
            border-radius: var(--radius);
            overflow: hidden;
        }
        .gradient-border::before {
            content: ''; position: absolute; inset: 0;
            padding: 1px; border-radius: var(--radius);
            background: var(--gradient-1);
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor; mask-composite: exclude;
            pointer-events: none;
        }

        /* === BUTTONS === */
        .btn-glow {
            display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem;
            padding: 0.75rem 1.5rem; border-radius: 0.75rem;
            font-weight: 700; font-size: 0.875rem;
            background: var(--gradient-1); color: #fff;
            box-shadow: 0 4px 20px var(--accent-glow);
            transition: all 0.3s ease; border: none; cursor: pointer;
            position: relative; overflow: hidden;
        }
        .btn-glow::after {
            content: ''; position: absolute; inset: 0;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.15), transparent);
            transform: translateX(-100%); transition: transform 0.5s;
        }
        .btn-glow:hover::after { transform: translateX(100%); }
        .btn-glow:hover { box-shadow: 0 8px 32px var(--accent-glow); transform: translateY(-1px); }
        .btn-glow:active { transform: scale(0.97); }

        .btn-ghost {
            display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem;
            padding: 0.75rem 1.5rem; border-radius: 0.75rem;
            font-weight: 600; font-size: 0.875rem;
            background: rgba(255,255,255,0.05); color: var(--text-secondary);
            border: 1px solid var(--border-subtle); cursor: pointer;
            transition: all 0.3s ease;
        }
        .btn-ghost:hover { background: rgba(255,255,255,0.1); color: #fff; border-color: rgba(255,255,255,0.15); }

        /* === INPUTS === */
        .input-dark {
            width: 100%; padding: 0.75rem 1rem; border-radius: 0.75rem;
            background: rgba(255,255,255,0.05); color: var(--text-primary);
            border: 1px solid var(--border-subtle); font-size: 0.875rem;
            font-family: 'Inter', sans-serif; font-weight: 500;
            transition: all 0.3s ease; outline: none;
        }
        .input-dark::placeholder { color: var(--text-muted); }
        .input-dark:focus {
            border-color: var(--accent); background: rgba(99,102,241,0.05);
            box-shadow: 0 0 0 3px rgba(99,102,241,0.15);
        }

        select.input-dark { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3E%3Cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 0.75rem center; background-size: 1.25rem; padding-right: 2.5rem; }
        select.input-dark option { background: var(--bg-secondary); color: var(--text-primary); }

        /* === NAV TOPBAR === */
        .topbar {
            background: rgba(10, 14, 26, 0.8); backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border-subtle); position: sticky; top: 0; z-index: 40;
        }

        /* === SIDEBAR === */
        .sidebar {
            background: rgba(17, 24, 39, 0.7); backdrop-filter: blur(20px);
            border-right: 1px solid var(--border-subtle); min-height: calc(100vh - 4rem);
            position: sticky; top: 4rem;
        }
        .sidebar-link {
            display: flex; align-items: center; gap: 0.75rem;
            padding: 0.75rem 1rem; border-radius: 0.75rem;
            font-weight: 600; font-size: 0.875rem; color: var(--text-secondary);
            transition: all 0.25s ease; text-decoration: none;
        }
        .sidebar-link:hover { background: rgba(99,102,241,0.1); color: var(--text-primary); }
        .sidebar-link.active {
            background: rgba(99,102,241,0.15); color: var(--accent-light);
            box-shadow: inset 3px 0 0 var(--accent);
        }

        /* === BADGES === */
        .badge-glow {
            display: inline-flex; align-items: center; gap: 0.375rem;
            padding: 0.25rem 0.75rem; border-radius: 9999px;
            font-size: 0.625rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.1em;
        }
        .badge-active { background: rgba(16,185,129,0.15); color: #34d399; border: 1px solid rgba(16,185,129,0.2); }
        .badge-closed { background: rgba(239,68,68,0.1); color: #f87171; border: 1px solid rgba(239,68,68,0.15); }
        .badge-success { background: rgba(16,185,129,0.15); color: #34d399; border: 1px solid rgba(16,185,129,0.2); }
        .badge-warning { background: rgba(245,158,11,0.15); color: #fbbf24; border: 1px solid rgba(245,158,11,0.2); }

        /* === PROGRESS BAR === */
        .progress-track { height: 0.5rem; background: rgba(255,255,255,0.06); border-radius: 9999px; overflow: hidden; }
        .progress-fill {
            height: 100%; border-radius: 9999px;
            background: var(--gradient-1);
            position: relative; transition: width 1.5s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .progress-fill::after {
            content: ''; position: absolute; inset: 0;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            animation: shimmer 2s infinite;
        }
        @keyframes shimmer { 0% { transform: translateX(-100%); } 100% { transform: translateX(100%); } }

        /* === STAT CARD === */
        .stat-card {
            background: rgba(17, 24, 39, 0.5); backdrop-filter: blur(12px);
            border: 1px solid var(--border-glass); border-radius: var(--radius);
            padding: 1.5rem; position: relative; overflow: hidden;
            transition: all 0.3s ease;
        }
        .stat-card::before {
            content: ''; position: absolute; top: 0; left: 0; right: 0; height: 2px;
            background: var(--gradient-1); opacity: 0; transition: opacity 0.3s;
        }
        .stat-card:hover::before { opacity: 1; }
        .stat-card:hover { border-color: rgba(99,102,241,0.25); }

        /* === ANIMATIONS === */
        .animate-in {
            animation: slideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(24px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.2s; }
        .delay-3 { animation-delay: 0.3s; }
        .delay-4 { animation-delay: 0.4s; }
        .delay-5 { animation-delay: 0.5s; }

        .animate-glow { animation: glow 3s ease-in-out infinite alternate; }
        @keyframes glow {
            from { box-shadow: 0 0 20px var(--accent-glow); }
            to { box-shadow: 0 0 40px var(--accent-glow), 0 0 80px rgba(99,102,241,0.1); }
        }

        .animate-pulse-slow { animation: pulseSlow 3s ease-in-out infinite; }
        @keyframes pulseSlow {
            0%, 100% { opacity: 1; } 50% { opacity: 0.6; }
        }

        /* Gradient text */
        .text-gradient {
            background: var(--gradient-1); -webkit-background-clip: text;
            -webkit-text-fill-color: transparent; background-clip: text;
        }

        /* === DARK DATATABLES === */
        .dataTables_wrapper { color: var(--text-secondary) !important; }
        .dataTables_wrapper .dataTables_filter input,
        .dataTables_wrapper .dataTables_length select {
            background: rgba(255,255,255,0.05) !important; color: var(--text-primary) !important;
            border: 1px solid var(--border-subtle) !important; border-radius: 0.5rem !important;
            padding: 0.5rem 0.75rem !important; outline: none !important;
        }
        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: var(--accent) !important; box-shadow: 0 0 0 3px rgba(99,102,241,0.15) !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            color: var(--text-secondary) !important; background: transparent !important;
            border: 1px solid var(--border-subtle) !important; border-radius: 0.5rem !important;
            margin: 0 2px !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: var(--accent) !important; color: #fff !important;
            border-color: var(--accent) !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: rgba(99,102,241,0.2) !important; color: #fff !important;
            border-color: var(--accent) !important;
        }
        .dataTables_wrapper .dataTables_info { color: var(--text-muted) !important; }
        table.dataTable { border-collapse: collapse !important; }
        table.dataTable thead th { border-bottom: 1px solid var(--border-subtle) !important; }
        table.dataTable tbody tr { border-bottom: 1px solid rgba(255,255,255,0.03) !important; }
        table.dataTable tbody tr:hover { background: rgba(99,102,241,0.05) !important; }
        table.dataTable.no-footer { border-bottom: none !important; }

        /* === SCROLLBAR === */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(99,102,241,0.3); border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(99,102,241,0.5); }

        /* === SWEET ALERT DARK === */
        .swal2-popup { background: var(--bg-secondary) !important; color: var(--text-primary) !important; border: 1px solid var(--border-glass) !important; border-radius: 1rem !important; }
        .swal2-title { color: var(--text-primary) !important; }
        .swal2-html-container { color: var(--text-secondary) !important; }

        /* Legacy compat */
        .card { background: rgba(17,24,39,0.5); backdrop-filter: blur(20px); border: 1px solid var(--border-glass); border-radius: var(--radius); box-shadow: 0 8px 32px rgba(0,0,0,0.3); transition: all 0.3s ease; }
        .btn-primary { display:inline-flex;align-items:center;justify-content:center;gap:0.5rem;padding:0.75rem 1.5rem;border-radius:0.75rem;font-weight:700;font-size:0.875rem;background:var(--gradient-1);color:#fff;box-shadow:0 4px 20px var(--accent-glow);transition:all 0.3s ease;border:none;cursor:pointer; }
        .btn-primary:hover { box-shadow:0 8px 32px var(--accent-glow);transform:translateY(-1px); }
        .btn-secondary { display:inline-flex;align-items:center;justify-content:center;gap:0.5rem;padding:0.75rem 1.5rem;border-radius:0.75rem;font-weight:600;font-size:0.875rem;background:rgba(255,255,255,0.05);color:var(--text-secondary);border:1px solid var(--border-subtle);cursor:pointer;transition:all 0.3s ease; }
        .btn-secondary:hover { background:rgba(255,255,255,0.1);color:#fff; }
        .input-field { width:100%;padding:0.75rem 1rem;border-radius:0.75rem;background:rgba(255,255,255,0.05);color:var(--text-primary);border:1px solid var(--border-subtle);font-size:0.875rem;font-family:'Inter',sans-serif;font-weight:500;transition:all 0.3s ease;outline:none; }
        .input-field::placeholder { color:var(--text-muted); }
        .input-field:focus { border-color:var(--accent);box-shadow:0 0 0 3px rgba(99,102,241,0.15); }
        .table-container { overflow:hidden;background:rgba(17,24,39,0.5);backdrop-filter:blur(20px);border:1px solid var(--border-glass);border-radius:var(--radius);box-shadow:0 8px 32px rgba(0,0,0,0.3); }

        .animate-fade-in { animation: slideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) both; }
    </style>
</head>
<body class="min-h-screen">
<div class="mesh-bg"></div>
<div class="orb orb-1"></div>
<div class="orb orb-2"></div>
<div class="orb orb-3"></div>
