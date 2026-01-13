<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEncounterAttachmentRequest;
use App\Models\Encounter;
use App\Models\EncounterAttachment;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\RedirectResponse;

class EncounterAttachmentController extends Controller
{
    public function store(StoreEncounterAttachmentRequest $request, Encounter $encounter): RedirectResponse
    {
        $this->authorize('upload', [EncounterAttachment::class, $encounter]);

        $user = $request->user();

        foreach ($request->file('files') as $file) {
            $path = $file->store("encounters/{$encounter->id}", 'public');

            $encounter->attachments()->create([
                'uploaded_by' => $user->id,
                'disk' => 'public',
                'path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getClientMimeType() ?? 'application/octet-stream',
                'size' => $file->getSize(),
            ]);
        }

        return back()->with('success', 'Berkas berhasil diupload.');
    }

    public function destroy(EncounterAttachment $attachment): RedirectResponse
    {
        $this->authorize('delete', $attachment);

        Storage::disk($attachment->disk)->delete($attachment->path);
        $attachment->delete();

        return back()->with('success', 'Berkas berhasil dihapus.');
    }
}
