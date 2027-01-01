<?php

namespace App\Http\Controllers\User;

use App\Helpers\AvatarHelper;
use App\Http\Controllers\Controller;
use App\Models\Gangguan;
use App\Models\RiwayatKonsultasi;
use App\Models\SaranPesan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class HomeController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $riwayatTerakhir = RiwayatKonsultasi::where('user_id', $user->id)
            ->latest()
            ->first();
        $totalRiwayat = RiwayatKonsultasi::where('user_id', $user->id)->count();
        $totalSaran   = SaranPesan::count();

        return view('user.dashboard', compact('user', 'riwayatTerakhir', 'totalRiwayat', 'totalSaran'));
    }

    public function games()
    {
        return view('user.games');
    }

    public function saran()
    {
        $saranList = SaranPesan::with('user')
            ->latest()
            ->get();

        return view('user.saran', compact('saranList'));
    }

    public function storeSaran(Request $request)
    {
        $request->validate([
            'kategori' => 'required|string|max:100',
            'rating'   => 'required|integer|min:1|max:5',
            'pesan'    => 'required|string|max:1000',
        ]);

        SaranPesan::create([
            'user_id'  => Auth::id(),
            'kategori' => $request->kategori,
            'rating'   => $request->rating,
            'pesan'    => $request->pesan,
        ]);

        return back()->with('success', 'Terima kasih! Saran dan pesanmu sudah terkirim ke tim PEKA.');
    }

    public function edukasi()
    {
        $gangguans = Gangguan::all();
        return view('user.edukasi', compact('gangguans'));
    }

    public function chatbot(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $userMessage = trim($request->input('message'));
        $userName    = Auth::user()->name;
        $avatarKey   = Auth::user()->avatar ?? 'mochi';
        $avatarName  = AvatarHelper::get($avatarKey)['name'];
        $apiKey      = trim((string) (config('services.gemini.key') ?: env('GEMINI_API_KEY')));

        if (empty($apiKey)) {
            return response()->json([
                'reply' => '⚠️ GEMINI_API_KEY belum terbaca oleh Laravel. Pastikan sudah ditulis di file .env lalu jalankan php artisan config:clear.'
            ]);
        }

        // Ambil riwayat obrolan user saja (tanpa instruksi sistem di dalam array contents)
        $history = session()->get('peka_chat_history', []);
        $history[] = [
            'role'  => 'user',
            'parts' => [['text' => $userMessage]],
        ];

        if (count($history) > 10) {
            $history = array_slice($history, -10);
        }

        $systemPrompt = "Kamu adalah {$avatarName}, sahabat curhat virtual yang sangat hangat, penuh empati, lembut, dan tidak menghakimi pada aplikasi PEKA (Peduli Kecemasan & Agorafobia). Pengguna bernama {$userName}. Jawablah secara spesifik dan nyambung dengan isi curhatan pengguna! Validasi perasaannya dengan tulus, gunakan Bahasa Indonesia yang akrab dan menenangkan (3-4 kalimat), dan tutup dengan satu pertanyaan lembut yang relevan dengan ceritanya. Jika pengguna mengalami serangan panik berat, sarankan dengan lembut untuk menghubungi orang terdekat atau psikolog/psikiater.";

        // Gunakan model terbaru yang diwajibkan oleh Google AI Studio
        $models = ['gemini-3.5-flash-lite', 'gemini-3.5-flash', 'gemini-3-flash-preview'];
        $lastError = '';

        foreach ($models as $model) {
            try {
                $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";

                $response = Http::withoutVerifying()
                    ->withHeaders(['Content-Type' => 'application/json'])
                    ->timeout(25)
                    ->post($url, [
                        'systemInstruction' => [
                            'parts' => [
                                ['text' => $systemPrompt]
                            ]
                        ],
                        'contents' => $history,
                        'generationConfig' => [
                            'temperature' => 0.85,
                            'maxOutputTokens' => 300,
                        ],
                    ]);

                if ($response->successful()) {
                    $replyText = $response->json('candidates.0.content.parts.0.text');
                    if (!empty($replyText)) {
                        $history[] = [
                            'role'  => 'model',
                            'parts' => [['text' => $replyText]],
                        ];
                        session()->put('peka_chat_history', $history);

                        return response()->json(['reply' => nl2br(e(trim($replyText)))]);
                    }
                } else {
                    $lastError = $response->json('error.message') ?? ('HTTP ' . $response->status());
                }
            } catch (\Exception $e) {
                $lastError = $e->getMessage();
            }
        }

        // Jika semua model gagal, tampilkan info singkat agar mudah dicek + reset session history lama
        session()->forget('peka_chat_history');
        return response()->json([
            'reply' => "Maaf {$userName}, koneksi ke Gemini AI sedang terkendala ({$lastError}). Coba cek kembali GEMINI_API_KEY di file .env ya 🌸"
        ]);
    }
}