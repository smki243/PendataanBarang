<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
</head>
<body style="font-family:Arial, sans-serif; background:#f4f6f8; padding:20px;">

<table width="100%" cellpadding="0" cellspacing="0">
    <tr>
        <td align="center">

            <table width="500" cellpadding="20" cellspacing="0"
                   style="background:#ffffff; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.1);">

                <tr>
                    <td style="background:#2f80ed; color:#fff; text-align:center;">
                        <h3 style="margin:0;">User Baru Mendaftar</h3>
                    </td>
                </tr>

                <tr>
                    <td>
                        <p><strong>Nama:</strong> {{ $user->name }}</p>
                        <p><strong>Email:</strong> {{ $user->email }}</p>

                        <hr>

                        <p style="color:green; font-weight:bold;">
                            Akun baru berhasil terdaftar di sistem.
                        </p>
                    </td>
                </tr>

            </table>

        </td>
    </tr>
</table>

</body>
</html>
