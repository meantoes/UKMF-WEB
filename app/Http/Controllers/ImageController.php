<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Intervention\Image\Facades\Image;

class ImageController extends Controller
{
    public function uploadImage(Request $request)
    {
        // Validate the uploaded file
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // Get the uploaded file
        $file = $request->file('image');

        // Create an optimized image
        $image = Image::make($file);

        // Resize if needed (e.g., max width 800px, maintaining aspect ratio)
        $image->resize(800, null, function ($constraint) {
            $constraint->aspectRatio();
            $constraint->upsize();
        });

        // Convert to WebP format for better compression
        $image->encode('webp', 85); // 85% quality

        // Save the optimized image to storage
        $filename = time() . '.webp';
        $path = public_path('images/' . $filename); // Save to public/images folder
        $image->save($path);

        // Return the image path or success response
        return response()->json(['path' => asset('images/' . $filename)]);
    }
}