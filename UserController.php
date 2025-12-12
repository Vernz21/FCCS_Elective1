<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // ------------------------
    // REGISTER USER
    // ------------------------
    public function register(Request $request)
    {
        // Validate Input
        $validated = $request->validate([
            'name' => ['required', 'min:3'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:8']
        ]);

        // Create new user
        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password'])
        ]);

        return redirect()->route('login')->with('success', 'Registration successful! Please log in.');
    }


    // ------------------------
    // LOGIN USER
    // ------------------------
    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required'],
            'password' => ['required']
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {
            return redirect()->route('student-home');
        }

        return back()->with('error', 'Invalid email or password.');
    }


    // ------------------------
    // ADMIN ADD ACCOUNT
    // ------------------------
    public function adminAdd(Request $request)
    {
        // Validate inputs
        $validated = $request->validate([
            'student_id'      => 'required',
            'name'            => 'required|min:3',
            'student_number'  => 'required',
            'email'           => 'required|email|unique:users,email',
            'course'          => 'required',
            'year_level'      => 'required',
            'admin_id'        => 'required',
            'admin_number'    => 'required',
            'department'      => 'required',
        ]);

        // Insert user in DB
        User::create([
            'student_id'     => $validated['student_id'],
            'name'           => $validated['name'],
            'student_number' => $validated['student_number'],
            'email'          => $validated['email'],
            'course'         => $validated['course'],
            'year_level'     => $validated['year_level'],
            'role'           => 'student',
            'password'       => Hash::make('password123'), // default password
        ]);

        User::create([
            'admin_id'     => $validated['admin_id'],
            'name'           => $validated['name'],
            'admin_number' => $validated['admin_number'],
            'email'          => $validated['email'],
            'department'     => $validated['department'],
            'role'           => 'admin',
            'password'       => Hash::make('password123'), // default password
        ]);

        return back()->with('success', 'User added successfully!');
    }
}
