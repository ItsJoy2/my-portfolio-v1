<p>Hello {{ $message->name }},</p>

<p>Thanks for reaching out. Here is a reply to your message:</p>

<p style="white-space: pre-line">{{ $message->reply }}</p>

<p>Original message:</p>
<blockquote style="white-space: pre-line">{{ $message->message }}</blockquote>

<p>Regards,<br>{{ config('app.name', 'Portfolio') }}</p>
