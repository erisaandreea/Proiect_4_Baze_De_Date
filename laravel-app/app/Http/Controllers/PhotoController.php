<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Photo;

class PhotoController extends Controller
{
    // Afiseaza toate pozele + search
    public function index(Request $request)
    {
        if ($request->has('search') && $request->search != '') {
            $photos = Photo::where('title', 'LIKE', '%' . $request->search . '%')->get();
        } else {
            $photos = Photo::all();
        }

        return view('pages.projects', compact('photos'));
    }

    // Afiseaza imaginea din baza de date
    public function image($id)
    {
        $photo = Photo::findOrFail($id);
        return response($photo->image_data)->header('Content-Type', $photo->image_mime);
    }

    // Formular upload
    public function create()
    {
        return view('photos.create');
    }

    // Salveaza poza in baza de date
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'required|image|max:5120',
        ]);

        $imageData = file_get_contents($request->file('image')->getRealPath());
        $imageMime = $request->file('image')->getMimeType();

        Photo::create([
            'title'       => $request->title,
            'description' => $request->description,
            'image_data'  => $imageData,
            'image_mime'  => $imageMime,
        ]);

        return redirect()->route('projects')->with('success', 'Poza adaugata!');
    }

    // Sterge poza
    public function destroy($id)
    {
        Photo::findOrFail($id)->delete();
        return redirect()->route('projects')->with('success', 'Poza stearsa!');
    }

    public function update(Request $request, $id)
{
    $request->validate([
        'title'       => 'required|string|max:255',
        'description' => 'nullable|string',
        'image'       => 'nullable|image|max:5120',
    ]);

    $photo = Photo::findOrFail($id);

    $photo->title       = $request->title;
    $photo->description = $request->description;

    if ($request->hasFile('image')) {
        $photo->image_data = file_get_contents($request->file('image')->getRealPath());
        $photo->image_mime = $request->file('image')->getMimeType();
    }

    $photo->save();

    return redirect()->route('admin')->with('success', 'Fotografia a fost actualizata!');
}
}