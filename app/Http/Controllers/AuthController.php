<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class AuthController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function register(Request $request)
    {
        $request->validate([
            'student_number' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $studentData = DB::table('students_list')
            ->where('student_number', $request->student_number)
            ->where('email', $request->email)
            ->first();

        if (!$studentData) {
            return back()->withErrors([
                'student_number' => 'Numéro d\'inscription ou email invalide.'
            ])->withInput();
        }

        if ($studentData->is_registered) {
            return back()->withErrors([
                'student_number' => 'Ce compte a déjà été créé.'
            ])->withInput();
        }

        if (User::where('email', $request->email)->exists()) {
            return back()->withErrors([
                'email' => 'Un compte existe déjà avec cet email.'
            ])->withInput();
        }

        $user = User::create([
            'name' => $studentData->full_name,
            'email' => $request->email,
            'student_number' => $request->student_number,
            'program' => $studentData->program,
            'role' => 'student',
            'password' => Hash::make($request->password),
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        DB::table('students_list')
            ->where('student_number', $user->student_number)
            ->update(['is_registered' => true]);

        Auth::login($user);

        return redirect()->route('student.dashboard')
            ->with('success', 'Compte créé avec succès ! Bienvenue ' . $user->name);
            
    }

    public function showVerification()
    {
        return redirect()->route('home');
    }

    public function verifyCode(Request $request)
    {
        return redirect()->route('home');
    }

    public function resendCode()
    {
        return redirect()->route('home');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Aucun compte trouvé.'])->withInput();
        }

        if (!$user->is_active) {
            return back()->withErrors(['email' => 'Compte désactivé.'])->withInput();
        }

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password], $request->remember)) {
            $request->session()->regenerate();

            switch ($user->role) {
                case 'admin':
                    return redirect()->route('admin.dashboard');
                case 'librarian':
                    return redirect()->route('librarian.dashboard');
                case 'student':
                    return redirect()->route('student.dashboard');
                default:
                    return redirect()->route('home');
            }
        }

        return back()->withErrors(['password' => 'Mot de passe incorrect.'])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Déconnecté avec succès.');
    }
}