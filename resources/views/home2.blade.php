<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Dashboard - Safety Control Service</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }

        /* Header */
        .header {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: white;
            padding: 15px 0;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo-section {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo-icon {
            font-size: 36px;
        }

        .company-name {
            font-size: 22px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .user-section {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .notifications {
            position: relative;
            cursor: pointer;
            font-size: 24px;
        }

        .notification-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #ff5722;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: bold;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 15px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .user-info:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            border: 3px solid #ff5722;
            object-fit: cover;
        }

        .user-details h3 {
            font-size: 14px;
            font-weight: 600;
        }

        .user-details p {
            font-size: 12px;
            opacity: 0.9;
        }

        /* Main Container */
        .main-container {
            max-width: 1400px;
            margin: 30px auto;
            padding: 0 30px;
        }

        /* Employee Info Card */
        .employee-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            padding: 40px;
            margin-bottom: 30px;
            color: white;
            box-shadow: 0 10px 40px rgba(102, 126, 234, 0.4);
            display: grid;
            grid-template-columns: auto 1fr auto;
            gap: 30px;
            align-items: center;
            animation: slideDown 0.5s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .employee-photo {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 5px solid rgba(255, 255, 255, 0.3);
            object-fit: cover;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        }

        .employee-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .detail-item {
            display: flex;
            flex-direction: column;
        }

        .detail-label {
            font-size: 13px;
            opacity: 0.9;
            margin-bottom: 5px;
        }

        .detail-value {
            font-size: 18px;
            font-weight: 600;
        }

        .employee-stats {
            display: flex;
            flex-direction: column;
            gap: 15px;
            background: rgba(255, 255, 255, 0.1);
            padding: 25px;
            border-radius: 15px;
            backdrop-filter: blur(10px);
        }

        .stat-item {
            text-align: center;
        }

        .stat-value {
            font-size: 28px;
            font-weight: bold;
        }

        .stat-label {
            font-size: 12px;
            opacity: 0.9;
            margin-top: 5px;
        }

        /* News Section */
        .news-section {
            background: white;
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.1);
        }

        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 25px;
        }

        .section-title {
            font-size: 24px;
            color: #2c3e50;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-icon {
            font-size: 28px;
        }

        .view-all {
            color: #ff5722;
            text-decoration: none;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: gap 0.3s ease;
        }

        .view-all:hover {
            gap: 10px;
        }

        .news-carousel {
            display: flex;
            gap: 25px;
            overflow-x: auto;
            padding-bottom: 10px;
            scroll-behavior: smooth;
        }

        .news-carousel::-webkit-scrollbar {
            height: 8px;
        }

        .news-carousel::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .news-carousel::-webkit-scrollbar-thumb {
            background: #ff5722;
            border-radius: 10px;
        }

        .news-card {
            min-width: 320px;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            cursor: pointer;
            border: 2px solid transparent;
        }

        .news-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(255, 87, 34, 0.2);
            border-color: #ff5722;
        }

        .news-image {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .news-content {
            padding: 20px;
        }

        .news-date {
            color: #ff5722;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .news-title {
            font-size: 16px;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 10px;
            line-height: 1.4;
        }

        .news-description {
            font-size: 14px;
            color: #666;
            line-height: 1.5;
        }

        /* Dashboard Section */
        .dashboard-title {
            font-size: 28px;
            color: #2c3e50;
            margin-bottom: 20px;
            font-weight: 700;
        }

        .dashboard-subtitle {
            font-size: 16px;
            color: #666;
            margin-bottom: 30px;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 25px;
        }

        .dashboard-item {
            background: white;
            border-radius: 15px;
            padding: 30px 20px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            cursor: pointer;
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
        }

        .dashboard-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .dashboard-item:hover::before {
            transform: scaleX(1);
        }

        .dashboard-item:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.2);
            border-color: #667eea;
        }

        .dashboard-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 20px;
            transition: transform 0.3s ease;
        }

        .dashboard-item:hover .dashboard-icon {
            transform: scale(1.1) rotate(5deg);
        }

        .dashboard-label {
            font-size: 16px;
            font-weight: 600;
            color: #2c3e50;
            margin-top: 15px;
        }

        .dashboard-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: #ff5722;
            color: white;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: bold;
        }

        /* Responsive */
        @media (max-width: 968px) {
            .employee-card {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .employee-details {
                grid-template-columns: 1fr;
            }

            .dashboard-grid {
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
                gap: 15px;
            }

            .header-container {
                flex-direction: column;
                gap: 15px;
            }
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .dashboard-item {
            animation: fadeIn 0.5s ease-out;
        }

        .dashboard-item:nth-child(1) { animation-delay: 0.1s; }
        .dashboard-item:nth-child(2) { animation-delay: 0.15s; }
        .dashboard-item:nth-child(3) { animation-delay: 0.2s; }
        .dashboard-item:nth-child(4) { animation-delay: 0.25s; }
        .dashboard-item:nth-child(5) { animation-delay: 0.3s; }
        .dashboard-item:nth-child(6) { animation-delay: 0.35s; }
        .dashboard-item:nth-child(7) { animation-delay: 0.4s; }
        .dashboard-item:nth-child(8) { animation-delay: 0.45s; }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="header-container">
            <div class="logo-section">
                <div class="logo-icon">🏗️</div>
                <div class="company-name">Safety Control Service</div>
            </div>
            
            <div class="user-section">
                <div class="notifications">
                    🔔
                    <span class="notification-badge">3</span>
                </div>
                
                <div class="user-info">
                    <img src="https://via.placeholder.com/45" alt="User" class="user-avatar">
                    <div class="user-details">
                        <h3>John Anderson</h3>
                        <p>Safety Engineer</p>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Container -->
    <div class="main-container">
        <!-- Employee Info Card -->
        <div class="employee-card">
            <img src="https://via.placeholder.com/120" alt="Employee" class="employee-photo">
            
            <div class="employee-details">
                <div class="detail-item">
                    <span class="detail-label">Employee ID</span>
                    <span class="detail-value">SCS-2024-105</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Name</span>
                    <span class="detail-value">John Anderson</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Department</span>
                    <span class="detail-value">Safety Engineering</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Position</span>
                    <span class="detail-value">Senior Engineer</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Email</span>
                    <span class="detail-value">john.anderson@scs.com</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Join Date</span>
                    <span class="detail-value">Jan 15, 2020</span>
                </div>
            </div>

            <div class="employee-stats">
                <div class="stat-item">
                    <div class="stat-value">4.5</div>
                    <div class="stat-label">Years</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value">87</div>
                    <div class="stat-label">Projects</div>
                </div>
            </div>
        </div>

        <!-- News Section -->
        <div class="news-section">
            <div class="section-header">
                <h2 class="section-title">
                    <span class="section-icon">📰</span>
                    Latest News & Updates
                </h2>
                <a href="#" class="view-all">View All →</a>
            </div>

            <div class="news-carousel">
                <div class="news-card">
                    <img src="https://via.placeholder.com/320x180/667eea/ffffff?text=Safety+Training" alt="News" class="news-image">
                    <div class="news-content">
                        <div class="news-date">December 20, 2024</div>
                        <h3 class="news-title">New Safety Training Program Launched</h3>
                        <p class="news-description">SCS introduces comprehensive safety training for all marine operations personnel.</p>
                    </div>
                </div>

                <div class="news-card">
                    <img src="https://via.placeholder.com/320x180/764ba2/ffffff?text=ISO+Certification" alt="News" class="news-image">
                    <div class="news-content">
                        <div class="news-date">December 18, 2024</div>
                        <h3 class="news-title">ISO Certification Renewed Successfully</h3>
                        <p class="news-description">Company receives renewed ISO 9001:2015 certification for quality management.</p>
                    </div>
                </div>

                <div class="news-card">
                    <img src="https://via.placeholder.com/320x180/f093fb/ffffff?text=New+Equipment" alt="News" class="news-image">
                    <div class="news-content">
                        <div class="news-date">December 15, 2024</div>
                        <h3 class="news-title">Advanced Equipment Acquisition</h3>
                        <p class="news-description">Latest marine safety equipment added to our inventory for enhanced operations.</p>
                    </div>
                </div>

                <div class="news-card">
                    <img src="https://via.placeholder.com/320x180/4facfe/ffffff?text=Team+Achievement" alt="News" class="news-image">
                    <div class="news-content">
                        <div class="news-date">December 12, 2024</div>
                        <h3 class="news-title">Team Excellence Award 2024</h3>
                        <p class="news-description">Our engineering team recognized for outstanding safety performance this year.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dashboard Section -->
        <div>
            <h2 class="dashboard-title">Employee Dashboard</h2>
            <p class="dashboard-subtitle">Access your workplace tools and resources. Click on any module to get started.</p>

            <div class="dashboard-grid">
                <div class="dashboard-item">
                    <img src="https://via.placeholder.com/80/667eea/ffffff?text=📅" alt="Attendance" class="dashboard-icon">
                    <div class="dashboard-label">Attendance Request</div>
                </div>

                <div class="dashboard-item">
                    <span class="dashboard-badge">New</span>
                    <img src="https://via.placeholder.com/80/764ba2/ffffff?text=📋" alt="Annual Leave" class="dashboard-icon">
                    <div class="dashboard-label">Annual Leave</div>
                </div>

                <div class="dashboard-item">
                    <img src="https://via.placeholder.com/80/f093fb/ffffff?text=🎓" alt="Training" class="dashboard-icon">
                    <div class="dashboard-label">Training Request</div>
                </div>

                <div class="dashboard-item">
                    <img src="https://via.placeholder.com/80/4facfe/ffffff?text=💰" alt="Expenses" class="dashboard-icon">
                    <div class="dashboard-label">Expenses Request</div>
                </div>

                <div class="dashboard-item">
                    <span class="dashboard-badge">3</span>
                    <img src="https://via.placeholder.com/80/00d2ff/ffffff?text=🤝" alt="Meetings" class="dashboard-icon">
                    <div class="dashboard-label">Meetings</div>
                </div>

                <div class="dashboard-item">
                    <img src="https://via.placeholder.com/80/ffa801/ffffff?text=📊" alt="Reports" class="dashboard-icon">
                    <div class="dashboard-label">Reports</div>
                </div>

                <div class="dashboard-item">
                    <img src="https://via.placeholder.com/80/f368e0/ffffff?text=📄" alt="Documents" class="dashboard-icon">
                    <div class="dashboard-label">HR Documents</div>
                </div>

                <div class="dashboard-item">
                    <img src="https://via.placeholder.com/80/ff6348/ffffff?text=⚙️" alt="Settings" class="dashboard-icon">
                    <div class="dashboard-label">Settings</div>
                </div>

                <div class="dashboard-item">
                    <img src="https://via.placeholder.com/80/48dbfb/ffffff?text=💼" alt="Payroll" class="dashboard-icon">
                    <div class="dashboard-label">Payroll</div>
                </div>

                <div class="dashboard-item">
                    <img src="https://via.placeholder.com/80/1dd1a1/ffffff?text=🎯" alt="Performance" class="dashboard-icon">
                    <div class="dashboard-label">Performance Review</div>
                </div>

                <div class="dashboard-item">
                    <img src="https://via.placeholder.com/80/ff9ff3/ffffff?text=📞" alt="Support" class="dashboard-icon">
                    <div class="dashboard-label">IT Support</div>
                </div>

                <div class="dashboard-item">
                    <img src="https://via.placeholder.com/80/54a0ff/ffffff?text=🔐" alt="Security" class="dashboard-icon">
                    <div class="dashboard-label">Security Access</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Add smooth scrolling for news carousel
        const newsCarousel = document.querySelector('.news-carousel');
        let isDown = false;
        let startX;
        let scrollLeft;

        newsCarousel.addEventListener('mousedown', (e) => {
            isDown = true;
            startX = e.pageX - newsCarousel.offsetLeft;
            scrollLeft = newsCarousel.scrollLeft;
        });

        newsCarousel.addEventListener('mouseleave', () => {
            isDown = false;
        });

        newsCarousel.addEventListener('mouseup', () => {
            isDown = false;
        });

        newsCarousel.addEventListener('mousemove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - newsCarousel.offsetLeft;
            const walk = (x - startX) * 2;
            newsCarousel.scrollLeft = scrollLeft - walk;
        });

        // Add click handlers for dashboard items
        document.querySelectorAll('.dashboard-item').forEach(item => {
            item.addEventListener('click', function() {
                const label = this.querySelector('.dashboard-label').textContent;
                alert(`Opening ${label}...`);
            });
        });
    </script>
</body>
</html>