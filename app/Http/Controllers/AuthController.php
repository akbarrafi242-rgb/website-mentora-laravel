<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'phone'    => 'nullable|string|max:20',
            'password' => 'required|min:8|confirmed',
        ]);

        User::create([
            'username' => $request->username,
            'email'    => $request->email,
            'phone'    => $request->phone,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {
            $role = Auth::user()->role;
            if ($role === 'mentor') {
                return redirect()->route('mentor.dashboard');
            }
            return redirect()->route('dashboard');
        }

        return back()->withErrors(['email' => 'Email atau password salah.']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        return redirect()->route('login');
    }

    public function dashboard()
    {
        if (Auth::user()->role === 'mentor') {
            return redirect()->route('mentor.dashboard');
        }

        $user = Auth::user();
        $userId = $user->id;

        $mentors = \App\Models\Mentor::withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->having('reviews_count', '>', 0)
            ->orderByDesc('reviews_avg_rating')
            ->take(4)
            ->get();

        $upcomingSessions = \App\Models\UserSession::where('user_id', $userId)
            ->where('status', 'upcoming')
            ->whereNotNull('scheduled_at')
            ->orderBy('scheduled_at', 'asc')
            ->get();

        $activeSessions = \App\Models\UserSession::where('user_id', $userId)
            ->where('status', 'upcoming')
            ->count();

        // Hitung Hours Learned dari sesi yang sudah completed
        $hoursLearned = \App\Models\UserSession::where('user_id', $userId)
            ->where('status', 'completed')
            ->sum('duration');

        // Hitung Progress keseluruhan (semua sesi yang sudah dijadwalkan)
        $totalAllSessions = \App\Models\UserSession::where('user_id', $userId)
            ->whereNotNull('scheduled_at')
            ->count();
        $completedAllSessions = \App\Models\UserSession::where('user_id', $userId)
            ->where('status', 'completed')
            ->count();
        $overallProgress = $totalAllSessions > 0
            ? round(($completedAllSessions / $totalAllSessions) * 100)
            : 0;

        return view('dashboard', compact(
            'user', 'mentors', 'upcomingSessions', 'activeSessions',
            'hoursLearned', 'overallProgress'
        ));
    }

    public function editProfile()
    {
        return view('profile.edit');
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'username' => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'phone'    => 'nullable|string|max:20',
            'instansi' => 'nullable|string|max:255',
            'bio'      => 'nullable|string|max:500',
            'password' => 'nullable|min:8|confirmed',
            'photo'    => 'nullable|image|max:2048',
        ]);

        $user->username = $request->username;
        $user->email    = $request->email;
        $user->phone    = $request->phone;
        $user->instansi = $request->instansi;
        $user->bio      = $request->bio;

        if ($request->hasFile('photo')) {
            $user->photo = $request->file('photo')->store('users', 'public');
        }

        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }
        $user->save();

        return redirect('/profile/edit')->with('success', 'Profil berhasil diperbarui!');
    }
    public function deleteAccount(Request $request)
    {
        $userId = Auth::id();
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        \App\Models\User::destroy($userId);
        return redirect('/login')->with('success', 'Akun berhasil dihapus.');
    }

    public function myMentor()
    {
        $userId = Auth::id();
        
        $bookings = \App\Models\Booking::where('user_id', $userId)
            ->where('status', 'accepted')
            ->whereNotNull('mentor_id')
            ->with('mentor')
            ->get();

        $mentorIds = $bookings->pluck('mentor_id')->unique();
        
        $mentors = \App\Models\Mentor::whereIn('id', $mentorIds)
        ->get()
        ->map(function ($mentor) {
            $userSessions = \App\Models\UserSession::where('user_id', Auth::id())
                ->where('mentor_id', $mentor->id)
                ->whereNotNull('scheduled_at')
                ->get();
            $total = $userSessions->count();
            $completed = $userSessions->where('status', 'completed')->count();
            $mentor->sessions_count = $total;
            $mentor->hours_count    = $userSessions->sum('duration');
            $mentor->progress       = $total > 0 ? round(($completed / $total) * 100) : 0;
            return $mentor;
        });

        $sessions = $bookings;

        return view('my-mentor', compact('mentors', 'sessions'));
    }

    public function schedule()
    {
        $userId = Auth::id();

        $sessions = \App\Models\UserSession::where('user_id', $userId)
            ->where('status', 'upcoming')
            ->whereNotNull('scheduled_at')
            ->with('mentor')
            ->orderBy('scheduled_at', 'asc')
            ->get();

        $unscheduled = \App\Models\UserSession::where('user_id', $userId)
            ->where('status', 'upcoming')
            ->whereNull('scheduled_at')
            ->with('mentor')
            ->get();

        $thisWeek = \App\Models\UserSession::where('user_id', $userId)
            ->whereBetween('scheduled_at', [now()->startOfWeek(), now()->endOfWeek()])
            ->count();

        $thisMonth = \App\Models\UserSession::where('user_id', $userId)
            ->whereMonth('scheduled_at', now()->month)
            ->whereYear('scheduled_at', now()->year)
            ->count();

        $totalTime = \App\Models\UserSession::where('user_id', $userId)
            ->sum('duration');

        return view('schedule', compact('sessions', 'unscheduled', 'thisWeek', 'thisMonth', 'totalTime'));
    }

    public function setSchedule(Request $request, $id)
    {
        $request->validate(['scheduled_at' => 'required|date|after:now']);
        
        \App\Models\UserSession::where('id', $id)
            ->where('user_id', Auth::id())
            ->update(['scheduled_at' => $request->scheduled_at]);
        
        return back()->with('success', 'Jadwal berhasil diset!');
    }

    public function cancelSession($id)
    {
        \App\Models\UserSession::where('id', $id)
            ->where('user_id', Auth::id())
            ->update(['status' => 'cancelled']);
        return back()->with('success', 'Sesi berhasil dibatalkan.');
    }

    public function findMentor(Request $request)
    {
        if (Auth::user()->role === 'mentor') {
            return redirect()->route('mentor.dashboard');
        }

        $search   = $request->get('search');
        $category = $request->get('category');

        $categories = \App\Models\Package::where('status', 'active')
            ->pluck('title')
            ->unique()
            ->values();

        $keywordMap = [
            'Web Development'       => ['web', 'website', 'frontend', 'front-end', 'backend', 'back-end', 'fullstack', 'full-stack', 'developer', 'laravel', 'react', 'vue', 'html', 'css', 'javascript'],
            'UI/UX Design'          => ['ui', 'ux', 'ui/ux', 'figma', 'wireframe', 'prototype', 'interface', 'pengalaman pengguna'],
            'Data & AI'             => ['data', 'artificial intelligence', 'machine learning', 'analytics', 'database', 'dataset', 'statistik', 'statistics', 'modeling'],
            'Security & Network'    => ['security', 'cyber', 'network', 'firewall', 'keamanan', 'jaringan', 'pentest'],
            'Business & Innovation' => ['bisnis', 'business', 'startup', 'marketing', 'strategi', 'strategy', 'inovasi', 'innovation', 'wirausaha', 'pitching'],
        ];

        $packages = \App\Models\Package::with(['mentor', 'mentor.reviews'])
            ->where('status', 'active')
            ->when($search, function($q) use ($search) {
                $q->where('title', 'like', "%$search%")
                ->orWhereHas('mentor', fn($m) => $m->where('name', 'like', "%$search%"));
            })
            ->when($category && $category !== 'all', function($q) use ($category, $keywordMap) {
                $keywords = $keywordMap[$category] ?? [$category];
                $q->where(function($sub) use ($keywords) {
                    foreach ($keywords as $i => $kw) {
                        if ($i === 0) {
                            $sub->where('title', 'like', "%$kw%")
                                ->orWhere('description', 'like', "%$kw%");
                        } else {
                            $sub->orWhere('title', 'like', "%$kw%")
                                ->orWhere('description', 'like', "%$kw%");
                        }
                    }
                });
            })
            ->get();

        return view('find-mentor', compact('packages', 'search', 'category', 'categories'));
    }

    public function landing()
    {
        $mentors = \App\Models\Mentor::with(['reviews'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->having('reviews_count', '>', 0)
            ->orderByDesc('reviews_avg_rating')
            ->take(4)
            ->get();

        $mentors->each(function ($mentor) {
            $mentor->average_rating = $mentor->reviews_avg_rating;
        });

        $reviews = \App\Models\Review::with(['user', 'mentor'])->latest()->take(3)->get();
        return view('welcome', compact('mentors', 'reviews'));
    }

    public function showRegisterMentor()
    {
        return view('auth.register-mentor');
    }

    public function registerMentor(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:users',
            'password'   => 'required|min:8',
            'phone'      => 'required|string',
            'skill'      => 'required|string',
            'experience' => 'required|integer|min:0',
            'linkedin'   => 'nullable|url',
            'portfolio'  => 'nullable|url',
        ]);

        $user = \App\Models\User::create([
            'username' => $request->name,
            'email'    => $request->email,
            'password' => bcrypt($request->password),
            'phone'    => $request->phone,
            'role'     => 'mentor',
        ]);

        \App\Models\Mentor::create([
            'user_id'    => $user->id,
            'name'       => $request->name,
            'skill'      => $request->skill,
            'category'   => $request->skill,
            'experience' => $request->experience,
            'linkedin'   => $request->linkedin,
            'portfolio'  => $request->portfolio,
        ]);

        return redirect('/login')->with('success', 'Pendaftaran mentor berhasil! Silakan login.');
    }

    public function history()
    {
        $userId = Auth::id();
        $sessions = \App\Models\UserSession::where('user_id', $userId)
            ->where('status', 'completed')
            ->with('mentor')
            ->orderBy('scheduled_at', 'desc')
            ->get();

        $totalSessions = $sessions->count();
        $hoursLearned  = $sessions->sum('duration');
        $activeMentors = $sessions->pluck('mentor_id')->unique()->count();

        // Ambil semua review milik user ini, key by mentor_id
        $userReviews = \App\Models\Review::where('user_id', $userId)
            ->get()
            ->keyBy('mentor_id');

        return view('history', compact('sessions', 'totalSessions', 'hoursLearned', 'activeMentors', 'userReviews'));
    }

    public function reviewStore(Request $request, $mentorId)
    {
        $request->validate([
            'rating'     => 'required|integer|min:1|max:5',
            'comment'    => 'nullable|string|max:500',
            'session_id' => 'nullable|integer',
        ]);

        \App\Models\Review::create([
            'user_id'    => Auth::id(),
            'mentor_id'  => $mentorId,
            'session_id' => $request->session_id,
            'rating'     => $request->rating,
            'comment'    => $request->comment,
        ]);

        return back()->with('success', 'Terima kasih atas review Anda!');
    }

    public function reviewUpdate(Request $request, $mentorId)
    {
        $request->validate([
            'rating'     => 'required|integer|min:1|max:5',
            'comment'    => 'nullable|string|max:500',
            'session_id' => 'nullable|integer',
        ]);

        $review = \App\Models\Review::where('user_id', Auth::id())
            ->where('mentor_id', $mentorId)
            ->first();

        if ($review) {
            $review->update([
                'rating'     => $request->rating,
                'comment'    => $request->comment,
                'session_id' => $request->session_id ?? $review->session_id,
            ]);
        }

        return back()->with('success', 'Review berhasil diperbarui!');
    }

    public function bookMentor(Request $request, $mentorId)
    {
        $request->validate([
            'title'   => 'required|string|max:255',
            'message' => 'nullable|string',
            'package' => 'nullable|string',
        ]);

        \App\Models\Booking::create([
            'user_id'   => Auth::id(),
            'mentor_id' => $mentorId,
            'title'     => $request->title,
            'message'   => $request->message,
            'package'   => $request->package ?? 'Paket Kompetisi',
            'status'    => 'pending',
        ]);

        return back()->with('success', 'Permintaan mentoring berhasil dikirim!');
    }

    public function acceptBooking($id)
    {
        $mentor = \App\Models\Mentor::where('user_id', Auth::id())->first();
        $booking = \App\Models\Booking::where('id', $id)
            ->where('mentor_id', $mentor->id ?? 0)->first();
        
        if ($booking) {
            $booking->update(['status' => 'accepted']);

            // Cari package berdasarkan title booking
            $package = \App\Models\Package::where('mentor_id', $mentor->id)
                ->where('title', $booking->package)->first();

            $totalSessions = $package ? $package->total_sessions : 1;

            // Buat sesi otomatis sejumlah total_sessions
            for ($i = 1; $i <= $totalSessions; $i++) {
                \App\Models\UserSession::create([
                    'user_id'   => $booking->user_id,
                    'mentor_id' => $mentor->id,
                    'title'     => 'Session ' . $i . ': ' . $booking->package,
                    'status'    => 'upcoming',
                    'duration'  => 1,
                ]);
            }
        }

        return back()->with('success', 'Permintaan diterima!');
    }

    public function declineBooking($id)
    {
        $mentor = \App\Models\Mentor::where('user_id', Auth::id())->first();
        \App\Models\Booking::where('id', $id)
            ->where('mentor_id', $mentor->id ?? 0)
            ->update(['status' => 'declined']);
        return back()->with('success', 'Permintaan ditolak.');
    }

    public function mentorDashboard()
    {
        if (Auth::user()->role !== 'mentor') {
            return redirect()->route('dashboard');
        }

        $user   = Auth::user();
        $mentor = \App\Models\Mentor::where('user_id', $user->id)->first();

        if (!$mentor) {
            return view('dashboard-mentor', [
                'user' => $user, 'upcomingSessions' => 0,
                'activeParticipants' => 0, 'pendingRequests' => 0,
                'totalUpcoming' => 0, 'averageRating' => '0.0',
                'requests' => collect(), 'todaySessions' => collect(),
            ]);
        }

        $activeParticipants = \App\Models\Booking::where('mentor_id', $mentor->id)
            ->where('status', 'accepted')->distinct('user_id')->count('user_id');

        $pendingRequests = \App\Models\Booking::where('mentor_id', $mentor->id)
            ->where('status', 'pending')->count();

        // Upcoming sessions diambil dari UserSession, bukan Booking
        $totalUpcoming = \App\Models\UserSession::where('mentor_id', $mentor->id)
            ->where('status', 'upcoming')
            ->whereNotNull('scheduled_at')
            ->where('scheduled_at', '>=', now())
            ->count();

        $averageRating = number_format(
            \App\Models\Review::where('mentor_id', $mentor->id)->avg('rating') ?? 0, 1
        );

        $requests = \App\Models\Booking::where('mentor_id', $mentor->id)
            ->where('status', 'pending')->with('user')->latest()->get();

        // Today's sessions juga dari UserSession
        $todaySessions = \App\Models\UserSession::where('mentor_id', $mentor->id)
            ->where('status', 'upcoming')
            ->whereNotNull('scheduled_at')
            ->whereDate('scheduled_at', today())
            ->with('user')->orderBy('scheduled_at')->get();

        $upcomingSessions = $todaySessions->count();

        return view('dashboard-mentor', compact(
            'user', 'upcomingSessions', 'activeParticipants',
            'pendingRequests', 'totalUpcoming', 'averageRating',
            'requests', 'todaySessions'
        ));
    }

    public function mentorSchedule()
    {
        if (Auth::user()->role !== 'mentor') {
            return redirect()->route('dashboard');
        }
        $user   = Auth::user();
        $mentor = \App\Models\Mentor::where('user_id', $user->id)->first();
        
        $sessions = $mentor ? \App\Models\UserSession::where('mentor_id', $mentor->id)
            ->whereNotNull('scheduled_at')
            ->where('status', 'upcoming')
            ->with('user')
            ->orderBy('scheduled_at')->get() : collect();
        
        return view('mentor-schedule', compact('user', 'sessions'));
    }

    public function mentorRequests()
    {
        $user   = Auth::user();
        $mentor = \App\Models\Mentor::where('user_id', $user->id)->first();
        $requests = $mentor ? \App\Models\Booking::where('mentor_id', $mentor->id)
            ->where('status', 'pending')->with('user')->latest()->get() : collect();

        return view('mentor-requests', compact('user', 'requests'));
    }

    public function mentorPackages()
    {
        $user   = Auth::user();
        $mentor = \App\Models\Mentor::where('user_id', $user->id)->firstOrFail();
        $packages       = \App\Models\Package::where('mentor_id', $mentor->id)->get();
        $totalPackages  = $packages->count();
        $activePackages = $packages->where('status', 'active')->count();
        $totalStudents  = \App\Models\Booking::where('mentor_id', $mentor->id)
            ->where('status', 'accepted')->distinct('user_id')->count('user_id');

        return view('mentor-packages', compact(
            'user', 'mentor', 'packages',
            'totalPackages', 'activePackages', 'totalStudents'
        ));
    }

    public function mentorPackageStore(Request $request)
    {
        $request->validate([
            'title'          => 'required|string|max:255',
            'description'    => 'nullable|string',
            'total_sessions' => 'required|integer|min:1',
            'duration_weeks' => 'required|integer|min:1',
            'price'          => 'required|integer|min:0',
        ]);
        $mentor = \App\Models\Mentor::where('user_id', Auth::id())->firstOrFail();
        \App\Models\Package::create([
            'mentor_id'      => $mentor->id,
            'title'          => $request->title,
            'description'    => $request->description,
            'total_sessions' => $request->total_sessions,
            'duration_weeks' => $request->duration_weeks,
            'price'          => $request->price,
            'status'         => 'active',
        ]);

        return back()->with('success', 'Paket berhasil dibuat!');
    }

    public function mentorPackageUpdate(Request $request, $id)
    {
        $mentor  = \App\Models\Mentor::where('user_id', Auth::id())->firstOrFail();
        $package = \App\Models\Package::where('id', $id)
            ->where('mentor_id', $mentor->id)->firstOrFail();
        $package->update($request->only([
            'title', 'description', 'total_sessions', 'duration_weeks', 'price', 'status'
        ]));

        return back()->with('success', 'Paket berhasil diupdate!');
    }

    public function mentorPackageDelete($id)
    {
        $mentor = \App\Models\Mentor::where('user_id', Auth::id())->firstOrFail();
        \App\Models\Package::where('id', $id)
            ->where('mentor_id', $mentor->id)->delete();

        return back()->with('success', 'Paket berhasil dihapus!');
    }

    public function mentorEditProfile()
    {
        $user   = Auth::user();
        $mentor = \App\Models\Mentor::where('user_id', $user->id)->first();
        
        $activeParticipants = $mentor ? \App\Models\Booking::where('mentor_id', $mentor->id)
            ->where('status', 'accepted')->distinct('user_id')->count('user_id') : 0;
        
        $upcomingSessions = $mentor ? \App\Models\Booking::where('mentor_id', $mentor->id)
            ->where('status', 'accepted')->where('scheduled_at', '>=', now())->count() : 0;

        return view('mentor-edit-profile', compact('user', 'mentor', 'activeParticipants', 'upcomingSessions'));
    }

    public function mentorEditProfileSave(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email,'.$user->id,
            'phone'      => 'nullable|string|max:20',
            'skill'      => 'nullable|string',
            'experience' => 'nullable|integer',
            'linkedin'   => 'nullable|url',
            'portfolio'  => 'nullable|url',
            'bio'        => 'nullable|string',
            'password'   => 'nullable|min:8|confirmed',
            'photo'      => 'nullable|image|max:2048',
        ]);

        // Update user
        $user->username = $request->name;
        $user->email    = $request->email;
        $user->phone    = $request->phone;
        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }
        $user->save();

        // Update mentor
        $mentor = \App\Models\Mentor::where('user_id', $user->id)->first();
        if ($mentor) {
            $photoPath = $mentor->photo;
            if ($request->hasFile('photo')) {
                $photoPath = $request->file('photo')->store('mentors', 'public');
            }
            $mentor->update([
        'name'       => $request->name,
        'skill'      => $request->skill,
        'category'   => $request->skill,
        'bio'        => $request->bio,
        'photo'      => $photoPath,
        'linkedin'   => $request->linkedin,   // tambahkan
        'portfolio'  => $request->portfolio,  // tambahkan
        'experience' => $request->experience, // tambahkan
    ]);
        }

        return back()->with('success', 'Profil berhasil diperbarui!');
    }

    public function mentorDeleteAccount(Request $request)
    {
        $userId = Auth::id();
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        \App\Models\User::destroy($userId);
        return redirect('/login')->with('success', 'Akun berhasil dihapus.');
    }

    public function mentorParticipants()
    {
        $user = Auth::user();
        $mentor = \App\Models\Mentor::where('user_id', $user->id)->firstOrFail();

        $bookings = \App\Models\Booking::where('mentor_id', $mentor->id)
            ->where('status', 'accepted')
            ->with('user')
            ->get();

        $totalSessions = \App\Models\UserSession::where('mentor_id', $mentor->id)
            ->whereNotNull('scheduled_at')->count();

        $activeParticipants = $bookings->count();

        // Hitung rata-rata progress dari seluruh peserta
        $progressList = $bookings->map(function ($booking) use ($mentor) {
            $total = \App\Models\UserSession::where('user_id', $booking->user_id)
                ->where('mentor_id', $mentor->id)
                ->whereNotNull('scheduled_at')->count();
            $completed = \App\Models\UserSession::where('user_id', $booking->user_id)
                ->where('mentor_id', $mentor->id)
                ->where('status', 'completed')->count();
            return $total > 0 ? ($completed / $total) * 100 : 0;
        });

        $averageProgress = $progressList->count() > 0 ? round($progressList->avg()) : 0;

        // Rating asli mentor dari tabel reviews
        $averageRating = number_format(
            \App\Models\Review::where('mentor_id', $mentor->id)->avg('rating') ?? 0, 1
        );

        return view('mentor-participants', compact(
            'user', 'mentor', 'bookings', 'totalSessions', 'activeParticipants',
            'averageProgress', 'averageRating'
        ));
    }

    public function mentorParticipantProgress($bookingId)
    {
        $user    = Auth::user();
        $mentor  = \App\Models\Mentor::where('user_id', $user->id)->firstOrFail();
        $booking = \App\Models\Booking::where('id', $bookingId)
            ->where('mentor_id', $mentor->id)->with('user')->firstOrFail();

        $sessions = \App\Models\UserSession::where('user_id', $booking->user_id)
            ->where('mentor_id', $mentor->id)->get();

        $total     = $sessions->count();
        $completed = $sessions->where('status', 'completed')->count();
        $progress  = $total > 0 ? round(($completed / $total) * 100) : 0;

        $nextSession = \App\Models\UserSession::where('user_id', $booking->user_id)
            ->where('mentor_id', $mentor->id)
            ->where('status', 'upcoming')
            ->whereNotNull('scheduled_at')
            ->orderBy('scheduled_at')->first();

        return view('mentor-participant-progress', compact(
            'user', 'mentor', 'booking', 'sessions', 'total', 'completed', 'progress', 'nextSession'
        ));
    }

    public function mentorParticipantChat($bookingId)
    {
        $user    = Auth::user();
        $mentor  = \App\Models\Mentor::where('user_id', $user->id)->firstOrFail();
        $booking = \App\Models\Booking::where('id', $bookingId)
            ->where('mentor_id', $mentor->id)->with('user')->firstOrFail();

        $messages = \App\Models\Message::where('booking_id', $bookingId)
            ->orderBy('created_at')->get();

        return view('mentor-participant-chat', compact('user', 'mentor', 'booking', 'messages'));
    }

    public function mentorParticipantChatSend(Request $request, $bookingId)
    {
        
        $user    = Auth::user();
        $mentor  = \App\Models\Mentor::where('user_id', $user->id)->firstOrFail();
        $booking = \App\Models\Booking::where('id', $bookingId)
            ->where('mentor_id', $mentor->id)->firstOrFail();

        \App\Models\Message::create([
            'sender_id'   => $user->id,
            'receiver_id' => $booking->user_id,
            'booking_id'  => $bookingId,
            'body'        => $request->body,
        ]);

        return back();
    }

    public function mentorReviews()
    {
        $user   = Auth::user();
        $mentor = \App\Models\Mentor::where('user_id', $user->id)->firstOrFail();

        $reviews = \App\Models\Review::where('mentor_id', $mentor->id)
            ->with('user')->latest()->get();

        $totalReviews    = $reviews->count();
        $averageRating   = $totalReviews > 0 ? number_format($reviews->avg('rating'), 1) : '0.0';
        $positiveReviews = $reviews->where('rating', '>=', 4)->count();
        $positiveRate    = $totalReviews > 0 ? round(($positiveReviews / $totalReviews) * 100) : 0;
        $satisfactionRate = $positiveRate;

        return view('mentor-reviews', compact(
            'user', 'mentor', 'reviews',
            'totalReviews', 'averageRating',
            'positiveReviews', 'positiveRate', 'satisfactionRate'
        ));
    }

    public function userChat($bookingId)
    {
        $booking = \App\Models\Booking::where('id', $bookingId)
            ->where('user_id', Auth::id())->with('mentor')->firstOrFail();
        $messages = \App\Models\Message::where('booking_id', $bookingId)
            ->orderBy('created_at')->get();
        return view('user-chat', compact('booking', 'messages'));
    }

    public function userChatSend(Request $request, $bookingId)
    {
        $request->validate([
            'body'       => 'nullable|string',
            'attachment' => 'nullable|file|max:5120',
        ]);

        $booking = \App\Models\Booking::where('id', $bookingId)
            ->where('user_id', Auth::id())->firstOrFail();

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('chat-attachments', 'public');
        }

        \App\Models\Message::create([
            'sender_id'   => Auth::id(),
            'receiver_id' => \App\Models\Mentor::find($booking->mentor_id)->user_id,
            'booking_id'  => $bookingId,
            'body'        => $request->body,
            'attachment'  => $attachmentPath,
        ]);

        return back();
    }

    public function activateSession(Request $request, $id)
    {
        $request->validate(['meeting_link' => 'required|string']);
        
        $mentor = \App\Models\Mentor::where('user_id', Auth::id())->firstOrFail();
        
        \App\Models\UserSession::where('id', $id)
            ->where('mentor_id', $mentor->id)
            ->update([
                'meeting_link' => $request->meeting_link,
                'is_active'    => true,
            ]);

        return back()->with('success', 'Sesi berhasil diaktifkan!');
    }

    public function completeSession(Request $request, $id)
    {
        $mentor = \App\Models\Mentor::where('user_id', Auth::id())->firstOrFail();
        
        \App\Models\UserSession::where('id', $id)
            ->where('mentor_id', $mentor->id)
            ->update([
                'status'    => 'completed',
                'is_active' => false,
            ]);

        return back()->with('success', 'Sesi berhasil diselesaikan!');
    }
}