<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\WebLoginRequest;
use App\Models\Apartment;
use App\Models\Role;
use App\Models\User;
use Auth;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.adminLogin', ['pageTitle' => 'Login']);
    }
    public function login(WebLoginRequest $request)
    {
        $credentials = $request->only('phone', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            $isAdmin = Role::where('user_id', $user->id)
                ->where('role', 'admin')
                ->exists();

            if ($isAdmin) {
                return redirect()->route('admin.dashboard');
            }

            Auth::logout();
            return back()->withErrors([
                'role' => 'You are not authorized to access admin panel.'
            ])->withInput();
        }

        return back()->withErrors([
            'phone' => 'The provided credentials do not match our records.'
        ])->withInput();
    }
    public function dashboard()
    {
        return view('admin.dashboard', ['pageTitle' => 'Admin Dashboard']);
    }
    public function allUsers()
    {
        $users = User::all();
        return view('admin.allUsers', ['data' => $users, 'title' => 'All Users']);
    }
    public function apartments()
    {
        $apartments = Apartment::all();

        return view('admin.apartments', [
            'data' => $apartments,
            'title' => 'All Apartments'
        ]);
    }






    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }
    public function pending()
    {
        $pendingUsers = User::where('status', 'pending')->get();
        return view('admin.pending', ['data' => $pendingUsers, 'title' => 'pending-users']);
    }
    public function approve($id)
    {
        $user = User::findOrFail($id);
        $user->status = 'active';
        $user->save();

        return redirect()->back()->with('success', 'This account is approving');
    }

    public function reject($id)
    {
        $user = User::findOrFail($id);
        $user->status = 'rejected';
        $user->save();

        return redirect()->back()->with('error', 'This account is rejecting');
    }
    public function block($id)
    {
        $user = User::findOrFail($id);
        $user->status = 'blocked';
        $user->save();

        return redirect()->back()->with('error', 'This account is blocking');
    }
}
