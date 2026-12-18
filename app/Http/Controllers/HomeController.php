<?php

namespace App\Http\Controllers;

use App\Models\Fasilitas;
use App\Models\Peminjaman;
use App\Models\PeminjamanLaboratorium;
use App\Models\LabBlackoutDate;
use App\Models\RuangLab;
use App\Models\MataKuliahPraktikum;
use App\Models\JadwalRutinLab;
use App\Models\Dosen;
use App\Models\Layanan;
use App\Models\Event;
use App\Models\Thread;
use App\Models\ThreadVote;
use App\Models\StatistikUmum;
use App\Models\ProfilLaboratorium;
use App\Models\Berita;
use App\Models\Laboratorium;
use App\Models\Galeri;
use App\Models\Testimoni;
use App\Models\Faq;
use App\Support\LabContext;
use App\Support\MediaStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Mengganti laboratorium aktif dan menyimpannya di session.
     */
    public function switchLab(Request $request, string $slug): RedirectResponse
    {
        LabContext::switchTo($slug, $request);

        $previous = url()->previous();
        if ($previous) {
            $parsed = parse_url($previous);
            $path = $parsed['path'] ?? '/';
            $query = [];
            if (!empty($parsed['query'])) {
                parse_str($parsed['query'], $query);
                unset($query['lab']);
            }
            $target = $path . (!empty($query) ? '?' . http_build_query($query) : '');
            return redirect($target);
        }

        return redirect()->route('home');
    }

    /**
     * Menampilkan halaman utama (Landing Page) sesuai laboratorium aktif.
     */
    public function index(Request $request): View
    {
        $activeLab  = LabContext::resolve($request);
        $fasilitas  = Fasilitas::forLab($activeLab)->where('is_active', true)->orderBy('urutan')->get();
        $layanan    = Layanan::forLab($activeLab)->where('is_active', true)->orderBy('urutan')->get();
        $praktikum  = MataKuliahPraktikum::forLab($activeLab)->with('ruangLab')->get();
        $dosen      = Dosen::where('is_active', true)->get();
        $stats      = StatistikUmum::forLab($activeLab)->where('is_active', true)->orderBy('urutan')->get();
        $profils    = ProfilLaboratorium::forLab($activeLab)->where('is_active', true)->orderBy('urutan')->get();

        // Samakan bagian Kepala Laboratorium Lab TI dengan Lab BIS
        if ($activeLab && $activeLab->slug === 'ti') {
            $bisLab = Laboratorium::where('slug', 'bis')->first();
            if ($bisLab) {
                $bisKepalaLab = ProfilLaboratorium::forLab($bisLab)
                    ->where('jabatan', 'kepala_lab')
                    ->where('is_active', true)
                    ->orderBy('urutan')
                    ->first();

                if ($bisKepalaLab) {
                    $profils = $profils
                        ->reject(fn ($item) => $item->jabatan === 'kepala_lab')
                        ->push($bisKepalaLab)
                        ->values();
                }
            }
        }
        $beritaList = Berita::forLab($activeLab)->where('is_active', true)->latest('published_at')->take(3)->get();
        $galeriList = Galeri::forLab($activeLab)->where('is_active', true)->orderBy('urutan')->get();
        $testimoni  = Testimoni::forLab($activeLab)->where('is_active', true)->orderBy('urutan')->get();
        $faqList    = Faq::forLab($activeLab)->where('is_active', true)->orderBy('urutan')->get();

        return view('pages.home', compact(
            'fasilitas', 'layanan', 'praktikum', 'dosen', 'stats', 'profils',
            'beritaList', 'galeriList', 'testimoni', 'faqList'
        ));
    }

    /**
     * Halaman detail berita/pengumuman.
     */
    public function detailBerita(string $slug): View
    {
        $berita = Berita::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $berita->increment('views');
        $beritaTerkait = Berita::where('is_active', true)
            ->where('id', '!=', $berita->id)
            ->latest('published_at')
            ->take(3)
            ->get();
        return view('pages.berita-detail', compact('berita', 'beritaTerkait'));
    }

    /**
     * Menampilkan halaman daftar riset & dosen.
     */
    public function riset(): View
    {
        $dosen = Dosen::where('is_active', true)->get();
        return view('pages.riset', compact('dosen'));
    }

    /**
     * Menampilkan halaman daftar fasilitas sesuai laboratorium aktif.
     */
    public function fasilitas(Request $request): View
    {
        $activeLab = LabContext::resolve($request);
        $fasilitas = Fasilitas::forLab($activeLab)->where('is_active', true)->orderBy('urutan')->get();
        $ruangLabs = RuangLab::forLab($activeLab)->where('is_active', true)->orderBy('kode')->get();
        return view('pages.fasilitas', compact('fasilitas', 'ruangLabs'));
    }

    /**
     * Menampilkan halaman layanan laboratorium sesuai laboratorium aktif.
     */
    public function layanan(Request $request): View
    {
        $activeLab = LabContext::resolve($request);
        $layanan   = Layanan::forLab($activeLab)->where('is_active', true)->orderBy('urutan')->get();
        $fasilitas = Fasilitas::forLab($activeLab)->where('is_active', true)->orderBy('urutan')->get();

        return view('pages.layanan', compact('layanan', 'fasilitas'));
    }

    /**
     * Menampilkan halaman aktivitas / agenda akademik laboratorium sesuai laboratorium aktif.
     * Mengonversi Eloquent collection ke array yang kompatibel dengan view.
     */
    public function aktifitas(Request $request): View
    {
        $activeLab = LabContext::resolve($request);
        $dbEvents = Event::forLab($activeLab)->with('materials')->where('is_active', true)->orderBy('tanggal')->get();

        if ($dbEvents->isNotEmpty()) {
            $events = $dbEvents->map(function ($e) {
                // Format tanggal ke bahasa Indonesia
                $tanggalFormatted = $e->tanggal
                    ? \Carbon\Carbon::parse($e->tanggal)->locale('id')->isoFormat('D MMM YYYY')
                    : '-';

                // Format jam
                $jam = '';
                if ($e->jam_mulai) {
                    $jam = substr($e->jam_mulai, 0, 5);
                    if ($e->jam_selesai) {
                        $jam .= ' - ' . substr($e->jam_selesai, 0, 5) . ' WIB';
                    } else {
                        $jam .= ' WIB';
                    }
                }

                return [
                    'id'             => $e->id,
                    'title'          => $e->judul,
                    'slug'           => $e->slug,
                    'category'       => $e->kategori,
                    'status'         => $e->status,
                    'date'           => $e->tanggal ? $e->tanggal->format('Y-m-d') : '',
                    'date_formatted' => $tanggalFormatted,
                    'time'           => $jam,
                    'location'       => $e->lokasi,
                    'description'    => $e->deskripsi,
                    'thumbnail'      => $e->thumbnail_path
                        ? (str_starts_with($e->thumbnail_path, 'http') ? $e->thumbnail_path : asset('storage/' . $e->thumbnail_path))
                        : 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=800&q=80',
                    'mentor'         => [
                        'name'   => $e->mentor_nama ?? 'Tim Lab SI',
                        'role'   => $e->mentor_role ?? 'Laboran',
                        'avatar' => $e->mentor_avatar_path
                            ? (str_starts_with($e->mentor_avatar_path, 'http') ? $e->mentor_avatar_path : asset('storage/' . $e->mentor_avatar_path))
                            : 'https://ui-avatars.com/api/?name=' . urlencode($e->mentor_nama ?? 'Lab') . '&background=1E3A8A&color=fff',
                    ],
                ];
            })->toArray();
        } else {
            $events = null; // view akan pakai fallback dummy
        }

        if ($dbEvents->isNotEmpty()) {
            $archives = $dbEvents
                ->filter(fn ($e) => $e->materials->isNotEmpty() || $e->status === 'Selesai')
                ->sortByDesc('tanggal')
                ->values()
                ->map(function ($e) {
                    $tanggalFormatted = $e->tanggal
                        ? \Carbon\Carbon::parse($e->tanggal)->locale('id')->isoFormat('D MMM YYYY')
                        : '-';

                    $materials = $e->materials->map(function ($mat) {
                        $url = '#';
                        if ($mat->tipe === 'link' && !empty($mat->github_url)) {
                            $url = $mat->github_url;
                        } elseif (!empty($mat->file_path)) {
                            $url = str_starts_with($mat->file_path, 'http')
                                ? $mat->file_path
                                : asset('storage/' . ltrim($mat->file_path, '/'));
                        } elseif (!empty($mat->github_url)) {
                            $url = $mat->github_url;
                        }

                        return [
                            'type' => $mat->tipe ?: 'pdf',
                            'name' => $mat->nama ?: 'Dokumen Materi',
                            'url'  => $url,
                        ];
                    })->toArray();

                    return [
                        'id'             => $e->id,
                        'date'           => $e->tanggal ? $e->tanggal->format('Y-m-d') : '',
                        'date_formatted' => $tanggalFormatted,
                        'title'          => $e->judul,
                        'category'       => $e->kategori,
                        'status'         => $e->status ?? 'Selesai',
                        'materials'      => $materials,
                        'github'         => $e->materials->firstWhere('tipe', 'link')?->github_url,
                    ];
                })->toArray();

            return view('pages.aktifitas', compact('events', 'archives'));
        }

        return view('pages.aktifitas', compact('events'));
    }

    /**
     * Menampilkan forum komunitas laboratorium (urut diskusi terbaru + komentar bersarang + top kontributor dinamis).
     */
    public function komunitas(Request $request): View
    {
        $dbThreads = Thread::with([
                'user',
                'tags',
                'comments.user',
                'comments.replies',
            ])
            ->withCount(['likes', 'allComments'])
            ->latest()
            ->get();

        $likedThreadIds = Auth::check()
            ? ThreadVote::where('user_id', Auth::id())->where('tipe', 'up')->pluck('thread_id')->toArray()
            : ThreadVote::whereNull('user_id')->where('voter_ip', $request->ip())->where('tipe', 'up')->pluck('thread_id')->toArray();

        $threads = $dbThreads->map(function ($t) use ($likedThreadIds) {
            $authorName = $t->user?->name ?? $t->author_nama ?? 'Mahasiswa SI';
            $authorUsername = $t->user?->username;
            $authorRole = $t->author_role ?? ($t->user?->role === 'superadmin' ? 'Superadmin' : ($t->user?->role === 'admin' ? 'Laboran' : 'Mahasiswa'));

            $rawAvatar = $t->user?->avatar ?? $t->author_avatar_path;
            $avatarUrl = $rawAvatar
                ? (str_starts_with($rawAvatar, 'http') ? $rawAvatar : asset('storage/' . $rawAvatar))
                : 'https://ui-avatars.com/api/?name=' . urlencode($authorName) . '&background=172B4D&color=F4E6C1';

            $imageUrl = $t->image_path
                ? (str_starts_with($t->image_path, 'http') ? $t->image_path : asset('storage/' . $t->image_path))
                : null;

            return [
                'id'              => $t->id,
                'title'           => $t->judul,
                'slug'            => $t->slug,
                'body'            => $t->body,
                'image_url'       => $imageUrl,
                'author'          => [
                    'name'     => $authorName,
                    'username' => $authorUsername,
                    'role'     => $authorRole,
                    'avatar'   => $avatarUrl,
                ],
                'created_at'      => $t->created_at ? $t->created_at->toDateTimeString() : now()->toDateTimeString(),
                'time_relative'   => $t->created_at ? $t->created_at->diffForHumans() : 'Baru saja',
                'likes_count'     => $t->likes_count ?? 0,
                'is_liked'        => in_array($t->id, $likedThreadIds),
                'replies_count'   => $t->all_comments_count ?? 0,
                'views_count'     => $t->views_count ?? 0,
                'is_solved'       => (bool) $t->is_solved,
                'category'        => $t->kategori ?? 'Lainnya',
                'tags'            => $t->tags->pluck('tag')->toArray(),
                'comments'        => $t->comments->map(fn ($c) => $this->formatThreadComment($c))->toArray(),
                'code_snippet'    => $t->code_content ? [
                    'language' => $t->code_language ?? 'php',
                    'code'     => $t->code_content,
                ] : null,
            ];
        })->toArray();

        // Hitung Top Kontributor dinamis berdasarkan jumlah diskusi & jumlah komentar/jawaban terbanyak
        $topContributors = \App\Models\User::withCount(['threads', 'threadComments'])
            ->get()
            ->filter(fn ($u) => ($u->threads_count + $u->thread_comments_count) > 0)
            ->sortByDesc(function ($u) {
                return ($u->threads_count * 10) + ($u->thread_comments_count * 10);
            })
            ->values()
            ->take(5)
            ->map(function ($u, $idx) {
                $totalPoints = ($u->threads_count * 10) + ($u->thread_comments_count * 10);
                $avatarUrl = $u->avatar
                    ? (str_starts_with($u->avatar, 'http') ? $u->avatar : asset('storage/' . $u->avatar))
                    : 'https://ui-avatars.com/api/?name=' . urlencode($u->name) . '&background=172B4D&color=F4E6C1';

                return [
                    'rank'           => $idx + 1,
                    'name'           => $u->name,
                    'username'       => $u->username,
                    'role'           => $u->role === 'superadmin' ? 'Superadmin' : ($u->role === 'admin' ? 'Laboran' : 'Mahasiswa'),
                    'avatar'         => $avatarUrl,
                    'threads_count'  => $u->threads_count,
                    'comments_count' => $u->thread_comments_count,
                    'points'         => $totalPoints,
                ];
            })
            ->toArray();

        // Tag / Kategori Populer dinamis dari diskusi
        $popularTags = $dbThreads->groupBy('kategori')
            ->map(fn ($group, $cat) => ['name' => $cat ?: 'Lainnya', 'count' => $group->count()])
            ->sortByDesc('count')
            ->values()
            ->take(8)
            ->toArray();

        return view('pages.komunitas', compact('threads', 'topContributors', 'popularTags'));
    }

    /**
     * Format komentar beserta balasan bersarang untuk tampilan forum komunitas.
     */
    private function formatThreadComment(\App\Models\ThreadComment $comment): array
    {
        $authorName = $comment->user?->name ?? $comment->author_nama ?? 'Mahasiswa SI';
        $authorUsername = $comment->user?->username;
        $authorRole = $comment->author_role ?? ($comment->user?->role === 'superadmin' ? 'Superadmin' : ($comment->user?->role === 'admin' ? 'Laboran' : 'Mahasiswa'));
        $rawAvatar = $comment->user?->avatar;
        $avatarUrl = $rawAvatar
            ? (str_starts_with($rawAvatar, 'http') ? $rawAvatar : asset('storage/' . $rawAvatar))
            : 'https://ui-avatars.com/api/?name=' . urlencode($authorName) . '&background=172B4D&color=F4E6C1';

        return [
            'id'              => $comment->id,
            'parent_id'       => $comment->parent_id,
            'thread_id'       => $comment->thread_id,
            'author_nama'     => $authorName,
            'author_username' => $authorUsername,
            'author_role'     => $authorRole,
            'author_avatar'   => $avatarUrl,
            'body'            => $comment->body,
            'time_relative'   => $comment->created_at ? $comment->created_at->diffForHumans() : 'Baru saja',
            'replies'         => $comment->replies
                ? $comment->replies->map(fn ($r) => $this->formatThreadComment($r))->toArray()
                : [],
        ];
    }

    /**
     * Membuat topik diskusi baru di forum komunitas (mendukung unggah gambar opsional).
     */
    public function storeThread(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'guest_nama'    => Auth::check() ? 'nullable|string|max:100' : 'required|string|min:2|max:100',
            'judul'         => 'nullable|string|max:255',
            'title'         => 'nullable|string|max:255',
            'kategori'      => 'nullable|string|max:50',
            'category'      => 'nullable|string|max:50',
            'body'          => 'required|string|min:3',
            'gambar'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'code_language' => 'nullable|string|max:30',
            'code_content'  => 'nullable|string',
            'tags'          => 'nullable|string',
        ], [
            'guest_nama.required' => 'Nama pengunjung wajib diisi sebelum membuat diskusi.',
        ]);

        $judul    = $validated['judul']    ?? $validated['title']    ?? 'Tanpa Judul';
        $kategori = $validated['kategori'] ?? $validated['category'] ?? 'Lainnya';

        if (empty(trim($judul))) {
            return back()->withErrors(['judul' => 'Judul diskusi wajib diisi.'])->withInput();
        }

        $imagePath = null;
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = 'thread_' . time() . '_' . rand(100, 999) . '.' . $file->getClientOriginalExtension();
            $imagePath = MediaStorage::store($file, 'komunitas_images', 'public', $filename);
            if (!$imagePath) {
                return back()->withInput()->with('error', 'Gagal mengunggah gambar diskusi ke storage server. Pastikan Supabase Storage (AWS_*) aktif di environment production.');
            }
        }

        $user = Auth::user();
        $slug = \Illuminate\Support\Str::slug($judul) . '-' . rand(100, 999);
        $authorNama = $user ? $user->name : trim((string) ($validated['guest_nama'] ?? 'Pengunjung'));
        $authorRole = $user
            ? ($user->role === 'superadmin' ? 'Superadmin' : ($user->role === 'admin' ? 'Laboran' : 'Mahasiswa'))
            : 'Pengunjung';

        $thread = Thread::create([
            'user_id'            => $user?->id,
            'author_nama'        => $authorNama,
            'author_role'        => $authorRole,
            'author_avatar_path' => $user?->avatar,
            'judul'              => $judul,
            'slug'               => $slug,
            'body'               => $validated['body'],
            'image_path'         => $imagePath,
            'kategori'           => $kategori,
            'code_language'      => $validated['code_language'] ?? null,
            'code_content'       => $validated['code_content'] ?? null,
            'is_solved'          => false,
            'views_count'        => 1,
        ]);

        if (!empty($validated['tags'])) {
            $tagList = explode(',', $validated['tags']);
            foreach ($tagList as $tagItem) {
                $trimmed = trim($tagItem);
                if (!empty($trimmed)) {
                    \App\Models\ThreadTag::create([
                        'thread_id' => $thread->id,
                        'tag'       => $trimmed,
                    ]);
                }
            }
        }

        return back()->with('success', 'Topik diskusi baru Anda berhasil dipublikasikan ke Komunitas Wargalab SI!');
    }

    /**
     * Memproses toggle Like diskusi oleh user yang sedang login.
     */
    public function voteThread(Request $request, Thread $thread)
    {
        $type = $request->input('type', 'up');
        if (!in_array($type, ['up', 'down'])) {
            $type = 'up';
        }

        $ip = $request->ip();
        $userId = Auth::id();

        $existingVote = ThreadVote::where('thread_id', $thread->id)
            ->where(function ($q) use ($ip, $userId) {
                if ($userId) {
                    $q->where('user_id', $userId);
                } else {
                    $q->where('voter_ip', $ip);
                }
            })
            ->first();

        $isLiked = false;
        if ($existingVote) {
            if ($existingVote->tipe === $type) {
                $existingVote->delete();
                $status = 'unliked';
                $isLiked = false;
            } else {
                $existingVote->update(['tipe' => $type]);
                $status = 'liked';
                $isLiked = ($type === 'up');
            }
        } else {
            ThreadVote::create([
                'thread_id' => $thread->id,
                'user_id'   => $userId,
                'voter_ip'  => $ip,
                'tipe'      => $type,
            ]);
            $status = 'liked';
            $isLiked = ($type === 'up');
        }

        $likesCount = $thread->likes()->count();
        $newScore   = $thread->score;

        if ($request->wantsJson()) {
            return response()->json([
                'status'      => $status,
                'is_liked'    => $isLiked,
                'likes_count' => $likesCount,
                'score'       => $newScore,
            ]);
        }

        return back()->with('success', $isLiked ? 'Anda menyukai diskusi ini.' : 'Like dibatalkan.');
    }

    /**
     * Menambahkan komentar atau balasan komentar pada diskusi.
     */
    public function storeComment(Request $request, Thread $thread)
    {
        $validated = $request->validate([
            'guest_nama' => Auth::check() ? 'nullable|string|max:100' : 'required|string|min:2|max:100',
            'body'       => 'required|string|max:2000',
            'parent_id'  => 'nullable|integer|exists:thread_comments,id',
        ], [
            'guest_nama.required' => 'Nama pengunjung wajib diisi sebelum mengirim komentar.',
        ]);

        $parentId = $validated['parent_id'] ?? null;
        if ($parentId) {
            $parentComment = \App\Models\ThreadComment::where('id', $parentId)
                ->where('thread_id', $thread->id)
                ->first();
            if (!$parentComment) {
                if ($request->wantsJson()) {
                    return response()->json(['status' => 'error', 'message' => 'Komentar induk tidak ditemukan pada diskusi ini.'], 422);
                }
                return back()->withErrors(['body' => 'Komentar induk tidak valid.']);
            }
        }

        $user = Auth::user();
        $authorNama = $user ? $user->name : trim((string) ($validated['guest_nama'] ?? 'Pengunjung'));
        $authorRole = $user
            ? ($user->role === 'superadmin' ? 'Superadmin' : ($user->role === 'admin' ? 'Laboran' : 'Mahasiswa'))
            : 'Pengunjung';

        $comment = \App\Models\ThreadComment::create([
            'thread_id'   => $thread->id,
            'user_id'     => $user?->id,
            'parent_id'   => $parentId,
            'author_nama' => $authorNama,
            'author_role' => $authorRole,
            'body'        => $validated['body'],
        ]);

        $comment->load('user', 'replies');
        $formatted = $this->formatThreadComment($comment);

        if ($request->wantsJson()) {
            return response()->json([
                'status'         => 'success',
                'comment'        => $formatted,
                'comments_count' => $thread->allComments()->count(),
            ], 201);
        }

        return back()->with('success', 'Komentar Anda berhasil dikirim.');
    }

    /**
     * Pemetaan label sesi peminjaman ke rentang waktu standar Lab SI UTM.
     */
    private function resolvePeminjamanSesi(string $sesi, ?\Carbon\Carbon $tanggal = null): array
    {
        if ($tanggal && $tanggal->isWeekend()) {
            return ['start' => '07:00:00', 'end' => '17:35:00'];
        }

        $sesiMap = [
            'Pagi (07:00 - 09:30)'             => ['start' => '07:00:00', 'end' => '09:30:00'],
            'Pagi ke Siang (09:30 - 12:00)'    => ['start' => '09:30:00', 'end' => '12:00:00'],
            'Siang (12:35 - 15:05)'            => ['start' => '12:35:00', 'end' => '15:05:00'],
            'Sore (15:05 - 17:35)'             => ['start' => '15:05:00', 'end' => '17:35:00'],
            'Weekend Full Day (07:00 - 17:35)' => ['start' => '07:00:00', 'end' => '17:35:00'],
            'Pagi (08:00 - 12:00)'             => ['start' => '08:00:00', 'end' => '12:00:00'],
            'Siang (13:00 - 17:00)'            => ['start' => '13:00:00', 'end' => '17:00:00'],
            'Malam (18:30 - 21:00)'            => ['start' => '18:30:00', 'end' => '21:00:00'],
            'Full Day (08:00 - 17:00)'         => ['start' => '08:00:00', 'end' => '17:00:00'],
        ];

        return $sesiMap[$sesi] ?? ['start' => '07:00:00', 'end' => '09:30:00'];
    }

    /**
     * Normalisasi string waktu ke format HH:MM:SS agar perbandingan interval selalu konsisten.
     */
    private function normalizeTime(?string $time, string $fallback = '07:00:00'): string
    {
        if (empty($time)) {
            return $fallback;
        }

        $short = substr(trim($time), 0, 5);
        return strlen($short) === 5 ? $short . ':00' : $fallback;
    }

    /**
     * Mengecek ketersediaan ruang lab / jadwal peminjaman agar tidak tabrakan dengan jadwal kelas.
     */
    public function cekKetersediaanLab(Request $request): \Illuminate\Http\JsonResponse
    {
        $ruangLabId = $request->input('ruang_lab_id');
        $tanggalStr = $request->input('tanggal');
        $sesi       = $request->input('sesi', 'Pagi (07:00 - 09:30)');

        if (!$ruangLabId || !$tanggalStr) {
            return response()->json([
                'status'    => 'error',
                'message'   => 'Silakan pilih ruang laboratorium dan tanggal peminjaman.',
                'available' => false,
            ]);
        }

        try {
            $tanggal = \Carbon\Carbon::parse($tanggalStr);
        } catch (\Throwable $e) {
            return response()->json([
                'status'    => 'error',
                'message'   => 'Format tanggal tidak valid.',
                'available' => false,
            ]);
        }

        $ruang = \App\Models\RuangLab::find($ruangLabId);
        if (!$ruang) {
            return response()->json([
                'status'    => 'error',
                'message'   => 'Ruang laboratorium tidak ditemukan.',
                'available' => false,
            ]);
        }

        $daysMap = [
            0 => 'Minggu',
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
        ];
        $hari = $daysMap[$tanggal->dayOfWeek] ?? 'Senin';

        $currentSesi = $this->resolvePeminjamanSesi($sesi, $tanggal);
        $jadwalHariIni = [];

        // 0. Cek Blackout Date (Maintenance / Libur Lab)
        $blackout = LabBlackoutDate::where('is_active', true)
            ->where(function ($q) use ($ruangLabId) {
                $q->whereNull('ruang_lab_id')->orWhere('ruang_lab_id', $ruangLabId);
            })
            ->where('tanggal_mulai', '<=', $tanggal->toDateString())
            ->where('tanggal_selesai', '>=', $tanggal->toDateString())
            ->first();

        if ($blackout) {
            $jadwalHariIni[] = [
                'tipe'   => 'Maintenance / Libur',
                'judul'  => $blackout->keterangan,
                'dosen'  => 'Admin Laboratorium SI',
                'jam'    => 'Sepanjang Hari',
                'status' => 'Terkunci',
                'badge'  => 'bg-slate-100 text-slate-800 border-slate-300',
            ];
        }

        // 1. Cek bentrok dengan Jadwal Kelas Praktikum Rutin
        $kelasSchedules = \App\Models\MataKuliahPraktikum::where('ruang_lab_id', $ruangLabId)
            ->where('hari', $hari)
            ->where('status', 'aktif')
            ->get();

        $bentrokKelas = null;

        foreach ($kelasSchedules as $mk) {
            $mkStart = $this->normalizeTime($mk->jam_mulai, '08:00:00');
            $mkEnd   = $this->normalizeTime($mk->jam_selesai, '10:30:00');

            $jadwalHariIni[] = [
                'tipe'       => 'Kelas Praktikum',
                'judul'      => $mk->nama . ' (Kelas ' . ($mk->kelas ?? 'A') . ')',
                'dosen'      => $mk->dosen_pengampu ?? 'Dosen Pengampu',
                'jam'        => substr($mkStart, 0, 5) . ' - ' . substr($mkEnd, 0, 5) . ' WIB',
                'status'     => 'Terpakai Perkuliahan',
                'badge'      => 'bg-rose-100 text-rose-800 border-rose-200',
            ];

            // Overlap check: start1 < end2 && end1 > start2
            if ($currentSesi['start'] < $mkEnd && $currentSesi['end'] > $mkStart) {
                $bentrokKelas = $mk;
            }
        }

        // 1b. Cek bentrok dengan Jadwal Kelas/Jam Rutin Mingguan
        $rutinSchedules = JadwalRutinLab::where('is_active', true)
            ->where(function ($q) use ($ruangLabId) {
                $q->whereNull('ruang_lab_id')->orWhere('ruang_lab_id', $ruangLabId);
            })
            ->where('hari', $hari)
            ->orderBy('jam_mulai')
            ->get();

        $bentrokRutin = null;
        foreach ($rutinSchedules as $jr) {
            $jrStart = substr($jr->jam_mulai, 0, 8);
            $jrEnd   = substr($jr->jam_selesai, 0, 8);

            $jadwalHariIni[] = [
                'tipe'       => 'Jadwal Kelas Rutin',
                'judul'      => $jr->nama_jadwal,
                'dosen'      => $jr->penanggung_jawab ?? 'Jadwal Rutin Lab',
                'jam'        => substr($jrStart, 0, 5) . ' - ' . substr($jrEnd, 0, 5) . ' WIB',
                'status'     => 'Berulang Mingguan',
                'badge'      => 'bg-indigo-100 text-indigo-800 border-indigo-200',
            ];

            if ($currentSesi['start'] < $jrEnd && $currentSesi['end'] > $jrStart) {
                $bentrokRutin = $jr;
            }
        }

        // 2. Cek bentrok dengan peminjaman lain yang disetujui / pending
        $peminjamanExisting = \App\Models\Peminjaman::where('ruang_lab_id', $ruangLabId)
            ->where('tanggal_mulai', $tanggal->toDateString())
            ->whereIn('status', ['Disetujui', 'Pending'])
            ->get();

        $bentrokPeminjaman = null;
        foreach ($peminjamanExisting as $p) {
            $pRange = $this->resolvePeminjamanSesi($p->sesi ?? '', $tanggal);
            $pStart = $this->normalizeTime($p->jam_mulai, $pRange['start']);
            $pEnd   = $this->normalizeTime($p->jam_selesai, $pRange['end']);

            $jadwalHariIni[] = [
                'tipe'       => 'Peminjaman Lab',
                'judul'      => $p->keperluan,
                'peminjam'   => $p->nama_peminjam . ' (' . $p->nim_nip . ')',
                'jam'        => $p->sesi ?? (substr($pStart, 0, 5) . ' - ' . substr($pEnd, 0, 5) . ' WIB'),
                'status'     => $p->status === 'Disetujui' ? 'Sudah Dipesan (Approved)' : 'Menunggu Konfirmasi',
                'badge'      => $p->status === 'Disetujui' ? 'bg-amber-100 text-amber-800 border-amber-200' : 'bg-blue-100 text-blue-800 border-blue-200',
            ];

            if ($currentSesi['start'] < $pEnd && $currentSesi['end'] > $pStart) {
                $bentrokPeminjaman = $p;
            }
        }

        // 2b. Cek bentrok dengan booking pada tabel peminjaman_laboratorium
        $labBookings = PeminjamanLaboratorium::where('ruang_lab_id', $ruangLabId)
            ->where('tanggal_peminjaman', $tanggal->toDateString())
            ->whereIn('status', ['Approved', 'Pending'])
            ->get();

        foreach ($labBookings as $lb) {
            $lbStart = $this->normalizeTime($lb->jam_mulai, '07:00:00');
            $lbEnd   = $this->normalizeTime($lb->jam_selesai, '09:30:00');

            $jadwalHariIni[] = [
                'tipe'     => 'Peminjaman Ruang',
                'judul'    => $lb->keperluan,
                'peminjam' => $lb->nama_peminjam . ' (' . $lb->nim_nip . ')',
                'jam'      => substr($lbStart, 0, 5) . ' - ' . substr($lbEnd, 0, 5) . ' WIB',
                'status'   => $lb->status === 'Approved' ? 'Sudah Dipesan (Approved)' : 'Menunggu Konfirmasi',
                'badge'    => $lb->status === 'Approved' ? 'bg-rose-100 text-rose-800 border-rose-200' : 'bg-amber-100 text-amber-800 border-amber-200',
            ];

            if (!$bentrokPeminjaman && $currentSesi['start'] < $lbEnd && $currentSesi['end'] > $lbStart) {
                $bentrokPeminjaman = $lb;
            }
        }

        if ($blackout) {
            return response()->json([
                'available'       => false,
                'status'          => 'bentrok_kelas',
                'conflict_title'  => 'Ruang Lab dalam Masa Maintenance / Libur',
                'message'         => "Ruangan {$ruang->nama_ruang} pada tanggal {$tanggal->format('d/m/Y')} sedang dikunci: {$blackout->keterangan}.",
                'jadwal_hari_ini' => $jadwalHariIni,
                'ruang'           => $ruang->nama_ruang,
                'hari'            => $hari,
                'tanggal'         => $tanggal->translatedFormat('d F Y'),
            ]);
        }

        if ($bentrokKelas) {
            $jamStr = substr($bentrokKelas->jam_mulai, 0, 5) . ' - ' . substr($bentrokKelas->jam_selesai, 0, 5) . ' WIB';
            return response()->json([
                'available'       => false,
                'status'          => 'bentrok_kelas',
                'conflict_title'  => 'Jadwal Bentrok dengan Kelas Praktikum',
                'message'         => "Ruangan {$ruang->nama_ruang} pada hari {$hari} sesi {$sesi} sedang digunakan untuk kelas \"{$bentrokKelas->nama}\" ({$jamStr}). Silakan pilih sesi atau hari lain.",
                'jadwal_hari_ini' => $jadwalHariIni,
                'ruang'           => $ruang->nama_ruang,
                'hari'            => $hari,
                'tanggal'         => $tanggal->translatedFormat('d F Y'),
            ]);
        }

        if ($bentrokRutin) {
            $jamStr = substr($bentrokRutin->jam_mulai, 0, 5) . ' - ' . substr($bentrokRutin->jam_selesai, 0, 5) . ' WIB';
            return response()->json([
                'available'       => false,
                'status'          => 'bentrok_kelas',
                'conflict_title'  => 'Jadwal Bentrok dengan Jadwal Kelas Rutin',
                'message'         => "Ruangan {$ruang->nama_ruang} pada hari {$hari} sesi {$sesi} terpakai jadwal kelas rutin \"{$bentrokRutin->nama_jadwal}\" ({$jamStr}). Silakan pilih sesi atau hari lain.",
                'jadwal_hari_ini' => $jadwalHariIni,
                'ruang'           => $ruang->nama_ruang,
                'hari'            => $hari,
                'tanggal'         => $tanggal->translatedFormat('d F Y'),
            ]);
        }

        if ($bentrokPeminjaman) {
            return response()->json([
                'available'       => false,
                'status'          => 'bentrok_peminjaman',
                'conflict_title'  => 'Jadwal Sudah Dipesan',
                'message'         => "Ruangan {$ruang->nama_ruang} pada tanggal {$tanggal->format('d/m/Y')} sesi {$sesi} sudah diajukan oleh peminjam lain ({$bentrokPeminjaman->nama_peminjam}). Silakan pilih sesi atau tanggal lain.",
                'jadwal_hari_ini' => $jadwalHariIni,
                'ruang'           => $ruang->nama_ruang,
                'hari'            => $hari,
                'tanggal'         => $tanggal->translatedFormat('d F Y'),
            ]);
        }

        return response()->json([
            'available'       => true,
            'status'          => 'available',
            'conflict_title'  => null,
            'message'         => "Jadwal TERSEDIA (AVAILABLE). {$ruang->nama_ruang} dapat digunakan pada hari {$hari}, {$tanggal->format('d/m/Y')} untuk sesi {$sesi}.",
            'jadwal_hari_ini' => $jadwalHariIni,
            'ruang'           => $ruang->nama_ruang,
            'hari'            => $hari,
            'tanggal'         => $tanggal->translatedFormat('d F Y'),
        ]);
    }

    /**
     * Memproses permohonan peminjaman alat/ruang dari formulir.
     */
    public function storePeminjaman(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_alat_ruang' => 'required|string|max:255',
            'nama_peminjam'   => 'required|string|max:255',
            'nim_nip'         => 'required|string|max:50',
            'email'           => 'required|email|max:100',
            'no_telp'         => 'required|string|max:30',
            'tanggal_mulai'   => 'nullable|date',
            'sesi'            => 'nullable|string|max:50',
            'durasi'          => 'nullable|string|max:100',
            'keperluan'       => 'required|string',
            'ruang_lab_id'    => 'nullable|exists:ruang_lab,id',
        ]);

        // Cek status ON/OFF peminjaman fasilitas yang ditetapkan Superadmin
        $nonBorrowable = Fasilitas::where('judul', $validated['nama_alat_ruang'])
            ->where('bisa_dipinjam', false)
            ->exists();

        if ($nonBorrowable) {
            return redirect()->back()->withInput()->with(
                'error',
                "Maaf, fasilitas \"{$validated['nama_alat_ruang']}\" saat ini tidak dapat dipinjam (dinonaktifkan oleh Superadmin)."
            );
        }

        $tanggalPinjam = !empty($validated['tanggal_mulai']) ? \Carbon\Carbon::parse($validated['tanggal_mulai']) : now()->addDay();
        $sesi = $validated['sesi'] ?? ($tanggalPinjam->isWeekend() ? 'Weekend Full Day (07:00 - 17:35)' : 'Pagi (07:00 - 09:30)');
        if ($tanggalPinjam->isWeekend()) {
            $sesi = 'Weekend Full Day (07:00 - 17:35)';
        }
        $ruangId = $validated['ruang_lab_id'] ?? null;
        $currentSesi = $this->resolvePeminjamanSesi($sesi, $tanggalPinjam);

        // Validasi Anti-Bentrok sisi Server jika memilih ruang lab
        if ($ruangId) {
            $blackout = LabBlackoutDate::where('is_active', true)
                ->where(function ($q) use ($ruangId) {
                    $q->whereNull('ruang_lab_id')->orWhere('ruang_lab_id', $ruangId);
                })
                ->where('tanggal_mulai', '<=', $tanggalPinjam->toDateString())
                ->where('tanggal_selesai', '>=', $tanggalPinjam->toDateString())
                ->first();

            if ($blackout) {
                return redirect()->back()->withInput()->with(
                    'error',
                    "Permohonan Ditolak: Ruang laboratorium sedang dikunci untuk maintenance/libur ({$blackout->keterangan})."
                );
            }

            $daysMap = [0 => 'Minggu', 1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu'];
            $hari = $daysMap[$tanggalPinjam->dayOfWeek] ?? 'Senin';

            // Cek kelas
            $bentrokKelas = \App\Models\MataKuliahPraktikum::where('ruang_lab_id', $ruangId)
                ->where('hari', $hari)
                ->where('status', 'aktif')
                ->where('jam_mulai', '<', $currentSesi['end'])
                ->where('jam_selesai', '>', $currentSesi['start'])
                ->first();

            if ($bentrokKelas) {
                return redirect()->back()->withInput()->with(
                    'error',
                    "Permohonan Ditolak: Jadwal bertabrakan dengan perkuliahan/praktikum \"{$bentrokKelas->nama}\" di hari {$hari} ({$bentrokKelas->jam_mulai} - {$bentrokKelas->jam_selesai}). Silakan pilih sesi atau tanggal lain."
                );
            }

            // Cek jadwal kelas rutin mingguan
            $bentrokRutin = JadwalRutinLab::where('is_active', true)
                ->where(function ($q) use ($ruangId) {
                    $q->whereNull('ruang_lab_id')->orWhere('ruang_lab_id', $ruangId);
                })
                ->where('hari', $hari)
                ->where('jam_mulai', '<', $currentSesi['end'])
                ->where('jam_selesai', '>', $currentSesi['start'])
                ->first();

            if ($bentrokRutin) {
                $jamStr = substr($bentrokRutin->jam_mulai, 0, 5) . ' - ' . substr($bentrokRutin->jam_selesai, 0, 5);
                return redirect()->back()->withInput()->with(
                    'error',
                    "Permohonan Ditolak: Jadwal bertabrakan dengan jadwal kelas rutin \"{$bentrokRutin->nama_jadwal}\" di hari {$hari} ({$jamStr} WIB). Silakan pilih sesi atau tanggal lain."
                );
            }

            // Cek peminjaman yang sudah ada pada kedua tabel peminjaman (berdasarkan irisan jam)
            $bentrokPinjam = \App\Models\Peminjaman::where('ruang_lab_id', $ruangId)
                ->where('tanggal_mulai', $tanggalPinjam->toDateString())
                ->whereIn('status', ['Disetujui'])
                ->get()
                ->first(function ($p) use ($sesi, $currentSesi, $tanggalPinjam) {
                    if ($p->sesi === $sesi) {
                        return true;
                    }
                    $pRange = $this->resolvePeminjamanSesi($p->sesi ?? '', $tanggalPinjam);
                    $pStart = $this->normalizeTime($p->jam_mulai, $pRange['start']);
                    $pEnd   = $this->normalizeTime($p->jam_selesai, $pRange['end']);
                    return $currentSesi['start'] < $pEnd && $currentSesi['end'] > $pStart;
                });

            if (!$bentrokPinjam) {
                $bentrokPinjam = PeminjamanLaboratorium::where('ruang_lab_id', $ruangId)
                    ->where('tanggal_peminjaman', $tanggalPinjam->toDateString())
                    ->whereIn('status', ['Approved', 'Pending'])
                    ->where('jam_mulai', '<', $currentSesi['end'])
                    ->where('jam_selesai', '>', $currentSesi['start'])
                    ->first();
            }

            if ($bentrokPinjam) {
                return redirect()->back()->withInput()->with(
                    'error',
                    "Permohonan Ditolak: Ruang laboratorium pada tanggal {$tanggalPinjam->format('d/m/Y')} sesi {$sesi} sudah dipesan/disetujui untuk peminjam lain. Silakan pilih sesi lain."
                );
            }
        }

        $jamMulai   = substr($currentSesi['start'], 0, 5);
        $jamSelesai = substr($currentSesi['end'], 0, 5);

        $activeLab = LabContext::resolve($request);
        $ruangLabLabId = $ruangId ? RuangLab::where('id', $ruangId)->value('laboratorium_id') : null;

        Peminjaman::create([
            'laboratorium_id' => $ruangLabLabId ?? $activeLab?->id,
            'user_id'         => Auth::id(),
            'ruang_lab_id'    => $ruangId,
            'nama_alat_ruang' => $validated['nama_alat_ruang'],
            'nama_peminjam'   => $validated['nama_peminjam'],
            'nim_nip'         => $validated['nim_nip'],
            'email'           => $validated['email'] ?? (Auth::user()?->email),
            'no_telp'         => $validated['no_telp'] ?? (Auth::user()?->no_telp),
            'tanggal_mulai'   => $tanggalPinjam->toDateString(),
            'tanggal_selesai' => $tanggalPinjam->toDateString(),
            'jam_mulai'       => $jamMulai,
            'jam_selesai'     => $jamSelesai,
            'sesi'            => $sesi,
            'durasi'          => $validated['durasi'] ?? $sesi,
            'keperluan'       => $validated['keperluan'],
            'status'          => 'Pending',
        ]);

        return redirect()->back()->with(
            'success',
            'Permohonan peminjaman berhasil dikirim! Jadwal telah terverifikasi AVAILABLE (tidak bentrok dengan jadwal kelas praktikum). Silakan tunggu konfirmasi laboran.'
        );
    }
}
