<?php

namespace App\Observers;

use App\Models\Cat;
use Illuminate\Support\Facades\Log;

class CatObserver
{
    public function updated(Cat $cat): void
    {
        if ($cat->wasChanged('status')) {
            $statusLama = $cat->getOriginal('status');
            $statusBaru = $cat->status;

            Log::channel('pawcare')->info('Perubahan Status Kucing PawCare', [
                'nama_kucing' => $cat->nama,
                'status_lama' => $statusLama,
                'status_baru' => $statusBaru,
                'pesan' => "Status kucing {$cat->nama} berubah dari {$statusLama} menjadi {$statusBaru}.",
            ]);
        }
    }
}
