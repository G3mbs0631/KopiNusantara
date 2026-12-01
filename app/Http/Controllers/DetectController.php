<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facecade\Http;

class DetectController extends Controller
{
    public function index()
    {
        return view ('detect');
    }
    public function detect()
    {
    $request->validate([
        'image' => 'requaired|image'
    ]);
    $response = Http :: attach(
        'image',
        file_get_contents($request->image),
        $request->image->getclientOriginalName()
    )->post('http://127.0.0.1:5000/detect');
    $data = $response->json();
    return view('detect', [
        'objects' => $data['objects']
    ]);
    }
}