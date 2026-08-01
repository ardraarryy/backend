<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Pesan Tiket Film | PT. Winnicode Garuda Teknologi</title>
    <meta name="description" content="Pesan tiket film secara online dengan mudah dan cepat.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('front/styles.css') }}">

    <style>
        /* ============================================
           GAYA DARI HALAMAN BERITA (header & footer)
           ============================================ */
        .logo-link { text-decoration: none; }
        .search { text-decoration: none; }

        .ticket-nav {
            display: flex;
            align-items: center;
            gap: 6px;
            background: linear-gradient(135deg, #ec4899, #f472b6);
            padding: 6px 16px;
            border-radius: 40px;
            cursor: pointer;
            transition: 0.2s;
            font-size: 0.8rem;
            font-weight: 500;
            color: #fff;
            text-decoration: none;
            border: none;
        }
        .ticket-nav:hover {
            opacity: 0.9;
            transform: scale(0.98);
            color: #fff;
        }
        .ticket-nav i { font-size: 0.8rem; }

        /* ============================================
           TICKET PAGE - TRANSPARENT GLASS THEME
           ============================================ */
        .ticket-page{
            background: transparent;
            min-height:100vh;
            padding:60px 0 80px;
        }
        .ticket-container {
            max-width: 1100px;
            margin: auto;
            padding: 0 20px;
            position: relative;
            z-index: 1;
        }

        /* ============================================
           PAGE HEADER
           ============================================ */
        .ticket-header {
            text-align: center;
            margin-bottom: 50px;
        }
        .ticket-badge {
            display: inline-block;
            background: linear-gradient(135deg, #ec4899, #f472b6);
            color: #fff;
            padding: 8px 28px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 1.5px;
            margin-bottom: 18px;
            box-shadow: 0 4px 24px rgba(236,72,153,0.35);
            text-transform: uppercase;
        }
        .ticket-header h1 {
            font-size: 48px;
            color: #fff;
            margin-bottom: 15px;
            font-weight: 800;
            text-shadow: 0 2px 30px rgba(0,0,0,0.3);
            letter-spacing: -0.5px;
        }
        .ticket-header h1 span { color: #f472b6; }
        .ticket-header p {
            max-width: 700px;
            margin: auto;
            color: rgba(255,255,255,0.5);
            line-height: 1.8;
            font-size: 16px;
        }

        /* ============================================
           STEPPER (transparan)
           ============================================ */
        .booking-step {
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 50px 0 45px;
            flex-wrap: wrap;
            gap: 0;
        }
        .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            flex-shrink: 0;
        }
        .circle {
            width: 54px;
            height: 54px;
            border-radius: 50%;
            background: rgba(255,255,255,0.06);
            border: 2px solid rgba(255,255,255,0.08);
            color: rgba(255,255,255,0.25);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 18px;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            backdrop-filter: blur(4px);
        }
        .step.active .circle {
            background: linear-gradient(135deg, #ec4899, #f472b6);
            color: #fff;
            border: none;
            box-shadow: 0 8px 32px rgba(236,72,153,0.4);
            transform: scale(1.08);
        }
        .step span {
            margin-top: 10px;
            color: rgba(255,255,255,0.3);
            font-size: 13px;
            font-weight: 500;
            transition: 0.3s;
            letter-spacing: 0.3px;
        }
        .step.active span { color: #f472b6; }
        .line {
            width: 60px;
            height: 2px;
            background: rgba(255,255,255,0.06);
            margin: 0 4px;
            flex-shrink: 0;
            transition: 0.3s;
        }
        .line.active { background: rgba(236,72,153,0.3); }

        /* ============================================
           STEP CONTENT - GLASSMORPHISM
           ============================================ */
        .step-content {
            display: none;
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-radius: 32px;
            padding: 36px 38px;
            border: 1px solid rgba(255,255,255,0.05);
            box-shadow: 0 24px 64px rgba(0,0,0,0.3), inset 0 1px 0 rgba(255,255,255,0.03);
            margin-bottom: 28px;
            animation: fadeStep 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        .step-content.active { display: block; }
        @keyframes fadeStep {
            from { opacity: 0; transform: translateY(24px) scale(0.97); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .step-title {
            font-size: 26px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 4px;
            text-shadow: 0 2px 20px rgba(0,0,0,0.2);
        }
        .step-title i { color: #f472b6; margin-right: 12px; }
        .step-sub {
            color: rgba(255,255,255,0.45);
            font-size: 15px;
            margin-bottom: 28px;
        }

        /* ===== FILM GRID ===== */
        .movie-grid{
            display:grid;
            grid-template-columns:repeat(3,1fr);
            gap:20px;
        }
        .movie-card {
            width: 100%;
            background: rgba(255,255,255,0.04);
            backdrop-filter: blur(4px);
            border-radius: 20px;
            overflow: hidden;
            border: 2px solid transparent;
            transition: all .35s ease;
            cursor: pointer;
        }
        .movie-card:hover {
            transform: translateY(-6px);
            background: rgba(255,255,255,0.08);
            box-shadow: 0 12px 40px rgba(0,0,0,0.3);
        }
        .movie-card.selected {
            border-color: #ec4899;
            background: rgba(236,72,153,0.12);
            box-shadow: 0 0 30px rgba(236,72,153,0.15);
        }
        .movie-card img{
            width:100%;
            aspect-ratio:16/9;
            object-fit:cover;
            display:block;
            border-radius:18px 18px 0 0;
        }

        .movie-card-body{
            padding:20px;
            display:flex;
            flex-direction:column;
            height:100%;
        }

            .movie-card-body h3{
            font-size:26px;
            font-weight:700;
            line-height:1.35;
            color:#fff;

            margin:12px 0;

            display:-webkit-box;
            -webkit-line-clamp:2;
            -webkit-box-orient:vertical;
            overflow:hidden;

            height:72px;
        }

            .movie-card-body .meta{
            color:rgba(255,255,255,.55);
            font-size:15px;
            line-height:1.7;

            display:-webkit-box;
            -webkit-line-clamp:3;
            -webkit-box-orient:vertical;
            overflow:hidden;

            height:78px;

            margin-bottom:18px;
        }

            .movie-card-body .info{
            display:flex;
            justify-content:space-between;
            align-items:center;

            margin-top:auto;
            margin-bottom:20px;

            color:#d1d5db;
            font-size:14px;
        }

            .movie-card-body .info span{
            display:flex;
            align-items:center;
            gap:6px;
            }

            .movie-card-body .info i{
            color:#f472b6;
            }

            /* Harga selalu di bagian bawah */
            .movie-card-body .price{
            font-size:26px;
            font-weight:700;
            color:#ff4fa5;
        }

            .movie-grid{
            display:grid;
            grid-template-columns:repeat(3,1fr);
            gap:22px;
            align-items:stretch;
            }

            .movie-card{
                display:flex;
                flex-direction:column;
                height:100%;
            }
            
        /* ===== BIOSKOP ===== */
        .cinema-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }
        .cinema-option {
            display: flex;
            align-items: center;
            background: rgba(255,255,255,0.04);
            backdrop-filter: blur(4px);
            padding: 16px 20px;
            border-radius: 16px;
            border: 2px solid transparent;
            cursor: pointer;
            transition: 0.3s;
        }
        .cinema-option:hover { background: rgba(255,255,255,0.08); }
        .cinema-option.selected {
            border-color: #ec4899;
            background: rgba(236,72,153,0.10);
        }
        .cinema-option input[type="radio"] {
            margin-right: 18px;
            transform: scale(1.2);
            accent-color: #ec4899;
        }
        .cinema-logo {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, #ec4899, #f472b6);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 18px;
            margin-right: 20px;
            flex-shrink: 0;
        }
        .cinema-info {
            flex: 1;
        }
        .cinema-info h4 {
            font-size: 18px;
            font-weight: 600;
            color: #fff;
            margin-bottom: 2px;
            text-shadow: 0 1px 10px rgba(0,0,0,0.2);
        }
        .cinema-info span {
            color: rgba(255,255,255,0.45);
            font-size: 14px;
        }
        .cinema-arrow {
            color: rgba(255,255,255,0.15);
            font-size: 20px;
        }

        /* ===== JADWAL ===== */
        .date-list {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }
        .date-btn {
            width: 80px;
            padding: 12px 0;
            border: 2px solid rgba(255,255,255,0.08);
            border-radius: 16px;
            background: rgba(255,255,255,0.03);
            backdrop-filter: blur(4px);
            cursor: pointer;
            transition: 0.3s;
            text-align: center;
            font-weight: 500;
            color: rgba(255,255,255,0.5);
        }
        .date-btn:hover {
            border-color: #ec4899;
            background: rgba(236,72,153,0.08);
        }
        .date-btn.active {
            border-color: #ec4899;
            background: rgba(236,72,153,0.12);
        }
        .date-btn .day {
            font-size: 13px;
            color: rgba(255,255,255,0.25);
        }
        .date-btn .num {
            font-size: 26px;
            font-weight: 700;
            line-height: 1.2;
            color: #fff;
            text-shadow: 0 1px 10px rgba(0,0,0,0.3);
        }
        .date-btn .month {
            font-size: 12px;
            color: rgba(255,255,255,0.25);
        }
        .date-btn.active .day,
        .date-btn.active .month {
            color: rgba(255,255,255,0.5);
        }

        .studio-group {
            background: rgba(255,255,255,0.03);
            backdrop-filter: blur(4px);
            border-radius: 16px;
            padding: 18px 20px;
            margin-bottom: 20px;
            border: 1px solid rgba(255,255,255,0.04);
        }
        .studio-group h4 {
            font-weight: 600;
            font-size: 18px;
            color: #fff;
            margin-bottom: 14px;
            text-shadow: 0 1px 10px rgba(0,0,0,0.2);
        }
        .time-list {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }
        .time-btn {
            padding: 8px 22px;
            border: 2px solid rgba(255,255,255,0.08);
            border-radius: 40px;
            background: rgba(255,255,255,0.03);
            backdrop-filter: blur(4px);
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
            color: rgba(255,255,255,0.5);
        }
        .time-btn:hover {
            border-color: #ec4899;
            background: rgba(236,72,153,0.08);
        }
        .time-btn.active {
            background: linear-gradient(135deg, #ec4899, #f472b6);
            color: #fff;
            border-color: #ec4899;
            box-shadow: 0 4px 20px rgba(236,72,153,0.25);
        }

        /* ===== KURSI ===== */
        .screen {
            text-align: center;
            background: rgba(255,255,255,0.04);
            backdrop-filter: blur(4px);
            padding: 12px;
            border-radius: 12px;
            letter-spacing: 4px;
            font-weight: 700;
            color: rgba(255,255,255,0.15);
            margin-bottom: 30px;
            width: 70%;
            margin-left: auto;
            margin-right: auto;
            border-bottom: 3px solid rgba(255,255,255,0.04);
        }
        .seat-wrapper {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
            margin-bottom: 24px;
        }
        .seat-row {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        .row-label {
            width: 28px;
            font-weight: 700;
            color: rgba(255,255,255,0.25);
            font-size: 14px;
        }
        .seat {
            width: 44px;
            height: 40px;
            border-radius: 8px 8px 4px 4px;
            border: none;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
            background: rgba(255,255,255,0.06);
            color: rgba(255,255,255,0.4);
        }
        .seat.available:hover {
            background: linear-gradient(135deg, #ec4899, #f472b6);
            color: #fff;
            transform: scale(1.06);
            box-shadow: 0 4px 20px rgba(236,72,153,0.3);
        }
        .seat.selected {
            background: linear-gradient(135deg, #ec4899, #f472b6);
            color: #fff;
            box-shadow: 0 4px 20px rgba(236,72,153,0.3);
        }
        .seat.occupied {
            background: rgba(255,255,255,0.03);
            color: rgba(255,255,255,0.12);
            cursor: not-allowed;
            opacity: 0.4;
        }

        .legend {
            display: flex;
            justify-content: center;
            gap: 30px;
            font-size: 14px;
            color: rgba(255,255,255,0.35);
        }
        .legend span {
            display: inline-block;
            width: 18px;
            height: 18px;
            border-radius: 4px;
            margin-right: 6px;
            vertical-align: middle;
        }
        .legend .avail { background: rgba(255,255,255,0.06); }
        .legend .sel { background: #ec4899; }
        .legend .occ { background: rgba(255,255,255,0.03); }

        /* ===== RINGKASAN ===== */
        .summary-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px 30px;
            background: rgba(255,255,255,0.03);
            backdrop-filter: blur(4px);
            border-radius: 20px;
            padding: 24px;
            margin-bottom: 24px;
        }
        .summary-item {
            display: flex;
            flex-direction: column;
        }
        .summary-item .label {
            font-size: 12px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.25);
            letter-spacing: 0.5px;
        }
        .summary-item .value {
            font-weight: 700;
            font-size: 18px;
            color: #fff;
            margin-top: 2px;
            text-shadow: 0 1px 10px rgba(0,0,0,0.2);
        }
        .summary-item .value.highlight { color: #f472b6; }
        .summary-total {
            border-top: 2px solid rgba(255,255,255,0.04);
            padding-top: 20px;
            text-align: right;
            font-size: 28px;
            font-weight: 800;
            color: #f472b6;
            text-shadow: 0 2px 20px rgba(0,0,0,0.2);
        }

        /* ===== PAYMENT ===== */
        .payment-method {
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(255,255,255,0.04);
            backdrop-filter: blur(4px);
            padding: 12px 20px;
            border-radius: 12px;
            border: 2px solid transparent;
            cursor: pointer;
            transition: 0.3s;
        }
        .payment-method:hover { background: rgba(255,255,255,0.08); }
        .payment-method.selected {
            border-color: #ec4899;
            background: rgba(236,72,153,0.10);
        }
        .payment-method input[type="radio"] {
            accent-color: #ec4899;
            transform: scale(1.1);
        }
        .payment-method i { color: #f472b6; font-size: 20px; }
        .payment-method span { color: #fff; }

        .payment-display {
            text-align: center;
            padding: 20px;
            background: rgba(255,255,255,0.03);
            backdrop-filter: blur(4px);
            border-radius: 16px;
            border: 1px solid rgba(255,255,255,0.04);
            margin-top: 16px;
        }
        .payment-display p {
            color: rgba(255,255,255,0.4);
            margin-bottom: 12px;
        }
        .payment-display .va-number {
            background: rgba(0,0,0,0.3);
            padding: 16px 24px;
            border-radius: 12px;
            display: inline-block;
            color: #f472b6;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: 2px;
        }
        .payment-display .qr-wrapper {
            width: 180px;
            height: 180px;
            margin: 0 auto;
            background: #fff;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 12px;
        }
        .payment-display .qr-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        .payment-display .hint {
            color: rgba(255,255,255,0.2);
            font-size: 12px;
            margin-top: 12px;
        }

        /* ============================================
           NAVIGASI - TOMBOL PINK SEMUA
           ============================================ */
        .step-nav {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            margin-top: 10px;
        }
        .step-nav button,
        .btn-prev,
        .btn-next,
        .btn-finish,
        .btn-print {
            padding: 14px 36px;
            border: none;
            border-radius: 50px;
            font-weight: 700;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-prev {
            background: linear-gradient(135deg, #ec4899, #f472b6);
            color: #fff;
            box-shadow: 0 6px 24px rgba(236,72,153,0.3);
        }
        .btn-prev:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 32px rgba(236,72,153,0.4);
        }

        .btn-next {
            background: linear-gradient(135deg, #ec4899, #f472b6);
            color: #fff;
            box-shadow: 0 6px 24px rgba(236,72,153,0.3);
        }
        .btn-next:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 32px rgba(236,72,153,0.4);
        }
        .btn-next:disabled {
            opacity: 0.4;
            cursor: not-allowed;
            transform: none;
        }

        .btn-finish {
            background: linear-gradient(135deg, #ec4899, #f472b6);
            color: #fff;
            box-shadow: 0 6px 24px rgba(236,72,153,0.3);
        }
        .btn-finish:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 32px rgba(236,72,153,0.4);
        }
        .btn-finish:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }

        .btn-print {
            background: linear-gradient(135deg, #ec4899, #f472b6);
            color: #fff;
            box-shadow: 0 6px 24px rgba(236,72,153,0.3);
        }
        .btn-print:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 32px rgba(236,72,153,0.4);
        }

        /* ============================================
           POPUP KONFIRMASI PEMBAYARAN - PREMIUM
           ============================================ */
        .confirm-popup {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(15, 10, 26, 0.6);
            backdrop-filter: blur(20px);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .confirm-popup.show { display: flex; }

        .confirm-card {
            max-width: 480px;
            width: 100%;
            background: rgba(255, 255, 255, 0.04);
            backdrop-filter: blur(24px);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 40px;
            padding: 48px 36px 40px;
            text-align: center;
            box-shadow: 0 40px 80px rgba(0,0,0,0.6);
            animation: popIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
        }
        .confirm-card::before {
            content: '';
            position: absolute;
            top: -60%;
            right: -40%;
            width: 80%;
            height: 80%;
            background: radial-gradient(circle, rgba(236,72,153,0.08) 0%, transparent 70%);
            pointer-events: none;
        }
        .confirm-card .icon-success {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #22c55e, #4ade80);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 36px;
            color: #fff;
            box-shadow: 0 10px 40px rgba(34, 197, 94, 0.25);
            animation: scaleCheck 0.6s ease 0.2s both;
        }
        @keyframes scaleCheck {
            0% { transform: scale(0); }
            60% { transform: scale(1.15); }
            100% { transform: scale(1); }
        }
        .confirm-card h3 {
            color: #fff;
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 10px;
            text-shadow: 0 2px 20px rgba(0,0,0,0.3);
        }
        .confirm-card p {
            color: rgba(255,255,255,0.5);
            font-size: 16px;
            line-height: 1.7;
            margin-bottom: 24px;
        }
        .confirm-card .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            font-size: 15px;
        }
        .confirm-card .detail-row .label {
            color: rgba(255,255,255,0.35);
        }
        .confirm-card .detail-row .value {
            color: #fff;
            font-weight: 600;
        }
        .confirm-card .total-big {
            margin: 20px 0 16px;
            font-size: 32px;
            font-weight: 800;
            color: #f472b6;
            text-shadow: 0 2px 20px rgba(0,0,0,0.2);
        }
        .confirm-card .btn-close-confirm {
            background: linear-gradient(135deg, #ec4899, #f472b6);
            color: #fff;
            border: none;
            padding: 14px 40px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 6px 24px rgba(236,72,153,0.3);
            margin-top: 10px;
        }
        .confirm-card .btn-close-confirm:hover {
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 10px 32px rgba(236,72,153,0.4);
        }

        /* ============================================
           POPUP TIKET - PREMIUM
           ============================================ */
        .ticket-popup {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(15,10,26,0.7);
            backdrop-filter: blur(16px);
            z-index: 999;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .ticket-popup.show { display: flex; }

        .ticket-card {
            max-width: 560px;
            width: 100%;
            background: rgba(255, 255, 255, 0.04);
            backdrop-filter: blur(24px);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 36px;
            padding: 36px 32px;
            box-shadow: 0 40px 80px rgba(0,0,0,0.6);
            animation: popIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
        }
        .ticket-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -30%;
            width: 80%;
            height: 80%;
            background: radial-gradient(circle, rgba(236,72,153,0.06) 0%, transparent 70%);
            pointer-events: none;
        }
        .ticket-card::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -20%;
            width: 60%;
            height: 60%;
            background: radial-gradient(circle, rgba(236,72,153,0.04) 0%, transparent 70%);
            pointer-events: none;
        }

        @keyframes popIn {
            from { opacity: 0; transform: scale(0.88) translateY(30px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }

        .ticket-card .ticket-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px dashed rgba(255,255,255,0.06);
            padding-bottom: 18px;
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
        }
        .ticket-card .ticket-header h2 {
            font-size: 22px;
            font-weight: 800;
            color: #fff;
            text-shadow: 0 1px 10px rgba(0,0,0,0.3);
        }
        .ticket-card .ticket-header h2 i {
            color: #f472b6;
            margin-right: 8px;
        }
        .ticket-card .ticket-header .barcode {
            font-size: 30px;
            color: rgba(255,255,255,0.08);
            letter-spacing: 3px;
            font-family: monospace;
        }

        .ticket-detail {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px 24px;
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
        }
        .ticket-detail .item {
            display: flex;
            flex-direction: column;
            border-bottom: 1px solid rgba(255,255,255,0.04);
            padding-bottom: 8px;
        }
        .ticket-detail .item .label {
            font-size: 11px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.25);
            letter-spacing: 0.8px;
            margin-bottom: 2px;
        }
        .ticket-detail .item .value {
            font-weight: 700;
            font-size: 17px;
            color: #fff;
            margin-top: 2px;
            text-shadow: 0 1px 10px rgba(0,0,0,0.2);
        }
        .ticket-detail .item .value.highlight { color: #f472b6; }

        .ticket-footer {
            background: rgba(255,255,255,0.03);
            backdrop-filter: blur(4px);
            border-radius: 16px;
            padding: 16px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 8px;
            position: relative;
            z-index: 1;
        }
        .ticket-footer .total {
            font-weight: 800;
            font-size: 26px;
            color: #f472b6;
            text-shadow: 0 2px 20px rgba(0,0,0,0.2);
        }
        .ticket-footer .close-btn {
            background: linear-gradient(135deg, #ec4899, #f472b6);
            color: #fff;
            border: none;
            padding: 10px 28px;
            border-radius: 40px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
        }
        .ticket-footer .close-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 20px rgba(236,72,153,0.4);
        }

        /* ===== PRINTING OVERLAY ===== */
        .printing-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(15,10,26,0.8);
            backdrop-filter: blur(8px);
            z-index: 998;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 24px;
        }
        .printing-overlay.show { display: flex; }
        .printing-overlay .spinner {
            width: 70px;
            height: 70px;
            border: 6px solid rgba(255,255,255,0.06);
            border-top-color: #ec4899;
            border-radius: 50%;
            animation: spin 0.9s linear infinite;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        .printing-overlay .print-text {
            color: #fff;
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 1px;
            animation: pulseText 1.2s ease-in-out infinite;
        }
        .printing-overlay .print-sub {
            color: rgba(255,255,255,0.3);
            font-size: 15px;
        }
        @keyframes pulseText {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.4; }
        }

        /* ============================================
           RESPONSIVE
           ============================================ */
        @media (max-width: 768px) {
            .movie-grid { grid-template-columns: 1fr; }
            .booking-step { gap: 4px; }
            .line { width: 24px; }
            .step .circle { width: 44px; height: 44px; font-size: 14px; }
            .step span { font-size: 11px; }
            .ticket-header h1 { font-size: 32px; }
            .step-content { padding: 20px; }
            .summary-grid { grid-template-columns: 1fr; }
            .step-nav { flex-wrap: wrap; justify-content: center; }
            .step-nav button { flex: 1; min-width: 120px; justify-content: center; }
            .date-btn { width: 70px; padding: 10px 0; }
            .seat { width: 36px; height: 34px; font-size: 10px; }
            .ticket-detail { grid-template-columns: 1fr; }
            .ticket-footer { flex-direction: column; gap: 16px; align-items: stretch; }
            .footer-grid { grid-template-columns: 1fr 1fr; }
            .confirm-card { padding: 32px 20px; }
        }
        @media (max-width: 480px) {
            .ticket-page { padding: 30px 0 40px; }
            .step-content { padding: 16px; }
            .step-title { font-size: 20px; }
            .ticket-card { padding: 20px; }
            .footer-grid { grid-template-columns: 1fr; }
            .ticket-header h1 { font-size: 24px; }
            .booking-step { gap: 2px; }
            .line { width: 12px; }
            .confirm-card .detail-row { flex-direction: column; align-items: flex-start; gap: 4px; }
        }

        .badge-age{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            padding:6px 14px;
            background:#ffc107;
            color:#111;
            border-radius:999px;
            font-size:13px;
            font-weight:700;
            width:fit-content;
            margin-bottom:14px;
        }

        .movie-synopsis{
            margin:12px 0;
            color:#bdbdbd;
            font-size:14px;
            line-height:1.6;
            min-height:65px;
        }

        .price-tag{
            margin-top:18px;
            font-size:30px;
            font-weight:700;
            color:#ff5ca8;
        }
    </style>
</head>
<body>

<!-- ===== HEADER ===== -->
<header class="header">
    <div class="container nav">
        <a href="{{ route('frontend.home') }}" class="logo logo-link">
            🎬 PT. Winnicode Garuda Teknologi
        </a>

        <div class="dropdown-category">
            <button class="dropbtn" id="dropbtn" type="button">
                <i class="fas fa-film"></i>
                Semua Berita
                <i class="fas fa-chevron-down"></i>
            </button>

            <div class="dropdown-content" id="dropdownMenu">
                <a href="{{ route('frontend.home') }}" data-cat="all" class="active-cat">
                    <i class="fas fa-newspaper"></i> Semua Berita
                </a>
                @foreach ($categories as $item)
                    <a href="{{ route('frontend.category.show', $item->slug) }}" data-cat="{{ $item->slug }}">
                        <i class="fas fa-film"></i> {{ $item->name }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="nav-right">
            <div class="search">
                <i class="fas fa-search"></i>
                <input type="text" id="searchInput" placeholder="Cari berita, artis, film...">
            </div>

            <a href="{{ route('frontend.ticket.index') }}" class="ticket-nav">
                <i class="fas fa-ticket-alt"></i>
                <span>Tiket Film</span>
            </a>

            <div class="profile" id="profileBtn" style="cursor: pointer;">
                <i class="fas fa-user-circle"></i>
                <span id="profileName">
                    @auth
                        {{ auth()->user()->name }}
                    @else
                        Daftar/Masuk
                    @endauth
                </span>
            </div>
        </div>
    </div>
</header>

<!-- ===== TICKET PAGE ===== -->
<main class="ticket-page">
    <div class="ticket-container">

        <!-- PAGE HEADER -->
        <div class="ticket-header">
            <span class="ticket-badge">BOOKING TIKET</span>
            <h1>Pesan <span>Tiket</span> Film</h1>
            <p>Pilih film favoritmu, tentukan bioskop, jadwal, kursi, lalu selesaikan pembayaran dalam beberapa langkah mudah.</p>
        </div>

        <!-- STEPPER -->
        <div class="booking-step" id="bookingStep">
            <div class="step active" data-step="0">
                <div class="circle">1</div>
                <span>Film</span>
            </div>
            <div class="line" id="line1"></div>
            <div class="step" data-step="1">
                <div class="circle">2</div>
                <span>Bioskop</span>
            </div>
            <div class="line" id="line2"></div>
            <div class="step" data-step="2">
                <div class="circle">3</div>
                <span>Jadwal</span>
            </div>
            <div class="line" id="line3"></div>
            <div class="step" data-step="3">
                <div class="circle">4</div>
                <span>Kursi</span>
            </div>
            <div class="line" id="line4"></div>
            <div class="step" data-step="4">
                <div class="circle">5</div>
                <span>Pembayaran</span>
            </div>
        </div>

        <!-- STEP 1: FILM -->
        <div class="step-content active" data-step="0">
            <div class="step-title"><i class="fas fa-film"></i> Pilih Film</div>
            <div class="step-sub">Pilih film yang ingin kamu tonton.</div>
            <div class="movie-grid" id="movieGrid">

                @forelse($movies as $movie)
                    <div class="movie-card"
                         data-movie="{{ $movie->id }}"
                         data-price="{{ $movie->price }}">

                        <img src="{{ asset('storage/' . $movie->poster) }}" alt="{{ $movie->title }}">

                        <div class="movie-card-body">
                            <span class="badge-age">{{ $movie->age_rating }}</span>
                            <h3>{{ $movie->title }}</h3>
                            <p class="movie-synopsis">{{ \Illuminate\Support\Str::limit($movie->synopsis, 120) }}</p>
                            <div class="info">
                                <span><i class="fas fa-film"></i> {{ $movie->genre }}</span>
                                <span><i class="fas fa-clock"></i> {{ $movie->duration }} Menit</span>
                                <span>⭐ {{ $movie->rating }}</span>
                            </div>
                            <div class="price-tag">Rp{{ number_format($movie->price, 0, ',', '.') }}</div>
                        </div>
                    </div>
                @empty
                    <p style="color:white;text-align:center;width:100%">Belum ada film yang sedang tayang.</p>
                @endforelse

            </div>
        </div>

        <!-- STEP 2: BIOSKOP -->
        <div class="step-content" data-step="1">
            <div class="step-title"><i class="fas fa-map-marker-alt"></i> Pilih Bioskop</div>
            <div class="step-sub">Pilih lokasi bioskop yang ingin kamu kunjungi.</div>
            <div class="cinema-list" id="cinemaList">

                @foreach($cinemas as $index => $cinema)
                    <label class="cinema-option {{ $index == 0 ? 'selected' : '' }}"
                           data-cinema="{{ $cinema->id }}">
                        <input type="radio" name="cinema" value="{{ $cinema->id }}" {{ $index == 0 ? 'checked' : '' }}>
                        <div class="cinema-logo">

                            @php
                                $logo = strtoupper(substr($cinema->name, 0, 3));

                                if (str_contains(strtoupper($cinema->name), 'CGV')) {
                                    $logo = 'CGV';
                                } elseif (str_contains(strtoupper($cinema->name), 'XXI')) {
                                    $logo = 'XXI';
                                } elseif (str_contains(strtoupper($cinema->name), 'CINEPOLIS')) {
                                    $logo = 'CP';
                                } elseif (str_contains(strtoupper($cinema->name), 'FLIX')) {
                                    $logo = 'FLIX';
                                }
                            @endphp

                            {{ $logo }}

                        </div>
                        <div class="cinema-info">
                            <h4>{{ $cinema->name }}</h4>
                            <span>📍 {{ $cinema->city }}</span>
                        </div>
                        <div class="cinema-arrow"><i class="fas fa-chevron-right"></i></div>
                    </label>
                @endforeach

            </div>
        </div>

        <!-- STEP 3: JADWAL -->
        <div class="step-content" data-step="2">
            <div class="step-title"><i class="fas fa-calendar-alt"></i> Pilih Jadwal</div>
            <div class="step-sub">Tentukan tanggal dan jam tayang.</div>

            <div class="date-list" id="dateList">
                @foreach($schedules->unique('show_date') as $index => $schedule)
                    <button class="date-btn {{ $index == 0 ? 'active' : '' }}"
                            data-date="{{ $schedule->show_date }}">
                        <div class="day">{{ \Carbon\Carbon::parse($schedule->show_date)->translatedFormat('D') }}</div>
                        <div class="num">{{ \Carbon\Carbon::parse($schedule->show_date)->format('d') }}</div>
                        <div class="month">{{ strtoupper(\Carbon\Carbon::parse($schedule->show_date)->translatedFormat('M')) }}</div>
                    </button>
                @endforeach
            </div>

            @foreach($schedules->groupBy(function ($schedule) {
            return $schedule->studio?->name;
            }) as $studio => $studioSchedules)
                <div
                class="studio-group"
                data-studio="{{ $studio }}"
                style="display:none;">
                    <h4>{{ $studio }}</h4>
                    <div class="time-list">
                        @foreach($studioSchedules as $schedule)
                            <button
                            class="time-btn"
                            data-id="{{ $schedule->id }}"
                            data-movie="{{ $schedule->movie_ticket_id }}"
                            data-cinema="{{ $schedule->cinema_id }}"
                            data-studio="{{ $schedule->studio_id }}"
                            data-date="{{ $schedule->show_date }}"
                            data-time="{{ $schedule->show_time }}">

                            {{ \Carbon\Carbon::parse($schedule->show_time)->format('H:i') }}

                        </button>
                        @endforeach
                    </div>
                </div>
            @endforeach

        </div>

        <!-- STEP 4: KURSI -->
        <div class="step-content" data-step="3">
            <div class="step-title"><i class="fas fa-couch"></i> Pilih Kursi</div>
            <div class="step-sub">Klik kursi yang tersedia.</div>
            <div class="screen">SCREEN</div>
            <div class="seat-wrapper" id="seatWrapper">
                <div class="seat-row">
                    <span class="row-label">A</span>
                    <button class="seat available" data-seat="A1">A1</button>
                    <button class="seat available" data-seat="A2">A2</button>
                    <button class="seat available" data-seat="A3">A3</button>
                    <button class="seat occupied" data-seat="A4">A4</button>
                    <button class="seat available" data-seat="A5">A5</button>
                    <button class="seat available" data-seat="A6">A6</button>
                    <button class="seat available" data-seat="A7">A7</button>
                    <button class="seat available" data-seat="A8">A8</button>
                </div>
                <div class="seat-row">
                    <span class="row-label">B</span>
                    <button class="seat available" data-seat="B1">B1</button>
                    <button class="seat available" data-seat="B2">B2</button>
                    <button class="seat available" data-seat="B3">B3</button>
                    <button class="seat available" data-seat="B4">B4</button>
                    <button class="seat occupied" data-seat="B5">B5</button>
                    <button class="seat available" data-seat="B6">B6</button>
                    <button class="seat available" data-seat="B7">B7</button>
                    <button class="seat available" data-seat="B8">B8</button>
                </div>
                <div class="seat-row">
                    <span class="row-label">C</span>
                    <button class="seat available" data-seat="C1">C1</button>
                    <button class="seat available" data-seat="C2">C2</button>
                    <button class="seat available" data-seat="C3">C3</button>
                    <button class="seat available" data-seat="C4">C4</button>
                    <button class="seat available" data-seat="C5">C5</button>
                    <button class="seat available" data-seat="C6">C6</button>
                    <button class="seat available" data-seat="C7">C7</button>
                    <button class="seat available" data-seat="C8">C8</button>
                </div>
                <div class="seat-row">
                    <span class="row-label">D</span>
                    <button class="seat available" data-seat="D1">D1</button>
                    <button class="seat occupied" data-seat="D2">D2</button>
                    <button class="seat available" data-seat="D3">D3</button>
                    <button class="seat available" data-seat="D4">D4</button>
                    <button class="seat available" data-seat="D5">D5</button>
                    <button class="seat available" data-seat="D6">D6</button>
                    <button class="seat available" data-seat="D7">D7</button>
                    <button class="seat available" data-seat="D8">D8</button>
                </div>
                <div class="seat-row">
                    <span class="row-label">E</span>
                    <button class="seat available" data-seat="E1">E1</button>
                    <button class="seat available" data-seat="E2">E2</button>
                    <button class="seat available" data-seat="E3">E3</button>
                    <button class="seat available" data-seat="E4">E4</button>
                    <button class="seat available" data-seat="E5">E5</button>
                    <button class="seat available" data-seat="E6">E6</button>
                    <button class="seat available" data-seat="E7">E7</button>
                    <button class="seat available" data-seat="E8">E8</button>
                </div>
                <div class="seat-row">
                    <span class="row-label">F</span>
                    <button class="seat available" data-seat="F1">F1</button>
                    <button class="seat available" data-seat="F2">F2</button>
                    <button class="seat available" data-seat="F3">F3</button>
                    <button class="seat available" data-seat="F4">F4</button>
                    <button class="seat available" data-seat="F5">F5</button>
                    <button class="seat occupied" data-seat="F6">F6</button>
                    <button class="seat available" data-seat="F7">F7</button>
                    <button class="seat available" data-seat="F8">F8</button>
                </div>
                <div class="seat-row">
                    <span class="row-label">G</span>
                    <button class="seat available" data-seat="G1">G1</button>
                    <button class="seat available" data-seat="G2">G2</button>
                    <button class="seat available" data-seat="G3">G3</button>
                    <button class="seat available" data-seat="G4">G4</button>
                    <button class="seat available" data-seat="G5">G5</button>
                    <button class="seat available" data-seat="G6">G6</button>
                    <button class="seat available" data-seat="G7">G7</button>
                    <button class="seat available" data-seat="G8">G8</button>
                </div>
            </div>
            <div class="legend">
                <div><span class="avail"></span> Tersedia</div>
                <div><span class="sel"></span> Dipilih</div>
                <div><span class="occ"></span> Terisi</div>
            </div>
        </div>

        <!-- STEP 5: PEMBAYARAN -->
        <div class="step-content" data-step="4">
            <div class="step-title"><i class="fas fa-receipt"></i> Ringkasan & Pembayaran</div>
            <div class="step-sub">Periksa kembali pesanan Anda dan pilih metode pembayaran.</div>

            <div class="summary-grid">
                <div class="summary-item">
                    <span class="label">Film</span>
                    <span class="value" id="summaryMovie">-</span>
                </div>
                <div class="summary-item">
                    <span class="label">Bioskop</span>
                    <span class="value" id="summaryCinema">-</span>
                </div>
                <div class="summary-item">
                    <span class="label">Tanggal</span>
                    <span class="value" id="summaryDate">-</span>
                </div>
                <div class="summary-item">
                    <span class="label">Studio & Jam</span>
                    <span class="value" id="summaryTime">-</span>
                </div>
                <div class="summary-item">
                    <span class="label">Kursi</span>
                    <span class="value" id="summarySeats">-</span>
                </div>
                <div class="summary-item">
                    <span class="label">Jumlah Tiket</span>
                    <span class="value" id="summaryQty">-</span>
                </div>
            </div>
            <div class="summary-total" id="summaryTotal">Total: Rp0</div>

            <!-- Metode Pembayaran -->
            <div style="margin-top: 30px; border-top: 1px solid rgba(255,255,255,0.04); padding-top: 24px;">
                <h4 style="color: #f472b6; font-size: 18px; margin-bottom: 16px;">
                    <i class="fas fa-credit-card"></i> Pilih Metode Pembayaran
                </h4>

                <div style="display: flex; gap: 16px; flex-wrap: wrap; margin-bottom: 20px;">
                    <label class="payment-method selected" id="pmQris">
                        <input type="radio" name="payment" value="qris" checked>
                        <i class="fas fa-qrcode"></i>
                        <span>QRIS</span>
                    </label>
                    <label class="payment-method" id="pmVa">
                        <input type="radio" name="payment" value="va">
                        <i class="fas fa-university"></i>
                        <span>Virtual Account</span>
                    </label>
                </div>

                <div id="qrisDisplay" class="payment-display">
                    <p>Scan QR Code berikut untuk membayar</p>
                    <div class="qr-wrapper">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=TRX-{{ rand(100000, 999999) }}" alt="QR Code">
                    </div>
                    <div class="hint">Scan menggunakan aplikasi mobile banking atau e-wallet</div>
                </div>

                <div id="vaDisplay" class="payment-display" style="display: none;">
                    <p>Transfer ke Virtual Account berikut</p>
                    <div class="va-number">8810 1234 5678 9012</div>
                    <div class="hint">Transfer ke nomor VA di atas melalui ATM, mobile banking, atau internet banking</div>
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div style="display:flex; gap:16px; justify-content:flex-end; margin-top: 30px; flex-wrap:wrap;">
                <button class="btn-prev" style="padding:14px 32px;" id="payPrevBtn">Kembali</button>
                <button class="btn-finish" style="padding:14px 40px;" id="payBtn">
                    <i class="fas fa-check-circle"></i> Konfirmasi Pembayaran
                </button>
                <button class="btn-print" style="display: none;" id="printTicketBtn">
                    <i class="fas fa-print"></i> Cetak Tiket
                </button>
            </div>
        </div>

        <!-- NAVIGASI BAWAH -->
        <div class="step-nav">
            <button class="btn-prev" id="prevBtn"><i class="fas fa-arrow-left"></i> Kembali</button>
            <button class="btn-next" id="nextBtn">Lanjut <i class="fas fa-arrow-right"></i></button>
        </div>

    </div>
</main>

<!-- ===== POPUP KONFIRMASI PEMBAYARAN ===== -->
<div class="confirm-popup" id="confirmPopup">
    <div class="confirm-card">
        <div class="icon-success"><i class="fas fa-check"></i></div>
        <h3>Pembayaran Berhasil!</h3>
        <p>Transaksi Anda telah dikonfirmasi. Tiket akan segera dicetak.</p>
        <div class="detail-row">
            <span class="label">ID Transaksi</span>
            <span class="value">#TRX-{{ rand(100000, 999999) }}</span>
        </div>
        <div class="detail-row">
            <span class="label">Metode</span>
            <span class="value" id="confirmMethod">QRIS</span>
        </div>
        <div class="detail-row">
            <span class="label">Status</span>
            <span class="value" style="color: #4ade80;">✔ Sukses</span>
        </div>
        <div class="total-big" id="confirmTotal">Rp0</div>
        <button class="btn-close-confirm" id="closeConfirmBtn">
            <i class="fas fa-ticket-alt"></i> Cetak Tiket
        </button>
    </div>
</div>

<!-- ===== OVERLAY CETAK TIKET ===== -->
<div class="printing-overlay" id="printingOverlay">
    <div class="spinner"></div>
    <div class="print-text">🖨️ Mencetak Tiket...</div>
    <div class="print-sub">Mohon tunggu, tiket sedang diproses di sistem bioskop.</div>
</div>

<!-- ===== POPUP TIKET DIGITAL ===== -->
<div class="ticket-popup" id="ticketPopup">
    <div class="ticket-card">
        <div class="ticket-header">
            <h2><i class="fas fa-ticket-alt"></i> Tiket Film</h2>
            <div class="barcode">▮▮▮▮▮▮</div>
        </div>
        <div class="ticket-detail" id="ticketDetail">
            <!-- diisi JS -->
        </div>
        <div class="ticket-footer">
            <div>
                <span style="color:rgba(255,255,255,0.2);">Total</span><br>
                <span class="total" id="ticketTotal">Rp0</span>
            </div>
            <button class="close-btn" onclick="closeTicket()"><i class="fas fa-check"></i> Selesai</button>
        </div>
    </div>
</div>

<!-- ===== FOOTER ===== -->
<footer class="footer">
    <div class="container footer-grid">
        <div>
            <h3>🎬 PT. Winnicode Garuda Teknologi</h3>
            <p>Portal sinema terbaik Anda</p>
            <p class="copyright">© 2026 PT. Winnicode Garuda Teknologi — Hak cipta dilindungi</p>
        </div>

        <div>
            <h3>Kategori</h3>
            <ul>
                @forelse ($categories->take(6) as $item)
                    <li>
                        <a href="{{ route('frontend.category.show', $item->slug) }}" style="color: inherit; text-decoration: none;">
                            {{ $item->name }}
                        </a>
                    </li>
                @empty
                    <li>Belum ada kategori</li>
                @endforelse
            </ul>
        </div>

        <div>
            <h3>Tentang</h3>
            <ul>
                <li>Tentang Kami</li>
                <li>Karir</li>
                <li>Media Kit</li>
            </ul>
        </div>

        <div>
            <h3>Hubungi</h3>
            <div class="social-media">
                <div class="social-item">
                    <i class="fab fa-instagram"></i>
                    <span>@garudateknologi_film</span>
                </div>
                <div class="social-item">
                    <i class="fab fa-twitter"></i>
                    <span>@garudateknologi_film</span>
                </div>
                <div class="social-item">
                    <i class="fas fa-envelope"></i>
                    <span>info@garudateknologifilm.com</span>
                </div>
            </div>
        </div>
    </div>
</footer>

<script>
// ===== SCRIPT WIZARD + PEMBAYARAN =====
(function() {
    let currentStep = 0;
    const totalSteps = 5;

    let selectedMovie = null;
    let selectedMoviePrice = 0;

    let selectedCinema = document.querySelector('input[name="cinema"]:checked')?.value ?? null;

    let selectedDate = document.querySelector('.date-btn.active')?.dataset.date ?? null;

    let selectedStudio = null;

    let selectedTime = null;

    function filterSchedules() {

    document.querySelectorAll('.studio-group').forEach(group => {

        let hasVisible = false;

        group.querySelectorAll('.time-btn').forEach(btn => {

            const matchMovie =
                !selectedMovie || btn.dataset.movie == selectedMovie;

            const matchCinema =
                !selectedCinema || btn.dataset.cinema == selectedCinema;

            const matchDate =
                !selectedDate || btn.dataset.date == selectedDate;

            if (matchMovie && matchCinema && matchDate) {

                btn.style.display = 'inline-flex';
                hasVisible = true;

            } else {

                btn.style.display = 'none';

            }

        });

        group.style.display = hasVisible ? 'block' : 'none';

    });

}

    const stepContents = document.querySelectorAll('.step-content');
    const stepItems = document.querySelectorAll('.step');
    const lines = document.querySelectorAll('.line');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const payPrevBtn = document.getElementById('payPrevBtn');
    const payBtn = document.getElementById('payBtn');
    const printBtn = document.getElementById('printTicketBtn');

    const pmQris = document.getElementById('pmQris');
    const pmVa = document.getElementById('pmVa');
    const qrisDisplay = document.getElementById('qrisDisplay');
    const vaDisplay = document.getElementById('vaDisplay');
    const paymentRadios = document.querySelectorAll('input[name="payment"]');

    const confirmPopup = document.getElementById('confirmPopup');
    const closeConfirmBtn = document.getElementById('closeConfirmBtn');
    const confirmMethod = document.getElementById('confirmMethod');
    const confirmTotal = document.getElementById('confirmTotal');

    function goStep(step) {
        if (step < 0 || step >= totalSteps) return;
        if (step > currentStep) {
            if (currentStep === 0 && !selectedMovie) {
                alert('Silakan pilih film terlebih dahulu.');
                return;
            }
            if (currentStep === 1 && !selectedCinema) {
                alert('Silakan pilih bioskop.');
                return;
            }
            if (currentStep === 2 && !selectedTime) {
                alert('Silakan pilih jam tayang.');
                return;
            }
            if (currentStep === 3 && selectedSeats.length === 0) {
                alert('Silakan pilih minimal 1 kursi.');
                return;
            }
        }
        currentStep = step;
        updateUI();
    }

    function nextStep() {
        if (currentStep === totalSteps - 1) return;
        goStep(currentStep + 1);
    }

    function prevStep() {
        if (currentStep > 0) goStep(currentStep - 1);
    }

    function updateUI() {
        stepContents.forEach((el, idx) => {
            el.classList.toggle('active', idx === currentStep);
        });
        stepItems.forEach((el, idx) => {
            el.classList.remove('active');
            if (idx === currentStep) el.classList.add('active');
        });
        lines.forEach((line, idx) => {
            line.classList.toggle('active', idx < currentStep);
        });

        if (currentStep === 0) {
            prevBtn.style.visibility = 'hidden';
            prevBtn.style.pointerEvents = 'none';
        } else {
            prevBtn.style.visibility = 'visible';
            prevBtn.style.pointerEvents = 'auto';
        }
        if (currentStep === totalSteps - 1) {
            nextBtn.style.visibility = 'hidden';
            nextBtn.style.pointerEvents = 'none';
        } else {
            nextBtn.style.visibility = 'visible';
            nextBtn.style.pointerEvents = 'auto';
        }

        if (currentStep === 4) {
            updateSummary();
            if (!paymentConfirmed) {
                payBtn.style.display = 'inline-flex';
                printBtn.style.display = 'none';
            } else {
                payBtn.style.display = 'none';
                printBtn.style.display = 'inline-flex';
            }
        }
    }

    function updateSummary() {
        document.getElementById('summaryMovie').textContent = selectedMovie || '-';
        document.getElementById('summaryCinema').textContent = selectedCinema || '-';
        document.getElementById('summaryDate').textContent = selectedDate || '-';
        document.getElementById('summaryTime').textContent = selectedStudio + ' - ' + selectedTime;
        document.getElementById('summarySeats').textContent = selectedSeats.length ? selectedSeats.join(', ') : '-';
        document.getElementById('summaryQty').textContent = selectedSeats.length || '0';
        const total = selectedSeats.length * selectedMoviePrice;
        document.getElementById('summaryTotal').textContent = 'Total: Rp' + total.toLocaleString('id-ID');
    }

    function togglePayment(method) {
        paymentMethod = method;
        document.querySelectorAll('.payment-method').forEach(el => el.classList.remove('selected'));
        if (method === 'qris') {
            pmQris.classList.add('selected');
            qrisDisplay.style.display = 'block';
            vaDisplay.style.display = 'none';
        } else {
            pmVa.classList.add('selected');
            qrisDisplay.style.display = 'none';
            vaDisplay.style.display = 'block';
        }
    }

    paymentRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.checked) togglePayment(this.value);
        });
    });

    document.querySelectorAll('.movie-card').forEach(card => {
    card.addEventListener('click', function() {

        document.querySelectorAll('.movie-card').forEach(c => c.classList.remove('selected'));

        this.classList.add('selected');

        selectedMovie = this.dataset.movie;

        selectedMoviePrice = parseInt(this.dataset.price);

        filterSchedules();

    });
});

    document.querySelectorAll('input[name="cinema"]').forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.checked) {
                document.querySelectorAll('.cinema-option').forEach(opt => opt.classList.remove('selected'));
                this.closest('.cinema-option').classList.add('selected');
                selectedCinema = this.value;
                filterSchedules();
            }
        });
    });

    document.querySelectorAll('.date-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.date-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            selectedDate = this.dataset.date;
            filterSchedules();
        });
    });

    document.querySelectorAll('.time-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.time-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            const studioGroup = this.closest('.studio-group');
            if (studioGroup) {
                selectedStudio = studioGroup.querySelector('h4').textContent.trim();
            }
            selectedTime = this.dataset.time;
        });
    });

    document.querySelectorAll('.seat.available').forEach(seat => {
        seat.addEventListener('click', function() {
            this.classList.toggle('selected');
            const sel = document.querySelectorAll('.seat.selected');
            selectedSeats = Array.from(sel).map(el => el.dataset.seat);
        });
    });

    prevBtn.addEventListener('click', prevStep);
    nextBtn.addEventListener('click', nextStep);
    if (payPrevBtn) {
        payPrevBtn.addEventListener('click', function() { goStep(3); });
    }

    payBtn.addEventListener('click', function() {
        if (!selectedMovie || selectedSeats.length === 0) {
            alert('Pastikan Anda sudah memilih film dan kursi.');
            return;
        }
        payBtn.disabled = true;
        payBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
        setTimeout(function() {
            paymentConfirmed = true;
            payBtn.style.display = 'none';
            printBtn.style.display = 'inline-flex';

            const total = selectedSeats.length * selectedMoviePrice;
            confirmMethod.textContent = paymentMethod === 'qris' ? 'QRIS' : 'Virtual Account';
            confirmTotal.textContent = 'Rp' + total.toLocaleString('id-ID');
            confirmPopup.classList.add('show');

            payBtn.disabled = false;
            payBtn.innerHTML = '<i class="fas fa-check-circle"></i> Konfirmasi Pembayaran';
        }, 1500);
    });

    closeConfirmBtn.addEventListener('click', function() {
        confirmPopup.classList.remove('show');
    });

    printBtn.addEventListener('click', function() {
        if (!selectedMovie || selectedSeats.length === 0) return;
        const total = selectedSeats.length * selectedMoviePrice;
        const ticketData = {
            movie: selectedMovie,
            cinema: selectedCinema,
            date: selectedDate,
            studio: selectedStudio,
            time: selectedTime,
            seats: selectedSeats,
            qty: selectedSeats.length,
            total: total
        };
        const overlay = document.getElementById('printingOverlay');
        overlay.classList.add('show');
        printBtn.disabled = true;
        printBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mencetak...';
        setTimeout(function() {
            overlay.classList.remove('show');
            printBtn.disabled = false;
            printBtn.innerHTML = '<i class="fas fa-print"></i> Cetak Tiket';
            showTicket(ticketData);
        }, 2500);
    });

    function showTicket(data) {
        const popup = document.getElementById('ticketPopup');
        const detail = document.getElementById('ticketDetail');
        detail.innerHTML = `
            <div class="item"><span class="label">Film</span><span class="value">${data.movie}</span></div>
            <div class="item"><span class="label">Bioskop</span><span class="value">${data.cinema}</span></div>
            <div class="item"><span class="label">Tanggal</span><span class="value">${data.date}</span></div>
            <div class="item"><span class="label">Studio & Jam</span><span class="value">${data.studio} - ${data.time}</span></div>
            <div class="item"><span class="label">Kursi</span><span class="value">${data.seats.join(', ')}</span></div>
            <div class="item"><span class="label">Jumlah</span><span class="value">${data.qty} tiket</span></div>
        `;
        document.getElementById('ticketTotal').textContent = 'Rp' + data.total.toLocaleString('id-ID');
        popup.classList.add('show');
    }

    window.closeTicket = function() {
        document.getElementById('ticketPopup').classList.remove('show');
    };
    document.getElementById('ticketPopup').addEventListener('click', function(e) {
        if (e.target === this) closeTicket();
    });

    // Inisialisasi
    const defaultCinema = document.querySelector('input[name="cinema"]:checked');
    if (defaultCinema) selectedCinema = defaultCinema.value;
    const defaultDate = document.querySelector('.date-btn.active');
    if (defaultDate) selectedDate = defaultDate.dataset.date;
    const defaultTime = document.querySelector('.time-btn.active');
    if (defaultTime) {
        const group = defaultTime.closest('.time-list');
        selectedStudio = group?.dataset?.studio || 'Regular 2D';
        selectedTime = defaultTime.dataset.time;
    }
    togglePayment('qris');
    updateUI();
    filterSchedules();
    updateSummary();
})();

// ===== HEADER DROPDOWN & PROFILE =====
document.addEventListener('DOMContentLoaded', function () {
    const dropbtn = document.getElementById('dropbtn');
    const dropdownMenu = document.getElementById('dropdownMenu');
    dropbtn?.addEventListener('click', function (event) {
        event.stopPropagation();
        dropdownMenu?.classList.toggle('show');
    });
    document.addEventListener('click', function () {
        dropdownMenu?.classList.remove('show');
    });
    const profileBtn = document.getElementById('profileBtn');
    profileBtn?.addEventListener('click', function () {
        @auth
            window.location.href = "{{ route('frontend.profile') }}";
        @else
            window.location.href = "{{ route('frontend.signup') }}";
        @endauth
    });
});
</script>

</body>
</html>