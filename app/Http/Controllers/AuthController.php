<?php

namespace App\Http\Controllers;

use App\Models\StudentProfile;
use App\Models\EligibleStudent;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    /**
     * Display the student registration form.
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Look up an eligible student by enrollment number.
     */
    public function lookupEnrollment(Request $request)
    {
        $validated = $request->validate([
            'enrollment_number' => ['required', 'string', 'max:100'],
        ]);

        $student = EligibleStudent::where(
            'enrollment_number',
            trim($validated['enrollment_number'])
        )->first();

        if (!$student) {
            return response()->json([
                'message' => 'This enrollment number is not eligible for CampusRide registration.',
            ], 404);
        }

        if ($student->registered_user_id !== null) {
            return response()->json([
                'message' => 'This enrollment number has already been registered.',
            ], 409);
        }

        return response()->json([
            'student_name' => $student->student_name,
            'department' => $student->department,
            'program' => $student->program,
        ]);
    }

    /**
     * Register an eligible student.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'password' => [
                'required',
                'confirmed',
                Password::min(8),
            ],
            'enrollment_number' => [
                'required',
                'string',
                'max:100',
            ],
            'department' => ['required', 'string', 'max:255'],
            'program' => ['required', 'string', 'max:255'],
        ]);

        $user = DB::transaction(function () use ($validated) {

            $eligibleStudent = EligibleStudent::where(
                'enrollment_number',
                trim($validated['enrollment_number'])
            )
                ->lockForUpdate()
                ->first();

            if (!$eligibleStudent) {
                throw ValidationException::withMessages([
                    'enrollment_number' =>
                    'This enrollment number is not eligible for CampusRide registration.',
                ]);
            }

            if ($eligibleStudent->registered_user_id !== null) {
                throw ValidationException::withMessages([
                    'enrollment_number' =>
                    'This enrollment number has already been registered.',
                ]);
            }

            $detailsMatch =
                mb_strtolower(trim($validated['name'])) ===
                mb_strtolower(trim($eligibleStudent->student_name))
                &&
                mb_strtolower(trim($validated['department'])) ===
                mb_strtolower(trim($eligibleStudent->department))
                &&
                mb_strtolower(trim($validated['program'])) ===
                mb_strtolower(trim($eligibleStudent->program));

            if (!$detailsMatch) {
                throw ValidationException::withMessages([
                    'enrollment_number' =>
                    'Student details do not match the eligibility records.',
                ]);
            }

            $user = User::create([
                'name' => $eligibleStudent->student_name,
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => 'student',
                'is_active' => true,
            ]);

            StudentProfile::create([
                'user_id' => $user->id,
                'enrollment_number' => $eligibleStudent->enrollment_number,
                'department' => $eligibleStudent->department,
                'program' => $eligibleStudent->program,
                'verification_status' => 'pending',
                'proof_document_path' => null,
            ]);

            $eligibleStudent->update([
                'registered_user_id' => $user->id,
                'registered_at' => now(),
            ]);

            return $user;
        });

        // Send verification email after successful registration.
        $user->sendEmailVerificationNotification();

        return redirect()->route('login')->with(
            'status',
            'Registration successful! Please check your email and verify your email address. Your account will still require administrator verification.'
        );
    }

    /**
     * Display the login form.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Authenticate a student or administrator.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt($credentials)) {
            throw ValidationException::withMessages([
                'email' => 'The provided credentials are incorrect.',
            ]);
        }

        $request->session()->regenerate();

        $user = Auth::user();

        // Check whether the account is active.
        if (!$user->is_active) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'Your account is currently inactive. Contact the administrator.',
            ]);
        }

        // Administrators go directly to their dashboard.
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        // Reject unexpected account roles.
        if ($user->role !== 'student') {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'Your account has an invalid role. Contact the administrator.',
            ]);
        }

        // Require students to verify their email address.
        if (!$user->hasVerifiedEmail()) {
            return redirect()->intended(route('verification.notice'))->with(
                'status',
                'Please verify your email address before accessing CampusRide.'
            );
        }

        $studentProfile = $user->studentProfile;

        // A missing profile is a data-integrity issue.
        if (!$studentProfile) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'Your student profile could not be found. Contact the administrator.',
            ]);
        }

        // Redirect according to administrator verification status.
        return match ($studentProfile->verification_status) {

            'pending' => redirect()->route('verification.pending'),

            'rejected' => redirect()->route('verification.rejected'),

            'verified' => redirect()->route('student.dashboard'),

            default => (function () use ($request) {

                Auth::logout();

                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')->withErrors([
                    'email' => 'Your account has an invalid verification status. Contact the administrator.',
                ]);
            })(),
        };
    }

    /**
     * Log out the authenticated user.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with(
            'status',
            'You have been logged out successfully.'
        );
    }
}
