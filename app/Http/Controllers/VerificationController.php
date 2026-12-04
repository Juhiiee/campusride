<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\StudentProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class VerificationController extends Controller
{
    /**
     * Display the rejected application and latest rejection reason.
     */
    public function rejected(): View
    {
        $studentProfile = Auth::user()->studentProfile;

        $rejectionReview = $studentProfile
            ->verificationReviews()
            ->where('decision', 'rejected')
            ->latest('reviewed_at')
            ->first();

        return view('verification.rejected', compact('rejectionReview'));
    }

    /**
     * Resubmit a rejected student application.
     */
    public function resubmit(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'resubmission_message' => [
                'required',
                'string',
                'min:10',
                'max:2000',
            ],
            'proof_document' => [
                'required',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120',
            ],
        ]);

        $studentProfile = Auth::user()->studentProfile;

        if (!$studentProfile) {
            abort(403, 'Student profile not found.');
        }

        if ($studentProfile->verification_status !== 'rejected') {
            throw ValidationException::withMessages([
                'application' => 'Only rejected applications can be resubmitted.',
            ]);
        }

        // Store the new document privately.
        $newDocumentPath = $request->file('proof_document')
            ->store('student-verification', 'local');

        $oldDocumentPath = $studentProfile->proof_document_path;

        try {
            DB::transaction(function () use (
                $studentProfile,
                $validated,
                $newDocumentPath
            ) {
                $profile = StudentProfile::whereKey($studentProfile->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($profile->verification_status !== 'rejected') {
                    throw ValidationException::withMessages([
                        'application' => 'This application is no longer eligible for resubmission.',
                    ]);
                }

                $profile->update([
                    'proof_document_path' => $newDocumentPath,
                    'resubmission_message' => $validated['resubmission_message'],
                    'verification_status' => 'pending',
                    'verified_by' => null,
                    'verified_at' => null,
                ]);
            });
        } catch (\Throwable $exception) {
            Storage::disk('local')->delete($newDocumentPath);

            throw $exception;
        }

        // Remove the old document only after the database update succeeds.
        if ($oldDocumentPath && $oldDocumentPath !== $newDocumentPath) {
            Storage::disk('local')->delete($oldDocumentPath);
        }

        return redirect()
            ->route('verification.pending')
            ->with('status', 'Your corrected application has been resubmitted successfully.');
    }
}
