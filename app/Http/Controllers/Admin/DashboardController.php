<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\CommunityService;
use App\Models\Facility;
use App\Models\News;
use App\Models\Program;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'programs' => Program::count(),
                'facilities' => Facility::count(),
                'news' => News::count(),
                'announcements' => Announcement::count(),
                'community_services' => CommunityService::count(),
                'users' => User::count(),
            ],
        ]);
    }
}
