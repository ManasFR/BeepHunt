<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserProductSubmission;

class UserProductSubmissionController extends Controller
{
    public function store(Request $request)
{
    $validated = $request->validate([
        'name'          => 'required|string|max:255',
        'description'   => 'nullable|string',
        'thumbnail'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'thumbnail_url' => 'nullable|url',
        'video_link'    => 'nullable|url',
        'links'         => 'nullable|array',
        'tags'          => 'nullable|string', // 👈 change here (string input aa raha hai)
    ]);

    // Handle file upload if provided
    if ($request->hasFile('thumbnail')) {
        $validated['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
    }

    // Convert string → array
    $tags = [];
    if (!empty($request->tags)) {
        $tags = array_map('trim', explode(',', $request->tags));
    }

    $product = UserProductSubmission::create([
        'name'          => $validated['name'],
        'description'   => $validated['description'] ?? null,
        'thumbnail'     => $validated['thumbnail'] ?? null,
        'thumbnail_url' => $validated['thumbnail_url'] ?? null,
        'video_link'    => $validated['video_link'] ?? null,
        'links'         => $validated['links'] ?? [],
        'tags'          => $tags, // array directly save hoga (cast handle karega)
        'user_id'       => auth()->id(),
    ]);

    return redirect()->back()->with('success', 'Product submitted successfully!');
}

}
