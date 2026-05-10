<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Safety Control System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #f8f9fa;
            color: #1f2937;
            overflow-x: hidden;
            position: relative;
        }

        /* Subtle Pattern Background */
        .bg-animation {
            position: fixed;
            inset: 0;
            z-index: 0;
            overflow: hidden;
            background:
                linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        }

        .bg-animation::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background-image:
                radial-gradient(circle at 20% 20%, rgba(102, 126, 234, 0.03) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(239, 68, 68, 0.03) 0%, transparent 50%),
                radial-gradient(circle at 40% 60%, rgba(34, 197, 94, 0.03) 0%, transparent 50%);
        }

        .bg-animation::after {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                repeating-linear-gradient(45deg, transparent, transparent 50px, rgba(0, 0, 0, 0.01) 50px, rgba(0, 0, 0, 0.01) 51px);
        }

        .container {
            display: flex;
            min-height: 100vh;
            position: relative;
            z-index: 1;
        }

        /* Enhanced Sidebar */
        .sidebar {
            width: 280px;
            min-width: 280px;
            background: #ffffff;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1000;
            box-shadow: 2px 0 20px rgba(0, 0, 0, 0.08);
            border-right: 1px solid #e5e7eb;
            display: flex;
            flex-direction: column;
        }

        .sidebar::-webkit-scrollbar {
            width: 8px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: #f3f4f6;
            border-radius: 4px;
            margin: 10px 0;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 4px;
            transition: all 0.3s ease;
        }

        .sidebar::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #5568d3, #6339a1);
        }

        /* Sidebar Footer */
        .sidebar-footer {
            padding: 20px 15px 25px 15px;
            margin-top: auto;
            border-top: 2px solid #f3f4f6;
            background: linear-gradient(180deg, #fafbfc 0%, #ffffff 100%);
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            background: #ffffff;
            border-radius: 14px;
            margin-bottom: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 1px solid #e5e7eb;
        }

        .user-profile:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transform: translateY(-2px);
        }

        .user-avatar {
            width: 44px;
            height: 44px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }

        .user-info {
            flex: 1;
        }

        .user-info h4 {
            font-size: 14px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 2px;
        }

        .user-info p {
            font-size: 12px;
            color: #6b7280;
        }

        .user-dropdown {
            width: 32px;
            height: 32px;
            background: #f3f4f6;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .user-profile:hover .user-dropdown {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
            transform: rotate(180deg);
        }

        .sidebar-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 15px;
        }

        .sidebar-stat-item {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
        }

        .sidebar-stat-item:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transform: translateY(-2px);
        }

        .sidebar-stat-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .sidebar-stat-info {
            display: flex;
            flex-direction: column;
        }

        .sidebar-stat-value {
            font-size: 16px;
            font-weight: 700;
            color: #1f2937;
            line-height: 1;
        }

        .sidebar-stat-label {
            font-size: 11px;
            color: #6b7280;
            margin-top: 2px;
        }

        .sidebar-help-btn {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }

        .sidebar-help-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }

        .help-icon {
            font-size: 18px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 30px 25px;
            margin-bottom: 20px;
            border-bottom: 2px solid #f3f4f6;
            position: relative;
        }

        .logo::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 25px;
            width: 60px;
            height: 2px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            border-radius: 2px;
        }

        .logo-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.35);
            animation: pulse 3s ease-in-out infinite;
            position: relative;
        }

        .logo-icon::before {
            content: '🛡️';
            font-size: 28px;
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.2));
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }
        }

        .logo-text h2 {
            color: #1f2937;
            font-size: 20px;
            font-weight: 700;
        }

        .logo-text p {
            color: #6b7280;
            font-size: 12px;
        }

        .nav-menu {
            list-style: none;
            padding: 0 15px 30px 15px;
            flex: 1;
        }

        .nav-item {
            margin-bottom: 6px;
        }

        .nav-item:not(:last-child) {
            position: relative;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 14px 18px;
            color: #6b7280;
            text-decoration: none;
            border-radius: 14px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            font-weight: 500;
        }

        .nav-link::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 4px;
            background: linear-gradient(180deg, #667eea 0%, #764ba2 100%);
            transform: scaleY(0);
            transition: transform 0.3s ease;
            border-radius: 0 4px 4px 0;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(135deg, rgba(102, 126, 234, 0.05), rgba(118, 75, 162, 0.05));
            opacity: 0;
            transition: opacity 0.3s ease;
            border-radius: 14px;
        }

        .nav-link:hover {
            background: #f9fafb;
            color: #667eea;
            transform: translateX(8px);
        }

        .nav-link:hover::after {
            opacity: 1;
        }

        .nav-link.active {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
            color: #667eea;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.15);
        }

        .nav-link.active::before {
            transform: scaleY(1);
        }

        .nav-link.active::after {
            opacity: 1;
        }

        .nav-icon {
            font-size: 24px;
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: #f3f4f6;
            transition: all 0.3s ease;
        }

        .nav-link:hover .nav-icon {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.15), rgba(118, 75, 162, 0.15));
            transform: scale(1.1) rotate(-5deg);
        }

        .nav-link.active .nav-icon {
            background: linear-gradient(135deg, #667eea, #764ba2);
            filter: drop-shadow(0 4px 12px rgba(102, 126, 234, 0.4));
            transform: scale(1.05);
        }

        /* Main Content */
        .main-content {
            margin-left: 280px;
            padding: 30px;
            width: calc(100% - 280px);
            min-height: 100vh;
        }

        /* Enhanced Header */
        .header {
            background: #ffffff;
            padding: 35px;
            border-radius: 24px;
            margin-bottom: 30px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            overflow: hidden;
            border: 1px solid #e5e7eb;
        }

        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2, #f093fb);
            animation: shimmer 3s ease-in-out infinite;
        }

        @keyframes shimmer {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.5;
            }
        }

        .header-title h1 {
            font-size: 36px;
            font-weight: 800;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 8px;
        }

        .header-title p {
            color: #6b7280;
            font-size: 15px;
        }

        .header-actions {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .search-box {
            position: relative;
        }

        .search-box input {
            background: #f3f4f6;
            border: 2px solid transparent;
            border-radius: 14px;
            padding: 12px 20px 12px 45px;
            color: #1f2937;
            width: 280px;
            transition: all 0.3s ease;
            font-size: 14px;
        }

        .search-box input:focus {
            outline: none;
            border-color: #667eea;
            background: #ffffff;
            box-shadow: 0 4px 20px rgba(102, 126, 234, 0.2);
        }

        .search-box::before {
            content: '🔍';
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 18px;
        }

        .icon-btn {
            width: 48px;
            height: 48px;
            background: #f3f4f6;
            border: none;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 20px;
            position: relative;
        }

        .icon-btn:hover {
            background: linear-gradient(135deg, #667eea, #764ba2);
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
        }

        .icon-btn:hover::before {
            filter: brightness(0) invert(1);
        }

        .badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: linear-gradient(135deg, #ff6b6b, #ee5a6f);
            width: 22px;
            height: 22px;
            border-radius: 50%;
            font-size: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            border: 3px solid rgba(255, 255, 255, 0.95);
            animation: bounce 2s infinite;
        }

        @keyframes bounce {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.1);
            }
        }

        /* Enhanced Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 35px;
        }

        .stat-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 24px;
            padding: 32px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.04);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--card-gradient);
            transition: all 0.4s ease;
        }

        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.12);
            border-color: transparent;
        }

        .stat-card:hover::before {
            height: 6px;
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .stat-icon {
            width: 70px;
            height: 70px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            background: var(--icon-bg);
            box-shadow: var(--icon-shadow);
            animation: float-icon 3s ease-in-out infinite;
            position: relative;
        }

        .stat-icon::before {
            content: attr(data-icon);
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.15));
        }

        @keyframes float-icon {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-8px);
            }
        }

        .stat-content h3 {
            font-size: 22px;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 8px;
        }

        .stat-content p {
            color: #6b7280;
            font-size: 14px;
            font-weight: 500;
        }

        .stat-trend {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 8px 14px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            margin-top: 15px;
        }

        .stat-trend.up {
            background: rgba(34, 197, 94, 0.15);
            color: #16a34a;
        }

        .stat-trend.down {
            background: rgba(239, 68, 68, 0.15);
            color: #dc2626;
        }

        /* Enhanced Module Cards */
        .modules-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
            gap: 30px;
            margin-top: 30px;
        }

        .module-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 24px;
            padding: 32px;
            transition: all 0.4s ease;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.04);
        }

        .module-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.12);
            border-color: #d1d5db;
        }

        .module-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f3f4f6;
        }

        .module-title {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .module-title-icon {
            width: 60px;
            height: 60px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            background: var(--icon-bg);
            box-shadow: var(--icon-shadow);
            position: relative;
        }

        .module-title-icon::before {
            filter: drop-shadow(0 2px 6px rgba(0, 0, 0, 0.15));
        }

        .module-title h3 {
            font-size: 22px;
            font-weight: 700;
            color: #1f2937;
        }

        .module-title p {
            font-size: 13px;
            color: #6b7280;
            margin-top: 3px;
        }

        .btn {
            padding: 12px 24px;
            border-radius: 12px;
            border: none;
            cursor: pointer;
            font-weight: 700;
            font-size: 14px;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.5);
        }

        /* Certificate List */
        .certificate-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .certificate-item {
            background: #f9fafb;
            border: 2px solid transparent;
            border-radius: 16px;
            padding: 18px;
            display: flex;
            align-items: center;
            gap: 18px;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .certificate-item:hover {
            background: #ffffff;
            border-color: var(--border-color);
            transform: translateX(8px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        }

        .certificate-avatar {
            width: 64px;
            height: 64px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            font-weight: 700;
            background: var(--avatar-bg);
            color: white;
            box-shadow: 0 8px 20px var(--avatar-shadow);
            transition: all 0.3s ease;
        }

        .certificate-item:hover .certificate-avatar {
            transform: scale(1.1) rotate(5deg);
        }

        .certificate-info {
            flex: 1;
        }

        .certificate-info h4 {
            font-size: 16px;
            margin-bottom: 5px;
            font-weight: 600;
            color: #1f2937;
        }

        .certificate-info p {
            font-size: 13px;
            color: #6b7280;
        }

        .certificate-status {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 8px;
        }

        .status-badge {
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 700;
        }

        .status-badge.valid {
            background: rgba(34, 197, 94, 0.15);
            color: #16a34a;
        }

        .status-badge.expiring {
            background: rgba(234, 179, 8, 0.15);
            color: #ca8a04;
        }

        .status-badge.expired {
            background: rgba(239, 68, 68, 0.15);
            color: #dc2626;
        }

        .expiry-date {
            font-size: 12px;
            color: #9ca3af;
        }

        /* Quick Actions */
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 35px;
        }

        .action-card {
            background: #ffffff;
            border: 2px solid #e5e7eb;
            border-radius: 24px;
            padding: 35px 28px;
            text-align: center;
            cursor: pointer;
            transition: all 0.4s ease;
            text-decoration: none;
            color: #1f2937;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.04);
        }

        .action-card:hover {
            background: #ffffff;
            transform: translateY(-8px) scale(1.02);
            border-color: var(--hover-color);
            box-shadow: 0 16px 48px rgba(0, 0, 0, 0.14);
        }

        .action-icon {
            width: 76px;
            height: 76px;
            margin: 0 auto 18px;
            border-radius: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
            background: var(--icon-bg);
            box-shadow: var(--icon-shadow);
            transition: all 0.3s ease;
            position: relative;
        }

        .action-icon::before {
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.15));
        }

        .action-card:hover .action-icon {
            transform: scale(1.2) rotate(-5deg);
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.2);
        }

        .action-card h4 {
            font-size: 16px;
            margin-bottom: 6px;
            font-weight: 700;
        }

        .action-card p {
            font-size: 13px;
            color: #6b7280;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
                width: 100%;
            }

            .modules-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                gap: 20px;
                align-items: flex-start;
            }

            .search-box input {
                width: 100%;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <div class="bg-animation"></div>

    <div class="container">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="logo">
                <div class="logo-icon">🛡️</div>
                <div class="logo-text">
                    <h2>Safety Control</h2>
                    <p>Professional Edition</p>
                </div>
            </div>

            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="#" class="nav-link active">
                        <span class="nav-icon">📊</span>
                        <span>Home</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="nav-icon">👥</span>
                        <span>Personnel Certificates</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="nav-icon">🔧</span>
                        <span>Equipment Certificates</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="nav-icon">     
                      <img src="{{asset("assets/img/CRMicon.png")}}" width="40px" alt="" data-aos="fade-in">
</span>
                        <span>CRM</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="nav-icon">🔍</span>
                        <span>Clients</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="nav-icon">   
         <img src="{{asset("assets/img/orderquotationicon.png")}}" width="40px" alt="" data-aos="fade-in">
</span>
                        <span>Order Quotation</span>
                    </a>
                </li>
            </ul>

            <!-- Sidebar Footer -->
            <div class="sidebar-footer">
                <div class="user-profile">
                    <div class="user-avatar">
                        <span>👤</span>
                    </div>
                    <div class="user-info">
                        <h4>John Smith</h4>
                        <p>Safety Manager</p>
                    </div>
                    <div class="user-dropdown">
                        <span>⚙️</span>
                    </div>
                </div>

              

                <button class="sidebar-help-btn">
                    <span class="help-icon">💬</span>
                    <span>Need Help?</span>
                </button>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Header -->
            <header class="header">
                <div class="header-title">
                    <h1>Home</h1>
                    <p>Monitor and manage all safety certificates</p>
                </div>
                <div class="header-actions">
                    <div class="search-box">
                        <input type="text" placeholder="Search certificates...">
                    </div>
                    <div class="icon-btn">
                        🔔
                        <span class="badge">5</span>
                    </div>
                    <div class="icon-btn">👤</div>
                </div>
            </header>

            <!-- Stats Grid -->
            <div class="stats-grid">
                <div class="stat-card" style="--card-gradient: linear-gradient(135deg, #22c55e, #16a34a);  --icon-shadow: 0 8px 24px rgba(34, 197, 94, 0.4);">
                    <div class="stat-header">
                        <div class="stat-content">
                            <h3>CRM</h3>
                            <p>Valid Certificates</p>
                            <span class="stat-trend up">↑ 12% this month</span>
                        </div>
                        <div class="stat-icon">
                            <img src="{{asset("assets/img/CRMicon.png")}}" width="90px" alt="" data-aos="fade-in">
                        </div>
                    </div>
                </div>

                <div class="stat-card" style="--card-gradient: linear-gradient(135deg, #eab308, #ca8a04); --icon-bg: linear-gradient(135deg, #eab308, #ca8a04); --icon-shadow: 0 8px 24px rgba(234, 179, 8, 0.4);">
                    <div class="stat-header">
                        <div class="stat-content">
                            <h3>Clients</h3>
                            <p>Expiring Soon</p>
                            <span class="stat-trend down">⚠️ Action needed</span>
                        </div>
                        <div class="stat-icon">
                            <img src="{{asset("assets/img/clientsicon.png")}}" width="90px" alt="" data-aos="fade-in">
                        </div>
                    </div>
                </div>

                <div class="stat-card" style="--card-gradient: linear-gradient(135deg, #ef4444, #dc2626);  --icon-shadow: 0 8px 24px rgba(239, 68, 68, 0.4);">
                    <div class="stat-header">
                        <div class="stat-content">
                            <h3>Order Quotation</h3>
                            <p>Expired</p>
                            <span class="stat-trend down">↑ Immediate action</span>
                        </div>
                        <div class="stat-icon">
                            <img src="{{asset("assets/img/orderquotationicon.png")}}" width="90px" alt="" data-aos="fade-in">
                        </div>
                    </div>
                </div>


            </div>

            <!-- Certificate Modules -->
            <div class="modules-grid">
                <!-- Personnel Certificates -->
                <div class="module-card">
                    <div class="module-header">
                        <div class="module-title">
                            <div class="module-title-icon" style="background: linear-gradient(135deg, #3b82f6, #2563eb); --icon-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);">👥</div>
                            <div>
                                <h3>Personnel Certificates</h3>
                                <p>156 active personnel</p>
                            </div>
                        </div>
                        <button class="btn btn-primary" onclick="addPersonnel()">View</button>
                    </div>
                </div>

                <!-- Equipment Certificates -->
                <div class="module-card">
                    <div class="module-header">
                        <div class="module-title">
                            <div class="module-title-icon" style="background: linear-gradient(135deg, #8b5cf6, #7c3aed); --icon-shadow: 0 4px 15px rgba(139, 92, 246, 0.3);">🔧</div>
                            <div>
                                <h3>Equipment Certificates</h3>
                                <p>6 active equipment items</p>
                            </div>
                        </div>
                        <a class="btn btn-primary" href="{{route('equipments_certificates')  }}" onclick="addEquipment()">view</a>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>