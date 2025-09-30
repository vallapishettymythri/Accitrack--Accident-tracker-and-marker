<!-- sidebar.php -->
<style>
    /* Sidebar */
    .sidebar {
        position: fixed;
        left: 0;
        top: 0;
        width: 220px;
        height: 100%;
        background-color: #243949;
        transition: width 0.4s ease;
        overflow-x: hidden;
        padding-top: 60px;
        z-index: 100;
    }
    .sidebar.collapsed { width: 70px; }

    .sidebar a {
        display: flex;
        align-items: center;
        padding: 12px 20px;
        text-decoration: none;
        color: #fff;
        font-weight: 500;
        transition: background-color 0.3s, padding 0.4s;
    }
    .sidebar a:hover { background-color: #517fa4; }
    .sidebar i { 
        margin-right: 10px; 
        transition: margin 0.4s ease;
    }

    /* Sidebar Text Smooth Toggle */
    .sidebar a span {
        display: inline-block;
        white-space: nowrap;
        overflow: hidden;
        max-width: 140px;
        opacity: 1;
        transition: opacity 0.3s ease, max-width 0.4s ease;
    }
    .sidebar.collapsed a span {
        opacity: 0;
        max-width: 0;
    }
    .sidebar.collapsed a i {
        margin-right: 0;
    }

    /* Special SOS Sidebar Style */
    .sidebar a.sos-link {
        color: #ff4d4d;
        font-weight: bold;
        text-shadow: 0 0 10px rgba(255, 77, 77, 0.8);
    }
    .sidebar a.sos-link:hover {
        background-color: rgba(255, 77, 77, 0.2);
        text-shadow: 0 0 20px rgba(255, 77, 77, 1);
    }

    /* Hamburger */
    .hamburger {
        position: fixed;
        top: 15px;
        left: 20px;
        font-size: 32px;
        cursor: pointer;
        color: #fff;
        z-index: 1000;
        transition: transform 0.3s;
    }
    .hamburger:hover { transform: scale(1.1); }

    /* Floating SOS Button (smaller) */
    .sos-card {
        background-color: #ff4d4d;
        color: white;
        border-radius: 50%;
        width: 80px;
        height: 80px;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 28px;
        position: fixed;
        bottom: 25px;
        right: 25px;
        box-shadow: 0 0 15px rgba(255,0,0,0.5);
        transition: 0.3s;
        cursor: pointer;
        text-decoration: none;
        z-index: 1000;
    }
    .sos-card:hover {
        transform: scale(1.1);
        box-shadow: 0 0 25px rgba(255,0,0,0.8);
    }

    /* Main content shift when sidebar collapses */
    .main-content {
        margin-left: 220px;
        transition: margin-left 0.4s ease;
    }
    .sidebar.collapsed ~ .main-content {
        margin-left: 70px;
    }

    /* Watermark Style */
    .watermark {
        position: absolute;
        top: 10px;
        right: 30px;
        font-size: 20px;
        font-weight: 600;
        color: rgba(255, 255, 255, 0.15);
        pointer-events: none;
        user-select: none;
        z-index: 0;
    }
</style>

<!-- Hamburger -->
<div class="hamburger" onclick="toggleSidebar()">☰</div>


<!-- Sidebar -->
<div class="sidebar">
    <a href="dashboard.php"><i>📊</i> <span>Dashboard</span></a>
    <a href="profile.php"><i>🏠</i> <span>Profile</span></a>
    <a href="index.php"><i>📍</i> <span>Mark Area</span></a>
    <a href="emergency_contacts.php"><i>📞</i> <span>Emergency Contacts</span></a>
    <a href="mypins.php"><i>📌</i> <span>My Pins</span></a>
    <a href="hospitals.php"><i>🏥</i> <span>Hospital List</span></a>
    <a href="sos.php" class="sos-link"><i>🚨</i> <span>SOS</span></a>
    <a href="logout.php"><i>🚪</i> <span>Logout</span></a>
</div>

<!-- Floating SOS Button -->
<a href="sos.php" class="sos-card">🚨</a>

<!-- Watermark -->
<div class="watermark">AcciTrack+</div>

<script>
    function toggleSidebar() {
        document.querySelector('.sidebar').classList.toggle('collapsed');
    }
</script>
