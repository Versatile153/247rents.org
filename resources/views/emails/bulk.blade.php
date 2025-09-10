@component('mail::message')
# Hello from 247Rentz

{{-- Main Message --}}
{{ $message }}

---

Thanks for choosing **247Rentz**, your trusted partner in rental services.  
We specialize in providing affordable and reliable rental solutions tailored to your needs.

@component('mail::button', ['url' => config('app.url')])
Visit Our Website
@endcomponent

Thanks again,  
**The 247Rentz Team**

@endcomponent
