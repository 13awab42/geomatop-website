<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EditorUploadController extends Controller
{
    public function store(Request $request)
    {
        if (!$request->hasFile('upload')) {
            return response()->json([
                'error' => ['message' => 'Aucun fichier envoyé']
            ], 400);
        }

        $file = $request->file('upload');

        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();

        $path = $file->storeAs(
            'uploads/editor',
            $filename,
            'public'
        );

        return response()->json([
            'url' => Storage::url($path)
        ]);
    }
}
