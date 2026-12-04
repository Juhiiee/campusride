<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureVerificationStatus
{
    /**
     * Restrict access according to student verification status.
     */
    public function handle(
        Request $request,
        Closure $next,
        string $status
    ): Response {
        $user = $request->user();

        // Only student accounts can pass this middleware.
        if (!$user || $user->role !== 'student') {
            abort(403, 'Student access only.');
        }

        $studentProfile = $user->studentProfile;

        // Fail closed if the student profile does not exist.
        if (!$studentProfile) {
            abort(403, 'Student profile not found.');
        }

        // Allow access if the requested status matches.
        if ($studentProfile->verification_status === $status) {
            return $next($request);
        }

        // Redirect according to the student's actual status.
        return match ($studentProfile->verification_status) {
            'pending' => redirect()->route('verification.pending'),
            'rejected' => redirect()->route('verification.rejected'),
            'verified' => redirect()->route('student.dashboard'),
            default => abort(403, 'Invalid verification status.'),
        };
    }
}
