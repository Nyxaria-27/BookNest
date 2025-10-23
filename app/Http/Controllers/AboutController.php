<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\About;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function edit()
    {
        $about = About::first();
        return view('admin.about.edit', compact('about'));
    }

    public function update(Request $request)
{
    $request->validate([
        'title' => 'nullable|string|max:255',
        'content' => 'nullable|string',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
    ]);

    $about = About::first() ?? new About();

    $data = [
        'title' => $request->title,
        'content' => $request->content,
    ];

    // jika admin mengupload gambar baru
    if ($request->hasFile('image')) {
        $path = $request->file('image')->store('about_images', 'public');
        $data['image'] = $path;
    }

    $about->updateOrCreate(['id' => $about->id ?? 1], $data);

    return redirect()->route('admin.about.edit')->with('success', 'About berhasil diperbarui.');
}

}
