<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher-Room/Lab</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        .bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            background: linear-gradient(to bottom, #ffd000, #032b01);
            background-size: cover;
            background-position: center;
            z-index: -2;
        }
        .slideshow-card {
            width: 100%;
            height: 230px;
            background-size: cover;
            background-position: center;
            border-radius: 12px 12px 0 0;
        }

        /* LOWER GROUND */
        .slideshow-1 {
            background-image: url("{{ asset('images/basement.jpg') }}");
        }
        .card:hover .slideshow-1 {
            animation: slideshow1 3s infinite steps(1);
        }
        @keyframes slideshow1 {
            0%   { background-image: url("{{ asset('images/basement.jpg') }}"); }
            33%  { background-image: url("{{ asset('images/Media1.jpg') }}"); }
            66%  { background-image: url("{{ asset('images/Media2.jpg') }}"); }
            100% { background-image: url("{{ asset('images/Media2.jpg') }}"); }
        }


        /* UPPER GROUND */
        .slideshow-2 {
            background-image: url("{{ asset('images/firstfloor.jpg') }}");
        }
        .card:hover .slideshow-2 {
            animation: slideshow2 3s infinite steps(1);
        }
        @keyframes slideshow2 {
            0%   { background-image: url("{{ asset('images/firstfloor.jpg') }}"); }
            33%  { background-image: url("{{ asset('images/Media3.jpg') }}"); }
            66%  { background-image: url("{{ asset('images/Media4.jpg') }}"); }
            100% { background-image: url("{{ asset('images/firstfloor.jpg') }}"); }
        }

        /* SECOND FLOOR */
        .slideshow-3 {
            background-image: url("{{ asset('images/secondfloor.jpg') }}");
        }
        .card:hover .slideshow-3 {
            animation: slideshow3 3s infinite steps(1);
        }
        @keyframes slideshow3 {
            0%   { background-image: url({{ asset('images/secondfloor.jpg') }}); }
            33%  { background-image: url({{ asset('images/lol.jpg') }}); }
            66%  { background-image: url({{ asset('images/lol1.jpg') }}); }
            100% { background-image: url({{ asset('images/secondfloor.jpg') }}); }
        }

        /* MAIN CONTAINER */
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
            from {
                transform: translateY(20px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }   

        /* SEARCH BAR */
        .ui-search {
            display: flex;
            align-items: center;
            gap: 15px;
            width: 800px;
            padding: 12px 20px;
            background: rgba(255, 255, 255, 0.20);
            border-radius: 40px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.10);
            backdrop-filter: blur(8px);
            transition: background 0.3s ease, box-shadow 0.3s ease;
        }

       
        .ui-search:hover {
            background: rgba(255, 255, 255, 0.70);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }

        .ui-search input {
            flex: 1;
            border: none;
            outline: none;
            font-size: 16px;
            background: transparent;
            color: #002e0a; 
        }

        .ui-search input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        .ui-search button {
            padding: 8px 20px;
            border-radius: 25px;
            border: none;
            background: #005600;
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s ease;
        }

        .ui-search button:hover {
            background: #003f00;
        }


        /* BOXES (DATE & TIME) */
        .ui-date, 
        .ui-time{
            display: flex;
            height: 35px;
            align-items: center;
            gap: 10px;
            padding: 10px 18px;
            background: rgba(255, 255, 255, 0.20);
            transition: background 0.3s ease, box-shadow 0.3s ease;
            border-radius: 40px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.12);
            font-size: 15px;
            font-weight: 600;
        }

        .ui-date:hover,
        .ui-time:hover {
            background: rgba(255, 255, 255, 0.70);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }
        /* ICONS */
        .ui-icon {
            width: 20px;
            opacity: 0.8;
        }

        /* Profile Dropdown */
        .profile-dropdown {
            position: relative;
            margin-left: 1px;
        }
        .profile-btn {
            display: flex;
            height: 55px;
            width: 120px;
            align-items: center;
            gap: 8px;
            background: rgba(255,255,255,0.2);
            border: none;
            border-radius: 40px;
            padding: 6px 12px;
            cursor: pointer;
            font-weight: 600;
            color: #002e0a;
        }
        .profile-btn:hover {
            background: rgba(255, 255, 255, 0.70);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }

        .profile-pic {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            object-fit: cover;
        }
        .dropdown-menu {
            position: absolute;
            top: 110%;
            right: 0;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            display: none;
            flex-direction: column;
            min-width: 150px;
            overflow: hidden;
            z-index: 100;
        }
        .dropdown-menu li {
            list-style: none;
        }
        .dropdown-menu a,
        .dropdown-menu button {
            display: block;
            width: 100%;
            padding: 10px 16px;
            text-align: left;
            border: none;
            background: none;
            text-decoration: none;
            color: #002e0a;
            cursor: pointer;
            font-weight: 500;
        }
        .dropdown-menu a:hover,
        .dropdown-menu button:hover {
            background: #f0f0f0;
        }

        /* Sidebar tooltips (optional) */
        .sidebar .menu-links li {
            position: relative;
        }
        .sidebar .menu-links li .tooltip {
            position: absolute;
            left: 70px;
            top: 50%;
            transform: translateY(-50%);
            background: #005600;
            color: white;
            padding: 6px 12px;
            border-radius: 6px;
            white-space: nowrap;
            font-size: 14px;
            font-weight: 600;
            opacity: 0;
            pointer-events: none;
            transition: 0.2s ease;
            z-index: 999;
        }
        .sidebar.close .menu-links li:hover .tooltip {
            opacity: 1;
            left: 65px;
        }
</style>
</head>

<body>

<div class="bg"></div>

<!-- SIDEBAR -->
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
    
    <!-- SEARCH BAR -->
    <form action="{{ route('teacher.search') }}" method="GET" class="ui-search">
        <img src="/images/search.png" class="ui-icon">
        <input type="text" name="q" placeholder="Search anything..." required>
        <button type="submit">SEARCH</button>
    </form>

    <!-- DATE -->
    <div class="ui-date">
        <img src="/images/calendar.png" class="ui-icon">
        <span id="liveDate">Today</span>
    </div>

    <!-- TIME -->
    <div class="ui-time">
        <img src="/images/clock.png" class="ui-icon">
        <span id="liveTime">--:-- --</span>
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
</div>


    
<div class="card-container">

    <!-- LOWER GROUND -->
    <a href="{{ route('teacher-lowerground') }}" class="card-link">
        <div class="card">
            <div class="slideshow-card slideshow-1"></div>

            <div class="card-body">
                <h3>LOWER GROUND FLOOR</h3>

                <ul>
                    <li>RM 101</li>
                    <li>RM 102</li>
                    <li>RM 103</li>
                    <li>RM 104 <small>(Rhythm and Dance)</small></li>
                    <li>RM 105</li>
                    <li>RM 106 <small>(IT Room)</small></li>
                    <li>RM 107 <small>(Audio Visual Room)</small></li>
                    <li>Library</li>
                    <li>Clinic</li>
                </ul>
            </div>
        </div>
    </a>



    <!-- UPPER GROUND -->
    <a href="{{ route('teacher-upperground') }}" class="card-link">
        <div class="card">
            <div class="slideshow-card slideshow-2"></div>

            <div class="card-body">
                <h3>UPPER GROUND FLOOR</h3>

                <ul>
                    <li>RM 111 <small>(Multimedia Classroom 3)</small></li>
                    <li>RM 112 <small>(Multimedia Classroom 2)</small></li>
                    <li>RM 113 <small>(Multimedia Classroom 1)</small></li>
                    <li>Training Kitchen 1</li>
                    <li>Function Room <small>(Training Kitchen 2)</small></li>
                    <li>Cafeteria</li>
                    <li>Commercial Kitchen</li>
                    <li>Demo Kitchen</li>
                    <li></li>
                </ul>
            </div>
        </div>
    </a>



    <!-- SECOND FLOOR -->
    <a href="{{ route('teacher-secondfloor') }}" class="card-link">
        <div class="card">
            <div class="slideshow-card slideshow-3"></div>

            <div class="card-body">
                <h3>SECOND FLOOR</h3>

                <ul>
                    <li>RM 121 <small>(Computer Laboratory)</small></li>
                    <li>RM 122 <small>(Computer Laboratory)</small></li>
                    <li>RM 123 <small>(Computer Laboratory)</small></li>
                    <li>RM 124</li>
                    <li>RM 125</li>
                    <li>RM 126</li>
                    <li>RM 127</li>
                    <li>RM 128</li>
                    <li>ITS</li>
                </ul>
            </div>
        </div>
    </a>



<script>

    function updateClock() {
    const timeBox = document.getElementById("liveTime");
    const dateBox = document.getElementById("liveDate");

    const now = new Date();

    // TIME
    let hours = now.getHours();
    const minutes = now.getMinutes().toString().padStart(2, "0");
    const ampm = hours >= 12 ? "PM" : "AM";
    hours = hours % 12 || 12;
    timeBox.textContent = `${hours}:${minutes}${ampm}`;

    // DATE
    const options = { weekday: "long", month: "short", day: "numeric" };
    dateBox.textContent = now.toLocaleDateString("en-US", options);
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

   
    document.querySelectorAll('.swap-img').forEach(img => {
    img.style.backgroundImage = `url('${img.dataset.img1}')`;
    img.style.setProperty('--hover-img', `url('${img.dataset.img2}')`);
});


</script>

</body>
</html>
