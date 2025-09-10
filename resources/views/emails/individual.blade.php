@component('mail::message')
# Hello {{ $recipient }},

{{ $message }}

---

We appreciate your interest in **247Rentz** — your go-to platform for reliable, convenient rental services.

@component('mail::button', ['url' => config('app.url')])
Explore Rentals
@endcomponent

Warm regards,  
**The 247Rentz Team**
@endcomponent
