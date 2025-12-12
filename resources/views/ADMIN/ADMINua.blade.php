<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>USER ACCOUNT</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>

    <!-- TOP HEADER -->
    <header class="top-header">
        <div class="logo-left">
            <a href="{{ route('ADMINhome') }}">
                <img src="../images/header.png" alt="FCCS Logo">
            </a><br>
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
        <main class="panel">

            <div class="panel-inner">

                <!-- FILTER BAR -->
                <div class="filter-bar">
                    <select name="course_filter" id="course-select">
                    <option value="">Course</option>
                    @foreach ($courses as $course)
                     <option value="{{ $course->id }}">{{ $course->course_name }}</option>
                     @endforeach
                    </select>
                    <input type="text" name="search_query" placeholder="SEARCH">
                </div>

                <!-- ID CARD DISPLAY AREA -->
                <div class="card-grid" id="cardGrid">
    @foreach ($users as $user)

        <!-- Student Cards -->
        @if ($user->role === 'Student')
<div class="id-card" 
     data-course="{{ $user->studentDetail->course_id }}" 
     data-year="{{ $user->studentDetail->year_level_id }}">

    <img src="{{ $user->profile_pic ?? '/images/default.png' }}" alt="Profile">

    <h3>{{ $user->name }}</h3>

    <p><strong>Role:</strong> Student</p>
    <p><strong>Course:</strong> 
        {{ $user->studentDetail->course->course_name ?? 'N/A' }}
    </p>
    <p><strong>Year Level:</strong> 
        {{ $user->studentDetail->yearLevel->id ?? 'N/A' }}
    </p>
</div>
@endif


        <!-- Admin Cards -->
        @if ($user->role === 'Admin')
<div class="id-card" data-department="{{ $user->adminDetail->department_id }}">

    <img src="{{ $user->profile_pic ?? '/images/default.png' }}" alt="Profile">

    <h3>{{ $user->name }}</h3>

    <p><strong>Role:</strong> Admin</p>
    <p><strong>Department:</strong> 
        {{ $user->adminDetail->department->department_name ?? 'N/A' }}
    </p>
</div>
@endif


    @endforeach
</div>
                <!-- BUTTONS -->
                <div class="panel-buttons">
                    <a href="{{ route('ADMINua-add') }}" class="add-btn">Add</a>
                    <button class="apply-btn">Apply</button>
                </div>

            </div>

        </main>

    </div>
    <script>
    const courseSelect = document.getElementById('course-select');
    const searchBox = document.querySelector("input[name='search_query']");

    courseSelect.addEventListener("change", filterCards);
    searchBox.addEventListener("input", filterCards);

    function filterCards() {
        const course = courseSelect.value;
        const search = searchBox.value.toLowerCase();

        // Always refresh the list
        const cards = document.querySelectorAll(".id-card");

        cards.forEach(card => {
            const name = card.querySelector("h3").textContent.toLowerCase();
            const cardCourse = card.getAttribute("data-course");

            const matchCourse = course === "" || cardCourse === course;
            const matchSearch = search === "" || name.includes(search);

            if (matchCourse && matchSearch) {
                card.style.display = "block";
            } else {
                card.style.display = "none";
            }
        });
    }
</script>



</body>
</html>



