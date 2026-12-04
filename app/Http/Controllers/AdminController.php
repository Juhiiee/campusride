<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\EligibleStudent;
use App\Models\Ride;
use App\Models\RideParticipantContribution;
use App\Models\StudentProfile;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;


class AdminController extends Controller
{
    /**
     * Display the administrator dashboard with live database data.
     */
    public function index(): View
    {
        $statistics = [
            // Student statistics
            'total_students' => StudentProfile::count(),

            'active_students' => StudentProfile::whereHas(
                'user',
                fn($query) => $query->where('is_active', true)
            )->count(),

            'inactive_students' => StudentProfile::whereHas(
                'user',
                fn($query) => $query->where('is_active', false)
            )->count(),

            'pending_students' => StudentProfile::where(
                'verification_status',
                'pending'
            )->count(),

            'verified_students' => StudentProfile::where(
                'verification_status',
                'verified'
            )->count(),

            'rejected_students' => StudentProfile::where(
                'verification_status',
                'rejected'
            )->count(),

            'eligible_students' => EligibleStudent::count(),

            // Vehicle statistics
            'total_vehicles' => Vehicle::count(),

            // Ride statistics
            'total_rides' => Ride::count(),

            'scheduled_rides' => Ride::where(
                'status',
                'scheduled'
            )->count(),

            'completed_rides' => Ride::where(
                'status',
                'completed'
            )->count(),

            'cancelled_rides' => Ride::where(
                'status',
                'cancelled'
            )->count(),

            // Booking statistics
            'total_bookings' => Booking::count(),

            'pending_bookings' => Booking::where(
                'status',
                'pending'
            )->count(),

            'confirmed_bookings' => Booking::where(
                'status',
                'confirmed'
            )->count(),

            'rejected_bookings' => Booking::where(
                'status',
                'rejected'
            )->count(),

            'cancelled_bookings' => Booking::where(
                'status',
                'cancelled'
            )->count(),

            // Cost-sharing statistics
            'total_estimated_ride_cost' => (float) Ride::sum('total_cost'),

            'current_contributions_paise' => (int) RideParticipantContribution::where(
                'status',
                'current'
            )->sum('amount_paise'),
        ];

        // Pending verification applications
        $pendingApplications = StudentProfile::with('user')
            ->where('verification_status', 'pending')
            ->latest()
            ->paginate(10);

        // Recent student registrations
        $recentStudents = StudentProfile::with('user')
            ->latest()
            ->limit(5)
            ->get();

        // Recent rides
        $recentRides = Ride::with(['driver', 'vehicle'])
            ->withCount('confirmedBookings')
            ->latest()
            ->limit(5)
            ->get();

        // Recent bookings
        $recentBookings = Booking::with([
            'passenger',
            'ride.driver',
            'ride.vehicle',
        ])
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'statistics',
            'pendingApplications',
            'recentStudents',
            'recentRides',
            'recentBookings'
        ));
    }


    /**
     * Display the searchable administrator ride directory.
     */
    public function rides(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:scheduled,completed,cancelled'],
        ]);

        $query = Ride::query()
            ->with([
                'driver.studentProfile',
                'vehicle',
            ])
            ->withCount('confirmedBookings');

        // Search by route, driver, vehicle or enrollment number
        if (!empty($filters['q'])) {
            $search = trim($filters['q']);

            $query->where(function ($builder) use ($search) {
                $builder->where('origin', 'ILIKE', "%{$search}%")
                    ->orWhere('destination', 'ILIKE', "%{$search}%")
                    ->orWhereHas('driver', function ($driverQuery) use ($search) {
                        $driverQuery->where('name', 'ILIKE', "%{$search}%")
                            ->orWhere('email', 'ILIKE', "%{$search}%");
                    })
                    ->orWhereHas('vehicle', function ($vehicleQuery) use ($search) {
                        $vehicleQuery->where(
                            'registration_number',
                            'ILIKE',
                            "%{$search}%"
                        );
                    })
                    ->orWhereHas('driver.studentProfile', function ($profileQuery) use ($search) {
                        $profileQuery->where(
                            'enrollment_number',
                            'ILIKE',
                            "%{$search}%"
                        );
                    });
            });
        }

        // Filter by ride status
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        $rides = $query
            ->latest('departure_at')
            ->paginate(15)
            ->withQueryString();

        // Ride statistics
        $statistics = [
            'total' => Ride::count(),

            'scheduled' => Ride::where(
                'status',
                'scheduled'
            )->count(),

            'completed' => Ride::where(
                'status',
                'completed'
            )->count(),

            'cancelled' => Ride::where(
                'status',
                'cancelled'
            )->count(),
        ];

        return view('admin.rides.index', compact(
            'rides',
            'statistics',
            'filters'
        ));
    }



    /**
     * Display the complete details and CampusRide activity of a student.
     */
    public function showStudent(StudentProfile $studentProfile): View
    {
        $studentProfile->load([
            'user',
            'verificationReviews',
        ]);

        $user = $studentProfile->user;

        abort_unless($user, 404, 'Student account not found.');

        // Registered vehicles
        $vehicles = $user->vehicles()
            ->latest()
            ->get();

        // Rides offered by this student
        $rides = $user->rides()
            ->with('vehicle')
            ->withCount('confirmedBookings')
            ->latest('departure_at')
            ->paginate(10, ['*'], 'rides_page');

        // Bookings made by this student as a passenger
        $bookings = \App\Models\Booking::query()
            ->where('passenger_id', $user->id)
            ->with([
                'ride.driver',
                'ride.vehicle',
            ])
            ->latest()
            ->paginate(10, ['*'], 'bookings_page');

        // Student activity statistics
        $activityStatistics = [
            'vehicles' => $user->vehicles()->count(),
            'rides' => $user->rides()->count(),
            'bookings' => $user->bookings()->count(),
            'confirmed_bookings' => $user->bookings()
                ->where('status', 'confirmed')
                ->count(),
        ];

        return view('admin.students.show', compact(
            'studentProfile',
            'user',
            'vehicles',
            'rides',
            'bookings',
            'activityStatistics'
        ));
    }



    public function vehicles(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'type' => ['nullable', 'string', 'max:50'],
        ]);

        $query = Vehicle::query()
            ->with([
                'user.studentProfile',
            ]);

        if (!empty($filters['q'])) {
            $search = trim($filters['q']);

            $query->where(function ($builder) use ($search) {
                $builder->where('registration_number', 'ILIKE', "%{$search}%")
                    ->orWhere('vehicle_type', 'ILIKE', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'ILIKE', "%{$search}%")
                            ->orWhere('email', 'ILIKE', "%{$search}%");
                    })
                    ->orWhereHas('user.studentProfile', function ($profileQuery) use ($search) {
                        $profileQuery->where('enrollment_number', 'ILIKE', "%{$search}%");
                    });
            });
        }

        if (!empty($filters['type'])) {
            $query->where('vehicle_type', $filters['type']);
        }

        $vehicles = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $statistics = [
            'total' => Vehicle::count(),
            'types' => Vehicle::query()
                ->distinct()
                ->count('vehicle_type'),
        ];

        $vehicleTypes = Vehicle::query()
            ->select('vehicle_type')
            ->distinct()
            ->orderBy('vehicle_type')
            ->pluck('vehicle_type');

        return view('admin.vehicles.index', compact(
            'vehicles',
            'statistics',
            'vehicleTypes',
            'filters'
        ));
    }

    public function students(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:pending,verified,rejected'],
            'account_status' => ['nullable', 'in:active,inactive'],
        ]);

        $students = StudentProfile::query()
            ->with('user')

            // Search student details
            ->when($filters['q'] ?? null, function ($query, $search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery
                        ->where('enrollment_number', 'ilike', "%{$search}%")
                        ->orWhere('department', 'ilike', "%{$search}%")
                        ->orWhere('program', 'ilike', "%{$search}%")
                        ->orWhereHas('user', function ($userQuery) use ($search) {
                            $userQuery
                                ->where('name', 'ilike', "%{$search}%")
                                ->orWhere('email', 'ilike', "%{$search}%");
                        });
                });
            })

            // Filter by verification status
            ->when($filters['status'] ?? null, function ($query, $status) {
                $query->where('verification_status', $status);
            })

            // Filter by account status
            ->when($filters['account_status'] ?? null, function ($query, $accountStatus) {
                $query->whereHas('user', function ($userQuery) use ($accountStatus) {
                    $userQuery->where(
                        'is_active',
                        $accountStatus === 'active'
                    );
                });
            })

            ->latest()
            ->paginate(15)
            ->withQueryString();

        // Directory statistics
        $statistics = [
            'total' => StudentProfile::count(),

            'pending' => StudentProfile::where(
                'verification_status',
                'pending'
            )->count(),

            'verified' => StudentProfile::where(
                'verification_status',
                'verified'
            )->count(),

            'rejected' => StudentProfile::where(
                'verification_status',
                'rejected'
            )->count(),
        ];

        return view('admin.students.index', compact(
            'students',
            'statistics',
            'filters'
        ));
    }

    /**
     * Securely download a student's verification document.
     */
    public function downloadDocument(StudentProfile $studentProfile)
    {
        $path = $studentProfile->proof_document_path;

        if (!$path || !Storage::disk('local')->exists($path)) {
            abort(404, 'Verification document not found.');
        }

        $fullPath = Storage::disk('local')->path($path);

        $mimeType = mime_content_type($fullPath);

        $allowedMimeTypes = [
            'application/pdf',
            'image/jpeg',
            'image/png',
        ];

        if (!in_array($mimeType, $allowedMimeTypes, true)) {
            abort(403, 'Unsupported document format.');
        }

        $extension = match ($mimeType) {
            'application/pdf' => 'pdf',
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
        };

        return response()->download(
            $fullPath,
            'student-verification-' . $studentProfile->id . '.' . $extension,
            ['Content-Type' => $mimeType]
        );
    }

    /**
     * Approve a pending student application.
     */
    public function approve(StudentProfile $studentProfile)
    {
        DB::transaction(function () use ($studentProfile) {
            $profile = StudentProfile::whereKey($studentProfile->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($profile->verification_status !== 'pending') {
                throw ValidationException::withMessages([
                    'application' => 'This application has already been reviewed.',
                ]);
            }

            $reviewedAt = now();

            $profile->update([
                'verification_status' => 'verified',
                'verified_by' => Auth::id(),
                'verified_at' => $reviewedAt,
            ]);

            $profile->verificationReviews()->create([
                'reviewed_by' => Auth::id(),
                'decision' => 'approved',
                'remarks' => null,
                'reviewed_at' => $reviewedAt,
            ]);
        });

        return redirect()
            ->route('admin.dashboard')
            ->with('status', 'Student application approved successfully.');
    }

    /**
     * Reject a pending student application.
     */
    public function reject(Request $request, StudentProfile $studentProfile)
    {
        $validated = $request->validate([
            'remarks' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        DB::transaction(function () use ($studentProfile, $validated) {
            $profile = StudentProfile::whereKey($studentProfile->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($profile->verification_status !== 'pending') {
                throw ValidationException::withMessages([
                    'application' => 'This application has already been reviewed.',
                ]);
            }

            $reviewedAt = now();

            $profile->update([
                'verification_status' => 'rejected',
                'verified_by' => Auth::id(),
                'verified_at' => $reviewedAt,
            ]);

            $profile->verificationReviews()->create([
                'reviewed_by' => Auth::id(),
                'decision' => 'rejected',
                'remarks' => $validated['remarks'],
                'reviewed_at' => $reviewedAt,
            ]);
        });

        return redirect()
            ->route('admin.dashboard')
            ->with('status', 'Student application rejected successfully.');
    }

    /**
     * Display one booking and its related passenger, ride and cost details.
     * This page is read-only for administrators.
     */
    public function showBooking(Booking $booking): View
    {
        $booking->load([
            'passenger.studentProfile',
            'ride.driver.studentProfile',
            'ride.vehicle',
            'contributions',
            'ride.contributions',
        ]);

        return view('admin.bookings.show', compact('booking'));
    }

    /**
     * Display the searchable administrator booking directory.
     */
    public function bookings(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:pending,confirmed,rejected,cancelled'],
        ]);

        $query = Booking::query()
            ->with([
                'passenger.studentProfile',
                'ride.driver',
                'ride.vehicle',
            ]);

        // Search by passenger, enrollment number, route or driver.
        if (!empty($filters['q'])) {
            $search = trim($filters['q']);

            $query->where(function ($builder) use ($search) {
                $builder->whereHas('passenger', function ($passengerQuery) use ($search) {
                    $passengerQuery->where('name', 'ILIKE', "%{$search}%")
                        ->orWhere('email', 'ILIKE', "%{$search}%");
                })
                    ->orWhereHas('passenger.studentProfile', function ($profileQuery) use ($search) {
                        $profileQuery->where(
                            'enrollment_number',
                            'ILIKE',
                            "%{$search}%"
                        );
                    })
                    ->orWhereHas('ride', function ($rideQuery) use ($search) {
                        $rideQuery->where('origin', 'ILIKE', "%{$search}%")
                            ->orWhere('destination', 'ILIKE', "%{$search}%")
                            ->orWhereHas('driver', function ($driverQuery) use ($search) {
                                $driverQuery->where('name', 'ILIKE', "%{$search}%");
                            });
                    });
            });
        }

        // Filter by booking status.
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        $bookings = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $statistics = [
            'total' => Booking::count(),
            'pending' => Booking::where('status', 'pending')->count(),
            'confirmed' => Booking::where('status', 'confirmed')->count(),
            'rejected' => Booking::where('status', 'rejected')->count(),
            'cancelled' => Booking::where('status', 'cancelled')->count(),
        ];

        return view('admin.bookings.index', compact(
            'bookings',
            'statistics',
            'filters'
        ));
    }
}
