<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>ROOM ADMIN</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>

    <!-- TOP HEADER -->
    <header class="top-header">
        <div class="logo-left">
            <a href="/ADMINhome"><img src="../images/header.png" alt="FCCS Logo"></a><br>
            <span>IT ADMIN</span>
        </div>
    </header>

    <!-- MAIN WRAPPER -->
    <div class="main-container">

        <!-- SIDEBAR -->
        <aside class="sidebar">

        <div class="dropdown">
            <a href="{{ route('ADMINua_home') }}" class="sidebar-btn">User Account</a>
            <div class="dropdown-content">
                <a href="/ADMINua">Student</a>
                <a href="/ADMINua">Admin</a>
                <a href="/ADMINua">Clinic</a>
            </div>
        </div>

        <a href="/ADMINra" class="sidebar-btn">Room Admin</a>
        <a href="/ADMINclinic" class="sidebar-btn">Clinic</a>

        </aside>

        <!-- CONTENT AREA -->
        <div class="floor-area">
          <div class="floor">
            <div class="floor-buttons">
                <a href="/ADMINra-1st-101" class="floor-btn">ROOM 101</a>
            </div>
            <div class="floor-buttons">
                <a href="/ADMINra-1st-102" class="floor-btn">ROOM 102</a>
            </div>
            <div class="floor-buttons">
                <a href="/ADMINra-1st-103" class="floor-btn">ROOM 103</a>
            </div>
            <div class="floor-buttons">
                <a href="/ADMINra-1st-104" class="floor-btn">ROOM 104</a>
            </div>
            <div class="floor-buttons">
                <a href="/ADMINra-1st-105" class="floor-btn">ROOM 105</a>
            </div>
            <div class="floor-buttons">
                <a href="/ADMINra-1st-106" class="floor-btn">ROOM 106</a>
            </div>
            <div class="floor-buttons">
                <a href="/ADMINra-1st-107" class="floor-btn">ROOM 107</a>
            </div>
            <div class="floor-buttons">
                <a href="/ADMINra-1st-LIBRARY" class="floor-btn">LIBRARY</a>
            </div>
            <div class="floor-buttons">
                <a href="/ADMINra-1st-CLINIC" class="floor-btn">CLINIC</a>
            </div>
        </div>
        

    </div>

</body>
</html>
