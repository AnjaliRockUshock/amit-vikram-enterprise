{{ config('business.name') }}
New website enquiry

Name: {{ $enquiry->name }}
Phone: {{ $enquiry->phone }}
About: {{ $enquiry->product ?: 'General enquiry' }}
Received: {{ ($enquiry->created_at ?? now())->copy()->timezone('Asia/Kolkata')->format('d M Y, h:i A') }} IST

Message:
{{ $enquiry->message }}

{{ config('business.address') }}
{{ config('business.phone_display') }} · {{ config('business.phone_alt_display') }}
{{ config('business.hours') }}
