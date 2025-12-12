<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title> IT ADMIN</title>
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
        <div class="content-area">
            <img src="../images/tamaraw.png" 
                 alt="Tamaraw Logo" class="center-logo">
            <span>IT ADMIN</span>
        </div>
        
    </div>

</body>
</html>



