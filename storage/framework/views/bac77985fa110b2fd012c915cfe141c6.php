<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seriva - Edukasi Kesehatan Mental</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            min-height: 100vh;
        }

        @media (max-width: 768px) {
            .knowledge-cloud {
                min-height: 400px;
                height: 400px;
            }

            .cloud-sun {
                width: 80px;
                height: 80px;
                font-size: 0.7rem;
            }

            .cloud-item {
                font-size: 0.7rem;
                padding: 8px 12px;
                border-radius: 30px;
            }

            /* Reposition cloud items for mobile */
            .cloud-item:nth-child(1) {
                top: 10%;
                left: 5%;
            }

            .cloud-item:nth-child(2) {
                top: 5%;
                right: 5%;
            }

            .cloud-item:nth-child(3) {
                top: 25%;
                left: 5%;
            }

            .cloud-item:nth-child(4) {
                top: 20%;
                right: 5%;
            }

            .cloud-item:nth-child(5) {
                top: 40%;
                left: 5%;
            }

            .cloud-item:nth-child(6) {
                top: 35%;
                right: 5%;
            }

            .cloud-item:nth-child(7) {
                top: 60%;
                left: 5%;
            }

            .cloud-item:nth-child(8) {
                top: 55%;
                right: 5%;
            }

            .cloud-item:nth-child(9) {
                top: 75%;
                left: 30%;
            }
        }

        @media (max-width: 480px) {
            .knowledge-cloud {
                min-height: 350px;
                height: 350px;
            }

            .cloud-sun {
                width: 70px;
                height: 70px;
            }

            .cloud-item {
                font-size: 0.6rem;
                padding: 6px 10px;
            }
        }

        @keyframes gradientBG {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        .dashboard-card {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.5);
            transition: all 0.3s ease;
            position: relative;
            z-index: 1;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 40px rgba(31, 38, 135, 0.15);
        }

        /* Dropdown menu styles */
        #user-dropdown,
        #mobile-user-dropdown {
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            z-index: 10001 !important;
            position: absolute !important;
        }

        #user-dropdown a,
        #user-dropdown button,
        #mobile-user-dropdown a,
        #mobile-user-dropdown button {
            transition: all 0.2s ease;
        }

        #user-dropdown a:hover,
        #user-dropdown button:hover,
        #mobile-user-dropdown a:hover,
        #mobile-user-dropdown button:hover {
            background-color: #f8fafc;
            padding-left: 1.25rem;
        }

        #user-menu-button,
        #mobile-user-menu-button {
            transition: all 0.3s ease;
        }

        #user-menu-button:hover,
        #mobile-user-menu-button:hover {
            color: #2D2D4C;
        }

        .btn-primary {
            background: linear-gradient(135deg, #2D2D4C, #4A3F7F);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(45, 45, 76, 0.2);
        }

        .mood-btn {
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        /* Reminder popup styles */
        #reminder-popup {
            transition: all 0.5s ease;
            max-width: 90%;
            width: auto;
            z-index: 1000;
        }

        .mood-btn:hover,
        .mood-btn.active {
            transform: translateY(-5px);
            border-color: #2D2D4C;
            box-shadow: 0 8px 15px rgba(45, 45, 76, 0.1);
        }

        .nav-item {
            position: relative;
            transition: all 0.3s ease;
        }

        .nav-item:hover {
            color: #2D2D4C;
        }

        .nav-item::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: #2D2D4C;
            transition: width 0.3s ease;
        }

        .nav-item:hover::after {
            width: 100%;
        }

        .calendar-day {
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .calendar-day:hover {
            background-color: #f1f5f9;
            transform: scale(1.05);
        }

        .quote-card {
            background: linear-gradient(135deg, #BFA2DB, #A7C7E7);
            transition: all 0.3s ease;
        }

        .quote-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(31, 38, 135, 0.2);
        }

        /* Mobile menu styles */
        .mobile-menu {
            transform: translateX(-100%);
            transition: transform 0.3s ease;
            z-index: 9998;
        }

        .mobile-menu.open {
            transform: translateX(0);
        }

        /* Hamburger menu animation */
        .hamburger-line {
            transition: all 0.3s ease;
        }

        .hamburger.active .hamburger-line:nth-child(1) {
            transform: rotate(45deg) translate(6px, 6px);
        }

        .hamburger.active .hamburger-line:nth-child(2) {
            opacity: 0;
        }

        .hamburger.active .hamburger-line:nth-child(3) {
            transform: rotate(-45deg) translate(6px, -6px);
        }

        @media (min-width: 768px) {
            .dashboard-card {
                backdrop-filter: blur(10px);
            }
        }

        .mood-senang {
            background-color: #C6F6D5;
            color: #22543D;
        }

        .mood-sedih {
            background-color: #BEE3F8;
            color: #1A365D;
        }

        .mood-stres {
            background-color: #FED7D7;
            color: #742A2A;
        }

        .mood-tenang {
            background-color: #E9D8FD;
            color: #44337A;
        }

        /* Modal styles */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
        }

        .modal-container {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            width: 90%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
            z-index: 1001;
        }

        .modal-header {
            padding: 1.5rem;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-body {
            padding: 1.5rem;
        }

        .modal-footer {
            padding: 1rem 1.5rem;
            border-top: 1px solid #e5e7eb;
            display: flex;
            justify-content: flex-end;
            gap: 0.75rem;
        }

        .journal-item {
            border-left: 4px solid #2D2D4C;
            padding-left: 1rem;
            margin-bottom: 1.5rem;
            transition: all 0.3s ease;
        }

        .journal-item:hover {
            transform: translateX(5px);
        }

        .journal-date {
            font-size: 0.875rem;
            color: #6b7280;
            margin-bottom: 0.5rem;
        }

        .journal-content {
            color: #374151;
            line-height: 1.6;
        }

        .journal-actions {
            display: flex;
            gap: 0.5rem;
            margin-top: 0.5rem;
        }

        .btn-edit,
        .btn-delete {
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
            border-radius: 0.25rem;
            transition: all 0.2s;
        }

        .btn-edit {
            background-color: #e5e7eb;
            color: #374151;
        }

        .btn-edit:hover {
            background-color: #d1d5db;
            transform: translateY(-2px);
        }

        .btn-delete {
            background-color: #fee2e2;
            color: #dc2626;
        }

        .btn-delete:hover {
            background-color: #fecaca;
            transform: translateY(-2px);
        }

        .empty-state {
            text-align: center;
            padding: 2rem;
            color: #6b7280;
        }

        /* Floating animation for elements */
        .floating {
            animation: floating 3s ease-in-out infinite;
        }

        @keyframes floating {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }

            100% {
                transform: translateY(0px);
            }
        }

        /* Pulse animation */
        .pulse {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }

            100% {
                transform: scale(1);
            }
        }

        /* Background elements */
        .bg-element {
            position: fixed;
            border-radius: 50%;
            opacity: 0.1;
            z-index: -1;
        }

        /* Text shimmer effect */
        .text-shimmer {
            background: linear-gradient(90deg, #2D2D4C, #4A3F7F, #2D2D4C);
            background-size: 200% 100%;
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: shimmer 3s infinite linear;
        }

        @keyframes shimmer {
            0% {
                background-position: 100% 0;
            }

            100% {
                background-position: -100% 0;
            }
        }

        /* Animation delays */
        .animate-delay-1 {
            animation-delay: 0.2s;
        }

        .animate-delay-2 {
            animation-delay: 0.4s;
        }

        .animate-delay-3 {
            animation-delay: 0.6s;
        }

        .animate-delay-4 {
            animation-delay: 0.8s;
        }

        .animate-delay-5 {
            animation-delay: 1.0s;
        }

        /* New animations from example */
        .btn-hover-effect {
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-hover-effect::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: all 0.6s ease;
        }

        .btn-hover-effect:hover::before {
            left: 100%;
        }

        .pulse-slow {
            animation: pulse 4s ease-in-out infinite;
        }

        .inout:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }

        /* Feature card animations */
        .feature-card {
            transform: translateY(0);
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-5px);
        }

        /* EDUKASI SPECIFIC STYLES */
        .knowledge-cloud {
            position: relative;
            min-height: 500px;
            overflow: hidden;
        }

        .cloud-sun {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #FFD700, #FFA500);
            border-radius: 50%;
            box-shadow: 0 0 30px #FFD700;
            z-index: 2;
            animation: sunGlow 3s infinite alternate;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: #ffffff;
            text-align: center;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .cloud-sun:hover {
            transform: translate(-50%, -50%) scale(1.1);
            box-shadow: 0 0 40px #FFD700, 0 0 60px #FFA500;
        }

        @keyframes sunGlow {
            0% {
                box-shadow: 0 0 20px #FFD700;
            }

            100% {
                box-shadow: 0 0 40px #FFD700, 0 0 60px #FFA500;
            }
        }

        .cloud-item {
            position: absolute;
            background: white;
            border-radius: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #2D2D4C;
            cursor: pointer;
            transition: all 0.3s ease;
            z-index: 3;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
            font-size: 0.8rem;
            padding: 10px 15px;
            font-weight: 500;
        }

        .cloud-item:hover {
            transform: scale(1.1);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            z-index: 4;
            background: linear-gradient(135deg, #ffffff, #f1f5f9);
        }

        .article-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .article-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            height: 100%;
            opacity: 0;
            transform: translateY(50px);
            transition: all 0.8s ease;
        }

        .article-card.animate {
            opacity: 1;
            transform: translateY(0);
        }

        .article-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .article-image {
            height: 160px;
            background-size: cover;
            background-position: center;
        }

        .article-content {
            padding: 1.25rem;
        }

        .article-tag {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
            margin-bottom: 0.75rem;
        }

        .article-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #2D2D4C;
        }

        .article-excerpt {
            color: #6b7280;
            font-size: 0.9rem;
            margin-bottom: 1rem;
            line-height: 1.5;
        }

        .article-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.8rem;
            color: #9ca3af;
        }

        .read-progress {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(to right, #2D2D4C, #4A3F7F);
            transform-origin: left;
            transform: scaleX(0);
            z-index: 9999;
            transition: transform 0.3s ease;
        }

        .knowledge-path {
            position: relative;
            padding: 2rem 0;
        }

        .path-line {
            position: absolute;
            top: 0;
            bottom: 0;
            left: 50%;
            width: 4px;
            background: linear-gradient(to bottom, #2D2D4C, #4A3F7F);
            transform: translateX(-50%);
            height: 0;
            transition: height 2s ease;
        }

        .path-line.animate {
            height: 100%;
        }

        .path-item {
            position: relative;
            margin: 3rem 0;
            width: 45%;
            padding: 1.5rem;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            opacity: 0;
            transition: all 1s ease;
        }

        .path-item:nth-child(odd) {
            transform: translateX(100px);
        }

        .path-item:nth-child(even) {
            transform: translateX(-100px);
        }

        .path-item.animate {
            opacity: 1;
            transform: translateX(0);
        }

        .path-item:nth-child(odd) {
            margin-left: auto;
        }

        .path-item::before {
            content: '';
            position: absolute;
            top: 50%;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: #2D2D4C;
        }

        .path-item:nth-child(even)::before {
            right: -50px;
            transform: translateY(-50%);
        }

        .path-item:nth-child(odd)::before {
            left: -50px;
            transform: translateY(-50%);
        }

        @media (max-width: 768px) {
            .path-line {
                left: 20px;
            }

            .path-item {
                width: calc(100% - 60px);
                margin-left: 60px !important;
            }

            .path-item::before {
                left: -40px !important;
                right: auto !important;
            }

            .path-item:nth-child(odd),
            .path-item:nth-child(even) {
                transform: translateX(50px);
            }

            /* === JALUR PEMBELAJARAN (Knowledge Path) === */
            .knowledge-path {
                position: relative;
                padding: 2rem 0;
                /* Tambahkan overflow hidden untuk mencegah konten keluar di mobile */
                overflow: hidden;
            }

            /* Garis Vertikal */
            .path-line {
                position: absolute;
                top: 0;
                bottom: 0;
                left: 20px;
                /* Di mobile, garis di kiri */
                width: 4px;
                background: linear-gradient(to bottom, #2D2D4C, #4A3F7F);
                height: 0;
                transition: height 2s ease;
                z-index: 1;
            }

            .path-line.animate {
                height: 100%;
            }

            /* Item Jalur */
            .path-item {
                position: relative;
                margin: 2rem 0 2rem 60px;
                /* Margin kiri untuk ruang garis & lingkaran */
                padding: 1rem;
                /* Kurangi padding di mobile */
                background: white;
                border-radius: 12px;
                box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
                opacity: 0;
                transition: all 0.8s ease;
                width: calc(100% - 80px);
                /* Lebar penuh dikurangi margin & lingkaran */
                z-index: 2;
            }

            .path-item.animate {
                opacity: 1;
                transform: translateX(0);
            }

            /* Lingkaran Nomor */
            .path-item::before {
                content: attr(data-step);
                /* Gunakan atribut data-step untuk nomor */
                position: absolute;
                top: 20px;
                left: -50px;
                width: 30px;
                height: 30px;
                border-radius: 50%;
                background: #2D2D4C;
                color: white;
                display: flex;
                align-items: center;
                justify-content: center;
                font-weight: bold;
                font-size: 0.8rem;
                z-index: 3;
            }

            /* Animasi Masuk */
            .path-item:nth-child(odd),
            .path-item:nth-child(even) {
                transform: translateX(30px);
                /* Geser sedikit ke kanan saat masuk */
            }

            .path-item.animate {
                transform: translateX(0);
            }

            /* DESKTOP: Tampilan 2 kolom seperti asli */
            @media (min-width: 769px) {
                .path-line {
                    left: 50%;
                    transform: translateX(-50%);
                }

                .path-item {
                    width: 45%;
                    padding: 1.5rem;
                    margin: 3rem 0;
                }

                .path-item:nth-child(odd) {
                    margin-left: auto;
                    transform: translateX(100px);
                }

                .path-item:nth-child(even) {
                    transform: translateX(-100px);
                }

                .path-item:nth-child(odd)::before {
                    left: -50px;
                }

                .path-item:nth-child(even)::before {
                    right: -50px;
                    left: auto;
                }
            }
        /* === EDUKASI SPECIFIC STYLES === */
        /* --- KNOWLEDGE CLOUD --- */
        .knowledge-cloud {
            position: relative;
            min-height: 500px;
            /* Gunakan flex untuk desktop layout */
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 1rem;
            overflow: visible; /* Izinkan konten sedikit melampaui jika perlu */
        }

        .cloud-sun {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #FFD700, #FFA500);
            border-radius: 50%;
            box-shadow: 0 0 30px #FFD700;
            z-index: 2;
            animation: sunGlow 3s infinite alternate;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: #ffffff;
            text-align: center;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .cloud-sun:hover {
            transform: translate(-50%, -50%) scale(1.1);
            box-shadow: 0 0 40px #FFD700, 0 0 60px #FFA500;
        }

        @keyframes sunGlow {
            0% {
                box-shadow: 0 0 20px #FFD700;
            }

            100% {
                box-shadow: 0 0 40px #FFD700, 0 0 60px #FFA500;
            }
        }

        /* Cloud Items - Default untuk Desktop (posisi absolut) */
        .cloud-item {
            position: absolute; /* Untuk desktop layout seperti sebelumnya */
            background: white;
            border-radius: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #2D2D4C;
            cursor: pointer;
            transition: all 0.3s ease;
            z-index: 3;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
            font-size: 0.8rem;
            padding: 10px 15px;
            font-weight: 500;
        }

        .cloud-item:hover {
            transform: scale(1.1);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            z-index: 4;
            background: linear-gradient(135deg, #ffffff, #f1f5f9);
        }

        /* --- MOBILE RESPONSIVE GRID LAYOUT --- */
        /* Saat ukuran layar <= 768px */
        @media (max-width: 768px) {
            .knowledge-cloud {
                /* Ubah layout menjadi grid untuk mobile */
                display: grid;
                /* Buat kolom yang responsif, min 140px, max sesuai ruang */
                grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
                gap: 1rem; /* Jarak antar item */
                justify-items: center; /* Pusatkan item di dalam kolom */
                align-items: start; /* Ratakan item di atas */
                padding: 1rem 0.5rem; /* Padding untuk konten */
                min-height: auto; /* Sesuaikan tinggi dengan konten */
                height: auto; /* Sesuaikan tinggi dengan konten */
            }

            .cloud-sun {
                /* Ubah posisi matahari menjadi statis di mobile */
                position: relative;
                top: auto;
                left: auto;
                transform: none; /* Hapus transformasi */
                /* Pusatkan matahari */
                margin: 0 auto 1rem;
                width: 80px;
                height: 80px;
                font-size: 0.7rem;
                /* Buat matahari memanjang ke seluruh kolom grid */
                grid-column: 1 / -1;
            }

            /* Hapus posisi absolut untuk semua awan di mobile */
            /* dan gunakan layout grid */
            .cloud-item {
                position: relative; /* Jangan gunakan absolute */
                width: 100%; /* Penuhi lebar kolom grid */
                max-width: 160px; /* Batasi lebar maksimal */
                margin: 0; /* Hapus margin default */
                padding: 0.7rem 1rem; /* Padding yang rapi */
                font-size: 0.7rem; /* Ukuran font lebih kecil */
                /* Penting: Hapus style posisi dari JavaScript jika ada */
                top: auto !important;
                left: auto !important;
                right: auto !important;
                transform: none !important; /* Hapus animasi translate dari JS jika ada */
            }
        }

        /* Untuk layar yang lebih kecil lagi (<= 480px) */
        @media (max-width: 480px) {
            .knowledge-cloud {
                /* Sesuaikan grid untuk layar kecil */
                grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
                gap: 0.8rem;
                padding: 0.8rem 0.4rem;
            }

            .cloud-sun {
                width: 70px;
                height: 70px;
            }

            .cloud-item {
                font-size: 0.65rem;
                padding: 0.6rem 0.8rem;
                max-width: 140px;
            }
        }

        /* Artikel Grid, Jalur Pembelajaran, dll. (tidak diubah) */
        .article-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
        }

                /* === EDUKASI SPECIFIC STYLES === */
        /* --- KNOWLEDGE CLOUD --- */
        .knowledge-cloud {
            position: relative;
            min-height: 500px;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 1rem;
            overflow: visible;
        }

        .cloud-sun {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #FFD700, #FFA500);
            border-radius: 50%;
            box-shadow: 0 0 30px #FFD700;
            z-index: 2;
            animation: sunGlow 3s infinite alternate;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: #ffffff;
            text-align: center;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .cloud-sun:hover {
            transform: translate(-50%, -50%) scale(1.1);
            box-shadow: 0 0 40px #FFD700, 0 0 60px #FFA500;
        }

        @keyframes sunGlow {
            0% {
                box-shadow: 0 0 20px #FFD700;
            }

            100% {
                box-shadow: 0 0 40px #FFD700, 0 0 60px #FFA500;
            }
        }

        /* Cloud Items - Default untuk Desktop */
        .cloud-item {
            position: relative;
            background: white;
            border-radius: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #2D2D4C;
            cursor: pointer;
            transition: all 0.3s ease;
            z-index: 3;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
            font-size: 0.8rem;
            padding: 10px 15px;
            font-weight: 500;
        }

        .cloud-item:hover {
            transform: scale(1.1);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            z-index: 4;
            background: linear-gradient(135deg, #ffffff, #f1f5f9);
        }

        /* --- MOBILE RESPONSIVE GRID LAYOUT --- */
        @media (max-width: 768px) {
            .knowledge-cloud {
                min-height: auto;
                height: auto;
                padding: 1rem 0.5rem;
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
                gap: 1rem;
                justify-items: center;
                align-items: start;
            }

            .cloud-sun {
                position: relative;
                top: auto;
                left: auto;
                transform: none;
                margin: 0 auto 1rem;
                width: 80px;
                height: 80px;
                font-size: 0.7rem;
                grid-column: 1 / -1; /* Span across all columns */
            }

            /* Hapus posisi absolut untuk semua awan di mobile */
            .cloud-item {
                position: relative;
                width: 100%;
                max-width: 160px;
                margin: 0;
                padding: 0.7rem 1rem;
                font-size: 0.7rem;
                top: auto !important;
                left: auto !important;
                right: auto !important;
                transform: none !important;
            }
        }

        @media (max-width: 480px) {
            .knowledge-cloud {
                grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
                gap: 0.8rem;
                padding: 0.8rem 0.4rem;
            }

            .cloud-sun {
                width: 70px;
                height: 70px;
            }

            .cloud-item {
                font-size: 0.65rem;
                padding: 0.6rem 0.8rem;
                max-width: 140px;
            }
        }






        }
    </style>
</head>

<body class="min-h-screen">
    <!-- Reading Progress Bar -->
    <!-- <div class="read-progress" id="read-progress"></div> -->

    <!-- Background Elements -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
        <div class="bg-element w-64 h-64 bg-purple-300 top-1/4 -left-16 floating animate-delay-1"></div>
        <div class="bg-element w-48 h-48 bg-blue-300 top-1/3 -right-12 floating animate-delay-2"></div>
        <div class="bg-element w-32 h-32 bg-pink-300 bottom-1/4 left-1/4 floating animate-delay-3"></div>
        <div class="bg-element w-40 h-40 bg-indigo-300 bottom-1/3 right-1/4 floating animate-delay-4"></div>

        <!-- Additional animated background elements -->
        <div class="absolute top-1/4 left-1/4 w-20 h-20 rounded-full bg-purple-100/20 animate__animated animate__pulse animate__infinite animate__slower floating"
            style="animation-delay: 0.5s;"></div>
        <div class="absolute top-1/3 right-1/4 w-16 h-16 rounded-full bg-blue-100/20 animate__animated animate__pulse animate__infinite animate__slower floating"
            style="animation-delay: 1s;"></div>
        <div class="absolute bottom-1/4 left-1/3 w-24 h-24 rounded-full bg-pink-100/15 animate__animated animate__pulse animate__infinite animate__slower floating"
            style="animation-delay: 1.5s;"></div>
    </div>

    <!-- Navigation Bar -->
    <nav class="bg-white shadow-md px-4 py-4 md:px-6 relative" style="z-index: 1000;">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <div class="flex items-center animate__animated animate__fadeInLeft">
                <img src="img/logo-seriva.png" alt="Logo Seriva" class="h-[50px] w-[50px] mr-2">
                <h1 class="text-2xl font-bold text-[#2D2D4C]">Seriva</h1>
            </div>

            
            <?php echo $__env->make('layouts.dekstop', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            
            <?php echo $__env->make('layouts.mobile', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


        </div>
    </nav>

    <!-- Reminder Popup -->
    <div id="reminder-popup"
        class="fixed top-20 left-1/2 transform -translate-x-1/2 bg-indigo-600 text-white px-6 py-3 rounded-lg shadow-lg z-50 transition-all duration-500 opacity-0 -translate-y-4">
        <div class="flex items-center">
            <i class="fas fa-heart mr-3"></i>
            <p id="motivation-text" class="text-sm font-medium"></p>
        </div>
    </div>

    <!-- Success Message Popup -->
    <div id="success-popup"
        class="fixed top-20 left-1/2 transform -translate-x-1/2 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 transition-all duration-500 opacity-0 -translate-y-4">
        <div class="flex items-center">
            <i class="fas fa-check-circle mr-3"></i>
            <p id="success-text" class="text-sm font-medium"></p>
        </div>
    </div>



    <!-- Main Content -->
    <main class="max-w-6xl mx-auto px-4 py-6 md:py-8 relative" style="z-index: 1;">
        <!-- Header Section -->
        <div class="dashboard-card p-6 mb-6 md:mb-8 animate__animated animate__fadeInUp"
            style="position: relative; z-index: 1;">
            <h2 class="text-2xl md:text-3xl font-bold text-[#2D2D4C] mb-2">Edukasi Kesehatan Mental</h2>
            <p class="text-gray-600 mb-6">Temukan pengetahuan dan sumber daya untuk menjaga kesehatan mentalmu</p>
        </div>

        <!-- Knowledge Cloud (Unique Feature) -->
        <div class="dashboard-card p-6 mb-6 md:mb-8 animate__animated animate__fadeInUp animate-delay-1 feature-card"
            style="position: relative; z-index: 1;">
            <h3 class="text-xl font-bold text-[#2D2D4C] mb-4">Awan Pengetahuan</h3>
            <p class="text-gray-600 mb-6">Jelajahi topik kesehatan mental dengan mengeklik awan pengetahuan di bawah ini
            </p>

            <div class="knowledge-cloud" id="knowledge-cloud">
                <div class="cloud-sun pulse" onclick="showAllClouds(); showAllArticles()">
                    <div class="text-center">
                        <i class="fas fa-sun text-2xl mb-1"></i>
                        <div class="text-xs">Tampilkan<br>Semua</div>
                    </div>
                </div>
                <!-- Cloud items will be generated by JavaScript -->
            </div>
        </div>

        <!-- Articles Grid -->
        <div class="mb-6 md:mb-8 animate__animated animate__fadeInUp animate-delay-2">
            <h3 class="text-xl font-bold text-[#2D2D4C] mb-4" id="articles-title">Artikel Terbaru</h3>

            <div class="article-grid" id="article-grid">
                <!-- Articles will be populated by JavaScript -->
            </div>
        </div>

        <!-- Learning Path -->
        <div class="dashboard-card p-6 mb-6 md:mb-8 animate__animated animate__fadeInUp animate-delay-3 feature-card"
            style="position: relative; z-index: 1;">
            <h3 class="text-xl font-bold text-[#2D2D4C] mb-4">Jalur Pembelajaran</h3>
            <p class="text-gray-600 mb-6">Ikuti langkah-langkah ini untuk memulai perjalanan kesehatan mentalmu</p>

            <div class="knowledge-path">
                <div class="path-line" id="path-line"></div>

                <div class="path-item">
                    <h4 class="font-bold text-lg text-[#2D2D4C] mb-2">Memahami Dasar Kesehatan Mental</h4>
                    <p class="text-gray-600">Pelajari apa itu kesehatan mental dan mengapa penting untuk menjaganya.</p>
                    <button class="btn-primary text-white px-4 py-2 rounded-lg mt-3 text-sm btn-hover-effect">
                        <a target="_blank" href="https://ayosehat.kemkes.go.id/pengertian-kesehatan-mental?utm_source=chatgpt.com">Pelajari Sekarang</a>
                    </button>
                </div>

                <div class="path-item">
                    <h4 class="font-bold text-lg text-[#2D2D4C] mb-2">Mengenali Tanda-tanda Stres</h4>
                    <p class="text-gray-600">Ketahui tanda-tanda stres dan kecemasan sebelum menjadi lebih serius.</p>
                    <button class="btn-primary text-white px-4 py-2 rounded-lg mt-3 text-sm btn-hover-effect">
                        <a target="_blank" href="https://ayosehat.kemkes.go.id/apa-itu-stres?utm_source=chatgpt.com">Pelajari Sekarang</a>
                    </button>
                </div>

                <div class="path-item">
                    <h4 class="font-bold text-lg text-[#2D2D4C] mb-2">Teknik Relaksasi & Mindfulness</h4>
                    <p class="text-gray-600">Praktikkan teknik sederhana untuk menenangkan pikiran dan mengurangi
                        kecemasan.</p>
                    <button class="btn-primary text-white px-4 py-2 rounded-lg mt-3 text-sm btn-hover-effect">
                        <a target="_blank" href="https://www.alodokter.com/yuk-terapkan-mindfulness-dalam-keseharianmu?utm_source=chatgpt.com">Pelajari Sekarang</a>
                    </button>
                </div>

                <div class="path-item">
                    <h4 class="font-bold text-lg text-[#2D2D4C] mb-2">Membangun Resiliensi Mental</h4>
                    <p class="text-gray-600">Kembangkan kemampuan untuk bangkit dari tantangan hidup dengan lebih kuat.
                    </p>
                    <button class="btn-primary text-white px-4 py-2 rounded-lg mt-3 text-sm btn-hover-effect">
                        <a target="_blank" href="https://www.alodokter.com/6-cara-membangun-resiliensi-agar-punya-mental-yang-kuat?utm_source=chatgpt.com">Pelajari Sekarang</a>
                    </button>
                </div>

                <div class="path-item">
                    <h4 class="font-bold text-lg text-[#2D2D4C] mb-2">Mencari Bantuan Profesional</h4>
                    <p class="text-gray-600">Ketahui kapan dan bagaimana mencari bantuan dari profesional kesehatan
                        mental.</p>
                    <button class="btn-primary text-white px-4 py-2 rounded-lg mt-3 text-sm btn-hover-effect">
                        <a target="_blank" href="https://konseling.upnvj.ac.id/jangan-malu-ini-tanda-kita-butuh-bantuan-profesional-kesehatan-mental/?utm_source=chatgpt.com">Pelajari Sekarang</a>
                    </button>
                </div>
            </div>
        </div>

    </main>

    <!-- Footer -->
    <footer
        class="bg-[#2D2D4C] text-white text-center py-6 mt-8 relative z-10 animate__animated animate__fadeInUp animate-delay-4">
        <p>&copy; 2025 Seriva. Semua hati berharga.</p>
    </footer>

    <!-- Article Detail Modal -->
    <div class="modal-overlay" id="article-modal">
        <div class="modal-container animate__animated animate__zoomIn">
            <div class="modal-header">
                <h3 class="text-xl font-bold text-[#2D2D4C]" id="article-modal-title">Detail Artikel</h3>
                <button class="close-modal text-gray-500 hover:text-gray-700" id="close-article-modal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div id="article-modal-content">
                    <!-- Article content will be loaded here -->
                </div>
            </div>
        </div>
    </div>

    <script>
        // Enhanced articles data with additional categories
        const articlesData = [{
            id: 1,
            title: "Memahami Kecemasan: Dari Normal hingga Berlebihan",
            excerpt: "Kecemasan adalah respons alami tubuh terhadap stres. Namun, kapan kecemasan menjadi masalah yang perlu ditangani?",
            category: "kecemasan",
            tags: ["Kecemasan", "Psikologi"],
            readTime: "5 menit",
            image: "linear-gradient(135deg, #667eea 0%, #764ba2 100%)",
            content: "Kecemasan adalah emosi yang sangat manusiawi dan normal. Semua orang pernah merasakan cemas dalam berbagai situasi. Namun, ketika kecemasan mulai mengganggu aktivitas sehari-hari, penting untuk memahami perbedaannya dengan kecemasan yang normal...",
            author: "Dr. Sarah Mental",
            date: "22 Agustus 2025"
        },
        {
            id: 2,
            title: "Teknik Pernapasan 4-7-8 untuk Menenangkan Pikiran",
            excerpt: "Pelajari teknik pernapasan sederhana yang dapat membantu mengurangi stres dan kecemasan dalam hitungan menit.",
            category: "mindfulness",
            tags: ["Mindfulness", "Relaksasi"],
            readTime: "3 menit",
            image: "linear-gradient(135deg, #f093fb 0%, #f5576c 100%)",
            content: "Teknik pernapasan 4-7-8 adalah salah satu metode relaksasi yang paling efektif dan mudah dipelajari. Dikembangkan berdasarkan pranayama yoga kuno, teknik ini dapat membantu menenangkan sistem saraf dan mengurangi kecemasan...",
            author: "Prof. Mindful Heart",
            date: "21 Agustus 2025"
        },
        {
            id: 3,
            title: "Mengatasi Perfectionism yang Tidak Sehat",
            excerpt: "Perfectionism bisa menjadi motivator, tapi juga bisa menjadi sumber stres. Bagaimana cara menyeimbangkannya?",
            category: "stres",
            tags: ["Perfectionism", "Stres"],
            readTime: "7 menit",
            image: "linear-gradient(135deg, #a8edea 0%, #fed6e3 100%)",
            content: "Perfectionism adalah pedang bermata dua. Di satu sisi, ia dapat mendorong kita untuk mencapai standar tinggi dan mencapai kesuksesan. Di sisi lain, perfectionism yang berlebihan dapat menyebabkan stres, kecemasan, dan bahkan depresi...",
            author: "Psikolog Seriva",
            date: "20 Agustus 2025"
        },
        {
            id: 4,
            title: "Membangun Rutinitas Self-Care yang Berkelanjutan",
            excerpt: "Self-care bukan hanya tentang spa dan liburan. Pelajari cara membangun rutinitas perawatan diri yang realistis.",
            category: "self-care",
            tags: ["Self-Care", "Rutinitas"],
            readTime: "6 menit",
            image: "linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%)",
            content: "Self-care sering kali disalahpahami sebagai kemewahan atau kegiatan mahal. Padahal, self-care sejati adalah tentang memperhatikan kebutuhan fisik, mental, dan emosional kita secara konsisten. Ini bukan tentang sesekali pergi ke spa...",
            author: "Tim Edukasi Seriva",
            date: "19 Agustus 2025"
        },
        {
            id: 5,
            title: "Mengenal Tanda-tanda Depresi pada Remaja",
            excerpt: "Depresi pada remaja sering kali tersamar sebagai 'fase'. Kenali tanda-tandanya untuk memberikan bantuan yang tepat.",
            category: "depresi",
            tags: ["Depresi", "Remaja"],
            readTime: "8 menit",
            image: "linear-gradient(135deg, #a18cd1 0%, #fbc2eb 100%)",
            content: "Masa remaja adalah periode transisi yang penuh dengan perubahan fisik, emosional, dan sosial. Karena itu, kadang sulit membedakan antara mood swing normal remaja dengan tanda-tanda depresi yang serius...",
            author: "Dr. Teen Psych",
            date: "18 Agustus 2025"
        },
        {
            id: 6,
            title: "Digital Detox: Menyeimbangkan Teknologi dan Kesehatan Mental",
            excerpt: "Teknologi memudahkan hidup kita, tapi apakah kita terlalu bergantung? Pelajari cara melakukan digital detox yang sehat.",
            category: "koping",
            tags: ["Digital Detox", "Keseimbangan"],
            readTime: "5 menit",
            image: "linear-gradient(135deg, #89f7fe 0%, #66a6ff 100%)",
            content: "Di era digital ini, kita hampir tidak pernah lepas dari gadget. Smartphone, laptop, dan tablet telah menjadi bagian integral dari kehidupan sehari-hari. Namun, penggunaan yang berlebihan dapat berdampak negatif pada kesehatan mental...",
            author: "Wellness Coach",
            date: "17 Agustus 2025"
        },
        {
            id: 7,
            title: "Mengenal Resiliensi: Kekuatan Mental untuk Bangkit dari Kesulitan",
            excerpt: "Resiliensi adalah kemampuan untuk beradaptasi dan pulih dari kesulitan. Pelajari cara mengembangkannya.",
            category: "resiliensi",
            tags: ["Resiliensi", "Kekuatan Mental"],
            readTime: "6 menit",
            image: "linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)",
            content: "Resiliensi adalah kemampuan psikologis untuk beradaptasi dengan situasi sulit dan bangkit dari pengalaman negatif. Ini bukan berarti tidak merasakan sakit atau kesedihan, tetapi kemampuan untuk pulih dan tumbuh dari pengalaman tersebut...",
            author: "Dr. Resilience",
            date: "16 Agustus 2025"
        },
        {
            id: 8,
            title: "Seni Komunikasi yang Sehat dalam Hubungan",
            excerpt: "Komunikasi yang efektif adalah kunci hubungan yang sehat. Temukan cara berkomunikasi yang membangun.",
            category: "komunikasi",
            tags: ["Komunikasi", "Hubungan"],
            readTime: "7 menit",
            image: "linear-gradient(135deg, #fa709a 0%, #fee140 100%)",
            content: "Komunikasi yang sehat adalah fondasi dari setiap hubungan yang bermakna, baik dengan pasangan, keluarga, maupun teman. Sayangnya, banyak dari kita tidak pernah belajar cara berkomunikasi dengan efektif...",
            author: "Relationship Expert",
            date: "15 Agustus 2025"
        },
        {
            id: 9,
            title: "Pentingnya Tidur Berkualitas untuk Kesehatan Mental",
            excerpt: "Tidur yang cukup dan berkualitas berdampak signifikan pada kesehatan mental. Pelajari cara meningkatkan kualitas tidur.",
            category: "tidur sehat",
            tags: ["Tidur", "Kesehatan"],
            readTime: "5 menit",
            image: "linear-gradient(135deg, #a8edea 0%, #fed6e3 100%)",
            content: "Tidur bukan hanya sekadar istirahat fisik, tetapi juga proses pemulihan mental yang penting. Kurang tidur dapat mempengaruhi suasana hati, kemampuan berpikir, dan bahkan meningkatkan risiko masalah kesehatan mental...",
            author: "Sleep Specialist",
            date: "14 Agustus 2025"
        },
        {
            id: 10,
            title: "Strategi Coping Sehat untuk Menghadapi Tantangan Hidup",
            excerpt: "Setiap orang memiliki cara berbeda untuk menghadapi stres. Temukan strategi coping yang tepat untuk Anda.",
            category: "koping",
            tags: ["Coping", "Stres Management"],
            readTime: "6 menit",
            image: "linear-gradient(135deg, #ff9a9e 0%, #fad0c4 100%)",
            content: "Coping adalah cara kita menangani stres, tantangan, atau situasi sulit dalam hidup. Ada berbagai strategi coping, mulai dari yang sehat hingga yang tidak sehat. Penting untuk mengidentifikasi dan mengembangkan strategi yang positif...",
            author: "Wellness Coach",
            date: "13 Agustus 2025"
        },
        {
            id: 11,
            title: "Membangun Komunikasi Asertif dalam Kehidupan Sehari-hari",
            excerpt: "Komunikasi asertif membantu mengekspresikan kebutuhan tanpa menyakiti orang lain. Pelajari tekniknya di sini.",
            category: "komunikasi",
            tags: ["Komunikasi", "Asertif"],
            readTime: "5 menit",
            image: "linear-gradient(135deg, #43e97b 0%, #38f9d7 100%)",
            content: "Komunikasi asertif adalah kemampuan untuk mengekspresikan perasaan, kebutuhan, dan pendapat dengan jelas dan tegas, namun tetap menghormati hak orang lain. Ini adalah keseimbangan antara pasif dan agresif...",
            author: "Communication Coach",
            date: "12 Agustus 2025"
        },
        {
            id: 12,
            title: "Mengenal Sleep Hygiene: Kunci Tidur Berkualitas",
            excerpt: "Sleep hygiene adalah praktik dan kebiasaan yang membantu tidur berkualitas. Temukan tips praktisnya.",
            category: "tidur sehat",
            tags: ["Sleep Hygiene", "Kualitas Tidur"],
            readTime: "4 menit",
            image: "linear-gradient(135deg, #667eea 0%, #764ba2 100%)",
            content: "Sleep hygiene merujuk pada serangkaian praktik dan kebiasaan yang dirancang untuk mempromosikan tidur yang berkualitas secara konsisten. Praktik ini meliputi rutinitas sebelum tidur, lingkungan tidur, dan gaya hidup...",
            author: "Dr. Sleep Well",
            date: "11 Agustus 2025"
        }
        ];



        // Knowledge cloud topics
        const knowledgeTopics = [{
            text: "Kecemasan",
            icon: "💭",
            position: {
                top: "15%",
                left: "20%"
            }
        },
        {
            text: "Depresi",
            icon: "🌧️",
            position: {
                top: "10%",
                right: "25%"
            }
        },
        {
            text: "Stres",
            icon: "⚡",
            position: {
                top: "30%",
                left: "10%"
            }
        },
        {
            text: "Mindfulness",
            icon: "🧘",
            position: {
                top: "25%",
                right: "15%"
            }
        },
        {
            text: "Self-Care",
            icon: "🌱",
            position: {
                top: "45%",
                left: "20%"
            }
        },
        {
            text: "Resiliensi",
            icon: "💪",
            position: {
                top: "40%",
                right: "20%"
            }
        },
        {
            text: "Komunikasi",
            icon: "💬",
            position: {
                top: "65%",
                left: "15%"
            }
        },
        {
            text: "Tidur Sehat",
            icon: "😴",
            position: {
                top: "60%",
                right: "15%"
            }
        },
        {
            text: "Koping",
            icon: "🎯",
            position: {
                top: "75%",
                left: "30%"
            }
        }
        ];

        // Initialize page
        document.addEventListener('DOMContentLoaded', () => {
            generateKnowledgeCloud();
            displayArticles(articlesData);
            setupEventListeners();
            updateReadingProgress();
            setupScrollAnimations();
        });

             // Generate knowledge cloud
             function generateKnowledgeCloud() {
            const cloudContainer = document.getElementById('knowledge-cloud');
            // Add cloud items
            knowledgeTopics.forEach((topic, index) => {
                const cloudEl = document.createElement('div');
                cloudEl.className = 'cloud-item floating';
                cloudEl.style.animationDelay = `${index * 0.3}s`;
                // Position the cloud item
                Object.keys(topic.position).forEach(key => {
                    cloudEl.style[key] = topic.position[key];
                });
                cloudEl.innerHTML = `
                <div class="text-center">
                    <div class="text-lg mb-1">${topic.icon}</div>
                    <div class="text-xs font-medium">${topic.text}</div>
                </div>
            `;
                cloudEl.addEventListener('click', () => {
                    filterArticlesByCategory(topic.text.toLowerCase());
                    showSuccessMessage(`Menampilkan artikel tentang ${topic.text}`);
                });
                cloudContainer.appendChild(cloudEl);
            });
            // Sembunyikan semua awan saat pertama kali
            const cloudItems = document.querySelectorAll('.cloud-item');
            cloudItems.forEach(item => {
                item.style.opacity = '0';
                item.style.transform = 'translateY(20px)';
            });
        }

                // Show all clouds when sun is clicked
                function showAllClouds() {
            const cloudItems = document.querySelectorAll('.cloud-item');
            cloudItems.forEach((item, index) => {
                setTimeout(() => {
                    item.style.opacity = '1';
                    item.style.transform = 'translateY(0)';
                }, index * 100); // Delay 100ms per item untuk efek animasi
            });
        }

        // Show all articles
        function showAllArticles() {
            displayArticles(articlesData);
            document.getElementById('articles-title').textContent = 'Semua Artikel';
            showSuccessMessage('Menampilkan semua artikel');
        }

        // Display articles
        function displayArticles(articles) {
            const articleGrid = document.getElementById('article-grid');
            articleGrid.innerHTML = '';

            if (articles.length === 0) {
                articleGrid.innerHTML = `
                <div class="col-span-full text-center py-12">
                    <i class="fas fa-search text-6xl text-gray-300 mb-4"></i>
                    <p class="text-gray-500 text-lg">Tidak ada artikel yang ditemukan untuk kategori ini</p>
                    <button onclick="showAllArticles()" class="btn-primary text-white px-4 py-2 rounded-lg mt-4 btn-hover-effect">
                        Kembali ke Semua Artikel
                    </button>
                </div>
            `;
                return;
            }

            articles.forEach((article, index) => {
                const articleEl = document.createElement('div');
                articleEl.className = 'article-card';
                articleEl.style.animationDelay = `${index * 0.1}s`;

                const tagColors = {
                    'Kecemasan': 'bg-yellow-100 text-yellow-800',
                    'Depresi': 'bg-blue-100 text-blue-800',
                    'Stres': 'bg-red-100 text-red-800',
                    'Mindfulness': 'bg-green-100 text-green-800',
                    'Self-care': 'bg-purple-100 text-purple-800',
                    'Self-Care': 'bg-purple-100 text-purple-800',
                    'Psikologi': 'bg-indigo-100 text-indigo-800',
                    'Relaksasi': 'bg-teal-100 text-teal-800',
                    'Perfectionism': 'bg-pink-100 text-pink-800',
                    'Rutinitas': 'bg-orange-100 text-orange-800',
                    'Remaja': 'bg-cyan-100 text-cyan-800',
                    'Digital Detox': 'bg-gray-100 text-gray-800',
                    'Keseimbangan': 'bg-emerald-100 text-emerald-800',
                    'Resiliensi': 'bg-amber-100 text-amber-800',
                    'Kekuatan Mental': 'bg-lime-100 text-lime-800',
                    'Komunikasi': 'bg-fuchsia-100 text-fuchsia-800',
                    'Hubungan': 'bg-rose-100 text-rose-800',
                    'Tidur': 'bg-violet-100 text-violet-800',
                    'Kesehatan': 'bg-sky-100 text-sky-800',
                    'Perawatan Diri': 'bg-emerald-100 text-emerald-800',
                    'Coping': 'bg-indigo-100 text-indigo-800',
                    'Stres Management': 'bg-red-100 text-red-800',
                    'Asertif': 'bg-green-100 text-green-800',
                    'Sleep Hygiene': 'bg-purple-100 text-purple-800',
                    'Kualitas Tidur': 'bg-blue-100 text-blue-800'
                };

                articleEl.innerHTML = `
                <div class="article-image" style="background: ${article.image}"></div>
                <div class="article-content">
                    <div class="mb-3">
                        ${article.tags.map(tag =>
                    `<span class="article-tag ${tagColors[tag] || 'bg-gray-100 text-gray-800'}">${tag}</span>`
                ).join(' ')}
                    </div>
                    <h4 class="article-title">${article.title}</h4>
                    <p class="article-excerpt">${article.excerpt}</p>
                    <div class="article-meta">
                        <span><i class="fas fa-clock mr-1"></i>${article.readTime}</span>
                        <button class="btn-primary text-white px-3 py-1 rounded text-xs btn-hover-effect" onclick="openArticle(${article.id})">
                            Baca Selengkapnya
                        </button>
                    </div>
                </div>
            `;

                articleGrid.appendChild(articleEl);
            });

            // Re-trigger scroll animations for new articles
            setTimeout(() => {
                const articleCards = document.querySelectorAll('.article-card');
                articleCards.forEach(card => {
                    card.classList.add('animate');
                });
            }, 100);
        }

        // Setup event listeners
        function setupEventListeners() {
            // Mobile menu functionality
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');
            const hamburger = document.querySelector('.hamburger');

            mobileMenuButton.addEventListener('click', () => {
                mobileMenu.classList.toggle('open');
                hamburger.classList.toggle('active');
            });

            // Close mobile menu when clicking outside
            document.addEventListener('click', (e) => {
                if (!mobileMenu.contains(e.target) && !mobileMenuButton.contains(e.target)) {
                    mobileMenu.classList.remove('open');
                    hamburger.classList.remove('active');
                }
            });

            // User dropdown functionality (desktop)
            const userMenuButton = document.getElementById('user-menu-button');
            const userDropdown = document.getElementById('user-dropdown');

            if (userMenuButton && userDropdown) {
                userMenuButton.addEventListener('click', (e) => {
                    e.stopPropagation();
                    userDropdown.classList.toggle('hidden');
                });
            }

            // Mobile user dropdown functionality
            const mobileUserMenuButton = document.getElementById('mobile-user-menu-button');
            const mobileUserDropdown = document.getElementById('mobile-user-dropdown');

            if (mobileUserMenuButton && mobileUserDropdown) {
                mobileUserMenuButton.addEventListener('click', (e) => {
                    e.stopPropagation();
                    mobileUserDropdown.classList.toggle('hidden');
                });
            }

            // Close dropdowns when clicking outside
            document.addEventListener('click', (e) => {
                if (userDropdown && !userDropdown.contains(e.target) && !userMenuButton.contains(e.target)) {
                    userDropdown.classList.add('hidden');
                }

                if (mobileUserDropdown && !mobileUserDropdown.contains(e.target) && !mobileUserMenuButton.contains(e.target)) {
                    mobileUserDropdown.classList.add('hidden');
                }
            });

            // Article modal close functionality
            const closeArticleModal = document.getElementById('close-article-modal');
            const articleModal = document.getElementById('article-modal');

            closeArticleModal.addEventListener('click', () => {
                articleModal.style.display = 'none';
            });

            articleModal.addEventListener('click', (e) => {
                if (e.target === articleModal) {
                    articleModal.style.display = 'none';
                }
            });
        }

        // Filter articles by category
        function filterArticlesByCategory(category) {
            const categoryMap = {
                'kecemasan': 'kecemasan',
                'depresi': 'depresi',
                'stres': 'stres',
                'mindfulness': 'mindfulness',
                'self-care': 'self-care',
                'resiliensi': 'resiliensi',
                'komunikasi': 'komunikasi',
                'tidur sehat': 'tidur sehat',
                'koping': 'koping'
            };

            const mappedCategory = categoryMap[category] || category;

            const filteredArticles = articlesData.filter(article =>
                article.category === mappedCategory ||
                article.tags.some(tag => tag.toLowerCase().includes(category))
            );

            displayArticles(filteredArticles);

            // Update title based on category
            const categoryTitles = {
                'kecemasan': 'Artikel tentang Kecemasan',
                'depresi': 'Artikel tentang Depresi',
                'stres': 'Artikel tentang Stres',
                'mindfulness': 'Artikel tentang Mindfulness',
                'self-care': 'Artikel tentang Self-Care',
                'resiliensi': 'Artikel tentang Resiliensi',
                'komunikasi': 'Artikel tentang Komunikasi',
                'tidur sehat': 'Artikel tentang Tidur Sehat',
                'koping': 'Artikel tentang Strategi Koping'
            };

            document.getElementById('articles-title').textContent =
                categoryTitles[mappedCategory] || `Artikel tentang ${category.charAt(0).toUpperCase() + category.slice(1)}`;
        }

        // Open article in modal
        function openArticle(articleId) {
            const article = articlesData.find(a => a.id === articleId);
            if (!article) return;

            const modal = document.getElementById('article-modal');
            const title = document.getElementById('article-modal-title');
            const content = document.getElementById('article-modal-content');

            title.textContent = article.title;

            const tagColors = {
                'Kecemasan': 'bg-yellow-100 text-yellow-800',
                'Depresi': 'bg-blue-100 text-blue-800',
                'Stres': 'bg-red-100 text-red-800',
                'Mindfulness': 'bg-green-100 text-green-800',
                'Self-care': 'bg-purple-100 text-purple-800',
                'Self-Care': 'bg-purple-100 text-purple-800',
                'Psikologi': 'bg-indigo-100 text-indigo-800',
                'Relaksasi': 'bg-teal-100 text-teal-800',
                'Perfectionism': 'bg-pink-100 text-pink-800',
                'Rutinitas': 'bg-orange-100 text-orange-800',
                'Remaja': 'bg-cyan-100 text-cyan-800',
                'Digital Detox': 'bg-gray-100 text-gray-800',
                'Keseimbangan': 'bg-emerald-100 text-emerald-800',
                'Resiliensi': 'bg-amber-100 text-amber-800',
                'Kekuatan Mental': 'bg-lime-100 text-lime-800',
                'Komunikasi': 'bg-fuchsia-100 text-fuchsia-800',
                'Hubungan': 'bg-rose-100 text-rose-800',
                'Tidur': 'bg-violet-100 text-violet-800',
                'Kesehatan': 'bg-sky-100 text-sky-800',
                'Perawatan Diri': 'bg-emerald-100 text-emerald-800',
                'Coping': 'bg-indigo-100 text-indigo-800',
                'Stres Management': 'bg-red-100 text-red-800',
                'Asertif': 'bg-green-100 text-green-800',
                'Sleep Hygiene': 'bg-purple-100 text-purple-800',
                'Kualitas Tidur': 'bg-blue-100 text-blue-800'
            };

            content.innerHTML = `
            <div class="mb-4">
                <div class="article-image rounded-lg mb-4" style="background: ${article.image}; height: 200px;"></div>
                <div class="flex justify-between items-center text-sm text-gray-500 mb-4">
                    <span><i class="fas fa-user mr-1"></i>${article.author}</span>
                    <span><i class="fas fa-calendar mr-1"></i>${article.date}</span>
                    <span><i class="fas fa-clock mr-1"></i>${article.readTime}</span>
                </div>
                <div class="mb-4">
                    ${article.tags.map(tag =>
                `<span class="article-tag ${tagColors[tag] || 'bg-gray-100 text-gray-800'} mr-2">${tag}</span>`
            ).join('')}
                </div>
            </div>
            <div class="prose max-w-none">
                <p class="text-gray-700 leading-relaxed mb-4">${article.content}</p>

                <h4 class="text-lg font-semibold text-[#2D2D4C] mb-3">Poin-Poin Penting:</h4>
                <ul class="list-disc list-inside text-gray-700 leading-relaxed mb-4 space-y-2">
                    <li>Pemahaman mendalam tentang topik ini sangat penting untuk kesehatan mental</li>
                    <li>Praktik konsisten akan memberikan hasil yang lebih optimal</li>
                    <li>Jangan ragu untuk berkonsultasi dengan profesional jika diperlukan</li>
                    <li>Setiap individu memiliki pengalaman yang unik dan valid</li>
                </ul>

                <h4 class="text-lg font-semibold text-[#2D2D4C] mb-3">Tips Praktis:</h4>
                <p class="text-gray-700 leading-relaxed mb-4">
                    Mulailah dengan langkah kecil dan konsisten. Kesehatan mental adalah perjalanan, bukan tujuan akhir.
                    Berikan waktu untuk diri sendiri untuk memproses dan memahami setiap informasi yang Anda pelajari.
                </p>

                <div class="bg-blue-50 border-l-4 border-blue-400 p-4 my-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-info-circle text-blue-400"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-blue-700">
                                <strong>Catatan:</strong> Artikel ini bersifat edukatif dan tidak menggantikan konsultasi profesional.
                                Jika Anda mengalami masalah kesehatan mental yang serius, segera hubungi tenaga profesional.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        `;

            modal.style.display = 'block';
        }

        // Update reading progress
        function updateReadingProgress() {
            window.addEventListener('scroll', () => {
                const scrolled = window.pageYOffset;
                const maxHeight = document.body.scrollHeight - window.innerHeight;
                const progress = (scrolled / maxHeight) * 100;

                document.getElementById('read-progress').style.transform = `scaleX(${progress / 100})`;
            });
        }

        // Setup scroll animations
        function setupScrollAnimations() {
            function isElementInViewport(el) {
                const rect = el.getBoundingClientRect();
                return (
                    rect.top <= (window.innerHeight || document.documentElement.clientHeight) * 0.8 &&
                    rect.bottom >= 0
                );
            }

            function handleScrollAnimations() {
                // Animation for articles
                const articleCards = document.querySelectorAll('.article-card');
                articleCards.forEach(card => {
                    if (isElementInViewport(card)) {
                        card.classList.add('animate');
                    }
                });

                // Animation for learning path
                const pathItems = document.querySelectorAll('.path-item');
                const pathLine = document.querySelector('.path-line');

                if (pathLine && isElementInViewport(pathLine)) {
                    pathLine.classList.add('animate');

                    pathItems.forEach((item, index) => {
                        setTimeout(() => {
                            if (isElementInViewport(item)) {
                                item.classList.add('animate');
                            }
                        }, index * 300);
                    });
                }
            }

            window.addEventListener('scroll', handleScrollAnimations);
            window.addEventListener('load', handleScrollAnimations);
            setTimeout(handleScrollAnimations, 500);
        }

        // Success message functionality
        function showSuccessMessage(message) {
            const popup = document.getElementById('success-popup');
            const successText = document.getElementById('success-text');

            successText.textContent = message;

            popup.classList.remove('opacity-0', '-translate-y-4');
            popup.classList.add('opacity-100', 'translate-y-0');

            setTimeout(() => {
                popup.classList.remove('opacity-100', 'translate-y-0');
                popup.classList.add('opacity-0', '-translate-y-4');
            }, 3000);
        }

        // Educational reminders
        const educationalReminders = [
            "Pengetahuan adalah kekuatan untuk menyembuhkan diri sendiri.",
            "Setiap artikel yang kamu baca adalah investasi untuk kesehatan mentalmu.",
            "Belajar tentang kesehatan mental membantu kamu memahami diri sendiri lebih baik.",
            "Pengetahuan yang kamu peroleh hari ini bisa membantu orang lain di masa depan.",
            "Tidak ada pertanyaan yang bodoh dalam perjalanan belajar kesehatan mental.",
            "Setiap langkah kecil dalam belajar adalah kemajuan yang berarti.",
            "Kesehatan mental adalah marathon, bukan sprint. Belajarlah dengan sabar."
        ];

        // Show educational reminder
        function showEducationalReminder() {
            const popup = document.getElementById('reminder-popup');
            const motivationText = document.getElementById('motivation-text');

            const randomReminder = educationalReminders[Math.floor(Math.random() * educationalReminders.length)];
            motivationText.textContent = randomReminder;

            popup.classList.remove('opacity-0', '-translate-y-4');
            popup.classList.add('opacity-100', 'translate-y-0');

            setTimeout(() => {
                popup.classList.remove('opacity-100', 'translate-y-0');
                popup.classList.add('opacity-0', '-translate-y-4');
            }, 5000);
        }

        // Show reminder after 3 seconds
        setTimeout(showEducationalReminder, 3000);

        // Show reminder every 2 minutes while user is active
        setInterval(() => {
            if (!document.hidden) {
                showEducationalReminder();
            }
        }, 120000); // 2 minutes

        // Interactive background elements on mouse move
        document.addEventListener('mousemove', function (e) {
            const floatingElements = document.querySelectorAll('.bg-element');
            const x = e.clientX / window.innerWidth;
            const y = e.clientY / window.innerHeight;

            floatingElements.forEach((element, index) => {
                const speed = (index + 1) * 5;
                element.style.transform = `translate(${x * speed - speed / 2}px, ${y * speed - speed / 2}px)`;
            });
        });

        // Add keyboard navigation for accessibility
        document.addEventListener('keydown', function (e) {
            // Close modal with Escape key
            if (e.key === 'Escape') {
                const modal = document.getElementById('article-modal');
                if (modal.style.display === 'block') {
                    modal.style.display = 'none';
                }

                // Close dropdowns
                document.getElementById('user-dropdown')?.classList.add('hidden');
                document.getElementById('mobile-user-dropdown')?.classList.add('hidden');
            }
        });

        // Add smooth scrolling for better UX
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Performance optimization: Debounced scroll handler
        function debounce(func, wait) {
            let timeout;
            return function executedFunction(...args) {
                const later = () => {
                    clearTimeout(timeout);
                    func(...args);
                };
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
            };
        }

        // Apply debouncing to scroll-heavy functions
        const debouncedScrollHandler = debounce(function () {
            updateReadingProgress();
        }, 10);

        window.addEventListener('scroll', debouncedScrollHandler);

        // Add loading state for better UX
        window.addEventListener('load', function () {
            document.body.classList.add('loaded');
            setTimeout(() => {
                showEducationalReminder();
            }, 1000);
        });

        // Add error handling for images
        document.addEventListener('error', function (e) {
            if (e.target.tagName === 'IMG') {
                e.target.src = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNTAiIGhlaWdodD0iNTAiIHZpZXdCb3g9IjAgMCA1MCA1MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjUwIiBoZWlnaHQ9IjUwIiBmaWxsPSIjRjNGNEY2Ii8+CjxwYXRoIGQ9Ik0yNSAzNUMzMC41MjI4IDM1IDM1IDMwLjUyMjggMzUgMjVDMzUgMTkuNDc3MiAzMC41MjI4IDE1IDI1IDE1QzE5LjQ3NzIgMTUgMTUgMTkuNDc3MiAxNSAyNUMxNSAzMC41MjI4IDE5LjQ3NzIgMzUgMjUgMzVaIiBzdHJva2U9IiM5Q0EzQUYiIHN0cm9rZS13aWR0aD0iMiIvPgo8L3N2Zz4K';
            }
        }, true);

    </script>
</body>

</html><?php /**PATH C:\xampp\htdocs\seriva\resources\views/edukasi/index.blade.php ENDPATH**/ ?>