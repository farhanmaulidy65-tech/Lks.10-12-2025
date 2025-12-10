<?php

namespace App\Http\Controllers;

use App\Models\announcements;
use Illuminate\Http\Request;

class announcementsController extends Controller
{
    public function index() {
        $announcements = announcements::all();
        return view("blade.home", compact('announcements'));
    }

    public function create() {
        return view("blade.create");
    }

    public function store(Request $request)
    {
    $validated = $request->validate([
        'judul' => 'required|string|min:3',
        'tanggal' => 'required|date',
        'konten_pengumuman' => 'required|string',
    ]);

    announcements::create($validated);

    return redirect('/announcements');
    }

    public function destroy(string $id){
        $announcement = announcements::findOrFail($id);
        $announcement->delete();

        return redirect()->back();
    }

    public function edit(string $id){
        $announcements = announcements::findOrFail($id);
        return view("blade.edit", compact("announcements"));
    }

    public function update(Request $request, string $id)
    {
    $validated = $request->validate([
        'judul' => 'required|string|min:3',
        'tanggal' => 'required|date',
        'konten_pengumuman' => 'required|string',
    ]);

    $announcement = announcements::findOrFail($id);
    $announcement->update($validated);

    return redirect('/announcements');
    }
}
