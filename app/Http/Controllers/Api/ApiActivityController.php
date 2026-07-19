<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\ActivityImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ApiActivityController extends Controller
{
    public function index(Request $request)
    {
        $query = Activity::with('user', 'images');

        // Global search
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        // Filters
        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $activities = $query->latest()->paginate(15);

        return response()->json($activities);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'activity_date' => 'required|date',
            'category' => ['required', Rule::in(['Produksi', 'Distribusi', 'Monitoring', 'Rapat', 'Kunjungan', 'Lainnya'])],
            'status' => ['required', Rule::in(['Draft', 'Published'])],
            'images' => 'nullable|array|max:10',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $activity = Activity::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'location' => $validated['location'],
            'activity_date' => $validated['activity_date'],
            'category' => $validated['category'],
            'status' => $validated['status'],
            'created_by' => $request->user()->id,
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('activities', 'public');
                ActivityImage::create([
                    'activity_id' => $activity->id,
                    'image' => $path,
                ]);
            }
        }

        return response()->json($activity->load('images'), 201);
    }

    public function show(Activity $activity)
    {
        return response()->json($activity->load('user', 'images'));
    }

    public function update(Request $request, Activity $activity)
    {
        // Policy check via Gate or manual check
        if ($request->user()->cannot('update', $activity)) {
            return response()->json(['message' => 'Aksi ini tidak diizinkan.'], 403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'activity_date' => 'required|date',
            'category' => ['required', Rule::in(['Produksi', 'Distribusi', 'Monitoring', 'Rapat', 'Kunjungan', 'Lainnya'])],
            'status' => ['required', Rule::in(['Draft', 'Published'])],
            'images' => 'nullable|array|max:10',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $activity->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'location' => $validated['location'],
            'activity_date' => $validated['activity_date'],
            'category' => $validated['category'],
            'status' => $validated['status'],
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('activities', 'public');
                ActivityImage::create([
                    'activity_id' => $activity->id,
                    'image' => $path,
                ]);
            }
        }

        return response()->json($activity->load('images'));
    }

    public function destroy(Request $request, Activity $activity)
    {
        if ($request->user()->cannot('delete', $activity)) {
            return response()->json(['message' => 'Aksi ini tidak diizinkan.'], 403);
        }

        foreach ($activity->images as $img) {
            Storage::disk('public')->delete($img->image);
        }

        $activity->delete();

        return response()->json(['message' => 'Kegiatan berhasil dihapus.']);
    }
}
