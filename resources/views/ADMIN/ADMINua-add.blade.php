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
    @if ($errors->any())
    <div style="color:red; padding:10px;">
        <strong>Validation Errors:</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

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
                    <a href="{{ route('ADMINua') }}">Student</a>
                    <a href="{{ route('ADMINua') }}">Admin</a>
                    <a href="{{ route('ADMINua') }}">Clinic</a>
                </div>
            </div>

            <a href="/ADMINra" class="sidebar-btn">Room Admin</a>
            <a href="/ADMINclinic" class="sidebar-btn">Clinic</a>

        </aside>

        <!-- CONTENT AREA -->
        <main class="panel">
            <div class="panel-inner">

                <div class="top-bar">
                    <h3>Add Account</h3>
                </div>

                <div class="form-container">

                    <!-- ⭐ FINAL WORKING FORM ⭐ -->
                    <form action="{{ route('ADMINua-add.post') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="form-grid">

                        <div class="input-group">
                            <label>Name</label>
                            <input type="text" name="name" required>
                        </div>

                        <div class="selection-content">
                            <label class="role-option">
                                <input type="radio" name="role" value="Student" required onchange="toggleRoleFields()">
                                Student
                            </label>

                            <label class="role-option">
                                <input type="radio" name="role" value="Admin" required onchange="toggleRoleFields()">
                                Admin
                            </label>
                        </div>

                    </div>

                    <div id="student-fields" style="display:none;" class="form-grid">
                        <div class="input-group">
                            <label>Student No.</label>
                            <input type="text" name="student_number">
                        </div>

                        <div class="input-group">
                            <label>Student Email</label>
                            <input type="email" name="student_email">
                        </div>

                        <div class="input-group">
                            <label>Course</label>
                            <select name="course">
                                <option value="">-- Select Course --</option>
                                @foreach ($courses as $course)
                                <option value="{{ $course->id }}">{{ $course->course_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="input-group">
                            <label>Year Level</label>
                            <select name="year_level">
                                <option value="">-- Select Year Level --</option>
                                @foreach ($yearLevels as $level)
                                    <option value="{{ $level->id }}">{{ $level->level_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="input-group">
                            <label>Password</label>
                            <input type="password" name="student_password">
                        </div>

                    </div>

                    <div id="admin-fields" style="display:none;" class="form-grid">

                        <div class="input-group">
                            <label>Admin No.</label>
                            <input type="text" name="admin_number">
                        </div>

                        <div class="input-group">
                            <label>Admin Email</label>
                            <input type="email" name="admin_email">
                        </div>

                        <div class="input-group">
                            <label>Department</label>
                            <select name="department">
                                <option value="">-- Select Department --</option>
                                @foreach ($departments as $dept)
                                    <option value="{{ $dept->id }}">{{ $dept->department_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="input-group">
                            <label>Password</label>
                            <input type="password" name="admin_password">
                        </div>

                    </div>

                    <div class="input-group">
                        <label>Photo</label>
                        <input type="file" name="photo">
                    </div>

                    <div class="submit-section">
                        <button type="submit" class="submit-btn">Add Account</button>
                    </div>

                    <div class="back-section">
                        <button class="back-btn" onclick="history.back()">⬅</button>
                    </div>

                    </form>

                    <script>
                    function toggleRoleFields() {
                        let role = document.querySelector('input[name="role"]:checked').value;

                        let studentFields = document.getElementById('student-fields');
                        let adminFields = document.getElementById('admin-fields');

                        if (role === "Student") {
                            studentFields.style.display = "block";
                            adminFields.style.display = "none";
                        } else {
                            studentFields.style.display = "none";
                            adminFields.style.display = "block";
                        }
                    }
                    </script>

                    <!-- ⭐ END FINAL FORM ⭐ -->

                </div>

                <!-- ⭐ PLACE CARDS UNDER THE FORM ⭐ -->
                <div class="card-grid" id="cardGrid"></div>

            </div>
        </main>

    </div>
</body>
</html>
