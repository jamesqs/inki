<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CompanyDocument;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PartnerDocumentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $query = CompanyDocument::where('company_id', $user->company_id)
            ->with('uploader:id,first_name,last_name')
            ->orderByDesc('created_at');

        if ($request->has('category') && $request->category) {
            $query->where('category', $request->category);
        }

        if ($request->has('search') && $request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        return response()->json($query->paginate(20));
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'file' => 'required|file|max:20480', // 20MB
            'name' => 'nullable|string|max:255',
            'category' => 'nullable|string|in:contract,sale,template,other',
            'description' => 'nullable|string|max:1000',
        ]);

        $user = $request->user();
        $file = $request->file('file');

        $path = $file->store('documents/' . $user->company_id, 'public');

        $document = CompanyDocument::create([
            'company_id' => $user->company_id,
            'uploaded_by' => $user->id,
            'name' => $request->name ?: pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
            'original_name' => $file->getClientOriginalName(),
            'path' => $path,
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
            'category' => $request->category ?? 'other',
            'description' => $request->description,
        ]);

        return response()->json(
            $document->load('uploader:id,first_name,last_name'),
            201,
        );
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $user = $request->user();
        $document = CompanyDocument::where('id', $id)
            ->where('company_id', $user->company_id)
            ->firstOrFail();

        $request->validate([
            'name' => 'nullable|string|max:255',
            'category' => 'nullable|string|in:contract,sale,template,other',
            'description' => 'nullable|string|max:1000',
        ]);

        $document->update($request->only(['name', 'category', 'description']));

        return response()->json($document->fresh()->load('uploader:id,first_name,last_name'));
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $user = $request->user();
        $document = CompanyDocument::where('id', $id)
            ->where('company_id', $user->company_id)
            ->firstOrFail();

        Storage::disk('public')->delete($document->path);
        $document->delete();

        return response()->json(['success' => true]);
    }

    public function download(Request $request, int $id)
    {
        $user = $request->user();
        $document = CompanyDocument::where('id', $id)
            ->where('company_id', $user->company_id)
            ->firstOrFail();

        $path = Storage::disk('public')->path($document->path);

        return response()->download($path, $document->original_name, [
            'Content-Type' => $document->mime_type,
        ]);
    }
}
