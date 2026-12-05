<?php

namespace App\Http\Controllers;

use App\Models\AdoptionRequest;
use App\Models\Cat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AdoptionRequestController extends Controller
{
    /**
     * Daftar pengajuan sesuai role:
     * - adopter : pengajuan miliknya (riwayat)
     * - owner   : pengajuan untuk kucing miliknya
     * - admin   : semua pengajuan
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $adoptions = AdoptionRequest::with(['cat', 'user', 'processor'])
            ->when($user->isAdopter(), fn ($q) => $q->where('user_id', $user->id))
            ->when($user->isOwner(), fn ($q) => $q->whereHas('cat', fn ($c) => $c->where('user_id', $user->id)))
            ->when(
                in_array($request->status, [
                    AdoptionRequest::STATUS_MENUNGGU,
                    AdoptionRequest::STATUS_DISETUJUI,
                    AdoptionRequest::STATUS_DITOLAK,
                ], true),
                fn ($q) => $q->where('status', $request->status)
            )
            ->latest()
            ->get();

        return view('adoptions.index', compact('adoptions'));
    }

    /**
     * Adopter mengajukan adopsi untuk satu kucing.
     */
    public function store(Request $request, Cat $cat)
    {
        $user = $request->user();

        if ($cat->status !== 'tersedia') {
            return back()->with('error', 'Kucing ini sudah tidak tersedia untuk diadopsi.');
        }

        $sudahAjukan = AdoptionRequest::where('cat_id', $cat->id)
            ->where('user_id', $user->id)
            ->where('status', AdoptionRequest::STATUS_MENUNGGU)
            ->exists();

        if ($sudahAjukan) {
            return back()->with('error', 'Anda sudah mengajukan adopsi untuk kucing ini dan masih menunggu keputusan.');
        }

        $data = $request->validate([
            'nomor_hp' => ['required', 'string', 'max:20'],
            'alasan' => ['required', 'string', 'min:10', 'max:1000'],
        ]);

        $adoption = AdoptionRequest::create([
            'cat_id' => $cat->id,
            'user_id' => $user->id,
            'nomor_hp' => $data['nomor_hp'],
            'alasan' => $data['alasan'],
            'status' => AdoptionRequest::STATUS_MENUNGGU,
        ]);

        Log::channel('pawcare')->info('Pengajuan adopsi dibuat', [
            'adoption_id' => $adoption->id,
            'cat_id' => $cat->id,
            'adopter_id' => $user->id,
        ]);

        return redirect()
            ->route('adoptions.index')
            ->with('success', "Pengajuan adopsi untuk {$cat->nama} berhasil dikirim. Tunggu keputusan admin.");
    }

    /**
     * Admin menyetujui: status kucing jadi diadopsi,
     * pengajuan lain untuk kucing yang sama otomatis ditolak.
     */
    public function approve(Request $request, AdoptionRequest $adoptionRequest)
    {
        if (! $adoptionRequest->isPending()) {
            return back()->with('error', 'Pengajuan ini sudah diproses.');
        }

        $adminId = $request->user()->id;

        $berhasil = DB::transaction(function () use ($adoptionRequest, $adminId) {
            $cat = Cat::lockForUpdate()->find($adoptionRequest->cat_id);

            if (! $cat || $cat->status !== 'tersedia') {
                return false;
            }

            $adoptionRequest->update([
                'status' => AdoptionRequest::STATUS_DISETUJUI,
                'processed_by' => $adminId,
                'processed_at' => now(),
            ]);

            AdoptionRequest::where('cat_id', $cat->id)
                ->where('id', '!=', $adoptionRequest->id)
                ->where('status', AdoptionRequest::STATUS_MENUNGGU)
                ->update([
                    'status' => AdoptionRequest::STATUS_DITOLAK,
                    'catatan_admin' => 'Kucing sudah diadopsi oleh pengaju lain.',
                    'processed_by' => $adminId,
                    'processed_at' => now(),
                ]);

            // Pakai save() lewat model supaya CatObserver tetap mencatat perubahan status.
            $cat->status = 'diadopsi';
            $cat->save();

            return true;
        });

        if (! $berhasil) {
            return back()->with('error', 'Kucing ini sudah tidak tersedia, pengajuan tidak dapat disetujui.');
        }

        Log::channel('pawcare')->info('Pengajuan adopsi disetujui', [
            'adoption_id' => $adoptionRequest->id,
            'cat_id' => $adoptionRequest->cat_id,
            'admin_id' => $adminId,
        ]);

        return back()->with('success', 'Pengajuan disetujui. Status kucing menjadi diadopsi.');
    }

    /**
     * Admin menolak pengajuan (catatan opsional).
     */
    public function reject(Request $request, AdoptionRequest $adoptionRequest)
    {
        if (! $adoptionRequest->isPending()) {
            return back()->with('error', 'Pengajuan ini sudah diproses.');
        }

        $data = $request->validate([
            'catatan_admin' => ['nullable', 'string', 'max:500'],
        ]);

        $adoptionRequest->update([
            'status' => AdoptionRequest::STATUS_DITOLAK,
            'catatan_admin' => $data['catatan_admin'] ?? null,
            'processed_by' => $request->user()->id,
            'processed_at' => now(),
        ]);

        Log::channel('pawcare')->info('Pengajuan adopsi ditolak', [
            'adoption_id' => $adoptionRequest->id,
            'cat_id' => $adoptionRequest->cat_id,
            'admin_id' => $request->user()->id,
        ]);

        return back()->with('success', 'Pengajuan ditolak.');
    }

    /**
     * Adopter membatalkan pengajuannya sendiri selama masih menunggu.
     */
    public function destroy(Request $request, AdoptionRequest $adoptionRequest)
    {
        abort_unless($adoptionRequest->user_id === $request->user()->id, 403);

        if (! $adoptionRequest->isPending()) {
            return back()->with('error', 'Hanya pengajuan yang masih menunggu yang bisa dibatalkan.');
        }

        $adoptionRequest->delete();

        return back()->with('success', 'Pengajuan dibatalkan.');
    }
}
