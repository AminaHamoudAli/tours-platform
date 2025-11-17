<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProviderDocument;

class ProviderDocumentController extends Controller
{
    // قائمة كل المستندات
    public function index()
    {
        return response()->json(ProviderDocument::all());
    }

    // عرض مستند محدد
    public function show(ProviderDocument $providerDocument)
    {
        return response()->json($providerDocument);
    }

    // إنشاء مستند جديد
    public function store(Request $request)
    {
        $data = $request->validate([
            'provider_id' => 'required|exists:providers,id',
            'document_type' => 'required|string',
            'file_path' => 'required|string',
        ]);

        $document = ProviderDocument::create($data);
        return response()->json($document, 201);
    }

    // تحديث مستند
    public function update(Request $request, ProviderDocument $providerDocument)
    {
        $data = $request->validate([
            'document_type' => 'nullable|string',
            'file_path' => 'nullable|string',
        ]);

        $providerDocument->update($data);
        return response()->json($providerDocument);
    }

    // حذف مستند
    public function destroy(ProviderDocument $providerDocument)
    {
        $providerDocument->delete();
        return response()->json(['message' => 'Provider document deleted successfully.']);
    }
}
