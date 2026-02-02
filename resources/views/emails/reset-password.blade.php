<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
</head>
<body style="margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f5f7fa;">
    <table role="presentation" style="width: 100%; border-collapse: collapse;">
        <tr>
            <td align="center" style="padding: 40px 0;">
                <table role="presentation" style="width: 600px; max-width: 100%; border-collapse: collapse; background-color: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
                    <!-- Header with Logo -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #FDB715 0%, #e6a303 100%); padding: 40px 30px; text-align: center;">
                            <img src="{{ asset('logo.png') }}" alt="Logo" style="height: 60px; width: auto; margin-bottom: 15px;">
                            <h1 style="margin: 0; color: #071658; font-size: 28px; font-weight: 700;">Reset Password</h1>
                        </td>
                    </tr>

                    <!-- Content -->
                    <tr>
                        <td style="padding: 40px 30px;">
                            <p style="margin: 0 0 20px; color: #374151; font-size: 16px; line-height: 1.6;">
                                Halo,
                            </p>
                            
                            <p style="margin: 0 0 20px; color: #374151; font-size: 16px; line-height: 1.6;">
                                Anda menerima email ini karena kami menerima permintaan reset password untuk akun Anda.
                            </p>

                            <!-- Reset Button -->
                            <table role="presentation" style="width: 100%; margin: 30px 0;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ $url }}" style="display: inline-block; padding: 16px 40px; background: linear-gradient(135deg, #071658 0%, #0a1d75 100%); color: #ffffff; text-decoration: none; border-radius: 12px; font-weight: 600; font-size: 16px; box-shadow: 0 4px 12px rgba(7, 22, 88, 0.3);">
                                            Reset Password
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin: 20px 0; color: #6b7280; font-size: 14px; line-height: 1.6;">
                                Link reset password ini akan kadaluarsa dalam <strong>60 menit</strong>.
                            </p>

                            <p style="margin: 20px 0; color: #374151; font-size: 16px; line-height: 1.6;">
                                Jika Anda tidak meminta reset password, abaikan email ini dan tidak ada perubahan yang akan dilakukan pada akun Anda.
                            </p>

                            <!-- Divider -->
                            <hr style="border: none; border-top: 1px solid #e5e7eb; margin: 30px 0;">

                            <!-- Alternative Link -->
                            <p style="margin: 0 0 10px; color: #6b7280; font-size: 13px;">
                                Jika tombol di atas tidak berfungsi, copy dan paste URL berikut ke browser Anda:
                            </p>
                            <p style="margin: 0; word-break: break-all;">
                                <a href="{{ $url }}" style="color: #071658; font-size: 13px;">{{ $url }}</a>
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f9fafb; padding: 30px; text-align: center; border-top: 1px solid #e5e7eb;">
                            <p style="margin: 0 0 10px; color: #6b7280; font-size: 14px;">
                                <strong>Kos Kontrakan</strong>
                            </p>
                            <p style="margin: 0 0 5px; color: #9ca3af; font-size: 12px;">
                                Kp. Curug Dog-Dog RT06/RW02, Sukamenak, Kec. Margahayu
                            </p>
                            <p style="margin: 0 0 5px; color: #9ca3af; font-size: 12px;">
                                Kabupaten Bandung, Jawa Barat 40228
                            </p>
                            <p style="margin: 0; color: #9ca3af; font-size: 12px;">
                                TLP/FAX: (081) 9080 80889
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
