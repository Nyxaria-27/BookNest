<?php

namespace App\Http\Controllers;

use App\Models\Info;
use Illuminate\Http\Request;

class AdminInfoController extends Controller
{
    public function edit()
    {
        $info = Info::first();
        if (!$info) {
            $info = Info::create([
                'title' => 'Default Info Title',
                'content' => 'Isi info di sini...',
            ]);
        }

        return view('admin.info.edit', compact('info'));
    }

    public function update(Request $request)
    {
        $info = Info::firstOrFail();

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('info', 'public');
            $data['image'] = $path;
        }

        $info->update($data);

        return redirect()->back()->with('success', 'Info berhasil diperbarui!');
    }
}
