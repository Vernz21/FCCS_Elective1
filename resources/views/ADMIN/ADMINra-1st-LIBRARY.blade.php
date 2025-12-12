<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IT ADMIN</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>

    <!-- TOP HEADER -->
    <header class="top-header">
        <div class="logo-left">
            <a href="{{ route('ADMINhome') }}">
                <img src="../images/header.png" alt="FCCS Logo">
            </a>
            <br>
            <span>IT ADMIN</span>
        </div>
    </header>

    <!-- MAIN WRAPPER -->
    <div class="main-container">

        <!-- SIDEBAR -->
        <aside class="sidebar">

            <div class="dropdown">
                <a href="{{ route('ADMINua_home')}}" class="sidebar-btn">User Account</a>
                <div class="dropdown-content">
                    <a href="{{ route('ADMINua')}}">Student</a>
                    <a href="{{ route('ADMINua') }}">Admin</a>
                    <a href="{{ route('ADMINua') }}">Clinic</a>
                    
                </div>
            </div>

            <a href="{{ route('ADMINra') }}" class="sidebar-btn">Room Admin</a>
            <a href="{{ route('ADMINclinic') }}" class="sidebar-btn">Clinic</a>

        </aside>

        <!-- CONTENT AREA -->
        <div class="content-area room-container"> 
    <div class="room-title">ROOM 101</div>

    <!-- SCROLLABLE GRID WRAPPER -->
    <div class="schedule-wrapper">
        <div class="schedule-grid">

            <!-- HEADER -->
            <div class="time-slot"></div>
            <div class="day-header">MON</div>
            <div class="day-header">TUE</div>
            <div class="day-header">WED</div>
            <div class="day-header">THUR</div>
            <div class="day-header">FRI</div>
            <div class="day-header">SAT</div>

            @php
                $hours = [
                    "7:00 AM","7:30 AM", "8:00 AM","8:30 AM", "9:00 AM","9:30 AM", 
                    "10:00 AM","10:30 AM", "11:00 AM","11:30 AM", "12:00 PM", 
                    "12:30 AM","1:00 PM", "1:30 PM", "2:00 PM","2:30 PM",
                    "3:00 PM", "3:30 PM", "4:00 PM", "4:30 PM", "5:00 PM", 
                    "5:30 PM","6:00 PM", "6:30 PM", "7:00 PM","7:30 PM",
                ];
            @endphp

            @foreach ($hours as $time)
                <!-- TIME LABEL -->
                <div class="time-slot">{{ $time }}</div>

                <!-- 6 DAY SLOTS -->
                @for ($i = 1; $i <= 6; $i++)
                    <div class="schedule-cell">
                        <div class="available-block"></div>
                    </div>
                @endfor

            @endforeach
        </div>
    </div>

    <!-- BUTTONS -->
    <div class="button-footer">
        <button class="back-btn" onclick="history.back()">⬅</button>
        
        <div class="action-buttons">
            <button class="edit-btn">Edit</button>
            <button class="apply-btn">Apply</button>
        </div>
    </div>

</div>


    </div>

</body>
</html>
