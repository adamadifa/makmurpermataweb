{{-- Floating Live Chat Widget: Aida CS Makmur Permata --}}
<style>
@media (max-width: 480px) {
    #aida-chat-root { bottom: 14px !important; right: 12px !important; }
    #aida-toggle-btn { height: 46px !important; padding: 0 14px !important; font-size: 12px !important; }
    #aida-chat-window { height: 430px !important; max-height: calc(100vh - 88px) !important; }
}
</style>
<div id="aida-chat-root" style="position:fixed;bottom:20px;right:20px;z-index:9999;font-family:inherit;">
    {{-- Chat Window --}}
    <div id="aida-chat-window"
        style="display:none;flex-direction:column;width:360px;max-width:calc(100vw - 24px);height:480px;max-height:calc(100vh - 100px);background:#ffffff;border-radius:18px;box-shadow:0 20px 50px rgba(0,0,0,0.22);border:1px solid rgba(0,0,0,0.08);overflow:hidden;margin-bottom:12px;">

        {{-- Header --}}
        <div style="background:linear-gradient(135deg,#e4001c 0%,#b80016 100%);color:#ffffff;padding:14px 16px;display:flex;align-items:center;justify-content:space-between;gap:10px;flex-shrink:0;">
            <div style="display:flex;align-items:center;gap:10px;min-width:0;">
                <div style="width:38px;height:38px;border-radius:50%;background:rgba(255,255,255,0.2);display:flex;align-items:center;justify-content:center;font-weight:900;font-size:15px;flex-shrink:0;border:1.5px solid rgba(255,255,255,0.4);">
                    A
                </div>
                <div style="min-width:0;">
                    <div style="font-size:14px;font-weight:800;line-height:1.2;display:flex;align-items:center;gap:6px;">
                        <span>Aida</span>
                        <span style="width:8px;height:8px;border-radius:50%;background:#4ade80;display:inline-block;box-shadow:0 0 0 2px rgba(74,222,128,0.3);"></span>
                    </div>
                    <div style="font-size:11px;opacity:0.88;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                        CS CV Makmur Permata
                    </div>
                </div>
            </div>
            <div style="display:flex;align-items:center;gap:4px;flex-shrink:0;">
                <button type="button" id="aida-reset-btn" title="Reset Percakapan"
                    style="background:rgba(255,255,255,0.16);border:none;color:#fff;width:30px;height:30px;border-radius:8px;cursor:pointer;display:flex;align-items:center;justify-content:center;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/>
                    </svg>
                </button>
                <button type="button" id="aida-close-btn" title="Tutup Chat"
                    style="background:rgba(255,255,255,0.16);border:none;color:#fff;width:30px;height:30px;border-radius:8px;cursor:pointer;display:flex;align-items:center;justify-content:center;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18"/><path d="m6 6 12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Messages Area --}}
        <div id="aida-messages"
            style="flex:1;overflow-y:auto;padding:14px;background:#f8fafc;display:flex;flex-direction:column;gap:10px;">
        </div>

        {{-- Quick Prompts --}}
        <div id="aida-quick-prompts"
            style="padding:6px 12px;background:#f8fafc;border-top:1px solid #eef2f7;display:flex;gap:6px;overflow-x:auto;flex-shrink:0;">
            <button type="button" class="aida-chip" data-msg="Tentang CV Makmur Permata"
                style="white-space:nowrap;font-size:11px;font-weight:600;padding:5px 10px;border-radius:999px;border:1px solid #fecdd3;background:#fff1f2;color:#be123c;cursor:pointer;">
                Profil Perusahaan
            </button>
            <button type="button" class="aida-chip" data-msg="Apa saja produk unggulan Makmur Permata?"
                style="white-space:nowrap;font-size:11px;font-weight:600;padding:5px 10px;border-radius:999px;border:1px solid #fecdd3;background:#fff1f2;color:#be123c;cursor:pointer;">
                Produk Unggulan
            </button>
            <button type="button" class="aida-chip" data-msg="Di mana alamat kantor pusatnya?"
                style="white-space:nowrap;font-size:11px;font-weight:600;padding:5px 10px;border-radius:999px;border:1px solid #fecdd3;background:#fff1f2;color:#be123c;cursor:pointer;">
                Alamat Kantor
            </button>
        </div>

        {{-- Input Form --}}
        <form id="aida-chat-form"
            style="padding:10px 12px;background:#ffffff;border-top:1px solid #e5e7eb;display:flex;align-items:center;gap:8px;flex-shrink:0;">
            <input type="text" id="aida-input" placeholder="Tanya Aida seputar produk & perusahaan..." autocomplete="off"
                style="flex:1;height:38px;padding:0 12px;border-radius:999px;border:1px solid #d1d5db;font-size:12.5px;color:#111827;outline:none;background:#f9fafb;">
            <button type="submit" id="aida-send-btn"
                style="width:38px;height:38px;border-radius:50%;border:none;background:#e4001c;color:#ffffff;cursor:pointer;display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 4px 10px rgba(228,0,28,0.28);">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/>
                </svg>
            </button>
        </form>
    </div>

    {{-- Floating Toggle Button --}}
    <div style="display:flex;justify-content:flex-end;">
        <button type="button" id="aida-toggle-btn" aria-label="Buka Chat Aida"
            style="height:54px;padding:0 18px;border-radius:999px;border:none;background:linear-gradient(135deg,#e4001c 0%,#b80016 100%);color:#ffffff;cursor:pointer;display:flex;align-items:center;gap:9px;box-shadow:0 10px 28px rgba(228,0,28,0.38);font-weight:800;font-size:13px;transition:transform 0.15s ease;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
            </svg>
            <span>Tanya Aida</span>
        </button>
    </div>
</div>

<script>
(function() {
    const win = document.getElementById('aida-chat-window');
    const toggleBtn = document.getElementById('aida-toggle-btn');
    const closeBtn = document.getElementById('aida-close-btn');
    const resetBtn = document.getElementById('aida-reset-btn');
    const form = document.getElementById('aida-chat-form');
    const input = document.getElementById('aida-input');
    const sendBtn = document.getElementById('aida-send-btn');
    const messagesEl = document.getElementById('aida-messages');
    const chips = document.querySelectorAll('.aida-chip');

    const CSRF = '{{ csrf_token() }}';
    const CHAT_URL = '{{ route("aida.chat") }}';
    const RESET_URL = '{{ route("aida.reset") }}';

    let sessionId = localStorage.getItem('aida_web_session_id');
    if (!sessionId) {
        sessionId = 'web-' + Math.random().toString(36).slice(2, 10) + '-' + Date.now();
        localStorage.setItem('aida_web_session_id', sessionId);
    }

    let isOpen = false;
    let isBusy = false;

    function formatWaText(text) {
        const escaped = String(text || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');
        return escaped
            .replace(/\*(.*?)\*/g, '<strong>$1</strong>')
            .replace(/\n/g, '<br>');
    }

    function appendMessage(role, text) {
        const wrapper = document.createElement('div');
        wrapper.style.display = 'flex';
        wrapper.style.justifyContent = role === 'user' ? 'flex-end' : 'flex-start';

        const bubble = document.createElement('div');
        bubble.style.maxWidth = '84%';
        bubble.style.padding = '9px 12px';
        bubble.style.fontSize = '12.5px';
        bubble.style.lineHeight = '1.5';
        bubble.style.wordBreak = 'break-word';

        if (role === 'user') {
            bubble.style.background = '#e4001c';
            bubble.style.color = '#ffffff';
            bubble.style.borderRadius = '14px 14px 4px 14px';
        } else {
            bubble.style.background = '#ffffff';
            bubble.style.color = '#1f2937';
            bubble.style.border = '1px solid #e5e7eb';
            bubble.style.borderRadius = '14px 14px 14px 4px';
            bubble.style.boxShadow = '0 1px 2px rgba(0,0,0,0.04)';
        }

        bubble.innerHTML = formatWaText(text);
        wrapper.appendChild(bubble);
        messagesEl.appendChild(wrapper);
        messagesEl.scrollTop = messagesEl.scrollHeight;
        return wrapper;
    }

    function showWelcome() {
        messagesEl.innerHTML = '';
        appendMessage('bot', 'Halo, Bapak/Ibu! Saya *Aida*, asisten CS *CV Makmur Permata*.\nSilakan tanyakan seputar profil perusahaan, Cabe Bubuk AIDA, atau Saus Cap Swan Terbang.');
    }

    function setOpen(open) {
        isOpen = open;
        win.style.display = open ? 'flex' : 'none';
        if (open) {
            if (messagesEl.children.length === 0) showWelcome();
            setTimeout(() => input.focus(), 50);
        }
    }

    async function sendMessage(text) {
        const msg = String(text || '').trim();
        if (!msg || isBusy) return;

        isBusy = true;
        sendBtn.disabled = true;
        sendBtn.style.opacity = '0.6';
        appendMessage('user', msg);
        input.value = '';

        const typingEl = appendMessage('bot', 'Aida sedang mengetik...');

        try {
            const res = await fetch(CHAT_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF
                },
                body: JSON.stringify({ message: msg, sessionId })
            });
            const data = await res.json();
            typingEl.remove();

            if (res.ok && data.success) {
                appendMessage('bot', data.reply);
            } else {
                appendMessage('bot', data.error || 'Maaf, terjadi kendala saat memproses pertanyaan Anda.');
            }
        } catch (err) {
            typingEl.remove();
            appendMessage('bot', 'Maaf, koneksi ke server gagal. Silakan coba lagi.');
        } finally {
            isBusy = false;
            sendBtn.disabled = false;
            sendBtn.style.opacity = '1';
        }
    }

    toggleBtn.addEventListener('click', () => setOpen(!isOpen));
    closeBtn.addEventListener('click', () => setOpen(false));

    resetBtn.addEventListener('click', async () => {
        try {
            await fetch(RESET_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF
                },
                body: JSON.stringify({ sessionId })
            });
        } catch (e) {}
        showWelcome();
    });

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        sendMessage(input.value);
    });

    chips.forEach((chip) => {
        chip.addEventListener('click', () => {
            if (!isOpen) setOpen(true);
            sendMessage(chip.dataset.msg);
        });
    });
})();
</script>
