<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Intervention\Image\Image;
use Illuminate\Support\Facades\Storage;


class PhotoController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $image = $request->file('image');
        $filename = $request->input('filename');
      
        $resizedImage = Image::make($image)->fit(500, 500);

        // Save to public/storage/images
        $resizedImage->save(storage_path('app/public/images/' . $filename));

        return response()->json(['success' => true, 'filename' => $filename]);
    }
}