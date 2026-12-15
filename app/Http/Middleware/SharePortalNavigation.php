<?php

namespace App\Http\Middleware;

use App\Models\AssignmentSubmission;
use App\Models\PaymentTransaction;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class SharePortalNavigation
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user) {
            $sections = [
                [
                    'title' => 'Pembelajaran',
                    'items' => [
                        [
                            'label' => 'Dashboard',
                            'route' => 'student.dashboard',
                            'active' => $request->routeIs('student.dashboard'),
                            'icon' => 'dashboard',
                            'badge' => null,
                        ],
                        [
                            'label' => 'Library Program',
                            'route' => 'student.library',
                            'active' => $request->routeIs('student.library') || $request->routeIs('student.learn'),
                            'icon' => 'library',
                            'badge' => null,
                        ],
                        [
                            'label' => 'Bookmarks',
                            'route' => 'student.bookmarks',
                            'active' => $request->routeIs('student.bookmarks'),
                            'icon' => 'bookmark',
                            'badge' => null,
                        ],
                        [
                            'label' => 'Downloads',
                            'route' => 'student.downloads',
                            'active' => $request->routeIs('student.downloads'),
                            'icon' => 'download',
                            'badge' => null,
                        ],
                        [
                            'label' => 'Tugas & Bank Soal',
                            'route' => 'student.assessments',
                            'active' => $request->routeIs('student.assessments'),
                            'icon' => 'assessment',
                            'badge' => null,
                        ],
                        [
                            'label' => 'Membership',
                            'route' => 'student.memberships',
                            'active' => $request->routeIs('student.memberships'),
                            'icon' => 'membership',
                            'badge' => null,
                        ],
                    ],
                ],
            ];

            if ($user->hasAnyRole(['tutor', 'admin'])) {
                $pendingSubmissions = AssignmentSubmission::query()
                    ->where('status', 'submitted')
                    ->when(! $user->hasRole('admin'), fn ($q) => $q->whereHas('assignment', fn ($sub) => $sub->where('tutor_id', $user->id)))
                    ->count();

                $sections[] = [
                    'title' => 'Pengajar',
                    'items' => [
                        [
                            'label' => 'Panel Tutor',
                            'route' => 'tutor.dashboard',
                            'active' => $request->routeIs('tutor.*'),
                            'icon' => 'tutor',
                            'badge' => $pendingSubmissions > 0 ? $pendingSubmissions : null,
                            'accent' => 'indigo',
                        ],
                    ],
                ];
            }

            if ($user->hasRole('admin')) {
                $pendingPayments = PaymentTransaction::query()->where('status', 'pending')->count();

                $sections[] = [
                    'title' => 'Manajemen',
                    'items' => [
                        [
                            'label' => 'Panel Admin',
                            'route' => 'admin.dashboard',
                            'active' => $request->routeIs('admin.*'),
                            'icon' => 'admin',
                            'badge' => $pendingPayments > 0 ? $pendingPayments : null,
                            'accent' => 'emerald',
                        ],
                    ],
                ];
            }

            View::share('portalNavigation', $sections);
        }

        return $next($request);
    }
}
