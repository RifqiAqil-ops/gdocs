<?php

namespace App\Http\Controllers;

use App\Events\DocumentUpdated;
use App\Models\Document;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DocumentController extends Controller
{
    // =========================================================
    // index — Dashboard: tampilkan daftar dokumen milik user
    // =========================================================

    public function index(): View
    {
        $documents = Document::ownedBy(Auth::id())
            ->active()
            ->orderByRaw('CASE WHEN last_opened_at IS NOT NULL THEN 0 ELSE 1 END')
            ->orderBy('last_opened_at', 'desc')
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('dashboard', compact('documents'));
    }

    // =========================================================
    // store — POST /documents
    // Buat dokumen kosong baru & redirect ke editor
    // =========================================================

    public function store(Request $request): RedirectResponse
    {
        $document = Document::create([
            'title'      => 'Untitled Document',
            'content'    => '',
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('documents.edit', $document->uuid);
    }

    // =========================================================
    // edit — GET /documents/{uuid}/edit
    // Tampilkan halaman editor, ambil data dari DB
    // =========================================================

    public function edit(Document $document): View
    {
        $this->authorize('update', $document);

        // Catat waktu terakhir dibuka
        $document->update(['last_opened_at' => now()]);

        return view('editor.index', compact('document'));
    }

    // =========================================================
    // update — PATCH /documents/{uuid}
    // AJAX: simpan title & content, lalu broadcast ke user lain
    // =========================================================

    public function update(Request $request, Document $document): JsonResponse
    {
        $this->authorize('update', $document);

        $validated = $request->validate([
            'title'   => ['sometimes', 'string', 'max:255'],
            'content' => ['sometimes', 'nullable', 'string'],
        ]);

        $document->update($validated);

        // Broadcast ke user lain — jika Reverb tidak jalan, simpan tetap berhasil
        try {
            broadcast(new DocumentUpdated($document, Auth::id()))->toOthers();
        } catch (\Throwable $e) {
            // Log warning tapi jangan crash — AJAX save harus tetap sukses
            logger()->warning('[Broadcast] Failed to broadcast DocumentUpdated: ' . $e->getMessage());
        }

        return response()->json([
            'success'    => true,
            'message'    => 'Dokumen tersimpan.',
            'title'      => $document->title,
            'saved_at'   => $document->updated_at->format('H:i:s'),
            'updated_by' => Auth::id(),
        ]);
    }

    // =========================================================
    // destroy — DELETE /documents/{uuid}
    // AJAX: soft delete (is_trashed = true)
    // =========================================================

    public function destroy(Document $document): JsonResponse
    {
        $this->authorize('delete', $document);

        $document->update(['is_trashed' => true]);

        return response()->json([
            'success' => true,
            'message' => 'Dokumen dipindahkan ke sampah.',
        ]);
    }
}
