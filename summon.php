<?php
session_start();
date_default_timezone_set('Asia/Kolkata');

try {
    $conn = new PDO('mysql:host=127.0.0.1;dbname=summon;charset=utf8mb4', 'root', '');
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

$generation_date_time = date('d-m-Y h:i:s A');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $case_number     = trim($_POST['case_number'] ?? '');
    $next_date_raw       = trim($_POST['next_date'] ?? '');
    $accused_name    = trim($_POST['accused_name'] ?? '');
    $witness_name    = trim($_POST['witness_name'] ?? '');
    $witness_address = trim($_POST['witness_address'] ?? '');
    $through_ps      = trim($_POST['through_ps'] ?? '');
    $order_date_raw      = trim($_POST['order_date'] ?? '');

    $witness_address = str_replace(",", ",\n", $witness_address);

    $next_date_obj = DateTime::createFromFormat('Y-m-d', $next_date_raw);
    $next_date = $next_date_obj ? $next_date_obj->format('d-m-Y') : $next_date_raw;

    // Optional: also convert order_date to dd-mm-yyyy if needed
    $order_date_obj = DateTime::createFromFormat('Y-m-d', $order_date_raw);
    $order_date = $order_date_obj ? $order_date_obj->format('d-m-Y') : $order_date_raw;

    if (
        empty($case_number) ||
        empty($next_date) ||
        empty($accused_name) ||
        empty($witness_name) ||
        empty($witness_address) ||
        empty($through_ps) ||
        empty($order_date)
    ) {
        echo "<script>alert('Error: All fields are required. Please fill in every detail.'); window.location.href='summon.php';</script>";
        exit;
    }


    $statement = $conn->prepare("
        INSERT INTO summon_details 
        (case_number, next_date, accused_name, witness_name, witness_address, through_ps, generation_date_time, order_date) 
        VALUES 
        (:case_number, :next_date, :accused_name, :witness_name, :witness_address, :through_ps, :generation_date_time, :order_date)
    ");

    $statement->execute([
        'case_number'          => $case_number,
        'next_date'            => $next_date,
        'accused_name'         => $accused_name,
        'witness_name'         => $witness_name,
        'witness_address'      => $witness_address,
        'through_ps'           => $through_ps,
        'generation_date_time' => $generation_date_time,
        'order_date'           => $order_date
    ]);

    $_SESSION['case_number']          = $case_number;
    $_SESSION['next_date']            = $next_date;
    $_SESSION['accused_name']         = $accused_name;
    $_SESSION['witness_name']         = $witness_name;
    $_SESSION['witness_address']      = $witness_address;
    $_SESSION['through_ps']           = $through_ps;
    $_SESSION['generation_date_time'] = $generation_date_time;
    $_SESSION['order_date']           = $order_date;

    header("Location: preview.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Case & Summons Generator | Legal Portal</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts: Inter & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Plus Jakarta Sans', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <style>
        /* Custom Glassmorphism & Mesh Gradient Utilities */
        body {
            background-color: #090d16;
            background-image: 
                radial-gradient(at 15% 15%, rgba(56, 189, 248, 0.18) 0px, transparent 50%),
                radial-gradient(at 85% 20%, rgba(139, 92, 246, 0.22) 0px, transparent 50%),
                radial-gradient(at 50% 85%, rgba(20, 184, 166, 0.16) 0px, transparent 55%);
            background-attachment: fixed;
            color: #f8fafc;
            min-height: 100vh;
        }

        /* Animated ambient background orbs */
        .orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(80px);
            z-index: -1;
            pointer-events: none;
            animation: floatOrb 14s ease-in-out infinite alternate;
        }
        .orb-1 {
            width: 380px;
            height: 380px;
            background: rgba(99, 102, 241, 0.22);
            top: -80px;
            left: -60px;
        }
        .orb-2 {
            width: 420px;
            height: 420px;
            background: rgba(45, 212, 191, 0.15);
            bottom: -100px;
            right: -80px;
            animation-delay: -5s;
        }
        .orb-3 {
            width: 280px;
            height: 280px;
            background: rgba(168, 85, 247, 0.18);
            top: 45%;
            left: 55%;
            animation-delay: -9s;
        }

        @keyframes floatOrb {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(25px, -30px) scale(1.08); }
        }

        /* Primary Glass Container */
        .glass-panel {
            background: rgba(17, 25, 40, 0.58);
            backdrop-filter: blur(20px) saturate(160%);
            -webkit-backdrop-filter: blur(20px) saturate(160%);
            border: 1px solid rgba(255, 255, 255, 0.12);
            box-shadow: 
                0 25px 50px -12px rgba(0, 0, 0, 0.55),
                inset 0 1px 0 0 rgba(255, 255, 255, 0.15);
        }

        /* Individual Form Field Glass Tile */
        .glass-tile {
            background: rgba(255, 255, 255, 0.035);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.09);
            box-shadow: inset 0 1px 0 0 rgba(255, 255, 255, 0.08);
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .glass-tile:hover {
            background: rgba(255, 255, 255, 0.055);
            border-color: rgba(255, 255, 255, 0.18);
            transform: translateY(-2px);
        }

        .glass-tile:focus-within {
            background: rgba(30, 41, 59, 0.65);
            border-color: rgba(56, 189, 248, 0.6);
            box-shadow: 
                0 0 0 3px rgba(56, 189, 248, 0.15),
                inset 0 1px 0 0 rgba(255, 255, 255, 0.15);
            transform: translateY(-2px);
        }

        /* Custom Date Picker Icon Styling for Dark Theme */
        input[type="date"]::-webkit-calendar-picker-indicator {
            filter: invert(1) opacity(0.75);
            cursor: pointer;
            padding: 4px;
            border-radius: 6px;
            transition: background 0.2s;
        }
        input[type="date"]::-webkit-calendar-picker-indicator:hover {
            background: rgba(255, 255, 255, 0.1);
            opacity: 1;
        }

        /* Subtle Document Sheet Effect inside Preview */
        .doc-sheet {
            background: rgba(255, 255, 255, 0.03);
            border: 1px dashed rgba(255, 255, 255, 0.18);
        }
    </style>
</head>
<body class="antialiased selection:bg-sky-500/30 selection:text-sky-200 p-4 sm:p-6 lg:p-10 flex flex-col justify-between">

    <!-- Ambient Background Glow Orbs -->
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>

    <!-- Main Container -->
    <main class="max-w-6xl w-full mx-auto my-auto">
        
        <!-- Top Header Bar -->
        <header class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl glass-panel flex items-center justify-center text-sky-400 shadow-lg shadow-sky-500/10">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v17.25m0 0c-1.472 0-2.882.265-4.185.75M12 20.25c1.472 0 2.882.265 4.185.75M18.75 4.97A48.416 48.416 0 0012 4.5c-2.291 0-4.545.16-6.75.47m13.5 0c1.01.143 2.01.317 3 .52m-3-.52l2.62 10.726c.122.499-.106 1.028-.589 1.202a5.988 5.988 0 01-2.031.352 5.988 5.988 0 01-2.031-.352c-.483-.174-.711-.703-.59-1.202L18.75 4.971zm-16.5.52c.99-.203 1.99-.377 3-.52m0 0l2.62 10.726c.122.499-.106 1.028-.589 1.202a5.989 5.989 0 01-2.031.352 5.989 5.989 0 01-2.031-.352c-.483-.174-.711-.703-.59-1.202L5.25 4.971z" />
                    </svg>
                </div>
                <div>
                    <div class="flex items-center gap-2.5">
                        <h1 class="font-display text-2xl sm:text-3xl font-bold tracking-tight text-white">
                            Case & Summons Portal
                        </h1>
                        <span class="px-2.5 py-0.5 text-xs font-medium rounded-full bg-sky-500/15 text-sky-300 border border-sky-400/25">
                            PDF READY
                        </span>
                    </div>
                    <p class="text-sm text-slate-400 mt-0.5">
                        Enter judicial case details below to generate a formatted summons document.
                    </p>
                </div>
            </div>

            <!-- Quick Action Utility Buttons -->
            <div class="flex items-center gap-2.5 self-start sm:self-auto">
                <button type="button" id="fillSampleBtn"
                    class="px-3.5 py-2 rounded-xl glass-tile text-xs font-medium text-slate-200 hover:text-white flex items-center gap-1.5 cursor-pointer">
                    <svg class="w-4 h-4 text-teal-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" />
                    </svg>
                    Fill Sample
                </button>
                <button type="button" id="resetBtn"
                    class="px-3.5 py-2 rounded-xl glass-tile text-xs font-medium text-slate-300 hover:text-rose-300 flex items-center gap-1.5 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                    </svg>
                    Reset
                </button>
            </div>
        </header>

        <!-- Main Grid: Form Tiles (Left 7 cols) + Live Preview (Right 5 cols) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            
            <!-- Left Column: Glass Tile Form -->
            <section class="lg:col-span-7 glass-panel rounded-3xl p-6 sm:p-8">
                <div class="flex items-center justify-between pb-5 mb-6 border-b border-white/10">
                    <div>
                        <h2 class="font-display text-lg font-semibold text-white">WITNESS DETAILS</h2>
                        <p class="text-xs text-slate-400 mt-0.5">Fields marked <span class="text-rose-400">*</span> are compulsory.</p>
                    </div>
                    <span class="text-xs font-mono text-slate-400 bg-white/5 px-2.5 py-1 rounded-lg border border-white/10">
                        POST /summon.php
                    </span>
                </div>

                <!-- Submits directly to summon.php (current page) -->
                <form id="caseForm" action="summon.php" method="POST" class="space-y-4" novalidate>
                    
                    <!-- Row 1: Case Number, Next Date & Order Date -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        
                        <!-- Tile 1: CASE NUMBER -->
                        <div class="glass-tile rounded-2xl p-4">
                            <label for="case_number" class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-sky-300 mb-2">
                                <svg class="w-4 h-4 text-sky-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 8.25h15m-16.5 7.5h15m-1.8-13.5l-3.9 19.5m-2.1-19.5l-3.9 19.5" />
                                </svg>
                                Case Number <span class="text-rose-400">*</span>
                            </label>
                            <input 
                                type="text" 
                                id="case_number" 
                                name="case_number" 
                                required
                                placeholder="e.g., CR-2026/0482-B"
                                class="w-full bg-transparent text-white placeholder-slate-500 text-sm sm:text-base font-medium focus:outline-none"
                            >
                            <p class="error-msg hidden text-xs text-rose-400 mt-1.5">Case number is required.</p>
                        </div>

                        <!-- Tile 2: NEXT DATE -->
                        <div class="glass-tile rounded-2xl p-4">
                            <label for="next_date" class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-teal-300 mb-2">
                                <svg class="w-4 h-4 text-teal-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                                </svg>
                                Next Date <span class="text-rose-400">*</span>
                            </label>
                            <input 
                                type="date" 
                                id="next_date" 
                                name="next_date" 
                                required
                                class="w-full bg-transparent text-white placeholder-slate-500 text-sm sm:text-base font-medium focus:outline-none"
                            >
                            <p class="error-msg hidden text-xs text-rose-400 mt-1.5">Select next date.</p>
                        </div>

                        <!-- Tile 3: ORDER DATE -->
                        <div class="glass-tile rounded-2xl p-4">
                            <label for="order_date" class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-teal-300 mb-2">
                                <svg class="w-4 h-4 text-teal-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                                </svg>
                                Order Date <span class="text-rose-400">*</span>
                            </label>
                            <input 
                                type="date" 
                                id="order_date" 
                                name="order_date" 
                                required
                                class="w-full bg-transparent text-white placeholder-slate-500 text-sm sm:text-base font-medium focus:outline-none"
                            >
                            <p class="error-msg hidden text-xs text-rose-400 mt-1.5">Select order date.</p>
                        </div>

                    </div>

                    <!-- Row 2: Accused Name & Witness Name -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        
                        <!-- Tile 4: ACCUSED NAME -->
                        <div class="glass-tile rounded-2xl p-4">
                            <label for="accused_name" class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-indigo-300 mb-2">
                                <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                </svg>
                                Accused Name <span class="text-rose-400">*</span>
                            </label>
                            <input 
                                type="text" 
                                id="accused_name" 
                                name="accused_name" 
                                required
                                placeholder="Full legal name of accused"
                                class="w-full bg-transparent text-white placeholder-slate-500 text-sm sm:text-base font-medium focus:outline-none"
                            >
                            <p class="error-msg hidden text-xs text-rose-400 mt-1.5">Accused name is required.</p>
                        </div>

                        <!-- Tile 5: WITNESS NAME -->
                        <div class="glass-tile rounded-2xl p-4">
                            <label for="witness_name" class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-purple-300 mb-2">
                                <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" />
                                </svg>
                                Witness Name <span class="text-rose-400">*</span>
                            </label>
                            <input 
                                type="text" 
                                id="witness_name" 
                                name="witness_name" 
                                required
                                placeholder="Full name of witness"
                                class="w-full bg-transparent text-white placeholder-slate-500 text-sm sm:text-base font-medium focus:outline-none"
                            >
                            <p class="error-msg hidden text-xs text-rose-400 mt-1.5">Witness name is required.</p>
                        </div>

                    </div>

                    <!-- Tile 6: WITNESS ADDRESS -->
                    <div class="glass-tile rounded-2xl p-4">
                        <label for="witness_address" class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-cyan-300 mb-2">
                            <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                            </svg>
                            Witness Address <span class="text-rose-400">*</span>
                        </label>
                        <textarea 
                            id="witness_address" 
                            name="witness_address" 
                            rows="3" 
                            required
                            placeholder="Enter full address including S/O, W/O, D/O, C/O and P.S. ..."
                            class="w-full bg-transparent text-white placeholder-slate-500 text-sm sm:text-base font-medium focus:outline-none resize-none leading-relaxed"
                        ></textarea>
                        <p class="error-msg hidden text-xs text-rose-400 mt-1.5">Witness address is required.</p>
                    </div>

                    <!-- Tile 7: THROUGH P.S. -->
                    <div class="glass-tile rounded-2xl p-4">
                        <label for="through_ps" class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-amber-300 mb-2">
                            <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                            </svg>
                            Through P.S./S.P./DEF/DGP: <span class="text-rose-400">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="through_ps" 
                            name="through_ps" 
                            required
                            placeholder="e.g., Sadar Police Station, Tinsukia"
                            class="w-full bg-transparent text-white placeholder-slate-500 text-sm sm:text-base font-medium focus:outline-none"
                        >
                        <p class="error-msg hidden text-xs text-rose-400 mt-1.5">Police station jurisdiction is required.</p>
                    </div>

                    <!-- Submit Action Row -->
                    <div class="pt-3 flex flex-col sm:flex-row items-center gap-3">
                        <label 
                            for="submitBtn"
                            class="w-full sm:flex-1 py-3.5 px-6 rounded-2xl font-display font-semibold text-sm sm:text-base text-white bg-gradient-to-r from-sky-500 via-indigo-500 to-purple-600 hover:from-sky-400 hover:via-indigo-400 hover:to-purple-500 shadow-lg shadow-indigo-500/25 hover:shadow-indigo-500/40 transition-all duration-200 flex items-center justify-center gap-2.5 cursor-pointer active:scale-[0.99] focus-within:ring-2 focus-within:ring-sky-400/60"
                        >
                            <svg class="w-5 h-5 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m.75 12l3 3m0 0l3-3m-3 3v-6m-1.5-9H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                            </svg>
                            <input 
                                type="submit" 
                                name="submit" 
                                id="submitBtn" 
                                value="Generate Summons"
                                class="bg-transparent border-0 p-0 font-display font-semibold text-sm sm:text-base text-white cursor-pointer focus:outline-none"
                            >
                        </label>
                    </div>
                </form>
            </section>

            <!-- Right Column: Live Document Summary & Payload Preview -->
            <aside class="lg:col-span-5 glass-panel rounded-3xl p-6 sm:p-7 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between pb-4 mb-5 border-b border-white/10">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
                            <h3 class="font-display text-base font-semibold text-white">Live Document Preview</h3>
                        </div>
                        <button type="button" id="copySummaryBtn" class="text-xs text-sky-400 hover:text-sky-300 font-medium flex items-center gap-1 cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.666 3.888A2.25 2.25 0 0013.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 01-.75.75H9a.75.75 0 01-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 011.927-.184" />
                            </svg>
                            Copy Text
                        </button>
                    </div>

                    <!-- Simulated Word Sheet Card -->
                    <div class="doc-sheet rounded-2xl p-5 space-y-4 text-sm">
                        <div class="text-center border-b border-white/10 pb-3">
                            <p class="text-[11px] uppercase tracking-widest text-slate-400">Summons / Case Record Extract</p>
                            <p id="prev_case_number" class="font-display font-bold text-base text-sky-300 mt-1">
                                [CASE NUMBER]
                            </p>
                        </div>

                        <div class="space-y-3">
                            <div class="flex justify-between items-start gap-2">
                                <span class="text-xs text-slate-400 shrink-0">Accused Name:</span>
                                <span id="prev_accused_name" class="text-xs sm:text-sm font-medium text-white text-right break-words">—</span>
                            </div>

                            <div class="flex justify-between items-start gap-2">
                                <span class="text-xs text-slate-400 shrink-0">Witness Name:</span>
                                <span id="prev_witness_name" class="text-xs sm:text-sm font-medium text-white text-right break-words">—</span>
                            </div>

                            <div class="flex justify-between items-start gap-2">
                                <span class="text-xs text-slate-400 shrink-0">Through P.S./S.P./DEF/DGP:</span>
                                <span id="prev_through_ps" class="text-xs sm:text-sm font-medium text-amber-300 text-right break-words">—</span>
                            </div>

                            <div class="flex justify-between items-start gap-2">
                                <span class="text-xs text-slate-400 shrink-0">Next Date:</span>
                                <span id="prev_next_date" class="text-xs sm:text-sm font-semibold text-teal-300 text-right">—</span>
                            </div>

                            <div class="flex justify-between items-start gap-2">
                                <span class="text-xs text-slate-400 shrink-0">Order Date:</span>
                                <span id="prev_order_date" class="text-xs sm:text-sm font-semibold text-teal-300 text-right">—</span>
                            </div>

                            <div class="pt-2 border-t border-white/10">
                                <span class="text-xs text-slate-400 block mb-1">Witness Address:</span>
                                <p id="prev_witness_address" class="text-xs text-slate-200 leading-relaxed bg-white/5 p-2.5 rounded-xl min-h-[54px]">
                                    No address entered yet...
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </aside>

        </div>
    </main>

    <!-- Toast Feedback -->
    <div id="toast" class="fixed bottom-5 right-5 z-50 hidden items-center gap-2.5 glass-panel px-4 py-3 rounded-2xl text-xs font-medium text-white shadow-xl border border-white/15">
        <span class="w-2 h-2 rounded-full bg-sky-400"></span>
        <span id="toastText">Copied to clipboard</span>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('caseForm');
            const fields = {
                case_number: document.getElementById('case_number'),
                accused_name: document.getElementById('accused_name'),
                witness_name: document.getElementById('witness_name'),
                witness_address: document.getElementById('witness_address'),
                through_ps: document.getElementById('through_ps'),
                next_date: document.getElementById('next_date'),
                order_date: document.getElementById('order_date')
            };

            const previews = {
                case_number: document.getElementById('prev_case_number'),
                accused_name: document.getElementById('prev_accused_name'),
                witness_name: document.getElementById('prev_witness_name'),
                witness_address: document.getElementById('prev_witness_address'),
                through_ps: document.getElementById('prev_through_ps'),
                next_date: document.getElementById('prev_next_date'),
                order_date: document.getElementById('prev_order_date')
            };

            // Format YYYY-MM-DD to readable date
            function formatDate(dateStr) {
                if (!dateStr) return '—';
                const [year, month, day] = dateStr.split('-');
                const dateObj = new Date(year, month - 1, day);
                return dateObj.toLocaleDateString('en-IN', {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric'
                });
            }

            // Update Live Preview Card
            function updatePreview() {
                previews.case_number.textContent = fields.case_number.value.trim() || '[CASE NUMBER]';
                previews.accused_name.textContent = fields.accused_name.value.trim() || '—';
                previews.witness_name.textContent = fields.witness_name.value.trim() || '—';
                previews.through_ps.textContent = fields.through_ps.value.trim() || '—';
                previews.next_date.textContent = formatDate(fields.next_date.value);
                previews.order_date.textContent = formatDate(fields.order_date.value);
                previews.witness_address.textContent = fields.witness_address.value.trim() || 'No address entered yet...';
            }

            // Attach input listeners
            Object.values(fields).forEach(input => {
                input.addEventListener('input', () => {
                    updatePreview();
                    const tile = input.closest('.glass-tile');
                    const err = tile.querySelector('.error-msg');
                    if (err) err.classList.add('hidden');
                    tile.classList.remove('border-rose-500/60');
                });
            });

            // Show toast helper
            function showToast(message) {
                const toast = document.getElementById('toast');
                document.getElementById('toastText').textContent = message;
                toast.classList.remove('hidden');
                toast.classList.add('flex');
                setTimeout(() => {
                    toast.classList.add('hidden');
                    toast.classList.remove('flex');
                }, 2600);
            }

            // Fill Sample Data Button
            document.getElementById('fillSampleBtn').addEventListener('click', () => {
                fields.case_number.value = 'GR Case No. 412/2026';
                fields.accused_name.value = 'Rohan Sharma';
                fields.witness_name.value = 'Bikash Baruah';
                fields.through_ps.value = 'Tinsukia Sadar P.S.';
                fields.witness_address.value = 'House No. 42, Borguri, Near District Court Road, Tinsukia, Assam - 786126';
                
                const today = new Date();
                fields.order_date.value = today.toISOString().split('T')[0];

                const future = new Date();
                future.setDate(future.getDate() + 14);
                fields.next_date.value = future.toISOString().split('T')[0];

                updatePreview();
                showToast('Sample case data populated');
            });

            // Reset Form Button
            document.getElementById('resetBtn').addEventListener('click', () => {
                form.reset();
                document.querySelectorAll('.error-msg').forEach(el => el.classList.add('hidden'));
                document.querySelectorAll('.glass-tile').forEach(el => el.classList.remove('border-rose-500/60'));
                updatePreview();
                showToast('Form cleared');
            });

            // Copy Summary Text Button
            document.getElementById('copySummaryBtn').addEventListener('click', () => {
                const summary = [
                    `CASE NUMBER: ${fields.case_number.value || 'N/A'}`,
                    `ACCUSED NAME: ${fields.accused_name.value || 'N/A'}`,
                    `WITNESS NAME: ${fields.witness_name.value || 'N/A'}`,
                    `WITNESS ADDRESS: ${fields.witness_address.value || 'N/A'}`,
                    `THROUGH P.S.: ${fields.through_ps.value || 'N/A'}`,
                    `NEXT DATE: ${fields.next_date.value || 'N/A'}`,
                    `ORDER DATE: ${fields.order_date.value || 'N/A'}`
                ].join('\n');

                const tempArea = document.createElement('textarea');
                tempArea.value = summary;
                document.body.appendChild(tempArea);
                tempArea.select();
                document.execCommand('copy');
                document.body.removeChild(tempArea);
                showToast('Case summary copied to clipboard');
            });

            // Client-Side Validation: Only prevent submission if fields are empty
            form.addEventListener('submit', (e) => {
                let isValid = true;

                Object.values(fields).forEach(input => {
                    const tile = input.closest('.glass-tile');
                    const err = tile.querySelector('.error-msg');
                    if (!input.value.trim()) {
                        isValid = false;
                        if (err) err.classList.remove('hidden');
                        tile.classList.add('border-rose-500/60');
                    }
                });

                if (!isValid) {
                    e.preventDefault();
                    showToast('Please complete all required fields');
                }
                // If valid, do NOT call e.preventDefault() — let the browser POST naturally to summon.php
            });
        });
    </script>
</body>
</html>