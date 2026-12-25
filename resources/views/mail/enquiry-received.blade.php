@php
    $business = config('business');
    $digits = preg_replace('/\D+/', '', (string) $enquiry->phone);
    $customerTel = match (true) {
        str_starts_with(trim((string) $enquiry->phone), '+') => '+'.$digits,
        strlen($digits) === 10 => '+91'.$digits,
        strlen($digits) === 12 && str_starts_with($digits, '91') => '+'.$digits,
        default => $digits,
    };
    $receivedAt = ($enquiry->created_at ?? now())
        ->copy()
        ->timezone('Asia/Kolkata')
        ->format('d M Y, h:i A');
    $product = $enquiry->product ?: 'General enquiry';
    $logo = $message->embed(public_path('media/logo/logo-on-white.png'));
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>New shop enquiry</title>
    <style>
        @media only screen and (max-width: 620px) {
            .mail-shell { width: 100% !important; }
            .mail-pad { padding-left: 18px !important; padding-right: 18px !important; }
            .mail-title { font-size: 24px !important; }
        }
    </style>
</head>
<body style="margin:0; padding:0; background:#efe8dc; color:#1c1914;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#efe8dc; margin:0; padding:0;">
        <tr>
            <td align="center" style="padding:28px 12px;">
                <table role="presentation" class="mail-shell" width="100%" cellpadding="0" cellspacing="0" border="0" style="width:100%; max-width:600px; background:#ffffff; border:1px solid #ddd4c6;">
                    <tr>
                        <td class="mail-pad" align="center" style="padding:28px 32px 18px; background:#ffffff;">
                            <img src="{{ $logo }}" width="210" alt="{{ $business['name'] }}" style="display:block; width:210px; max-width:210px; height:auto; border:0;">
                        </td>
                    </tr>
                    <tr>
                        <td style="height:4px; background:#a33b24; font-size:0; line-height:0;">&nbsp;</td>
                    </tr>
                    <tr>
                        <td class="mail-pad" style="padding:28px 32px 8px; background:#f7f3ec;">
                            <p style="margin:0 0 8px; font-family:Arial, Helvetica, sans-serif; font-size:12px; letter-spacing:0.16em; text-transform:uppercase; color:#a33b24;">New website enquiry</p>
                            <h1 class="mail-title" style="margin:0 0 10px; font-family:Georgia, 'Times New Roman', serif; font-size:28px; line-height:1.2; font-weight:normal; color:#1c1914;">{{ $enquiry->name }} sent a message</h1>
                            <p style="margin:0; font-family:Arial, Helvetica, sans-serif; font-size:15px; line-height:1.6; color:#5c554c;">A customer filled the enquiry form on the {{ $business['name'] }} website. Call them back during shop hours.</p>
                        </td>
                    </tr>
                    <tr>
                        <td class="mail-pad" style="padding:22px 32px 8px; background:#f7f3ec;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#ffffff; border:1px solid #ddd4c6;">
                                <tr>
                                    <td style="padding:14px 18px; border-bottom:1px solid #ddd4c6; width:120px; font-family:Arial, Helvetica, sans-serif; font-size:12px; letter-spacing:0.08em; text-transform:uppercase; color:#5c554c;">Name</td>
                                    <td style="padding:14px 18px; border-bottom:1px solid #ddd4c6; font-family:Georgia, 'Times New Roman', serif; font-size:18px; color:#1c1914;">{{ $enquiry->name }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:14px 18px; border-bottom:1px solid #ddd4c6; font-family:Arial, Helvetica, sans-serif; font-size:12px; letter-spacing:0.08em; text-transform:uppercase; color:#5c554c;">Phone</td>
                                    <td style="padding:14px 18px; border-bottom:1px solid #ddd4c6; font-family:Arial, Helvetica, sans-serif; font-size:16px; color:#1c1914;">
                                        <a href="tel:{{ $customerTel }}" style="color:#a33b24; text-decoration:none;">{{ $enquiry->phone }}</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:14px 18px; border-bottom:1px solid #ddd4c6; font-family:Arial, Helvetica, sans-serif; font-size:12px; letter-spacing:0.08em; text-transform:uppercase; color:#5c554c;">About</td>
                                    <td style="padding:14px 18px; border-bottom:1px solid #ddd4c6; font-family:Arial, Helvetica, sans-serif; font-size:16px; color:#1c1914;">{{ $product }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:14px 18px; font-family:Arial, Helvetica, sans-serif; font-size:12px; letter-spacing:0.08em; text-transform:uppercase; color:#5c554c;">Received</td>
                                    <td style="padding:14px 18px; font-family:Arial, Helvetica, sans-serif; font-size:16px; color:#1c1914;">{{ $receivedAt }} IST</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td class="mail-pad" style="padding:16px 32px 28px; background:#f7f3ec;">
                            <p style="margin:0 0 8px; font-family:Arial, Helvetica, sans-serif; font-size:12px; letter-spacing:0.08em; text-transform:uppercase; color:#5c554c;">Message</p>
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#ffffff; border-left:4px solid #a33b24;">
                                <tr>
                                    <td style="padding:16px 18px; font-family:Georgia, 'Times New Roman', serif; font-size:17px; line-height:1.6; color:#1c1914;">{!! nl2br(e($enquiry->message)) !!}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td class="mail-pad" align="center" style="padding:0 32px 28px; background:#f7f3ec;">
                            <a href="tel:{{ $customerTel }}" style="display:inline-block; background:#a33b24; color:#ffffff; font-family:Arial, Helvetica, sans-serif; font-size:14px; letter-spacing:0.04em; text-decoration:none; padding:12px 22px;">Call {{ $enquiry->name }}</a>
                        </td>
                    </tr>
                    <tr>
                        <td class="mail-pad" style="padding:22px 32px; background:#171512; color:#e7dfd2;">
                            <p style="margin:0 0 6px; font-family:Georgia, 'Times New Roman', serif; font-size:18px; color:#f7f3ec;">{{ $business['name'] }}</p>
                            <p style="margin:0 0 10px; font-family:Arial, Helvetica, sans-serif; font-size:13px; line-height:1.6; color:#e7dfd2;">{{ $business['address'] }}</p>
                            <p style="margin:0; font-family:Arial, Helvetica, sans-serif; font-size:13px; line-height:1.6; color:#e7dfd2;">
                                {{ $business['phone_display'] }} · {{ $business['phone_alt_display'] }}<br>
                                {{ $business['hours'] }}<br>
                                Authorised dealer · {{ $business['dealers'] }}
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
