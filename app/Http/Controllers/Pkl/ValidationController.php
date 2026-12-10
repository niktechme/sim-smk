<?php

namespace App\Http\Controllers\Pkl;

use App\Http\Controllers\Controller;
use App\Models\PklJournal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ValidationController extends Controller
{
    public function show(string $token): View
    {
        $journal = $this->findByToken($token);

        return view('pkl.validasi', ['journal' => $journal]);
    }

    public function store(Request $request, string $token): RedirectResponse
    {
        $journal = $this->findByToken($token);

        if ($journal->industry_validation_status !== 'menunggu') {
            abort(403, 'Jurnal ini sudah divalidasi sebelumnya dan tidak dapat diubah.');
        }

        $validated = $request->validate([
            'status' => ['required', 'in:divalidasi,ditolak'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $journal->update([
            'industry_validation_status' => $validated['status'],
            'industry_validated_at' => $validated['status'] === 'divalidasi' ? now() : null,
            'industry_notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('pkl.journals.validate', $token)
            ->with('berhasil', 'Validasi jurnal PKL berhasil disimpan. Terima kasih.');
    }

    protected function findByToken(string $token): PklJournal
    {
        return PklJournal::withoutGlobalScope('school')
            ->with(['placement.student', 'placement.industry'])
            ->where('validation_token', $token)
            ->firstOrFail();
    }
}
