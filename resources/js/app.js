const cursorRing = document.getElementById('custom-cursor-ring');
const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)');
const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

if (cursorRing && finePointer.matches && !reducedMotion.matches) {
    document.documentElement.classList.add('has-custom-cursor');

    window.addEventListener('pointermove', (event) => {
        if (event.pointerType !== 'mouse') {
            cursorRing.classList.remove('is-visible', 'is-hovering', 'is-pressed');
            return;
        }

        cursorRing.style.transform = `translate3d(${event.clientX}px, ${event.clientY}px, 0)`;
        cursorRing.classList.add('is-visible');
        cursorRing.classList.toggle(
            'is-hovering',
            event.target instanceof Element && Boolean(event.target.closest('a, button, input, textarea')),
        );
    }, { passive: true });

    window.addEventListener('pointerout', (event) => {
        if (!event.relatedTarget) {
            cursorRing.classList.remove('is-visible', 'is-hovering', 'is-pressed');
        }
    });
    window.addEventListener('pointerdown', () => cursorRing.classList.add('is-pressed'));
    window.addEventListener('pointerup', () => cursorRing.classList.remove('is-pressed'));
}

document.querySelectorAll('[data-site-logo]').forEach((logo) => {
    logo.addEventListener('error', () => {
        logo.hidden = true;
        const fallback = logo.nextElementSibling;
        if (fallback instanceof HTMLElement) {
            fallback.hidden = false;
        }
    }, { once: true });
});

document.querySelectorAll('[data-site-favicon]').forEach((favicon) => {
    favicon.addEventListener('error', () => {
        const fallbackUrl = favicon.dataset.fallbackHref;
        if (fallbackUrl && favicon.href !== fallbackUrl) {
            favicon.href = fallbackUrl;
        }
    }, { once: true });
});

const siteHeader = document.getElementById('site-header');
if (siteHeader) {
    const updateHeaderState = () => siteHeader.classList.toggle('is-scrolled', window.scrollY > 16);
    updateHeaderState();
    window.addEventListener('scroll', updateHeaderState, { passive: true });
}

const menuToggle = document.getElementById('menu-toggle');
const mobileDrawer = document.getElementById('mobile-menu');
const mobileOverlay = document.getElementById('mobile-overlay');

if (menuToggle && mobileDrawer && mobileOverlay) {
    const setMenuOpen = (isOpen) => {
        mobileDrawer.classList.toggle('is-open', isOpen);
        mobileOverlay.classList.toggle('is-open', isOpen);
        menuToggle.setAttribute('aria-expanded', String(isOpen));
        menuToggle.setAttribute(
            'aria-label',
            isOpen ? menuToggle.dataset.closeLabel : menuToggle.dataset.openLabel,
        );
        document.body.classList.toggle('menu-open', isOpen);
    };

    menuToggle.addEventListener('click', () => {
        setMenuOpen(menuToggle.getAttribute('aria-expanded') !== 'true');
    });
    mobileOverlay.addEventListener('click', () => setMenuOpen(false));
    mobileDrawer.querySelectorAll('.drawer-link').forEach((link) => {
        link.addEventListener('click', () => setMenuOpen(false));
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && mobileDrawer.classList.contains('is-open')) {
            setMenuOpen(false);
            menuToggle.focus();
        }
    });
    window.matchMedia('(min-width: 768px)').addEventListener('change', (event) => {
        if (event.matches) {
            setMenuOpen(false);
        }
    });
}

const homepageSections = document.querySelectorAll('main section[id]');
if (homepageSections.length > 0) {
    const navigationLinks = document.querySelectorAll('.nav-link[href^="#"]');
    const sectionObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) {
                return;
            }

            const sectionHash = `#${entry.target.id}`;
            navigationLinks.forEach((link) => {
                link.classList.toggle('is-active', link.getAttribute('href') === sectionHash);
            });
        });
    }, { rootMargin: '-45% 0px -50% 0px' });

    homepageSections.forEach((section) => sectionObserver.observe(section));
}

document.querySelectorAll('[data-language-switcher] a').forEach((link) => {
    link.addEventListener('click', () => {
        if (window.location.hash) {
            const target = new URL(link.href);
            target.hash = window.location.hash;
            link.href = target.toString();
        }
    });
});

document.querySelectorAll('[data-admin-sidebar-toggle]').forEach((toggle) => {
    toggle.addEventListener('click', () => {
        const sidebar = document.getElementById(toggle.getAttribute('aria-controls'));
        const shouldOpen = sidebar?.classList.contains('-translate-x-full') ?? false;

        sidebar?.classList.toggle('-translate-x-full', !shouldOpen);
        document.querySelectorAll('[data-admin-sidebar-toggle]').forEach((sidebarToggle) => {
            sidebarToggle.setAttribute('aria-expanded', String(shouldOpen));
        });
    });
});

const portfolioChat = document.querySelector('[data-portfolio-chat]');

    if (portfolioChat) {
        const panel = portfolioChat.querySelector('[data-chat-panel]');
        const toggle = portfolioChat.querySelector('[data-chat-toggle]');
        const close = portfolioChat.querySelector('[data-chat-close]');
        const form = portfolioChat.querySelector('[data-chat-form]');
        const input = form.querySelector('textarea[name="message"]');
        const visitorName = form.querySelector('input[name="name"]');
        const messages = portfolioChat.querySelector('[data-chat-messages]');
        const status = portfolioChat.querySelector('[data-chat-status]');
        const error = portfolioChat.querySelector('[data-chat-error]');
        const handoffButton = portfolioChat.querySelector('[data-chat-handoff]');
        const whatsappLink = portfolioChat.querySelector('[data-chat-whatsapp]');
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
        let aiEnabled = portfolioChat.dataset.aiEnabled === 'true';
        let loading = false;
        let lastMessageId = 0;

        const chatRequest = async (url, options = {}) => {
            const response = await fetch(url, {
                credentials: 'same-origin',
                ...options,
                headers: {
                    Accept: 'application/json',
                    ...(options.body ? { 'Content-Type': 'application/json' } : {}),
                    ...(csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {}),
                    ...options.headers,
                },
            });
            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message ?? 'Your message could not be sent. Please try again.');
            }

            return data;
        };

        const addChatMessage = (message) => {
            const article = document.createElement('article');
            article.className = message.sender_type === 'user'
                ? 'ml-auto max-w-[88%] rounded-2xl bg-cyan-300/10 px-3 py-2.5 text-sm text-cyan-50'
                : 'mr-auto max-w-[88%] rounded-2xl bg-white/5 px-3 py-2.5 text-sm text-slate-100';
            const paragraph = document.createElement('p');
            paragraph.className = 'whitespace-pre-wrap break-words';
            paragraph.textContent = message.message;
            article.append(paragraph);
            messages.append(article);
        };

        const renderConversation = (data) => {
            aiEnabled = data.ai_enabled;
            if (data.whatsapp_url) {
                whatsappLink.href = data.whatsapp_url;
                whatsappLink.classList.remove('hidden');
            }

            if (data.messages.length === 0 && lastMessageId === 0 && messages.childElementCount === 0) {
                const welcome = document.createElement('p');
                welcome.className = 'rounded-xl bg-white/5 p-3 text-sm leading-6 text-slate-300';
                welcome.textContent = 'Hi! Ask me about portfolio projects, web development services, or skills.';
                messages.append(welcome);
            } else {
                data.messages.forEach((message) => {
                    if (Number(message.id) <= lastMessageId) {
                        return;
                    }

                    addChatMessage(message);
                    lastMessageId = Number(message.id);
                });
            }

            messages.scrollTop = messages.scrollHeight;
            status.textContent = ['human_requested', 'in_progress'].includes(data.status)
                ? 'A human is following up. Replies will appear here.'
                : data.status === 'resolved'
                    ? 'This conversation is resolved. Send a message to reopen it.'
                    : aiEnabled
                        ? 'Ask about projects, skills, or web development services.'
                        : 'Your message goes to the portfolio inbox. Replies will appear here.';
        };

        const refreshConversation = async () => {
            if (loading) {
                return;
            }

            loading = true;

            try {
                const url = new URL(portfolioChat.dataset.conversationUrl, window.location.origin);
                if (lastMessageId > 0) {
                    url.searchParams.set('after_id', String(lastMessageId));
                }
                renderConversation(await chatRequest(url.toString()));
            } catch (requestError) {
                error.textContent = requestError.message;
            } finally {
                loading = false;
            }
        };

        const submitChatMessage = async (event) => {
            event.preventDefault();
            if (!input.value.trim() || loading) {
                return;
            }

            loading = true;
            error.textContent = '';

            try {
                const data = await chatRequest(portfolioChat.dataset.messageUrl, {
                    method: 'POST',
                    body: JSON.stringify({
                        message: input.value.trim(),
                        name: visitorName.value.trim() || null,
                    }),
                });
                input.value = '';
                renderConversation(data);
            } catch (requestError) {
                error.textContent = requestError.message;
                loading = false;
                await refreshConversation();
            } finally {
                loading = false;
            }
        };

        toggle.addEventListener('click', async () => {
            const shouldOpen = panel.classList.contains('hidden');
            panel.classList.toggle('hidden', !shouldOpen);
            toggle.setAttribute('aria-expanded', String(shouldOpen));

            if (shouldOpen) {
                await refreshConversation();
                input.focus();
            }
        });

        close.addEventListener('click', () => {
            panel.classList.add('hidden');
            toggle.setAttribute('aria-expanded', 'false');
            toggle.focus();
        });

        form.addEventListener('submit', submitChatMessage);

        handoffButton.addEventListener('click', async () => {
            if (loading) {
                return;
            }

            loading = true;
            error.textContent = '';

            try {
                renderConversation(await chatRequest(portfolioChat.dataset.handoffUrl, {
                    method: 'POST',
                    body: JSON.stringify({ name: visitorName.value.trim() || null }),
                }));
            } catch (requestError) {
                error.textContent = requestError.message;
            } finally {
                loading = false;
            }
        });

        window.setInterval(() => {
            if (!panel.classList.contains('hidden')) {
                refreshConversation();
            }
        }, 5000);
    }

document.querySelectorAll('[data-admin-chat]').forEach((chat) => {
        const messageList = chat.querySelector('[data-chat-messages]');
        const status = document.querySelector('[data-conversation-status]');
        const knownIds = new Set(
            [...messageList.querySelectorAll('[data-message-id]')].map((message) => message.dataset.messageId),
        );
        let lastAdminMessageId = Math.max(0, ...[...knownIds].map(Number));

        const pollMessages = async () => {
            try {
                const pollUrl = new URL(chat.dataset.pollUrl, window.location.origin);
                pollUrl.searchParams.set('after_id', String(lastAdminMessageId));
                const response = await fetch(pollUrl, {
                    headers: { Accept: 'application/json' },
                    credentials: 'same-origin',
                });

                if (!response.ok) {
                    return;
                }

                const data = await response.json();
                status.textContent = data.status.replaceAll('_', ' ').replace(/\b\w/g, (letter) => letter.toUpperCase());

                data.messages.forEach((message) => {
                    if (knownIds.has(String(message.id))) {
                        return;
                    }

                    knownIds.add(String(message.id));
                    lastAdminMessageId = Math.max(lastAdminMessageId, Number(message.id));
                    const article = document.createElement('article');
                    article.dataset.messageId = message.id;
                    article.className = `max-w-[90%] rounded-2xl px-4 py-3 ${
                        message.sender_type === 'user'
                            ? 'bg-white/10 text-slate-100'
                            : message.sender_type === 'admin'
                                ? 'ml-auto bg-cyan-300/10 text-cyan-50'
                                : 'ml-auto bg-violet-300/10 text-violet-50'
                    }`;

                    const label = document.createElement('p');
                    label.className = 'mb-1 text-xs font-semibold uppercase tracking-wide opacity-60';
                    label.textContent = message.sender_type === 'ai' ? 'AI assistant' : message.sender_type;

                    const body = document.createElement('p');
                    body.className = 'whitespace-pre-wrap break-words';
                    body.textContent = message.message;

                    const time = document.createElement('time');
                    time.className = 'mt-2 block text-right text-[11px] opacity-50';
                    time.textContent = new Date(message.created_at).toLocaleString();
                    article.append(label, body, time);
                    messageList.append(article);
                });

                messageList.scrollTop = messageList.scrollHeight;
            } catch (requestError) {
                console.error('Could not refresh the admin chat.', requestError);
            }
        };

        window.setInterval(pollMessages, 5000);
});

document.querySelectorAll('[data-messenger-chat]').forEach((chat) => {
    const inbox = chat.querySelector('[data-inbox-list]');
    const inboxCount = chat.querySelector('[data-inbox-count]');
    const messageList = chat.querySelector('[data-chat-messages]');
    const status = chat.querySelector('[data-conversation-status]');
    const replyForm = chat.querySelector('[data-chat-reply-form]');
    const replyInput = replyForm?.querySelector('textarea[name="message"]');
    const error = chat.querySelector('[data-chat-error]');
    const modeToggle = chat.querySelector('[data-chat-mode-toggle]');
    const resolveButton = chat.querySelector('[data-chat-resolve]');
    const knownIds = new Set(
        [...(messageList?.querySelectorAll('[data-message-id]') ?? [])].map((message) => message.dataset.messageId),
    );
    let lastMessageId = Math.max(0, ...[...knownIds].map(Number));
    let currentStatus = status?.textContent.trim().toLowerCase().replaceAll(' ', '_') ?? '';
    let busy = false;

    const request = async (url, options = {}) => {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
        const response = await fetch(url, {
            credentials: 'same-origin',
            ...options,
            headers: {
                Accept: 'application/json',
                ...(options.body ? { 'Content-Type': 'application/json' } : {}),
                ...(csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {}),
                ...options.headers,
            },
        });
        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.message ?? 'The chat request could not be completed.');
        }

        return data;
    };

    const updateStatus = (nextStatus) => {
        currentStatus = nextStatus;
        if (status) {
            status.textContent = nextStatus.replaceAll('_', ' ').replace(/\b\w/g, (letter) => letter.toUpperCase());
        }
        if (modeToggle) {
            modeToggle.textContent = nextStatus === 'in_progress' ? 'Switch to AI' : 'Human mode';
        }
        replyForm?.classList.toggle('hidden', nextStatus === 'resolved');
        resolveButton?.classList.toggle('hidden', nextStatus === 'resolved');
    };

    const appendMessage = (message) => {
        if (!messageList || knownIds.has(String(message.id))) {
            return;
        }

        knownIds.add(String(message.id));
        lastMessageId = Math.max(lastMessageId, Number(message.id));
        const article = document.createElement('article');
        article.dataset.messageId = message.id;
        article.className = `max-w-[88%] rounded-2xl px-4 py-3 ${
            message.sender_type === 'user'
                ? 'bg-white/10 text-slate-100'
                : message.sender_type === 'admin'
                    ? 'ml-auto bg-cyan-300/10 text-cyan-50'
                    : 'ml-auto bg-violet-300/10 text-violet-50'
        }`;

        const label = document.createElement('p');
        label.className = 'mb-1 text-[10px] font-semibold uppercase tracking-wide opacity-60';
        label.textContent = message.sender_type === 'ai' ? 'AI assistant' : message.sender_type;

        const body = document.createElement('p');
        body.className = 'whitespace-pre-wrap break-words text-sm leading-6';
        body.textContent = message.message;

        const time = document.createElement('time');
        time.className = 'mt-2 block text-right text-[10px] opacity-50';
        time.dateTime = message.created_at;
        time.textContent = new Date(message.created_at).toLocaleString();
        article.append(label, body, time);
        messageList?.append(article);
        if (messageList) {
            messageList.scrollTop = messageList.scrollHeight;
        }
    };

    const renderInbox = (conversations) => {
        if (!inbox) {
            return;
        }

        inboxCount.textContent = String(conversations.length);
        inbox.replaceChildren();

        if (conversations.length === 0) {
            const empty = document.createElement('p');
            empty.className = 'px-5 py-10 text-center text-sm text-slate-500';
            empty.textContent = 'No visitor chats yet.';
            inbox.append(empty);
            return;
        }

        conversations.forEach((conversation) => {
            const link = document.createElement('a');
            const selected = String(conversation.id) === chat.dataset.conversationId;
            link.href = `${window.location.pathname}?conversation=${encodeURIComponent(conversation.id)}`;
            link.dataset.inboxConversation = conversation.id;
            link.className = `block border-l-2 px-4 py-4 transition hover:bg-white/[0.04] ${
                selected ? 'border-cyan-300 bg-white/[0.05]' : 'border-transparent'
            }`;

            const heading = document.createElement('div');
            heading.className = 'flex items-start justify-between gap-3';
            const name = document.createElement('span');
            name.className = 'truncate text-sm font-semibold text-white';
            name.textContent = conversation.name;
            const time = document.createElement('time');
            time.className = 'shrink-0 text-[11px] text-slate-500';
            time.dateTime = conversation.updated_at;
            time.textContent = new Date(conversation.updated_at).toLocaleString();
            heading.append(name, time);

            const email = document.createElement('p');
            email.className = 'mt-1 truncate text-xs text-slate-500';
            email.textContent = conversation.email ?? 'Website visitor';

            const preview = document.createElement('div');
            preview.className = 'mt-2 flex items-center justify-between gap-3';
            const lastMessage = document.createElement('p');
            lastMessage.className = 'truncate text-sm text-slate-400';
            lastMessage.textContent = conversation.last_message;
            preview.append(lastMessage);
            if (conversation.unread_count > 0) {
                const unread = document.createElement('span');
                unread.className = 'shrink-0 rounded-full bg-cyan-300 px-2 py-0.5 text-[10px] font-bold text-slate-950';
                unread.textContent = String(conversation.unread_count);
                preview.append(unread);
            }

            const badge = document.createElement('span');
            badge.className = `mt-2 inline-flex rounded-full px-2 py-0.5 text-[10px] font-semibold ${
                conversation.status === 'human_requested'
                    ? 'bg-amber-300/10 text-amber-200'
                    : conversation.status === 'in_progress'
                        ? 'bg-cyan-300/10 text-cyan-100'
                        : 'bg-white/5 text-slate-400'
            }`;
            badge.textContent = conversation.status.replaceAll('_', ' ');
            link.append(heading, email, preview, badge);
            inbox.append(link);
        });
    };

    const pollInbox = async () => {
        try {
            const data = await request(chat.dataset.inboxUrl);
            renderInbox(data.conversations);
        } catch (requestError) {
            console.error('Could not refresh the chat inbox.', requestError);
        }
    };

    const pollMessages = async () => {
        if (!messageList || busy) {
            return;
        }
        try {
            const pollUrl = new URL(chat.dataset.pollUrl, window.location.origin);
            pollUrl.searchParams.set('after_id', String(lastMessageId));
            const data = await request(pollUrl);
            updateStatus(data.status);
            data.messages.forEach(appendMessage);
        } catch (requestError) {
            if (error) {
                error.textContent = requestError.message;
            }
        }
    };

    replyForm?.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (busy || !replyInput.value.trim()) {
            return;
        }

        busy = true;
        error.textContent = '';
        try {
            const data = await request(chat.dataset.replyUrl, {
                method: 'POST',
                body: JSON.stringify({ message: replyInput.value.trim() }),
            });
            appendMessage(data.message);
            updateStatus(data.status);
            replyInput.value = '';
            await pollInbox();
        } catch (requestError) {
            error.textContent = requestError.message;
        } finally {
            busy = false;
        }
    });

    modeToggle?.addEventListener('click', async () => {
        if (busy) {
            return;
        }

        busy = true;
        error.textContent = '';
        try {
            const data = await request(chat.dataset.modeUrl, {
                method: 'POST',
                body: JSON.stringify({ mode: currentStatus === 'in_progress' ? 'ai_active' : 'human' }),
            });
            updateStatus(data.status);
            await pollInbox();
        } catch (requestError) {
            error.textContent = requestError.message;
        } finally {
            busy = false;
        }
    });

    resolveButton?.addEventListener('click', async () => {
        if (busy) {
            return;
        }

        busy = true;
        error.textContent = '';
        try {
            const data = await request(chat.dataset.resolveUrl, { method: 'POST' });
            updateStatus(data.status);
            await pollInbox();
        } catch (requestError) {
            error.textContent = requestError.message;
        } finally {
            busy = false;
        }
    });

    if (messageList) {
        messageList.scrollTop = messageList.scrollHeight;
    }
    window.setInterval(pollInbox, 5000);
    if (messageList) {
        window.setInterval(pollMessages, 3000);
    }
});
