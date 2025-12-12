<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{

    // ============================================
    // LOGIN FUNCTION
    // ============================================
    public function login(Request $request)
    {
        // Login expects 'email' + 'password'
        $credentials = [
            'email' => $request->email,
            'password' => $request->password,
        ];

        if (!Auth::attempt($credentials)) {
            return back()->with('error', 'Invalid email or password.');
        }

        $user = Auth::user();

        if ($user->role === 'Admin') {
            return redirect()->route('ADMINhome');
        }

        if ($user->role === 'Student') {
            return redirect()->route('student-home');
        }

        return redirect('/login')->with('error', 'Role not recognized.');
    }



    // ============================================
    // ADD ACCOUNT FUNCTION (STORE)
    // ============================================
    public function store(Request $request)
    {
        $role = $request->role;

        // VALIDATION
        if ($role === 'Student') {
            $request->validate([
                'name' => 'required|string|max:255',
                'student_number' => 'required|string|max:255',
                'student_email' => 'required|email|unique:users,email',
                'course' => 'required|string|max:255',
                'year_level' => 'required|string|max:255',
                'student_password' => 'required|min:6',
                'photo' => 'nullable|image|max:2048',
            ]);
        }

        if ($role === 'Admin') {
            $request->validate([
                'name' => 'required|string|max:255',
                'admin_number' => 'required|string|max:255',
                'admin_email' => 'required|email|unique:users,email',
                'department' => 'required|string|max:255',
                'admin_password' => 'required|min:6',
                'photo' => 'nullable|image|max:2048',
            ]);
        }

        // CREATE USER
        $user = new User();
        $user->name = $request->name;
        $user->role = $role;

        // STUDENT FIELDS
        if ($role === 'Student') {
            $user->student_number = $request->student_number;
            $user->email = $request->student_email; // important: goes to 'email' column
            $user->course = $request->course;
            $user->year_level = $request->year_level;
            $user->password = Hash::make($request->student_password);
        }

        // ADMIN FIELDS
        if ($role === 'Admin') {
            $user->admin_number = $request->admin_number;
            $user->email = $request->admin_email; // important: goes to 'email' column
            $user->department = $request->department;
            $user->password = Hash::make($request->admin_password);
        }

        // PHOTO UPLOAD
        if ($request->hasFile('photo')) {
            $photoName = time() . '.' . $request->photo->extension();
            $request->photo->move(public_path('uploads'), $photoName);
            $user->photo = $photoName;
        }

        $user->save();

        return redirect()->back()->with('success', 'Account Created Successfully!');
    }

    public function search(Request $request)
{
    $query = strtolower($request->q);

    $pages = [
        'lower ground' => route('student-lowerground'),
        'upper ground' => route('student-upperground'),
        'second floor' => route('student-secondfloor'),
        'clinic' => route('student-clinic'),
        'room' => route('student-room'),
        'lab' => route('student-room'),
        'home' => route('student-home'),
    ];

    foreach ($pages as $keyword => $url) {
        if (str_contains($query, strtolower($keyword))) {
            return redirect($url);
        }
    }

    return back()->with('error', 'No matching page found.');
}

public function editProfile()
{
    $user = auth()->user();
    return view('STUDENT.edit-profile', compact('user'));
}

public function TeditProfile()
{
    $user = auth()->user();
    return view('TEACHER.edit-profile', compact('user'));
}

public function logout()
{
    Auth::logout();
    return redirect()->route('login');
}

}
