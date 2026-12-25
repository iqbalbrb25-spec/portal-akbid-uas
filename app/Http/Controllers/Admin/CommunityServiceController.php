<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CommunityService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CommunityServiceController extends Controller
{
    public function index(): View
    {
        $communityServices = CommunityService::query()->with('user')->latest('activity_date')->paginate(10);

        return view('admin.community-services.index', compact('communityServices'));
    }

    public function create(): View
    {
        return view('admin.community-services.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'location' => ['required', 'string', 'max:255'],
            'activity_date' => ['required', 'date'],
            'lead_name' => ['required', 'string', 'max:255'],
            'summary' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('community-services', 'public')
            : null;

        CommunityService::create([
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'slug' => $this->generateUniqueSlug($validated['title']),
            'category' => $validated['category'],
            'location' => $validated['location'],
            'activity_date' => $validated['activity_date'],
            'lead_name' => $validated['lead_name'],
            'summary' => $validated['summary'] ?? null,
            'content' => $validated['content'],
            'image_path' => $imagePath,
        ]);

        return redirect()->route('admin.community-services.index')
            ->with('success', 'Kegiatan pengabdian masyarakat berhasil ditambahkan.');
    }

    public function edit(CommunityService $communityService): View
    {
        return view('admin.community-services.edit', compact('communityService'));
    }

    public function update(Request $request, CommunityService $communityService): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'location' => ['required', 'string', 'max:255'],
            'activity_date' => ['required', 'date'],
            'lead_name' => ['required', 'string', 'max:255'],
            'summary' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        $imagePath = $communityService->image_path;
        if ($request->hasFile('image')) {
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('image')->store('community-services', 'public');
        }

        $slug = $communityService->title !== $validated['title']
            ? $this->generateUniqueSlug($validated['title'], $communityService->id)
            : $communityService->slug;

        $communityService->update([
            'title' => $validated['title'],
            'slug' => $slug,
            'category' => $validated['category'],
            'location' => $validated['location'],
            'activity_date' => $validated['activity_date'],
            'lead_name' => $validated['lead_name'],
            'summary' => $validated['summary'] ?? null,
            'content' => $validated['content'],
            'image_path' => $imagePath,
        ]);

        return redirect()->route('admin.community-services.index')
            ->with('success', 'Kegiatan pengabdian masyarakat berhasil diperbarui.');
    }

    public function destroy(CommunityService $communityService): RedirectResponse
    {
        if ($communityService->image_path) {
            Storage::disk('public')->delete($communityService->image_path);
        }

        $communityService->delete();

        return redirect()->route('admin.community-services.index')
            ->with('success', 'Kegiatan pengabdian masyarakat berhasil dihapus.');
    }

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $counter = 1;

        while (CommunityService::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
