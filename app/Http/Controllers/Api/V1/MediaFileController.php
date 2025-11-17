<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\MediaFile;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MediaFileController extends Controller
{
    // قائمة كل الملفات
    public function index()
    {
        $files = MediaFile::with('uploader')->get();
        return response()->json($files);
    }

    // عرض ملف محدد
    public function show(MediaFile $mediaFile)
    {
        $mediaFile->load('uploader');
        return response()->json($mediaFile);
    }

    // إنشاء ملف جديد
    public function store(Request $request)
    {
        $data = $request->validate([
            'file_name' => ['required', 'string'],
            'path' => ['required', 'string'],
            'type' => ['required', 'string'],
            'disk' => ['nullable', 'string'],
            'uploaded_by' => ['required', 'exists:users,id'],
        ]);

        $file = MediaFile::create($data);
        return response()->json($file, 201);
    }

    // تحديث ملف
    public function update(Request $request, MediaFile $mediaFile)
    {
        $data = $request->validate([
            'file_name' => ['sometimes', 'string'],
            'path' => ['sometimes', 'string'],
            'type' => ['sometimes', 'string'],
            'disk' => ['sometimes', 'string'],
            'uploaded_by' => ['sometimes', 'exists:users,id'],
        ]);

        $mediaFile->update($data);
        return response()->json($mediaFile);
    }

    // حذف ملف
    public function destroy(MediaFile $mediaFile)
    {
        $mediaFile->delete();
        return response()->json(['message' => 'Media file deleted successfully.']);
    }
}
