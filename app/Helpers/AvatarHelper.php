<?php

namespace App\Helpers;

class AvatarHelper
{
    public static function all(): array
    {
        return [
            'mochi' => [
                'name' => 'Mochi si Kucing Tenang',
                'tagline' => 'Selalu mendengarkan ceritamu dengan sabar',
                'svg' => '<svg viewBox="0 0 100 100" class="w-full h-full"><rect width="100" height="100" rx="50" fill="#ffe4e6"/><polygon points="22,42 28,16 46,32" fill="#fff7ed" stroke="#9a3412" stroke-width="2.5"/><polygon points="78,42 72,16 54,32" fill="#fed7aa" stroke="#9a3412" stroke-width="2.5"/><ellipse cx="50" cy="56" rx="31" ry="27" fill="#fff7ed" stroke="#9a3412" stroke-width="2.5"/><circle cx="38" cy="53" r="3.5" fill="#431407"/><circle cx="62" cy="53" r="3.5" fill="#431407"/><polygon points="47,58 53,58 50,62" fill="#fb7185"/><path d="M44,64 Q47,68 50,63 Q53,68 56,64" fill="none" stroke="#431407" stroke-width="2" stroke-linecap="round"/></svg>',
            ],
            'boba' => [
                'name' => 'Boba si Beruang Hangat',
                'tagline' => 'Memberi pelukan hangat saat kamu cemas',
                'svg' => '<svg viewBox="0 0 100 100" class="w-full h-full"><rect width="100" height="100" rx="50" fill="#ffedd5"/><circle cx="27" cy="31" r="11" fill="#b45309" stroke="#78350f" stroke-width="2.5"/><circle cx="73" cy="31" r="11" fill="#b45309" stroke="#78350f" stroke-width="2.5"/><ellipse cx="50" cy="56" rx="31" ry="28" fill="#d97706" stroke="#78350f" stroke-width="2.5"/><ellipse cx="50" cy="63" rx="14" ry="11" fill="#fef3c7"/><circle cx="38" cy="50" r="3.5" fill="#451a03"/><circle cx="62" cy="50" r="3.5" fill="#451a03"/><ellipse cx="50" cy="59" rx="4.5" ry="3.2" fill="#451a03"/></svg>',
            ],
            'lulu' => [
                'name' => 'Lulu si Kelinci Ceria',
                'tagline' => 'Mengingatkanmu untuk tarik napas perlahan',
                'svg' => '<svg viewBox="0 0 100 100" class="w-full h-full"><rect width="100" height="100" rx="50" fill="#f3e8ff"/><ellipse cx="37" cy="24" rx="7.5" ry="18" fill="#ffffff" stroke="#7e22ce" stroke-width="2.3"/><ellipse cx="63" cy="24" rx="7.5" ry="18" fill="#ffffff" stroke="#7e22ce" stroke-width="2.3"/><ellipse cx="50" cy="60" rx="29" ry="25" fill="#ffffff" stroke="#7e22ce" stroke-width="2.3"/><circle cx="39" cy="56" r="3.3" fill="#581c87"/><circle cx="61" cy="56" r="3.3" fill="#581c87"/><circle cx="50" cy="62" r="2.5" fill="#ec4899"/></svg>',
            ],
            'kumo' => [
                'name' => 'Kumo si Awan Lembut',
                'tagline' => 'Menenangkan pikiran seperti langit cerah',
                'svg' => '<svg viewBox="0 0 100 100" class="w-full h-full"><rect width="100" height="100" rx="50" fill="#e0f2fe"/><path d="M27,68 C17,68 13,56 22,49 C21,36 36,30 46,37 C54,28 73,32 74,46 C84,49 85,68 72,68 Z" fill="#ffffff" stroke="#0284c7" stroke-width="2.5"/><circle cx="40" cy="53" r="3.2" fill="#0369a1"/><circle cx="60" cy="53" r="3.2" fill="#0369a1"/></svg>',
            ],
            'pipi' => [
                'name' => 'Pipi si Panda Damai',
                'tagline' => 'Teman setia menjaga ketenangan hatimu',
                'svg' => '<svg viewBox="0 0 100 100" class="w-full h-full"><rect width="100" height="100" rx="50" fill="#e2e8f0"/><circle cx="27" cy="31" r="10" fill="#1e293b"/><circle cx="73" cy="31" r="10" fill="#1e293b"/><ellipse cx="50" cy="56" rx="31" ry="27" fill="#ffffff" stroke="#1e293b" stroke-width="2.5"/><circle cx="38" cy="52" r="4.5" fill="#1e293b"/><circle cx="62" cy="52" r="4.5" fill="#1e293b"/><ellipse cx="50" cy="61" rx="4" ry="2.6" fill="#1e293b"/></svg>',
            ],
            'kiko' => [
                'name' => 'Kiko si Rubah Bijak',
                'tagline' => 'Membantu memahami pola gejala dengan jernih',
                'svg' => '<svg viewBox="0 0 100 100" class="w-full h-full"><rect width="100" height="100" rx="50" fill="#fef3c7"/><polygon points="22,45 26,16 46,33" fill="#ea580c" stroke="#7c2d12" stroke-width="2.3"/><polygon points="78,45 74,16 54,33" fill="#ea580c" stroke="#7c2d12" stroke-width="2.3"/><path d="M21,54 C21,36 35,28 50,28 C65,28 79,36 79,54 C79,71 63,81 50,82 C37,81 21,71 21,54 Z" fill="#f97316" stroke="#7c2d12" stroke-width="2.3"/><circle cx="38" cy="51" r="3.3" fill="#431407"/><circle cx="62" cy="51" r="3.3" fill="#431407"/></svg>',
            ],
        ];
    }

    public static function get(?string $key): array
    {
        $list = self::all();
        return $list[$key] ?? $list['mochi'];
    }
}