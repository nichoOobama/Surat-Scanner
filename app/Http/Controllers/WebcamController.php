<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use thiagoalessio\TesseractOCR\TesseractOCR;

class WebcamController extends Controller
{
   
    public function index() {
        return view('index');
    }

    public function webcam() {
        return view('webcam');
    }

    public function extract(Request $request) {

        $request->validate([
            'image' => ['required', 'mimetypes:image/jpeg,image/png,image/webp', 'max:5120'],
        ]);

        $path = $request->file('image')->getRealPath();

        $text = (new TesseractOCR($path))
            ->lang('ind', 'eng')
            ->run();

        return response()->json(['text' => $text]);
    }

    public function tesseract(Request $request) {
        $img = $request->image;
        $folderPath = "uploads/";
        $image_parts = explode(";base64,", $img);
        $image_type_aux = explode("image/", $image_parts[0]);
        $image_type = $image_type_aux[1];
        $image_base64 = base64_decode($image_parts[1]);
        $fileName = uniqid() . '.png';
        $file = $folderPath . $fileName;

        Storage::put($file, $image_base64);
        dd('Image uploaded successfully: '.$fileName);
    }
}
