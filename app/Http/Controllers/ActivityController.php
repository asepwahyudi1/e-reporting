<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivityImage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Activity::class);

        $query = Activity::with('user', 'images');

        // Global search
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Filters
        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('created_by')) {
            $query->where('created_by', $request->input('created_by'));
        }

        if ($request->filled('date')) {
            $query->whereDate('activity_date', $request->input('date'));
        }

        if ($request->filled('month')) {
            $query->whereMonth('activity_date', $request->input('month'));
        }

        if ($request->filled('year')) {
            $query->whereYear('activity_date', $request->input('year'));
        }

        // Sorting
        $sort = $request->input('sort', 'newest');
        if ($sort === 'oldest') {
            $query->orderBy('activity_date', 'asc')->orderBy('created_at', 'asc');
        } else {
            $query->orderBy('activity_date', 'desc')->orderBy('created_at', 'desc');
        }

        $activities = $query->paginate(9)->withQueryString();
        $users = User::where('role', 'petugas')->get();

        return view('activities.index', compact('activities', 'users'));
    }

    public function create()
    {
        $this->authorize('create', Activity::class);
        return view('activities.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', Activity::class);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'activity_date' => 'required|date',
            'category' => ['required', Rule::in(['Produksi', 'Distribusi', 'Monitoring', 'Rapat', 'Kunjungan', 'Lainnya'])],
            'status' => ['required', Rule::in(['Draft', 'Published'])],
            'images' => 'nullable|array|max:10',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:5120', // Max 5MB per image
        ]);

        $activity = Activity::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'location' => $validated['location'],
            'activity_date' => $validated['activity_date'],
            'category' => $validated['category'],
            'status' => $validated['status'],
            'created_by' => auth()->id(),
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

        return redirect()->route('activities.index')->with('success', 'Kegiatan berhasil disimpan.');
    }

    public function show(Activity $activity)
    {
        $this->authorize('view', $activity);
        $activity->load('user', 'images');
        return view('activities.show', compact('activity'));
    }

    public function edit(Activity $activity)
    {
        $this->authorize('update', $activity);
        return view('activities.edit', compact('activity'));
    }

    public function update(Request $request, Activity $activity)
    {
        $this->authorize('update', $activity);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'activity_date' => 'required|date',
            'category' => ['required', Rule::in(['Produksi', 'Distribusi', 'Monitoring', 'Rapat', 'Kunjungan', 'Lainnya'])],
            'status' => ['required', Rule::in(['Draft', 'Published'])],
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:5120',
            'delete_images' => 'nullable|array',
            'delete_images.*' => 'integer|exists:activity_images,id',
        ]);

        // Handle image deletions
        if ($request->filled('delete_images')) {
            foreach ($request->input('delete_images') as $imageId) {
                $img = ActivityImage::find($imageId);
                if ($img && $img->activity_id === $activity->id) {
                    Storage::disk('public')->delete($img->image);
                    $img->delete();
                }
            }
        }

        // Count current images
        $currentImageCount = $activity->images()->count();
        $newImageCount = $request->hasFile('images') ? count($request->file('images')) : 0;

        if (($currentImageCount + $newImageCount) > 10) {
            return back()->withErrors(['images' => 'Jumlah foto melebihi batas maksimal 10 foto.'])->withInput();
        }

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

        return redirect()->route('activities.show', $activity)->with('success', 'Kegiatan berhasil diperbarui.');
    }

    public function destroy(Activity $activity)
    {
        $this->authorize('delete', $activity);

        // Delete associated files
        foreach ($activity->images as $img) {
            Storage::disk('public')->delete($img->image);
        }

        $activity->delete();

        return redirect()->route('activities.index')->with('success', 'Kegiatan berhasil dihapus.');
    }
}
