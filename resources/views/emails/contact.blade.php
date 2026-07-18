<x-mail::message>
# New portfolio inquiry

**From:** {{ $data['name'] }} ({{ $data['email'] }})  
**Subject:** {{ $data['subject'] }}

{{ $data['message'] }}

You can reply directly to this email to contact {{ $data['name'] }}.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
