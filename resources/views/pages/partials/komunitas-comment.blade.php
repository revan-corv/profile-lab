@php
    $indentClass = $depth > 0 ? 'ml-4 sm:ml-6 pl-3 sm:pl-4 border-l-2 border-[#7BA68D]/40' : '';
@endphp

<div class="comment-item {{ $indentClass }}" id="comment-node-{{ $comment['id'] }}" data-comment-id="{{ $comment['id'] }}">
    <div class="bg-[#FAF6EB] rounded-xl p-3 border border-[#7BA68D]/30">
        <div class="flex items-start gap-2.5">
            <img src="{{ $comment['author_avatar'] }}" alt="{{ $comment['author_nama'] }}"
                 class="w-7 h-7 rounded-full object-cover border border-[#7BA68D]/40 shrink-0 mt-0.5"
                 onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($comment['author_nama']) }}&background=172B4D&color=F4E6C1';">
            <div class="flex-1 min-w-0">
                <div class="flex flex-wrap items-center gap-1.5 text-[11px]">
                    <span class="font-bold text-[#172B4D]">{{ $comment['author_nama'] }}</span>
                    @if(!empty($comment['author_username']))
                        <span class="text-[#2E3D1F]/60 font-medium">{{ '@' . $comment['author_username'] }}</span>
                    @endif
                    <span class="px-1.5 py-0.2 rounded border {{ ($comment['author_role'] ?? '') === 'Pengunjung' ? 'bg-[#7BA68D]/20 text-[#2E3D1F] border-[#7BA68D]/50' : 'bg-[#F4E6C1] text-[#172B4D] border-[#7BA68D]/35' }} text-[9px] font-bold">
                        {{ $comment['author_role'] }}
                    </span>
                    <span class="text-[#7BA68D]">•</span>
                    <span class="text-[#2E3D1F]/60">{{ $comment['time_relative'] }}</span>
                </div>
                <p class="text-xs text-[#2E3D1F]/90 mt-1 leading-relaxed whitespace-pre-line">{{ $comment['body'] }}</p>

                <div class="mt-2 flex items-center gap-3">
                    <button type="button"
                            onclick="toggleReplyBox({{ $comment['id'] }})"
                            class="inline-flex items-center gap-1 text-[11px] font-bold text-[#172B4D] hover:text-[#F28C28] transition cursor-pointer">
                        <i class="fa-solid fa-reply text-[10px]"></i>
                        <span>Balas</span>
                    </button>
                </div>

                <!-- Form Balasan Inline -->
                <form id="reply-form-{{ $comment['id'] }}"
                      onsubmit="submitCommentForm(event, {{ $threadId }}, {{ $comment['id'] }})"
                      class="hidden mt-2.5 flex flex-wrap sm:flex-nowrap items-center gap-2">
                    @csrf
                    <input type="hidden" name="parent_id" value="{{ $comment['id'] }}">
                    @guest
                        <input type="text"
                               name="guest_nama"
                               required
                               maxlength="100"
                               placeholder="Nama Anda *"
                               class="guest-name-sync w-full sm:w-32 px-2.5 py-1.5 rounded-lg border border-[#7BA68D]/50 bg-white text-xs text-[#2E3D1F] placeholder-[#2E3D1F]/45 focus:outline-hidden focus:ring-2 focus:ring-[#172B4D]/25 focus:border-[#172B4D]">
                    @endguest
                    <input type="text"
                           name="body"
                           required
                           placeholder="Balas komentar {{ $comment['author_nama'] }}..."
                           class="flex-1 px-3 py-1.5 rounded-lg border border-[#7BA68D]/50 bg-white text-xs text-[#2E3D1F] placeholder-[#2E3D1F]/40 focus:outline-hidden focus:ring-2 focus:ring-[#172B4D]/25 focus:border-[#172B4D]">
                    <button type="submit"
                            class="px-3 py-1.5 rounded-lg bg-[#F28C28] hover:bg-[#dc7a19] text-white text-[11px] font-bold transition shrink-0">
                        Kirim
                    </button>
                    <button type="button"
                            onclick="toggleReplyBox({{ $comment['id'] }})"
                            class="px-2 py-1.5 rounded-lg text-[11px] text-[#2E3D1F]/60 hover:text-[#172B4D]">
                        Batal
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Container Balasan Bersarang -->
    <div id="replies-container-{{ $comment['id'] }}" class="mt-2 space-y-2">
        @if(!empty($comment['replies']))
            @foreach($comment['replies'] as $reply)
                @include('pages.partials.komunitas-comment', ['comment' => $reply, 'threadId' => $threadId, 'depth' => $depth + 1])
            @endforeach
        @endif
    </div>
</div>
