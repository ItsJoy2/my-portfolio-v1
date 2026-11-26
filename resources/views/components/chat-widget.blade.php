<div
    class="fixed bottom-5 right-5 z-50"
    data-portfolio-chat
    data-ai-enabled="{{ $settings?->ai_chat_enabled ? 'true' : 'false' }}"
    data-conversation-url="{{ route('chat.conversation') }}"
    data-message-url="{{ route('chat.messages.store') }}"
    data-handoff-url="{{ route('chat.handoff') }}"
>
    <section
        class="mb-3 hidden w-[calc(100vw-2.5rem)] overflow-hidden rounded-2xl border border-white/10 bg-slate-900 shadow-2xl shadow-black/50 sm:w-96"
        data-chat-panel
        id="portfolio-chat-panel"
        aria-label="Portfolio chat"
    >
        <header class="flex items-center justify-between border-b border-white/10 bg-slate-900 px-4 py-4">
            <div>
                <h2 class="font-semibold text-white">{{ $settings?->ai_chat_enabled ? 'Portfolio assistant' : 'Message Joy' }}</h2>
                <p class="mt-1 text-xs text-slate-400" data-chat-status>Ask in English, বাংলা, or Banglish.</p>
            </div>
            <button type="button" class="rounded-lg p-2 text-slate-400 hover:bg-white/5 hover:text-white" data-chat-close aria-label="Close chat">✕</button>
        </header>
        <div class="h-80 space-y-3 overflow-y-auto p-4" data-chat-messages aria-live="polite">
            <p class="rounded-xl bg-white/5 p-3 text-sm leading-6 text-slate-300">Hi! Ask me about portfolio projects, web development services, or skills.</p>
        </div>
        <p class="px-4 pb-2 text-xs text-rose-200" data-chat-error role="alert"></p>
        <form class="flex items-end gap-2 border-t border-white/10 p-3" data-chat-form>
            <div class="min-w-0 flex-1 space-y-2">
                <label class="sr-only" for="portfolio-chat-display-name">Your name (optional)</label>
                <input id="portfolio-chat-display-name" class="w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2 text-xs text-white outline-none placeholder:text-slate-500 focus:border-cyan-300" type="text" name="name" maxlength="120" autocomplete="name" placeholder="Your name (optional)">
            <label class="sr-only" for="portfolio-chat-message">Your message</label>
                <textarea id="portfolio-chat-message" class="max-h-28 min-h-11 w-full resize-y rounded-xl border border-white/10 bg-slate-950 px-3 py-2.5 text-sm text-white outline-none placeholder:text-slate-500 focus:border-cyan-300" name="message" rows="2" maxlength="2000" placeholder="Type in English, বাংলা, or Banglish..." required></textarea>
            </div>
            <button class="shrink-0 rounded-xl bg-cyan-300 px-4 py-3 text-sm font-semibold text-slate-950 hover:bg-cyan-200" type="submit">Send</button>
        </form>
        <div class="flex items-center justify-between gap-3 border-t border-white/5 px-4 py-3">
            <button type="button" class="text-xs font-medium text-cyan-200 underline decoration-cyan-200/30 underline-offset-4 hover:text-white" data-chat-handoff>Talk to a human</button>
            <a class="hidden rounded-lg bg-green-500/10 px-3 py-2 text-xs font-semibold text-green-200 hover:bg-green-500/20" data-chat-whatsapp target="_blank" rel="noopener noreferrer">Continue on WhatsApp</a>
        </div>
    </section>
    <button
        type="button"
        class="chat-widget-button flex size-14 items-center justify-center rounded-full bg-gradient-to-br from-cyan-300 to-indigo-400 text-slate-950 shadow-lg shadow-cyan-900/40 transition hover:scale-105 focus:outline-none focus:ring-4 focus:ring-cyan-300/30"
        data-chat-toggle
        aria-expanded="false"
        aria-controls="portfolio-chat-panel"
        aria-label="Open chat"
    >
        <svg viewBox="0 0 24 24" class="size-7" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path d="M7 10h10M7 14h6m-2 7-4-4H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2h-6l-4 4Z" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </button>
</div>
