<?php

namespace App\Http\Controllers;

use App\Models\Voice;
use Illuminate\Http\Request;

class VoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $voice = Voice::paginate(5);

        return response()->json($voice);
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    $request->validate([
        'photo' => 'required',
        'caption' => 'required',
        'tagline' => 'required',
        'tag_kategori' => 'required',
        'tag_location' => 'required',
    ]);

    $voice = Voice::create([
        'photo' => $request->photo,
        'caption' => $request->caption,
        'tagline' => $request->tagline,
        'tag_kategori' => $request->tag_kategori,
        'tag_location' => $request->tag_location,
        'user_id' => $request->user()->id, // 🔥 THIS LINE FIXES EVERYTHING
    ]);

    return response()->json($voice);
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        if ($id == 1) {
            return response()->json([
                'message' => 'Data student ketemu',
                'status' => 'success',
            ], 200);
        } else {
            return response()->json([
                'message' => 'Data student tidak ketemu',
                'status' => 'error',
            ], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $voice = Voice::findorFail($id);
        $request->validate([
            'authentication' => 'required',
            'photo' => 'required',
            'caption' => 'required',
            'tagline' => 'required|in:senang,sedih,marah',
            'tag_kategori' => 'required',
            'tag_location' => 'required',
        ]);
        $voice->update($request->all());

        return response()->json($voice, 200);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $voice = Voice::findorFail($id);
        $voice->delete();

        return response()->json([
            'message' => 'Data student berhasil dihapus',
            'status' => 'success',
        ], 200);
    }
}
