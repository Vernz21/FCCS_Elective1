<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>TEACHER CLINIC</title>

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

.clinic-wrapper {
    margin-left: 270px; 
    margin-top: 80px;
    padding: 40px;
    display: flex;
    gap: 40px;
}

.clinic-calendar {
    background: #f5f5f5;
    width: 900px;
    padding: 20px;
    border-radius: 20px;
}

.calendar-header {
    background: #024d04;
    padding: 18px;
    border-radius: 15px;
    color: white;
    text-align: center;
    font-size: 20px;
    margin-bottom: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.calendar-header span {
    cursor: pointer;
    font-weight: bold;
    font-size: 22px;
}

.calendar-grid {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 12px;
}

.day-label {
    text-align: center;
    font-weight: 700;
}

.day {
    background: #d9d9d9;
    height: 105px;
    border-radius: 15px;
    padding: 10px;
    font-size: 14px;
    position: relative;
}

.day p {
    margin: 0;
    font-size: 12px;
}

.date-num {
    position: absolute;
    bottom: 10px;
    right: 12px;
    font-weight: bold;
    font-size: 18px;
}

.absent {
    background: #ff7474;
    color: white;
}

.admitted {
    background: #34b934;
    color: white;
}

/* RIGHT SIDE */

.clinic-sidepanel {
    width: 350px;
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.details-box,
.announcement-box {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 3px 10px rgba(0,0,0,0.2);
}

.details-header {
    background: #024d04;
    padding: 15px;
}

.details-header h3 {
    color: white;
    margin: 0;
}

.details-content,
.announcement-content {
    padding: 20px;
}

.details-content h4 {
    margin-top: 0;
}

.details-content span {
    font-size: 13px;
    color: gray;
}

.announcement-content ul {
    margin-top: 4px;
    padding-left: 18px;
}

/* FIXED POPUP STYLING */
.month-year-popup {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    justify-content: center;
    align-items: center;
    z-index: 2000;
}

.myp-content {
    background: white;
    padding: 20px 25px;
    border-radius: 15px;
    width: 280px;
    text-align: center;
}
.myp-content select, 
.myp-content input {
    width: 100%;
    padding: 8px;
    margin: 8px 0;
}
.myp-content button {
    padding: 8px 12px;
    background: #024d04;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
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
        .ui-time {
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


    <!-- CALENDAR -->
    <div class="clinic-wrapper">

    <!-- CALENDAR LEFT PANEL -->
    <div class="clinic-calendar">

        <div class="calendar-header">
            <span id="prevMonth" class="arrow-btn">&lt;</span>
            <h2 id="calendarTitle"></h2>
            <span id="nextMonth" class="arrow-btn">&gt;</span>
        </div>
        
        <!-- POPUP FOR MONTH & YEAR SELECTION -->
        <div class="month-year-popup" id="monthYearPopup">
            <div class="myp-content">
                <h3>Select Month & Year</h3>

                <select id="popupMonth">
                    <option value="0">January</option>
                    <option value="1">February</option>
                    <option value="2">March</option>
                    <option value="3">April</option>
                    <option value="4">May</option>
                    <option value="5">June</option>
                    <option value="6">July</option>
                    <option value="7">August</option>
                    <option value="8">September</option>
                    <option value="9">October</option>
                    <option value="10">November</option>
                    <option value="11">December</option>
                </select>

                <input type="number" id="popupYear" value="2025" min="1900" max="2100">

                <button id="applyDateBtn">Apply</button>
            </div>
        </div>

        <div class="calendar-grid">
            <div class="day-label">M</div>
            <div class="day-label">T</div>
            <div class="day-label">W</div>
            <div class="day-label">T</div>
            <div class="day-label">F</div>
            <div class="day-label">S</div>
            <div class="day-label">S</div>
        </div>

        <div id="daysContainer" class="calendar-grid"></div>

    </div>

    <!-- RIGHT PANEL -->
    <div class="clinic-sidepanel">

        <!-- VIEW DETAILS -->
        <div class="details-box">
            <div class="details-header">
                <h3>VIEW DETAILS</h3>
            </div>

            <div class="details-content">
                <h4 id="detailName">Select a date</h4>
                <p id="detailInfo">Click a day to view details.</p>
            </div>
        </div>

        <!-- ANNOUNCEMENTS -->
        <div class="announcement-box">
            <div class="details-header">
                <h3>ANNOUNCEMENTS</h3>
            </div>

            <div class="announcement-content">
                <p><strong>Reminders</strong></p>
                <ul>
                    <li>Always bring your student ID.</li>
                    <li>Submit medical certificates within 3 days after absence.</li>
                </ul>

                <p><strong>Important Notices</strong></p>
                <ul>
                    <li>Clinic will be closed on Sept 30 for disinfection.</li>
                    <li>New clinic hours: 8AM – 5PM, Mon–Sat.</li>
                </ul>
            </div>
        </div>

    </div>

</div>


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

const monthNames = [
    "January", "February", "March", "April", "May", "June",
    "July", "August", "September", "October", "November", "December"
];

let currentDate = new Date();
let currentMonth = currentDate.getMonth();
let currentYear = currentDate.getFullYear();

const currentMonthEl = document.getElementById("calendarTitle");
const daysContainer = document.getElementById("daysContainer");

function loadCalendar() {
    currentMonthEl.textContent = `${monthNames[currentMonth]} ${currentYear}`;
    daysContainer.innerHTML = "";

    let firstDay = new Date(currentYear, currentMonth, 1).getDay();
    let lastDay = new Date(currentYear, currentMonth + 1, 0).getDate();

    let weekdayIndex = (firstDay + 6) % 7;

    for (let i = 0; i < weekdayIndex; i++) {
        daysContainer.innerHTML += `<div class="empty"></div>`;
    }

    for (let day = 1; day <= lastDay; day++) {
        daysContainer.innerHTML += `
            <div class="day" onclick="selectDate(${day})">
                <span class="date-num">${day}</span>
            </div>`;
    }
}

function selectDate(day) {
    document.getElementById("detailName").innerText = "Selected Date";
    document.getElementById("detailInfo").innerText =
        `You selected ${monthNames[currentMonth]} ${day}, ${currentYear}.`;
}

document.getElementById("prevMonth").onclick = () => {
    currentMonth--;
    if (currentMonth < 0) {
        currentMonth = 11;
        currentYear--;
    }
    loadCalendar();
};

document.getElementById("nextMonth").onclick = () => {
    currentMonth++;
    if (currentMonth > 11) {
        currentMonth = 0;
        currentYear++;
    }
    loadCalendar();
};

loadCalendar();


// ---------- POPUP SELECTOR ----------
const calendarTitle = document.getElementById("calendarTitle");
const monthYearPopup = document.getElementById("monthYearPopup");
const popupMonth = document.getElementById("popupMonth");
const popupYear = document.getElementById("popupYear");
const applyDateBtn = document.getElementById("applyDateBtn");

calendarTitle.onclick = function() {
    popupMonth.value = currentMonth;
    popupYear.value = currentYear;
    monthYearPopup.style.display = "flex";
};

// Close popup when clicking outside
monthYearPopup.onclick = function(e) {
    if (e.target === monthYearPopup) {
        monthYearPopup.style.display = "none";
    }
};

// Apply selected month/year
applyDateBtn.onclick = function() {
    currentMonth = parseInt(popupMonth.value);
    currentYear = parseInt(popupYear.value);

    loadCalendar();
    monthYearPopup.style.display = "none";
};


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

