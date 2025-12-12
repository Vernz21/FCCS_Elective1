<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\AdminDetail;
use App\Models\StudentDetail;
use App\Models\Course;
use App\Models\Department;
use App\Models\YearLevel;
use Illuminate\Support\Facades\Hash;

class AdminAccountController extends Controller
{
    public function store(Request $request)
    {
        // BASIC VALIDATION
        $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|in:Admin,Student',
        ]);

        // Convert role to ID
        $roleId = ($request->role === "Admin") ? 1 : 2;

        // CREATE USER
        $user = new User();
        $user->name = $request->name;
        $user->role_id = $roleId;

        // STUDENT
        if ($roleId == 2) {

            $request->validate([
                'student_email'    => 'required|email|unique:users,email',
                'student_password' => 'required|min:4',
                'course'           => 'required|exists:courses,id',
                'year_level'       => 'required|exists:year_levels,id',
            ]);

            $user->email = $request->student_email;
            $user->password = Hash::make($request->student_password);

        }
        // ADMIN
        else {

            $request->validate([
                'admin_email'    => 'required|email|unique:users,email',
                'admin_password' => 'required|min:4',
                'department'     => 'required|exists:departments,id',
            ]);

            $user->email = $request->admin_email;
            $user->password = Hash::make($request->admin_password);
        }

        // SAVE USER
        $user->save();

        // SAVE DETAILS
        if ($roleId == 2) {
            StudentDetail::create([
                'user_id'       => $user->id,
                'course_id'     => $request->course,
                'year_level_id' => $request->year_level,
            ]);
        } else {
            AdminDetail::create([
                'user_id'       => $user->id,
                'department_id' => $request->department,
            ]);
        }

        return back()->with('success', 'Account Successfully Added!');
    }

    public function index()
    {
        return view('ADMIN.ADMINua-add', [
            'courses'      => Course::all(),
            'departments'  => Department::all(),
            'yearLevels'   => YearLevel::all(),
        ]);
    }

    // Find the controller method that loads the ADMINClinic view:

public function showClinicPanel() // (or whatever the method is named)
{
    $users = User::with([
        'studentDetail.course',
        'studentDetail.yearLevel',
        'adminDetail.department'
    ])->get();

    $courses = Course::all();

    return view('ADMIN.ADMINclinic', compact('users', 'courses'));
}

public function showUAPanel()
{
    $users = User::with([
        'studentDetail.course',
        'studentDetail.yearLevel',
        'adminDetail.department'
    ])->get();

    $courses = Course::all();

    return view('ADMIN.ADMINua', compact('users', 'courses'));
}



public function showUserAccounts()
{
    $users = User::with(['course', 'department'])
                ->get();

    $courses = Course::all();

    return view('ADMINua_home', compact('users', 'courses'));
}

    
}
