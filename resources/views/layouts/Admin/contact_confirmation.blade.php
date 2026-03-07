<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Message Received</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f6f8; font-family:Arial, Helvetica, sans-serif;">

    <table width="100%" cellpadding="0" cellspacing="0" style="padding:30px 0;">
        <tr>
            <td align="center">

                <!-- Email Card -->
                <table width="600" cellpadding="0" cellspacing="0"
                       style="background:#ffffff; border-radius:8px; padding:30px; box-shadow:0 4px 12px rgba(0,0,0,0.08);">

                    <!-- Header -->
                    <tr>
                        <td style="text-align:center; padding-bottom:20px;">
                            <h2 style="margin:0; color:#ff1a1a;">HeartBeat</h2>
                        </td>
                    </tr>

                    <!-- Content -->
                    <tr>
                        <td style="color:#333333; font-size:15px; line-height:1.6;">
                            <p style="margin-top:0;">
                                Hello <strong>{{ $contact->name }}</strong>,
                            </p>

                            <p>
                                Thank you for contacting <strong>HeartBeat</strong>!
                            </p>

                            <p>
                                We have received your message regarding:
                                <br>
                                <strong style="color:#111827;">{{ $contact->subject }}</strong>
                            </p>

                            <p>
                                Our team will get back to you as soon as possible.
                            </p>

                            <br>

                            <p style="margin-bottom:0;">
                                Regards,<br>
                                <strong>HeartBeat Team</strong>
                            </p>
                        </td>
                    </tr>

                </table>
                <!-- End Email Card -->

            </td>
        </tr>
    </table>

</body>
</html>
