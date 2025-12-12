<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=
    , initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Student Lower Ground</title>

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

        .room-card-container {
            display: flex;
            gap: 60px;
            padding: 10px;
            justify-content: center;
            flex-wrap: wrap;
            padding-left: 70px;
            padding-top: 150px;
            opacity: 0;              
            animation: fadeIn 0.7s ease-in forwards;
        }

        @keyframes fadeIn {
            to { opacity: 1; }
        }

        .room-card {
            width: 320px;
            background: #f7f1f1;
            border-radius: 20px;
            box-shadow: 0 3px 10px rgba(0,0,0.5,1);
            overflow: hidden;
            transition: transform 0.2s ease;
        }

        .room-card:hover {
            transform: translateY(-5px);
        }

        .room-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .room-info {
            padding: 15px;
        }

        .room-info h3 {
            margin-bottom: 10px;
            font-size: 18px;
        }

        .room-info p {
            margin: 3px 0;
            font-size: 14px;
        }

        .room-info small {
            display: block;
            margin-top: 5px;
            color: #777;
        }

        /* BUTTON */
        .room-info button {
            margin-top: 12px;
            width: 100%;
            padding: 10px;
            background: #1f6e00;
            color: #fff;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        .room-info button:hover {
            background: #ecd71b;
        }

        /* AVAILABLE = GREEN */
        .room-card.available {
            border-left: 12px solid #1f8b00;
            background: #dfffe0;
        }

        /* NOT AVAILABLE = RED */
        .room-card.not-available {
            border-left: 12px solid #b30000;
            background: #ffe0e0;
        }

        /* MAIN UI */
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
        }

        .ui-search input {
            flex: 1;
            border: none;
            outline: none;
            font-size: 16px;
            background: transparent;
            color: #002e0a; 
        }

        .ui-search button {
            padding: 8px 20px;
            border-radius: 25px;
            border: none;
            background: #005600;
            color: white;
            font-weight: 600;
        }

        /* DATE & TIME BOX */
        .ui-date, 
        .ui-time {
            display: flex;
            height: 35px;
            align-items: center;
            gap: 10px;
            padding: 10px 18px;
            background: rgba(255, 255, 255, 0.20);
            border-radius: 40px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.12);
            font-size: 15px;
            font-weight: 600;
        }

        .ui-icon {
            width: 20px;
            opacity: 0.8;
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
        <ul class="menu-links">
            <li class="nav-link">
                <a href="{{ route('student-home') }}">
                    <img src="../images/home.png">
                    <span class="text nav-text">Home</span>
                </a>
            </li>

            <li class="nav-link">
                <a href="{{ route('student-room') }}">
                    <img src="../images/locker.png">
                    <span class="text nav-text">Room/Lab</span>
                </a>
            </li>

            <li class="nav-link">
                <a href="{{ route('student-clinic') }}">
                    <img src="../images/hospital.png">
                    <span class="text nav-text">Clinic</span>
                </a>
            </li>
        </ul>
    </div>
</nav>

<div class="top-ui-wrapper">

    <!-- SEARCH -->
    <form action="{{ route('student.search') }}" method="GET" class="ui-search">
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

    <!-- PROFILE -->
    <div class="profile-dropdown">
        <button class="profile-btn">
            <img src="{{ auth()->user()->photo ? asset('uploads/' . auth()->user()->photo) : '/images/logo1.png' }}" class="profile-pic">
            {{ auth()->user()->name }}
        </button>

        <ul class="dropdown-menu">
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            </li>
        </ul>
    </div>

</div>


<!-- ROOM CARDS -->
<div class="room-card-container">

    <div class="room-card not-available">
        <img src="../images/homepage2.png">
        <div class="room-info">
            <h3>ROOM 111</h3>
            <p><strong>Status:</strong> Not Available</p>
            <p>Course Using: BSIT 3A</p>
            <p>Professor: Mr. Dela Cruz</p>
            <p>Ends At: 3:00 PM</p>
            <small>Note: Room will be cleaned after the class.</small>
        </div>
    </div>

    <div class="room-card available">
        <img src="../images/homepage2.png">
        <div class="room-info">
            <h3>ROOM 112</h3>
            <p><strong>Status:</strong> Available</p>
            <p>Next Class: None</p>
            <p>Room is free for use</p>
            <p>Capacity: 40 students</p>
            <small>Tip: You may reserve this room anytime.</small>
        </div>
    </div>

    <div class="room-card available">
        <img src="../images/homepage2.png">
        <div class="room-info">
            <h3>ROOM 113</h3>
            <p><strong>Status:</strong> Available</p>
            <p>Next Class: None</p>
            <p>Room is free for use</p>
            <p>Capacity: 40 students</p>
            <small>Tip: You may reserve this room anytime.</small>
        </div>
    </div>

    <div class="room-card not-available">
        <img src="../images/homepage2.png">
        <div class="room-info">
            <h3>TRAINING KITCHEN 1</h3>
            <p><strong>Status:</strong> Not Available</p>
            <p>Course Using: BSIT 3A</p>
            <p>Professor: Mr. Dela Cruz</p>
            <p>Ends At: 3:00 PM</p>
            <small>Note: Room will be cleaned after the class.</small>
        </div>
    </div>

    <div class="room-card available">
        <img src="../images/homepage2.png">
        <div class="room-info">
            <h3>FUNCTION ROOM</h3>
            <p><strong>Status:</strong> Available</p>
            <p>Next Class: None</p>
            <p>Room is free for use</p>
            <p>Capacity: 40 students</p>
            <small>Tip: You may reserve this room anytime.</small>
        </div>
    </div>

    <div class="room-card available">
        <img src="../images/homepage2.png">
        <div class="room-info">
            <h3>CAFETERIA</h3>
            <p><strong>Status:</strong> Available</p>
            <p>Next Class: None</p>
            <p>Room is free for use</p>
            <p>Capacity: 40 students</p>
            <small>Tip: You may reserve this room anytime.</small>
        </div>
    </div>

    <div class="room-card not-available">
        <img src="../images/homepage2.png">
        <div class="room-info">
            <h3>COMMERCIAL KITCHEN</h3>
            <p><strong>Status:</strong> Not Available</p>
            <p>Course Using: BSIT 3A</p>
            <p>Professor: Mr. Dela Cruz</p>
            <p>Ends At: 3:00 PM</p>
            <small>Note: Room will be cleaned after the class.</small>
        </div>
    </div>

</div>

<script>

function updateClock() {
    const timeBox = document.getElementById("liveTime");
    const dateBox = document.getElementById("liveDate");

    const now = new Date();

    let hours = now.getHours();
    const minutes = now.getMinutes().toString().padStart(2, "0");
    const ampm = hours >= 12 ? "PM" : "AM";
    hours = hours % 12 || 12;
    timeBox.textContent = `${hours}:${minutes}${ampm}`;

    const options = { weekday: "long", month: "short", day: "numeric" };
    dateBox.textContent = now.toLocaleDateString("en-US", options);
}

setInterval(updateClock, 1000);
updateClock();

/* Sidebar */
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
