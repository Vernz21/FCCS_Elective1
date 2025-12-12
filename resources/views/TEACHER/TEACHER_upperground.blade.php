<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=
    , initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Lower Lower Ground</title>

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
            to {
                opacity: 1;
            }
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
            transition: background 0.2s ease;
        }

        .room-info button:hover {
            background: #ecd71b;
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

        /* POPUP OVERLAY */
    .popup-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        backdrop-filter: blur(3px);
        background: rgba(0, 0, 0, 0.45);
        justify-content: center;
        align-items: center;
        z-index: 999;
    }

    .popup-box {
        width: 400px;
        background: white;
        padding: 25px;
        border-radius: 15px;
        font-family: Arial;
        animation: popIn .25s ease-out;
    }

    @keyframes popIn {
        from { transform: scale(.8); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }

    .popup-box h2 {
        font-size: 20px;
        margin-bottom: 15px;
    }

    .popup-box label {
        display: block;
        margin-top: 10px;
        font-weight: bold;
    }

    .popup-box input {
        width: 100%;
        padding: 7px;
        margin-top: 5px;
        border-radius: 6px;
        border: 1px solid #888;
    }

    .popup-buttons {
        display: flex;
        justify-content: space-between;
        margin-top: 20px;
    }

    .book-btn {
        background: #1fae00;
        padding: 10px 20px;
        border: none;
        border-radius: 7px;
        color: #fff;
        cursor: pointer;
        font-weight: bold;
    }

    .cancel-btn {
        background: #c5c5c5;
        padding: 10px 20px;
        border: none;
        border-radius: 7px;
        cursor: pointer;
        font-weight: bold;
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

<div class="popup-overlay" id="popupOverlay">
    <div class="popup-box">
        <h2 id="popupRoomTitle">REQUEST OPEN - ROOM</h2>

        <label>BOOKING SUBJECT:</label>
        <input type="text" id="subject">

        <label>RESERVED BY:</label>
        <input type="text" id="reservedBy">

        <label>BOOKING TIME:</label>
        <div style="display: flex; gap: 10px;">
            <input type="time" id="timeStart" style="flex:1;">
            <input type="time" id="timeEnd" style="flex:1;">
        </div>

        <label>CLASS COURSE:</label>
        <input type="text" id="course">

        <div class="popup-buttons">
            <button class="book-btn">BOOK</button>
            <button class="cancel-btn" id="cancelPopup">CANCEL</button>
        </div>
    </div>
</div>

<div class="room-card-container">

    <div class="room-card">
    <img src="../images/homepage2.png" alt="Room Image">
    <div class="room-info">
        <h3>ROOM 111</h3>
        <p>Status: <span style="color: green;">Available</span></p>
        <p>Next Class: None</p>
        <p>Capacity: 40</p>
        <small>Room is free for booking.</small>
        <button class="openPopup">BOOK</button>
    </div>
</div>

<div class="room-card">
    <img src="../images/homepage2.png" alt="Room Image">
    <div class="room-info">
        <h3>ROOM 112</h3>
        <p>Status: <span style="color: red;">Not Available</span></p>
        <p>Course: BSCS 2B</p>
        <p>Professor: Mr. Santos</p>
        <small>Ends at: 2:30 PM</small>
        <button disabled style="background: gray; cursor: not-allowed;">BOOK</button>
    </div>
</div>

<div class="room-card">
    <img src="../images/homepage2.png" alt="Room Image">
    <div class="room-info">
        <h3>ROOM 113</h3>
        <p>Status: <span style="color: green;">Available</span></p>
        <p>No ongoing class</p>
        <p>Projector: Working</p>
        <small>Reserved slots: 0</small>
        <button class="openPopup">BOOK</button>
    </div>
</div>

<div class="room-card">
    <img src="../images/homepage2.png" alt="Room Image">
    <div class="room-info">
        <h3>ROOM 104</h3>
        <p>Status: <span style="color: red;">Not Available</span></p>
        <p>Course: BSTM 1A</p>
        <p>Professor: Mrs. Dela Cruz</p>
        <small>Ends at: 5:00 PM</small>
        <button disabled style="background: gray; cursor: not-allowed;">BOOK</button>
    </div>
</div>

<div class="room-card">
    <img src="../images/homepage2.png" alt="Room Image">
    <div class="room-info">
        <h3>TRAINING KITCHEN 1</h3>
        <p>Status: <span style="color: green;">Available</span></p>
        <p>Ideal for small meetings</p>
        <p>Aircon: OK</p>
        <small>Max capacity: 20</small>
        <button class="openPopup">BOOK</button>
    </div>
</div>

<div class="room-card">
    <img src="../images/homepage2.png" alt="Room Image">
    <div class="room-info">
        <h3>FUNCTION ROOM</h3>
        <p>Status: <span style="color: red;">Not Available</span></p>
        <p>Course: BSIT 3C</p>
        <p>Professor: Sir Reyes</p>
        <small>Ends at: 12:15 PM</small>
        <button disabled style="background: gray; cursor: not-allowed;">BOOK</button>
    </div>
</div>

<div class="room-card">
    <img src="../images/homepage2.png" alt="Room Image">
    <div class="room-info">
        <h3>CAFETERIA</h3>
        <p>Status: <span style="color: green;">Available</span></p>
        <p>Quiet room</p>
        <p>Lights: Good</p>
        <small>No scheduled class today</small>
        <button class="openPopup">BOOK</button>
    </div>
</div>

<div class="room-card">
    <img src="../images/homepage2.png" alt="Room Image">
    <div class="room-info">
        <h3>COMMERCIAL KITCHEN</h3>
        <p>Status: <span style="color: red;">Not Available</span></p>
        <p>Used for: Study Session</p>
        <p>Facilitator: Library Staff</p>
        <small>Reopens: 4:00 PM</small>
        <button disabled style="background: gray; cursor: not-allowed;">BOOK</button>
    </div>
</div>

<div class="room-card">
    <img src="../images/homepage2.png" alt="Room Image">
    <div class="room-info">
        <h3>DEMO KITCHEN</h3>
        <p>Status: <span style="color: green;">Available</span></p>
        <p>Nurse on duty: Yes</p>
        <p>Open for consultations</p>
        <small>Emergency-ready</small>
        <button class="openPopup">BOOK</button>
    </div>
</div>


</div>

<script>

    const popup = document.getElementById("popupOverlay");
    const cancelBtn = document.getElementById("cancelPopup");
    const roomTitle = document.getElementById("popupRoomTitle");

    let selectedRoomCard = null; // Track kung aling room ang bino-book

    // OPEN POPUP WHEN ROOM BOOK BUTTON IS CLICKED
    document.querySelectorAll(".openPopup").forEach(btn => {
        btn.addEventListener("click", function () {

            selectedRoomCard = this.closest(".room-card");

            let room = selectedRoomCard.querySelector("h3").innerText;
            roomTitle.innerText = "REQUEST OPEN - " + room;

            popup.style.display = "flex";
        });
    });

    // BOOK BUTTON INSIDE POPUP → MAKE ROOM "PENDING REQUEST"
    document.querySelector(".book-btn").addEventListener("click", function () {
        if (!selectedRoomCard) return;

        // Get time values
        let start = document.getElementById("timeStart").value;
        let end = document.getElementById("timeEnd").value;

        // Optional: You can validate if needed
        // if (!start || !end) return alert("Please select a time range!");

        // Update Status
        let statusSpan = selectedRoomCard.querySelector("p span");
        statusSpan.innerText = "Pending Request";
        statusSpan.style.color = "orange";

        // Disable BOOK BUTTON sa room card
        let btn = selectedRoomCard.querySelector("button");
        btn.disabled = true;
        btn.style.background = "gray";
        btn.style.cursor = "not-allowed";
        btn.classList.remove("openPopup");

        // Close popup
        popup.style.display = "none";

        // Clear inputs
        document.getElementById("subject").value = "";
        document.getElementById("reservedBy").value = "";
        document.getElementById("timeStart").value = "";
        document.getElementById("timeEnd").value = "";
        document.getElementById("course").value = "";

        selectedRoomCard = null;
    });

    // CANCEL POPUP
    cancelBtn.addEventListener("click", () => {
        popup.style.display = "none";
    });

    // CLOSE WHEN CLICKING OUTSIDE
    popup.addEventListener("click", (e) => {
        if (e.target === popup) popup.style.display = "none";
    });


    // CLOCK UPDATE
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


    // SIDEBAR TOGGLE
    const sidebar = document.querySelector(".sidebar");
    const toggle = document.querySelector(".toggle");
    if (localStorage.getItem("sidebarState") === "closed") {
        sidebar.classList.add("close");
    }
    toggle.onclick = () => {
        sidebar.classList.toggle("close");
        localStorage.setItem("sidebarState", sidebar.classList.contains("close") ? "closed" : "open");
    };


    // PROFILE DROPDOWN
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


    // IMAGE SWAP EFFECT
    document.querySelectorAll('.swap-img').forEach(img => {
        img.style.backgroundImage = `url('${img.dataset.img1}')`;
        img.style.setProperty('--hover-img', `url('${img.dataset.img2}')`);
    });

</script>



</body>
</html>