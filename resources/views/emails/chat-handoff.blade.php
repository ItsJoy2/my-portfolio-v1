<h1>Visitor requested human support</h1>

<p>Conversation #{{ $conversation->id }} is pending a response.</p>

<p><a href="{{ route('admin.chats.show', $conversation) }}">Open this conversation in the admin inbox</a></p>
@if ($whatsappUrl)
    <p><a href="{{ $whatsappUrl }}">Continue via WhatsApp</a></p>
@endif

<h2>Transcript</h2>
<pre style="white-space: pre-wrap">{{ $transcript }}</pre>
