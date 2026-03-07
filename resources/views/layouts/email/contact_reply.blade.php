<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>HeartBeat Reply</title>
</head>

<body>

<h3>Hello {{ $contact->name }},</h3>

<p>Thank you for contacting HeartBeat.</p>

<p><strong>Your Message:</strong></p>
<p>{{ $contact->message }}</p>

<p><strong>Our Reply:</strong></p>
<p>{{ $reply_message }}</p>

<br>

<p>Best Regards,</p>
<p>HeartBeat Support Team</p>

</body>
</html>