<?php

namespace App\Http\Controllers;

use App\Models\PushLangganan;
use Illuminate\Http\Request;

class PushController extends Controller
{
    public function simpan(Request $request)
    {
        $data = $request->validate([
            // Hanya server push resmi yang diterima.
            'endpoint' => ['required', 'string', 'max:1000',
                'regex:~^https://(fcm\.googleapis\.com|[\w.-]+\.push\.services\.mozilla\.com|[\w.-]+\.push\.apple\.com|[\w.-]+\.notify\.windows\.com)/~'],
            'keys.p256dh' => ['required', 'string', 'max:255'],
            'keys.auth' => ['required', 'string', 'max:255'],
        ]);
        $hash = hash('sha256', $data['endpoint']);

        PushLangganan::updateOrCreate(['endpoint_hash' => $hash], [
            'id_pengguna' => $request->user()->id_pengguna,
            'endpoint' => $data['endpoint'],
            'public_key' => $data['keys']['p256dh'],
            'auth_token' => $data['keys']['auth'],
        ]);
        $request->session()->put('push_hash', $hash);

        return response()->noContent();
    }
}