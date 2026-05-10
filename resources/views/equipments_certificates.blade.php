<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AB Lifting</title>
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
            position: relative;
            z-index: 1;
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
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
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 3px;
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

        /* Certificate Type Cards */
        .certificate-types-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .certificate-type-card {
            background: #ffffff;
            border: 2px solid #e5e7eb;
            border-radius: 16px;
            padding: 25px;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .certificate-type-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            border-color: #c7d2fe;
            background: #f8fafc;
        }

        .certificate-type-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--card-accent);
            transform: scaleX(0);
            transition: transform 0.4s ease;
        }

        .certificate-type-card:hover::before {
            transform: scaleX(1);
        }

        .card-icon {
            width: 120px;
            height: 115px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin-bottom: 20px;
            color: #4f46e5;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.2);
        }

        .card-header h2 {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 10px;
            color: #1f2937;
        }

        .card-header p {
            color: #6b7280;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .card-stats {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
        }

        .stat-item {
            text-align: center;
        }

        .stat-value {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 4px;
            color: #1f2937;
        }

        .stat-label {
            font-size: 12px;
            color: #6b7280;
        }

        .card-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .btn-secondary {
            background: #f3f4f6;
            color: #4f46e5;
            border: 1px solid #e5e7eb;
            padding: 10px 18px;
            font-size: 13px;
        }

        .btn-secondary:hover {
            background: #e5e7eb;
        }

        /* Recent Activity Section */
        .recent-activity {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 1px solid #e5e7eb;
        }

        .section-header h3 {
            font-size: 18px;
            font-weight: 600;
        }

        .activity-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .activity-item {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 18px;
            background: #f8f9fa;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            transition: all 0.3s ease;
        }

        .activity-item:hover {
            background: #f9fafb;
            border-color: #c7d2fe;
            transform: translateX(5px);
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            background: linear-gradient(135deg, #e0e7ff, #c7d2fe);
            color: #4f46e5;
        }

        .activity-info {
            flex: 1;
        }

        .activity-details h4 {
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 4px;
            color: #1f2937;
        }

        .activity-details p {
            font-size: 12px;
            color: #6b7280;
        }

        .activity-time {
            margin-left: auto;
            font-size: 12px;
            color: #9ca3af;
            font-weight: 500;
        }

        .status-badge {
            padding: 6px 14px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-badge.valid {
            background: rgba(76, 175, 80, 0.15);
            color: #4CAF50;
        }

        .status-badge.expiring {
            background: rgba(255, 193, 7, 0.15);
            color: #FFC107;
        }

        .status-badge.expired {
            background: rgba(255, 87, 34, 0.15);
            color: #ff5722;
        }

        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .certificate-types-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                gap: 20px;
                align-items: flex-start;
            }

            .card-stats {
                flex-direction: column;
                gap: 15px;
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
                <div>
                    <img src="{{asset("assets/img/abllogo.png")}}" width="70px" height="50px" style="border-radius:20px; background: transparent;" alt="" data-aos="fade-in">

                </div>
                <div class="logo-text">
                    <h2>AB Lifting</h2>
                    <p>Professional Edition</p>
                </div>
            </div>

            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="nav-icon">📊</span>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="nav-icon">👥</span>
                        <span>Personnel Certificates</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link active">
                        <span class="nav-icon">⚙️</span>
                        <span>Equipment Certificates</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="nav-icon">🚨</span>
                        <span>Incidents</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="nav-icon">🔍</span>
                        <span>Inspections</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="nav-icon">📚</span>
                        <span>Training</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="nav-icon">📋</span>
                        <span>Reports</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="nav-icon">⚙️</span>
                        <span>Settings</span>
                    </a>
                </li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Header -->
            <header class="header">
                <div class="header-title">
                    <h1>Equipment Certificates</h1>
                    <p>Manage all equipment safety certifications and inspections</p>
                </div>
                <div class="header-actions">
                    <button class="btn btn-primary" onclick="addNewCertificate()">
                        + Add New Certificate
                    </button>
                </div>
            </header>

            <!-- Certificate Types Grid -->
            <div class="certificate-types-grid">
                <!-- Lifting Equipment -->
                <div class="certificate-type-card" style="--card-accent: linear-gradient(90deg, #ff5722, #ff8a50); --icon-bg: rgba(255, 87, 34, 0.15); --stat-color: #ff5722;">
                    <div class="card-icon">
                        <img src="{{asset("assets/img/slings.png")}}" width="70px" height="50px" style="border-radius:20px; background: transparent;" alt="" data-aos="fade-in">
                    </div>
                    <div class="card-header">
                        <h2>Slings </h2>
                        <p>Large stock of wire ropes are provides by Ab Lifting In different diameter and brands In high quallty conformed to International and local norms and Ab lifting have 1500 & 600 tons pistons and 150 ton test bed to press and manufacture speclal dlameters of wire ropes
                        </p>
                    </div>

                    <div class="card-actions">
                   <button class="btn btn-primary" >
                    <a href="{{route('certificate_equipment1d')  }}">
                        + Add New Certificate
                      </a>
                    </button>
                    </div>
                </div>

                <!-- Pressure Equipment -->
                <div class="certificate-type-card" style="--card-accent: linear-gradient(90deg, #ff5722, #ff8a50); --icon-bg: rgba(255, 87, 34, 0.15); --stat-color: #ff5722;">
                    <div class="card-icon">
                        <img src="{{asset("assets/img/webbing.png")}}" width="70px" height="50px" style="border-radius:20px; background: transparent;" alt="" data-aos="fade-in">

                    </div>
                    <div class="card-header">
                        <h2>Webbing and round slings </h2>
                        <p>Synthetic slings are the most popular slings amongst different Industrles.
                            Synthetic siings are lifting slings made of polyster and are a cost
                            effective and safe alternative to chaln or wire rope siings.
                            Flexible, lightwelght, safe, and easy to use.</p>
                    </div>

                    <div class="card-actions">
                      <button class="btn btn-primary" >
                    <a href="{{route('certificate_equipment1d')  }}">
                        + Add New Certificate
                      </a>
                    </button>
                    </div>
                </div>

                <div class="certificate-type-card" style="--card-accent: linear-gradient(90deg, #ff5722, #ff8a50); --icon-bg: rgba(255, 87, 34, 0.15); --stat-color: #ff5722;">
                    <div class="card-icon">
                        <img src="{{asset("assets/img/chain.png")}}" width="140px" height="115px" style="border-radius:20px; background: transparent;" alt="" data-aos="fade-in">

                    </div>
                    <div class="card-header">
                        <h2>Chain Sling </h2>
                        <p>Chain slings are a type of lifting sling that is commonly used in
                            various industries for lifting and moving heavy loads.
                            These slings are made of steel chains and are Know for their dyrability,
                            strength,and resistance to abrasion, cutting, and impact.
                        </p>
                    </div>

                    <div class="card-actions">
                      <button class="btn btn-primary" >
                    <a href="{{route('certificate_equipment1d')  }}">
                        + Add New Certificate
                      </a>
                    </button>
                    </div>
                </div>

                <!-- Electrical Equipment -->
                <div class="certificate-type-card" style="--card-accent: linear-gradient(90deg, #ff5722, #ff8a50); --icon-bg: rgba(255, 87, 34, 0.15); --stat-color: #ff5722;">
                    <div class="card-icon">
                        <img src="{{asset(path: "assets/img/sling.png")}}" width="140px" height="115px" style="border-radius:20px; background: transparent;" alt="" data-aos="fade-in">

                    </div>
                    <div class="card-header">
                        <h2>Sling Accessories </h2>
                        <p>The sling accessories are mainly made of steel or stainless steel
                            and are very robust. The accessorics are mainly added
                            to wire rope and chain alinge to facilitate the transport
                            of the load at each end. Thus, it is possible to add
                            several accessories depending on the number
                            of strands of sling.</p>
                    </div>

                    <div class="card-actions">
                     <button class="btn btn-primary" >
                    <a href="{{route('certificate_equipment1d')  }}">
                        + Add New Certificate
                      </a>
                    </button>
                    </div>
                </div>
                <div class="certificate-type-card" style="--card-accent: linear-gradient(90deg, #ff5722, #ff8a50); --icon-bg: rgba(255, 87, 34, 0.15); --stat-color: #ff5722;">
                    <div class="card-icon">
                        <img src="{{asset(path: "assets/img/shakles.png")}}" width="140px" height="115px" style="border-radius:20px; background: transparent;" alt="" data-aos="fade-in">

                    </div>
                    <div class="card-header">
                        <h2>Shackles </h2>
                        <p>Shackles are U-shaped pieces of metal used to lift and secure
                            heavy loade, acting as the final link in a connection
                            chain or sling setup.</p>
                    </div>

                    <div class="card-actions">
                    <button class="btn btn-primary" >
                    <a href="{{route('certificate_equipment1d')  }}">
                        + Add New Certificate
                      </a>
                    </button>
                    </div>
                </div>
                <div class="certificate-type-card" style="--card-accent: linear-gradient(90deg, #ff5722, #ff8a50); --icon-bg: rgba(255, 87, 34, 0.15); --stat-color: #ff5722;">
                    <div class="card-icon">
                        <img src="{{asset(path: "assets/img/hookes.png")}}" width="140px" height="115px" style="border-radius:20px; background: transparent;" alt="" data-aos="fade-in">

                    </div>
                    <div class="card-header">
                        <h2>Hooks </h2>
                        <p>A lifting hook is usually equipped with a safety latch to prevent
                            the disengagement of the lifting wire rope aling, chain or rope
                            to which the load is attached.</p>
                    </div>

                    <div class="card-actions">
                      <button class="btn btn-primary" >
                    <a href="{{route('certificate_equipment1d')  }}">
                        + Add New Certificate
                      </a>
                    </button>
                    </div>
                </div>

                <div class="certificate-type-card" style="--card-accent: linear-gradient(90deg, #ff5722, #ff8a50); --icon-bg: rgba(255, 87, 34, 0.15); --stat-color: #ff5722;">
                    <div class="card-icon">
                        <img src="{{asset(path: "assets/img/hookes.png")}}" width="140px" height="115px" style="border-radius:20px; background: transparent;" alt="" data-aos="fade-in">

                    </div>
                    <div class="card-header">
                        <h2>Swivels & Wire rope clips </h2>
                        <p>Wire rope clips are used on wire rope eye-loop connection
                            complete loops, end-to-end connections where socketing
                            splicing Is not feaslble or when a temporary jolnt ls require
                            swivel ls a metallic device having an eye or clevis at
                            each end allows the object, whether It'e a ship's anchor or
                            a marine appllance tled to a rope, to move or be turned
                            freely while still remalning steadlly connected.</p>
                    </div>

                    <div class="card-actions">
                      <button class="btn btn-primary" >
                    <a href="{{route('certificate_equipment1d')  }}">
                        + Add New Certificate
                      </a>
                    </button>
                    </div>
                </div>
                <div class="certificate-type-card" style="--card-accent: linear-gradient(90deg, #ff5722, #ff8a50); --icon-bg: rgba(255, 87, 34, 0.15); --stat-color: #ff5722;">
                    <div class="card-icon">
                        <img src="{{asset(path: "assets/img/socket.png")}}" width="140px" height="115px" style="border-radius:20px; background: transparent;" alt="" data-aos="fade-in">

                    </div>
                    <div class="card-header">
                        <h2>Socket & wire lock </h2>
                        <p>the use of sockets Is comblned with a llfting element such as s
                            wire lock the original cold socketing compound for use with w
                            and ellminates the hazards of working with a molten metal,
                            allowing socketing to be done onsite In virtually
                            all weather conditlons.</p>
                    </div>

                    <div class="card-actions">
                     <button class="btn btn-primary" >
                    <a href="{{route('certificate_equipment1d')  }}">
                        + Add New Certificate
                      </a>
                    </button>
                    </div>
                </div>
                <div class="certificate-type-card" style="--card-accent: linear-gradient(90deg, #ff5722, #ff8a50); --icon-bg: rgba(255, 87, 34, 0.15); --stat-color: #ff5722;">
                    <div class="card-icon">
                        <img src="{{asset(path: "assets/img/rings.png")}}" width="140px" height="115px" style="border-radius:20px; background: transparent;" alt="" data-aos="fade-in">

                    </div>
                    <div class="card-header">
                        <h2>Links & Rings</h2>
                        <p>Links and ringe used to connect different parts of the lifting eling
                            assembly, such as chains, wire ropes, come in a range of sizes
                            and capacities</p>
                    </div>

                    <div class="card-actions">
                     <button class="btn btn-primary" >
                    <a href="{{route('certificate_equipment1d')  }}">
                        + Add New Certificate
                      </a>
                    </button>
                    </div>
                </div>
                <div class="certificate-type-card" style="--card-accent: linear-gradient(90deg, #ff5722, #ff8a50); --icon-bg: rgba(255, 87, 34, 0.15); --stat-color: #ff5722;">
                    <div class="card-icon">
                        <img src="{{asset(path: "assets/img/rings.png")}}" width="140px" height="115px" style="border-radius:20px; background: transparent;" alt="" data-aos="fade-in">

                    </div>
                    <div class="card-header">
                        <h2>Lifting Hoists</h2>
                        <p>Devloe used for llfting or lowering a load by means of a drum or
                            Ilft-wheel around whloh rope or ohaln wraps. It may be
                            manually operated, eleotrloally or pneumatloally
                            driven and may use ohaln, flbre or wire
                            rope as Its llfting medlum</p>
                    </div>

                    <div class="card-actions">
                        <button class="btn btn-secondary"><a href="{{route('certificate_equipment1d')  }}">View Details</a></button>
                    </div>
                </div>
                <div class="certificate-type-card" style="--card-accent: linear-gradient(90deg, #ff5722, #ff8a50); --icon-bg: rgba(255, 87, 34, 0.15); --stat-color: #ff5722;">
                    <div class="card-icon">
                        <img src="{{asset(path: "assets/img/manual.png")}}" width="140px" height="115px" style="border-radius:20px; background: transparent;" alt="" data-aos="fade-in">

                    </div>
                    <div class="card-header">
                        <h2>Manual</h2>
                        <p>Consist of two distinct parts, a fixed anda moving part. The purpose of the
                            manual hoist is to lift and move heavy loads by means of a rope or chain
                            with the force of the arms. This type of holst is popular in many
                            industries as it is easy to handle, manoeuvre and perform many tasks</p>
                    </div>

                    <div class="card-actions">
                    <button class="btn btn-primary" >
                    <a href="{{route('certificate_equipment1d')  }}">
                        + Add New Certificate
                      </a>
                    </button>
                    </div>
                </div>
                <div class="certificate-type-card" style="--card-accent: linear-gradient(90deg, #ff5722, #ff8a50); --icon-bg: rgba(255, 87, 34, 0.15); --stat-color: #ff5722;">
                    <div class="card-icon">
                        <img src="{{asset(path: "assets/img/automatic.png")}}" width="140px" height="115px" style="border-radius:20px; background: transparent;" alt="" data-aos="fade-in">

                    </div>
                    <div class="card-header">
                        <h2>Automatic</h2>
                        <p>type of Ilfting equlpment that Is used for llfting,
                            lowerlng, and moving heavy and large objeots.
                            The maln types of eleotrlo holsts are Eleotrlo Chaln
                            Holsts and the Eleotrlo wire Rope Holst.</p>
                    </div>

                    <div class="card-actions">
                      <button class="btn btn-primary" >
                    <a href="{{route('certificate_equipment1d')  }}">
                        + Add New Certificate
                      </a>
                    </button>
                    </div>
                </div>
                <div class="certificate-type-card" style="--card-accent: linear-gradient(90deg, #ff5722, #ff8a50); --icon-bg: rgba(255, 87, 34, 0.15); --stat-color: #ff5722;">
                    <div class="card-icon">
                        <img src="{{asset(path: "assets/img/clamps.png")}}" width="140px" height="115px" style="border-radius:20px; background: transparent;" alt="" data-aos="fade-in">

                    </div>
                    <div class="card-header">
                        <h2>Clamps & wire rope machine</h2>
                        <p>Lifting clamp is a device used to position, hoist and move materials
                            horizontally or vertically from one station to another
                            A wire rope machine is a mechanical device used for lifting or
                            pulling heavy loads using a spool of wire rope</p>
                    </div>

                    <div class="card-actions">
                    <button class="btn btn-primary" >
                    <a href="{{route('certificate_equipment1d')  }}">
                        + Add New Certificate
                      </a>
                    </button>
                    </div>
                </div>
                <div class="certificate-type-card" style="--card-accent: linear-gradient(90deg, #ff5722, #ff8a50); --icon-bg: rgba(255, 87, 34, 0.15); --stat-color: #ff5722;">
                    <div class="card-icon">
                        <img src="{{asset(path: "assets/img/binder.png")}}" width="140px" height="115px" style="border-radius:20px; background: transparent;" alt="" data-aos="fade-in">

                    </div>
                    <div class="card-header">
                        <h2>Turn buckles & load binders</h2>
                        <p>Turnbuckles a device for adjusting the tenslon or length of ropes, cables,
                            tle rods, and other tensloning systems. Load binders are used for
                            the safe securing of heavy loads by road, rall, alr and ship transport</p>
                    </div>

                    <div class="card-actions">
                     <button class="btn btn-primary" >
                    <a href="{{route('certificate_equipment1d')  }}">
                        + Add New Certificate
                      </a>
                    </button>
                    </div>
                </div>
                <div class="certificate-type-card" style="--card-accent: linear-gradient(90deg, #ff5722, #ff8a50); --icon-bg: rgba(255, 87, 34, 0.15); --stat-color: #ff5722;">
                    <div class="card-icon">
                        <img src="{{asset(path: "assets/img/boltts.png")}}" width="140px" height="115px" style="border-radius:20px; background: transparent;" alt="" data-aos="fade-in">

                    </div>
                    <div class="card-header">
                        <h2>Eye Bolts & pad eye</h2>
                        <p>Eye bolt a type of bolt with a loop at one end. They are used for a wide
                            varlety of materlal Ilfting applloatlons and may elther plvot or swlvel.
                            Pad eye usually round opening that is In an edgewlse projeotion of
                            a plate welded or otherwlse flxed to a part of a ship's struoture and
                            that Is used llke an eyebolt as a oatoh (as for hooks)
                            or other polnt of attaohment (as for rigging)</p>
                    </div>

                    <div class="card-actions">
                      <button class="btn btn-primary" >
                    <a href="{{route('certificate_equipment1d')  }}">
                        + Add New Certificate
                      </a>
                    </button>
                    </div>
                </div>
                <div class="certificate-type-card" style="--card-accent: linear-gradient(90deg, #ff5722, #ff8a50); --icon-bg: rgba(255, 87, 34, 0.15); --stat-color: #ff5722;">
                    <div class="card-icon">
                        <img src="{{asset(path: "assets/img/snatch.png")}}" width="140px" height="115px" style="border-radius:20px; background: transparent;" alt="" data-aos="fade-in">

                    </div>
                    <div class="card-header">
                        <h2>Snatch block</h2>
                        <p>Snatch blocks are used to change the direction of a rope or cable and to create
                        mechanical advantage in various applications.</p>
                    </div>

                    <div class="card-actions">
                          <button class="btn btn-primary" >
                    <a href="{{route('certificate_equipment1d')  }}">
                        + Add New Certificate
                      </a>
                    </button>
                    </div>
                </div>
                <div class="certificate-type-card" style="--card-accent: linear-gradient(90deg, #ff5722, #ff8a50); --icon-bg: rgba(255, 87, 34, 0.15); --stat-color: #ff5722;">
                    <div class="card-icon">
                        <img src="{{asset(path: "assets/img/kits.png")}}" width="140px" height="115px" style="border-radius:20px; background: transparent;" alt="" data-aos="fade-in">

                    </div>
                    <div class="card-header">
                        <h2>Fall protection kits</h2>
                        <p>Fall protection kits typically include an anchorage, a lanyard and a full body harnes8.
                            They may also include components such as scaffold hooks, karabiners, deceleration
                            devices or lifelines. Fall Arrest equipment is designed to to protect the user in the
                            event of a fall from height.</p>
                    </div>

                    <div class="card-actions">
                     <button class="btn btn-primary" >
                    <a href="{{route('certificate_equipment1d')  }}">
                        + Add New Certificate
                      </a>
                    </button>
                    </div>
                </div>
                <div class="certificate-type-card" style="--card-accent: linear-gradient(90deg, #ff5722, #ff8a50); --icon-bg: rgba(255, 87, 34, 0.15); --stat-color: #ff5722;">
                    <div class="card-icon">
                        <img src="{{asset(path: "assets/img/loadcell.png")}}" width="140px" height="115px" style="border-radius:20px; background: transparent;" alt="" data-aos="fade-in">

                    </div>
                    <div class="card-header">
                        <h2>Water bags & load cells</h2>
                        <p>A water bag for load testing is a specially designed tool for performing load
                        teets on lifting equipment such as winches, davits, cranes, and the like.
                        Load Gell is a force gauge that consists of a transducer that is used
                        to create an electrical signal whose magnitude is directly
                        proportional to the force being measures</p>
                    </div>

                    <div class="card-actions">
                     <button class="btn btn-primary" >
                    <a href="{{route('certificate_equipment1d')  }}">
                        + Add New Certificate
                      </a>
                    </button>
                    </div>
                </div>
                <div class="certificate-type-card" style="--card-accent: linear-gradient(90deg, #ff5722, #ff8a50); --icon-bg: rgba(255, 87, 34, 0.15); --stat-color: #ff5722;">
                    <div class="card-icon">
                        <img src="{{asset(path: "assets/img/accessories.png")}}" width="140px" height="115px" style="border-radius:20px; background: transparent;" alt="" data-aos="fade-in">

                    </div>
                    <div class="card-header">
                        <h2>Accessories</h2>
                        <p>Are work equipment for attaching loade to machinery for lifting and include
                        chain slings, eyebolts, fibre/nylon alings, wire rope slings, lifting runway
                        beams, lifting frames etc. We rent different types of lifting accessories
                        to make lifting easier, simpler and more efficient.</p>
                    </div>

                    <div class="card-actions">
                      <button class="btn btn-primary" >
                    <a href="{{route('certificate_equipment1d')  }}">
                        + Add New Certificate
                      </a>
                    </button>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="recent-activity">
                <div class="section-header">
                    <h3>Recent Certificate Activity</h3>
                    <a href="#" class="btn btn-secondary" style="padding: 8px 16px; font-size: 13px;">View All</a>
                </div>
                <div class="activity-list">
                    <div class="activity-item">
                        <div class="activity-icon" style="--activity-bg: rgba(76, 175, 80, 0.15); color: #4CAF50;">✓</div>
                        <div class="activity-info">
                            <h4>Tower Crane TC-204 - Inspection Completed</h4>
                            <p>Load test certification renewed • Marine Platform A</p>
                        </div>
                        <span class="status-badge valid">Valid</span>
                        <div class="activity-time">2 hours ago</div>
                    </div>

                    <div class="activity-item">
                        <div class="activity-icon" style="--activity-bg: rgba(255, 193, 7, 0.15); color: #FFC107;">⏰</div>
                        <div class="activity-info">
                            <h4>Pressure Vessel PV-108 - Expiring Soon</h4>
                            <p>Pressure test due in 15 days • Warehouse B</p>
                        </div>
                        <span class="status-badge expiring">Expiring</span>
                        <div class="activity-time">5 hours ago</div>
                    </div>

                    <div class="activity-item">
                        <div class="activity-icon" style="--activity-bg: rgba(33, 150, 243, 0.15); color: #2196F3;">📄</div>
                        <div class="activity-info">
                            <h4>Fire Extinguishers FE-A - Documentation Updated</h4>
                            <p>Annual inspection records uploaded • Building 1</p>
                        </div>
                        <span class="status-badge valid">Updated</span>
                        <div class="activity-time">1 day ago</div>
                    </div>

                    <div class="activity-item">
                        <div class="activity-icon" style="--activity-bg: rgba(255, 87, 34, 0.15); color: #ff5722;">⚠️</div>
                        <div class="activity-info">
                            <h4>Electrical Panel EP-302 - Certificate Expired</h4>
                            <p>Safety check required • Main Building</p>
                        </div>
                        <span class="status-badge expired">Expired</span>
                        <div class="activity-time">2 days ago</div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Navigation
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
                this.classList.add('active');
            });
        });

        // Functions
        function addNewCertificate() {
            alert('Opening New Certificate Form...');
        }



        function viewDetails(type) {
            alert(`Viewing detailed list of ${type} equipment...`);
        }

        function addEquipment(type) {
            alert(`Adding new ${type} equipment certificate...`);
        }

        // Mobile sidebar toggle
        const menuBtn = document.createElement('button');
        menuBtn.innerHTML = '☰';
        menuBtn.style.cssText = `
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 1000;
            background: linear-gradient(135deg, #ff5722, #ff8a50);
            color: white;
            border: none;
            width: 50px;
            height: 50px;
            border-radius: 12px;
            font-size: 24px;
            cursor: pointer;
            display: none;
            box-shadow: 0 4px 20px rgba(255, 87, 34, 0.4);
        `;

        if (window.innerWidth <= 1024) {
            menuBtn.style.display = 'flex';
            menuBtn.style.alignItems = 'center';
            menuBtn.style.justifyContent = 'center';
            document.body.appendChild(menuBtn);

            menuBtn.addEventListener('click', () => {
                document.getElementById('sidebar').classList.toggle('active');
            });
        }

        window.addEventListener('resize', () => {
            if (window.innerWidth <= 1024) {
                menuBtn.style.display = 'flex';
            } else {
                menuBtn.style.display = 'none';
                document.getElementById('sidebar').classList.remove('active');
            }
        });
    </script>
</body>

</html>