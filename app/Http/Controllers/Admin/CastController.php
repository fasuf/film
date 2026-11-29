<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cast;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CastController extends Controller
{
    /**
     * Display a listing of casts.
     */
    public function index()
    {
        $casts = Cast::latest()->paginate(10);
        return view('admin.casts.index', compact('casts'));
    }

    /**
     * Show the form for creating a new cast.
     */
    public function create()
    {
        return view('admin.casts.create');
    }

    /**
     * Store a newly created cast in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:45'],
            'age' => ['required', 'integer', 'min:0'],
            'bio' => ['required', 'string'],
        ]);

        Cast::create($validated);

        return redirect()->route('admin.casts.index')->with('success', 'Cast berhasil ditambahkan.');
    }

    /**
     * Display the specified cast.
     */
    public function show(Cast $cast)
    {
        return redirect()->route('admin.casts.edit', $cast);
    }

    /**
     * Show the form for editing the specified cast.
     */
    public function edit(Cast $cast)
    {
        return view('admin.casts.edit', compact('cast'));
    }

    /**
     * Update the specified cast in storage.
     */
    public function update(Request $request, Cast $cast)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:45'],
            'age' => ['required', 'integer', 'min:0'],
            'bio' => ['required', 'string'],
        ]);

        $cast->update($validated);

        return redirect()->route('admin.casts.index')->with('success', 'Cast berhasil diperbarui.');
    }

    /**
     * Remove the specified cast from storage.
     */
    public function destroy(Cast $cast)
    {
        DB::transaction(function () use ($cast) {
            $cast->perans()->delete();
            $cast->delete();
        });

        return redirect()->route('admin.casts.index')->with('success', 'Cast berhasil dihapus beserta peran terkait.');
    }
}
