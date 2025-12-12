<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher-Dashboard</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        /* Top UI Wrapper */
        .top-ui-wrapper {
            position: absolute;
            top: 40px;
            left: 380px;
            display: flex;
            align-items: center;
            gap: 20px;
            font-family: "Poppins", sans-serif;
            z-index: 50;
            animation: slideUpWave 1.5s ease-out forwards;
        }

        @keyframes slideUpWave {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        
    </style>
</head>
<body>

<div class="homepage-wrapper">
    <div class="home-bg animated-wave">
        <img src="/images/green.png" class="bg-wave">
    </div>
    <div class="home-students animated-students">
        <img src="/images/feustudent.png" class="students-img">
    </div>
    <div class="main-banner-text">WE ARE THE FUTURE,<br>TAMMARAW!</div>
    <div class="welcome-text">WELCOME, {{ auth()->user()->name }}</div>
</div>

<nav class="sidebar">
    <header>
        <div class="logo-header">
            <img src="../images/tamaraw.png" class="logo-tamaraw">
            <img src="../images/header.png" class="logo-fccs">
        </div>
        <div class="toggle"></div>
    </header>
    <div class="menu-bar">
        <div class="menu">
            <ul class="menu-links">
                <li class="nav-link">
                    <a href="{{ route('teacher-home') }}">
                        <img src="../images/home.png">
                        <span class="text nav-text">Home</span>
                    </a>
                    <span class="tooltip">Home</span>
                </li>
                <li class="nav-link">
                    <a href="{{ route('teacher-room') }}">
                        <img src="../images/locker.png">
                        <span class="text nav-text">Room/Lab</span>
                    </a>
                    <span class="tooltip">Room / Lab</span>
                </li>
                <li class="nav-link">
                    <a href="{{ route('teacher-clinic') }}">
                        <img src="../images/hospital.png">
                        <span class="text nav-text">Clinic</span>
                    </a>
                    <span class="tooltip">Clinic</span>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="top-ui-wrapper">

    <!-- Search bar -->
    <form action="{{ route('teacher.search') }}" method="GET" class="ui-search">
        <img src="/images/search.png" class="ui-icon">
        <input type="text" name="q" placeholder="Search anything..." required>
        <button type="submit">SEARCH</button>
    </form>

    <!-- Date & Time -->
    <div class="ui-date">
        <img src="/images/calendar.png" class="ui-icon">
        <span id="liveDate"></span>
    </div>
    <div class="ui-time">
        <img src="/images/clock.png" class="ui-icon">
        <span id="liveTime"></span>
    </div>

    <!-- Profile dropdown -->
    <div class="profile-dropdown">
        <button class="profile-btn">
            <img src="{{ auth()->user()->photo ? asset('uploads/' . auth()->user()->photo) : '/images/logo1.png' }}" class="profile-pic">
            {{ auth()->user()->name }}
        </button>
        <ul class="dropdown-menu">
            
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit">
                            Logout
                        </button>
                    </form>
                </li>
            </li>
        </ul>
    </div>
</div>

<script>
function updateClock() {
    const now = new Date();
    document.getElementById("liveTime").textContent =
        now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    document.getElementById("liveDate").textContent =
        now.toLocaleDateString("en-US", { weekday: "long", month: "short", day: "numeric" });
}
setInterval(updateClock, 1000);
updateClock();

/* Sidebar Toggle */
const sidebar = document.querySelector(".sidebar");
const toggle = document.querySelector(".toggle");
if (localStorage.getItem("sidebarState") === "closed") {
    sidebar.classList.add("close");
}
toggle.onclick = () => {
    sidebar.classList.toggle("close");
    localStorage.setItem("sidebarState", sidebar.classList.contains("close") ? "closed" : "open");
};

/* Profile Dropdown */
const profileDropdown = document.querySelector('.profile-dropdown');
const profileBtn = profileDropdown.querySelector('.profile-btn');
const dropdownMenu = profileDropdown.querySelector('.dropdown-menu');

profileBtn.addEventListener('click', function(e) {
    e.stopPropagation();
    dropdownMenu.style.display = dropdownMenu.style.display === 'flex' ? 'none' : 'flex';
});
document.addEventListener('click', function() {
    dropdownMenu.style.display = 'none';
});
</script>

</body>
</html>


</nav>

<script>



const sidebar = document.querySelector(".sidebar");
const toggle = document.querySelector(".toggle");
if (toggle && sidebar) {
    toggle.onclick = () => sidebar.classList.toggle("close");
}

</script>

</body>
</html>

