<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\DriverProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AccountDriverController extends Controller
{
    public function show(Request $request): View
    {
        $user = $request->user();
        $profile = $user->driverProfile;

        return view('pages.account.driver', compact('user', 'profile'));
    }

    public function storeOrUpdate(Request $request): RedirectResponse
    {
        $user = $request->user();
        $existing = $user->driverProfile;

        $validated = $request->validate([
            'display_name' => 'required|string|max:120',
            'whatsapp_number' => 'required|string|max:30',
            'bio' => 'nullable|string|max:300',
            'verification_document' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:4096',
        ], [
            'display_name.required' => 'Nama tampilan sopir wajib diisi.',
            'whatsapp_number.required' => 'Nomor WhatsApp wajib diisi.',
        ]);

        if ($existing && $existing->isSuspended()) {
            return back()->with('error', 'Profil sopir Anda sedang ditangguhkan oleh admin dan tidak dapat diubah.');
        }

        $docPath = $existing?->verification_document_path;
        if ($request->hasFile('verification_document')) {
            if ($docPath) {
                Storage::disk('local')->delete($docPath);
            }
            $docPath = $request->file('verification_document')->store('driver-documents', 'local');
        }

        $nextStatus = $existing && $existing->isApproved()
            ? DriverProfile::STATUS_APPROVED
            : DriverProfile::STATUS_PENDING;

        DriverProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'display_name' => $validated['display_name'],
                'whatsapp_number' => $validated['whatsapp_number'],
                'bio' => $validated['bio'] ?? $existing?->bio,
                'verification_document_path' => $docPath,
                'status' => $nextStatus,
                'rejection_reason' => $nextStatus === DriverProfile::STATUS_PENDING ? null : $existing?->rejection_reason,
            ]
        );

        return back()->with('success', 'Pengajuan profil sopir berhasil disimpan.');
    }

    public function downloadDocument(DriverProfile $driverProfile): StreamedResponse
    {
        $this->authorize('viewDocument', $driverProfile);

        abort_unless(
            $driverProfile->verification_document_path && Storage::disk('local')->exists($driverProfile->verification_document_path),
            404
        );

        return Storage::disk('local')->download($driverProfile->verification_document_path);
    }
}
