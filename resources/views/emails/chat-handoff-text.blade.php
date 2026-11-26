Visitor requested human support for conversation #{{ $conversation->id }}.

Open the conversation in the admin inbox:
{{ route('admin.chats.show', $conversation) }}
@if ($whatsappUrl)

Continue via WhatsApp:
{{ $whatsappUrl }}
@endif

Transcript:
{{ $transcript }}
