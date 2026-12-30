<?php

namespace App\Services;

use App\Models\Notifikasi;
use App\Models\Pengguna;
use App\Models\PushLangganan;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\WebPush;

class KirimPush
{
    public static function jalankan(): void
    {
        if (! config('services.vapid.privat')) {
            return;
        }
        $baru = Notifikasi::whereNull('dikirim_push_pada')->limit(200)->get();
        if ($baru->isEmpty()) {
            return;
        }

        $push = new WebPush(['VAPID' => [
            'subject' => config('services.vapid.subject'),
            'publicKey' => config('services.vapid.publik'),
            'privateKey' => config('services.vapid.privat'),
        ]]);

        foreach ($baru as $n) {
            // Diklaim dulu supaya tidak terkirim dua kali.
            $klaim = Notifikasi::whereKey($n->id_notifikasi)->whereNull('dikirim_push_pada')
                ->update(['dikirim_push_pada' => now()]);
            $penerima = Pengguna::where('status_aktif', true)->find($n->id_pengguna);
            if (! $klaim || ! $penerima) {
                continue;
            }

            foreach (PushLangganan::where('id_pengguna', $n->id_pengguna)->get() as $l) {
                $push->queueNotification(
                    Subscription::create([
                        'endpoint' => $l->endpoint,
                        'keys' => ['p256dh' => $l->public_key, 'auth' => $l->auth_token],
                    ]),
                    json_encode(['judul' => $n->judul, 'isi' => $n->isi, 'url' => url($penerima->peran.'/notifikasi')])
                );
            }
        }

        foreach ($push->flush() as $laporan) {
            if ($laporan->isSubscriptionExpired()) {
                PushLangganan::where('endpoint_hash', hash('sha256', $laporan->getEndpoint()))->delete();
            }
        }
    }
}