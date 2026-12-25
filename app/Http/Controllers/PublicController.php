<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\CommunityService;
use App\Models\Facility;
use App\Models\News;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        return view('public.home', [
            'programs' => Program::query()->latest()->take(4)->get(),
            'facilities' => Facility::query()->latest()->take(4)->get(),
            'news' => News::query()->latest('published_at')->take(3)->get(),
            'announcements' => Announcement::query()->where('is_active', true)->latest('event_date')->take(3)->get(),
            'communityServices' => CommunityService::query()->latest('activity_date')->take(3)->get(),
        ]);
    }

    public function programs(): View
    {
        return view('public.programs.index', [
            'programs' => Program::query()->latest()->get(),
        ]);
    }

    public function facilities(): View
    {
        return view('public.facilities.index', [
            'facilities' => Facility::query()->latest()->get(),
        ]);
    }

    public function news(Request $request): View
    {
        $query = News::query()->with('user')->latest('published_at');

        if ($search = $request->string('q')->trim()->value()) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        return view('public.news.index', [
            'news' => $query->paginate(9)->withQueryString(),
            'search' => $search,
        ]);
    }

    public function newsDetail(News $news): View
    {
        return view('public.news.show', compact('news'));
    }

    public function announcements(): View
    {
        return view('public.announcements.index', [
            'announcements' => Announcement::query()
                ->where('is_active', true)
                ->latest('event_date')
                ->paginate(10),
        ]);
    }

    public function announcementDetail(Announcement $announcement): View
    {
        return view('public.announcements.show', compact('announcement'));
    }

    public function communityServices(Request $request): View
    {
        $query = CommunityService::query()->with('user')->latest('activity_date');

        if ($category = $request->string('category')->trim()->value()) {
            $query->where('category', $category);
        }

        if ($year = $request->integer('year')) {
            $query->whereYear('activity_date', $year);
        }

        $categories = CommunityService::query()->select('category')->distinct()->orderBy('category')->pluck('category');
        $years = CommunityService::query()
            ->pluck('activity_date')
            ->filter()
            ->map(fn ($date) => (int) $date->format('Y'))
            ->unique()
            ->sortDesc()
            ->values();

        return view('public.community-services.index', [
            'communityServices' => $query->paginate(9)->withQueryString(),
            'categories' => $categories,
            'years' => $years,
        ]);
    }

    public function communityServiceDetail(CommunityService $communityService): View
    {
        return view('public.community-services.show', compact('communityService'));
    }
}
