<!doctype html>
<html>
  <head>
    <meta charset="utf-8">
    <title>Thanks for contacting Parsvnath Publishing House</title>
  </head>
  <body style="font-family: Arial, Helvetica, sans-serif; line-height:1.6; color:#111;">
    <div style="max-width:640px;margin:0 auto;padding:24px;">
      <h2 style="margin:0 0 12px;">Thanks, {{ $payload['first_name'] }}!</h2>
      <p>
        We’ve received your message for <strong>Parsvnath Publishing House</strong>.
        Our team will get back to you at <strong>{{ $payload['email'] }}</strong>.
      </p>

      <p style="margin-top:20px;margin-bottom:6px;"><strong>Subject:</strong> {{ $payload['subject'] }}</p>
      <div style="background:#f7f7f9;border:1px solid #e6e6ef;border-radius:8px;padding:12px 14px;white-space:pre-wrap;">
        {{ $payload['message'] }}
      </div>

      <p style="margin-top:20px;">You can reply to this email if you want to add anything.</p>

      <hr style="border:none;border-top:1px solid #eee;margin:24px 0;">
      <p style="font-size:12px;color:#555;margin:0;">
        Sent on {{ now()->format('M d, Y H:i') }} IST •
        IP: {{ $payload['ip_address'] ?? 'N/A' }}
      </p>
    </div>
  </body>
</html>
