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
                <a href="/ADMINra-1st" class="floor-btn">Lower Floor</a>
            </div>
            <div class="floor-buttons">
                <a href="/ADMINra-2nd" class="floor-btn">Upper Floor</a>
            </div>
            <div class="floor-buttons">
                <a href="/ADMINra-3rd" class="floor-btn">Second Floor</a>
            </div>
        </div>
        

    </div>

</body>
</html>
