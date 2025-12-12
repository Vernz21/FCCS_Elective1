<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>CLINIC</title>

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
    margin-left: 300px; 
    margin-top: 120px;
    padding: 40px;
    display: flex;
    gap: 40px;
   
    background: #004d00;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.5);
    width: 1200px;   
    padding: 30px;
}

.clinic-calendar {
    
    background: #f0f0f0; 
    width: 1200px; 
    padding: 20px;
    border-radius: 20px;
}

.calendar-header {
    background: #024d04; 
    padding: 10px 20px; 
    border-radius: 15px;
    color: white;
    text-align: center;
    font-size: 20px;
    margin-bottom: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.calendar-header h2 {
    margin: 0;
    font-weight: normal; 
    cursor: pointer;
}

.calendar-header span {
    cursor: pointer;
    font-weight: bold;
    font-size: 26px; 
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
    cursor: pointer;
    transition: transform 0.1s;
}

.day:hover {
    transform: scale(1.02);
}

.day p {
    margin: 0;
    font-size: 11px; 
    line-height: 1.2;
}

.day strong {
    font-weight: 600;
}

.date-num {
    position: absolute;
    bottom: 10px;
    right: 12px;
    font-weight: bold;
    font-size: 18px;
    color: #444; 
}


.admitted {
    background: #34b934; 
    color: white;
}

.absent {
    background: #ff7474; 
    color: white;
}

.default-grey {
    background: #d9d9d9; 
    color: #444;
}

.day.admitted .date-num,
.day.absent .date-num {
    color: white; 
}

.day.default-grey .date-num {
    color: #444;
}

.empty {
    background: #d9d9d9;
    border-radius: 15px;
}



.clinic-sidepanel {
    width: 600px; 
    display: flex;
    flex-direction: column;
    gap: 20px;
}


.details-box {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 3px 10px rgba(0,0,0,0.2);
}

.details-header {
    background: #024d04; 
    padding: 15px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-radius: 20px 20px 0 0; 
}
.details-header h3 {
    color: white;
    margin: 0;
    font-size: 18px;
}

.details-content {
    padding: 20px;
    display: flex;
    flex-direction: column;
    gap: 10px; 
}


.admission-card {
    background: white;
    padding: 10px;
    border-radius: 5px;
   
    border: 1px solid #ccc; 
    font-size: 13px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    cursor: pointer;
    transition: background 0.2s;
    line-height: 1.5;
}

.admission-card.highlight {
    background: #ff7474; 
    color: white;
}

.admission-card p {
    margin: 2px 0;
}

.admission-card strong {
    font-weight: 700;
}

.admission-card .time {
    display: block;
    font-size: 11px;
    color: #444;
    text-align: right;
    margin-top: 5px;
}

.admission-card.highlight .time {
    color: white;
}


.form-box {
    background: #f5f5f5;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.2);
    padding: 15px;
    margin-bottom: 20px;
}

.form-box label {
    display: block;
    margin-top: 10px;
    font-weight: 600;
    font-size: 14px;
}

.form-box input[type="text"],
.form-box input[type="number"],
.form-box select,
.form-box textarea {
    width: 100%;
    padding: 8px;
    margin-top: 5px;
    border: 1px solid #ccc;
    border-radius: 5px;
    box-sizing: border-box;
    font-size: 14px;
}

.form-box button {
    display: block;
    width: 100%;
    padding: 10px;
    margin-top: 20px;
    background: #024d04;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
    transition: background 0.2s;
}

.form-box button:hover {
    background: #003f00;
}


.announcement-box {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 3px 10px rgba(0,0,0,0.2);
}
.announcement-content {
    padding: 20px;
}
.announcement-content p {
    margin: 0 0 5px 0;
    font-weight: bold;
}
.announcement-content ul {
    margin-top: 0;
    margin-bottom: 15px;
    padding-left: 20px;
    font-size: 14px;
}


.hidden {
    display: none;
}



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
                    <a href="{{ route('clinic-home') }}">
                        <img src="../images/home.png">
                        <span class="text nav-text">Home</span>
                    </a>
                    <span class="tooltip">Home</span>
                </li>
                <li class="nav-link">
                    <a href="{{ route('clinic-clinic') }}">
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

    <div class="ui-date">
        <img src="/images/calendar.png" class="ui-icon">
        <span id="liveDate">Today</span>
    </div>

    <div class="ui-time">
        <img src="/images/clock.png" class="ui-icon">
        <span id="liveTime">--:-- --</span>
    </div>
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


    <div class="clinic-wrapper">

    <div class="clinic-calendar">

        <div class="calendar-header">
            <span id="prevMonth" class="arrow-btn">&lt;</span>
            <h2 id="calendarTitle"></h2> 
            <span id="nextMonth" class="arrow-btn">&gt;</span>
        </div>
        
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

    <div class="clinic-sidepanel">

        <div class="details-box" id="recordsBox">
            <div class="details-header">
                <h3 id="recordHeaderTitle">Admit - <span id="selectedDateDisplay">No Date Selected</span></h3>
                <img src="/images/logo1.png" alt="Note Icon" style="width: 20px; filter: invert(1);"> 
            </div>

            <div class="details-content" id="admissionRecords">
                <p>Click a day on the calendar to view its admission records and input new ones.</p>
            </div>
        </div>
        
        <div class="form-box hidden" id="admissionFormBox">
            <div class="form-header">
                <h3 id="formHeaderTitle">New Admission - <span id="formDateDisplay">Select a Date</span></h3>
            </div>
            <form id="admissionForm">
                <label for="studentId">Student ID:</label>
                <input type="text" id="studentId" name="studentId" required placeholder="Ex: 202310067">

                <label for="name">Name:</label>
                <input type="text" id="name" name="name" required placeholder="Ex: Dela Cruz, Juan">

                <label for="course">Course:</label>
                <input type="text" id="course" name="course" required placeholder="Ex: BSIT">

                <label for="reason">Reason:</label>
                <input type="text" id="reason" name="reason" required placeholder="Ex: Common Cold">

                <label for="bp">BP:</label>
                <input type="text" id="bp" name="bp" placeholder="Ex: Normal / 120/80">

                <label for="temp">Temp (C):</label>
                <input type="number" step="0.1" id="temp" name="temp" placeholder="Ex: 37.69">

                <label for="medicine">Medicine/Grams:</label>
                <input type="text" id="medicine" name="medicine" placeholder="Ex: Paracetamol (Biogesic) 500mg">

                <label for="action">Action:</label>
                <input type="text" id="action" name="action" placeholder="Ex: Rest for an hour">

                <button type="submit">Submit Admission</button>
            </form>
        </div>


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
// --- Clock and Date Update (Keep original logic) ---
function updateClock() {
    const timeBox = document.getElementById("liveTime");
    const dateBox = document.getElementById("liveDate");

    const now = new Date();

    // TIME
    let hours = now.getHours();
    const minutes = now.getMinutes().toString().padStart(2, "0");
    const ampm = hours >= 12 ? "PM" : "AM";
    hours = hours % 12 || 12;
    timeBox.textContent = `${hours}:${minutes} ${ampm}`;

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
const admissionRecordsEl = document.getElementById("admissionRecords");
const selectedDateDisplayEl = document.getElementById("selectedDateDisplay");
const formDateDisplayEl = document.getElementById("formDateDisplay");
const admissionFormBoxEl = document.getElementById("admissionFormBox");
const admissionFormEl = document.getElementById("admissionForm");

let selectedDay = null; // To track the currently selected day

// --- SAMPLE DATA SIMULATION (Logic from previous response) ---
const sampleAdmissionData = {
    // Format: YYYY-M-D
    "2025-9-1": [
        { id: "202310067", name: "Dela Cruz, Juan", course: "BSIT", time: "10:26 AM", reason: "Common Cold", bp: "Normal", temp: "37.69 C", medicine: "Paracetamol (Biogesic)", grams: "500mg", action: "Rest for an Hour", dischargeTime: "11:30 AM" },
        { id: "202310068", name: "Reyes, Maria", course: "BSED", time: "11:00 AM", reason: "Headache", bp: "110/70", temp: "36.8 C", medicine: "Ibuprofen", grams: "200mg", action: "Hydration", dischargeTime: "" },
    ],
    "2025-9-2": [
        { id: "202310069", name: "Santos, Pedro", course: "BSECE", time: "09:00 AM", reason: "Muscle Spasm", bp: "Normal", temp: "36.5 C", medicine: "Muscle Rub", grams: "-", action: "Massage", dischargeTime: "" },
    ],
    "2025-9-3": [
        { id: "202310070", name: "Cruz, Anna", course: "BSME", time: "11:00 AM", reason: "Fever", bp: "120/80", temp: "38.5 C", medicine: "Paracetamol", grams: "500mg", action: "Go Home", dischargeTime: "" },
        { id: "202310071", name: "Garcia, Jose", course: "BSBA", time: "1:00 PM", reason: "Diarrhea", bp: "110/70", temp: "37.0 C", medicine: "Loperamide", grams: "-", action: "Monitor", dischargeTime: "2:00 PM" },
        { id: "202310072", name: "Mendoza, Leah", course: "ABComm", time: "2:00 PM", reason: "Cough", bp: "Normal", temp: "36.9 C", medicine: "Cough Syrup", grams: "-", action: "Rest", dischargeTime: "" },
    ],
    "2025-9-17": [
        { id: "202310073", name: "Kim, Jessa", course: "BSA", time: "09:30 AM", reason: "Allergy", bp: "Normal", temp: "36.7 C", medicine: "Antihistamine", grams: "-", action: "Given Medicine", dischargeTime: "10:00 AM" },
    ],
    "2025-9-22": [
        // No records for this date, for the '0 Student 0 Teacher' look
    ]
};

function getDayCounts(year, month, day) {
    const key = `${year}-${month + 1}-${day}`; // Using 1-indexed month for key
    const records = sampleAdmissionData[key] || [];

    let studentCount = 0;
    let teacherCount = 0;
    
    records.forEach(record => {
        // Simplified check: assume ID starting with 20 is student, T is teacher
        if (record.id.startsWith('T')) { 
             teacherCount++;
        } else {
             studentCount++;
        }
    });

    let statusClass = 'default-grey'; // Start with grey

    if (studentCount > 0 || teacherCount > 0) {
        // Apply colors based on specific date (for the image match)
        if (day === 3) {
            statusClass = 'absent';
        } else if (day === 1 || day === 2 || day === 17) {
            statusClass = 'admitted';
        } else {
            statusClass = 'admitted'; // Default green if there are admissions
        }
    } else if (day === 22) {
         statusClass = 'default-grey'; // Explicitly keep day 22 grey (for image match)
    }

    return { student: studentCount, teacher: teacherCount, class: statusClass };
}

function loadCalendar() {
    currentMonthEl.innerHTML = `&lt; ${monthNames[currentMonth]} ${currentYear} &gt;`;
    daysContainer.innerHTML = "";

    let firstDay = new Date(currentYear, currentMonth, 1).getDay();
    let lastDay = new Date(currentYear, currentMonth + 1, 0).getDate();

    let weekdayIndex = (firstDay + 6) % 7; 

    // Render empty days for the previous month
    for (let i = 0; i < weekdayIndex; i++) {
        daysContainer.innerHTML += `<div class="empty"></div>`;
    }

    // Render current month days
    for (let day = 1; day <= lastDay; day++) {
        const counts = getDayCounts(currentYear, currentMonth, day);
        const dayClass = counts.class;

        // HTML structure for count display matching the image
        const countsHtml = `
            <p><strong class="${dayClass}"> ${counts.student} Student </strong></p>
            <p><strong class="${dayClass}"> ${counts.teacher} Teacher </strong></p>
        `;

        daysContainer.innerHTML += `
            <div class="day ${dayClass}" data-day="${day}" onclick="selectDate(this, ${day})">
                ${countsHtml}
                <span class="date-num">${day}</span>
            </div>`;
    }

    // Re-select logic
    if (selectedDay) {
        const dayElement = daysContainer.querySelector(`.day[data-day='${selectedDay}']`);
        if(dayElement) {
             selectDate(dayElement, parseInt(dayElement.dataset.day));
        } else {
            selectedDay = null;
            admissionFormBoxEl.classList.add('hidden');
            selectedDateDisplayEl.textContent = 'No Date Selected';
            admissionRecordsEl.innerHTML = '<p>Click a day on the calendar to view its admission records and input new ones.</p>';
        }
    }
}

// Function to generate HTML for an admission card
function createAdmissionCard(record, date, isNew = false) {
    const isDischarged = record.dischargeTime && record.dischargeTime.trim() !== '';
    const dischargeText = isDischarged ? `Discharge: ${record.dischargeTime}` : 'Admitted';
    const cardClass = isNew ? 'admission-card highlight' : 'admission-card';
    const gramsDisplay = record.grams && record.grams.trim() !== '-' ? record.grams : '';
    
    return `
        <div class="${cardClass}">
            <p><strong>Student:</strong> ${record.id}</p>
            <p><strong>Name:</strong> ${record.name}, <strong>Course:</strong> ${record.course}</p>
            <p><strong>Admitted:</strong> ${record.time}</p>
            <p><strong>Reason:</strong> ${record.reason}</p>
            <p><strong>BP:</strong> ${record.bp} | <strong>Temp:</strong> ${record.temp}</p>
            <p><strong>Medicine:</strong> ${record.medicine} ${gramsDisplay}</p>
            <p><strong>Action:</strong> ${record.action}</p>
            <p style="text-align: right;"><strong style="color: ${isDischarged ? 'red' : 'green'};">${dischargeText}</strong></p>
        </div>
    `;
}


function selectDate(dayElement, day) {
    // Remove highlight from previously selected day
    if (selectedDay) {
        const prevSelected = daysContainer.querySelector(`.day[data-day='${selectedDay}']`);
        if (prevSelected) {
            prevSelected.style.boxShadow = 'none';
        }
    }
    // Highlight the newly selected day
    dayElement.style.boxShadow = '0 0 0 3px #ffd000'; // Yellow/Gold border for selected
    selectedDay = day;

    // Update Header Titles and show the form
    const formattedDate = `${monthNames[currentMonth].substring(0, 3)} - ${day} / ${currentYear}`;
    selectedDateDisplayEl.textContent = formattedDate; // Right panel header
    formDateDisplayEl.textContent = formattedDate; // Form header
    
    // Show the form input box
    admissionFormBoxEl.classList.remove('hidden');

    // Load Admission Records for the selected date
    const key = `${currentYear}-${currentMonth + 1}-${day}`;
    const records = sampleAdmissionData[key] || [];
    
    admissionRecordsEl.innerHTML = ''; // Clear previous records

    if (records.length === 0) {
        admissionRecordsEl.innerHTML = `<p>No admissions recorded for ${formattedDate}.</p>`;
    } else {
        records.forEach(record => {
            admissionRecordsEl.innerHTML += createAdmissionCard(record, formattedDate);
        });
    }

    // Reset the form input fields
    admissionFormEl.reset();
}

// --- Calendar Navigation ---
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


// --- POPUP SELECTOR ---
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

    // Reset selection when month/year changes
    selectedDay = null; 
    
    loadCalendar();
    monthYearPopup.style.display = "none";
};


// --- Form Submission Simulation (For Demo) ---
document.getElementById('admissionForm').addEventListener('submit', function(e) {
    e.preventDefault();
    if (!selectedDay) {
        alert('Please select a date first!');
        return;
    }

    // Simulate getting current time
    const now = new Date();
    const time = `${now.getHours() % 12 || 12}:${now.getMinutes().toString().padStart(2, '0')} ${now.getHours() >= 12 ? 'PM' : 'AM'}`;

    // Get form data
    const newRecord = {
        id: document.getElementById('studentId').value,
        name: document.getElementById('name').value,
        course: document.getElementById('course').value,
        time: time,
        reason: document.getElementById('reason').value,
        bp: document.getElementById('bp').value,
        temp: document.getElementById('temp').value + ' C',
        medicine: document.getElementById('medicine').value.split(/\s+/).slice(0, -1).join(' '), // Extract medicine name
        grams: document.getElementById('medicine').value.split(/\s+/).slice(-1).join(' '), // Extract grams (last word)
        action: document.getElementById('action').value,
        dischargeTime: "", // Initially empty
    };
    if (newRecord.grams.toLowerCase().includes('mg') || newRecord.grams.toLowerCase().includes('g')) {
        // Keep grams if it looks like a dose
    } else {
        newRecord.medicine = document.getElementById('medicine').value;
        newRecord.grams = '-';
    }


    // Simulate saving the data (add to the sample data object)
    const key = `${currentYear}-${currentMonth + 1}-${selectedDay}`;
    if (!sampleAdmissionData[key]) {
        sampleAdmissionData[key] = [];
    }
    sampleAdmissionData[key].push(newRecord);

    alert(`Admission for ${newRecord.name} on ${monthNames[currentMonth]} ${selectedDay} saved!`);

    // Reload records for the day and refresh calendar to update count/color
    loadCalendar();
    const dayElement = daysContainer.querySelector(`.day[data-day='${selectedDay}']`);
    if (dayElement) {
        selectDate(dayElement, selectedDay); // Re-select to show the new record
    }
});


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