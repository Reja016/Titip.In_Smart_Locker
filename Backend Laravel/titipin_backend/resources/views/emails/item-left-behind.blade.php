<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Barang Tertinggal - Titip.In</title>
</head>
<body style="margin: 0; padding: 40px; font-family: Arial, sans-serif; background-color: #f4f4f7;">

    <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); overflow: hidden;">
        <!-- Header -->
        <tr>
            <td style="background: linear-gradient(135deg, #6366f1, #8b5cf6); padding: 30px; text-align: center;">
                <h1 style="color: #ffffff; margin: 0; font-size: 28px; letter-spacing: 1px;">Titip.In</h1>
                <p style="color: #e0e7ff; margin: 5px 0 0 0; font-size: 16px;">Smart Locker System</p>
            </td>
        </tr>
        
        <!-- Body -->
        <tr>
            <td style="padding: 30px; color: #333333; line-height: 1.6;">
                <div style="text-align: center; font-size: 48px; margin-bottom: 20px;">⚠️</div>
                <h2 style="margin-top: 0; color: #1f2937;">Halo {{ $ownerName }},</h2>
                <p style="font-size: 16px; margin-bottom: 25px;">
                    Sistem kami mendeteksi bahwa <strong>barang Anda masih tertinggal di dalam loker</strong>. Segera ambil barang Anda untuk menghindari hal-hal yang tidak diinginkan.
                </p>

                <!-- Details Table -->
                <div style="background-color: #f9fafb; border-radius: 8px; padding: 20px; margin-bottom: 25px;">
                    <table width="100%" cellpadding="0" cellspacing="0" style="font-size: 15px;">
                        <tr>
                            <td style="padding: 8px 0; border-bottom: 1px solid #e5e7eb; width: 40%;">📍 <strong>Loker:</strong></td>
                            <td style="padding: 8px 0; border-bottom: 1px solid #e5e7eb;">{{ $lockerId }}</td>
                        </tr>
                        <tr>
                            <td style="padding: 8px 0; border-bottom: 1px solid #e5e7eb;">💳 <strong>UID Kartu:</strong></td>
                            <td style="padding: 8px 0; border-bottom: 1px solid #e5e7eb;"><code>{{ $rfidUid }}</code></td>
                        </tr>
                        <tr>
                            <td style="padding: 8px 0; border-bottom: 1px solid #e5e7eb;">⚖️ <strong>Berat Barang:</strong></td>
                            <td style="padding: 8px 0; border-bottom: 1px solid #e5e7eb;">{{ $weight }} gram</td>
                        </tr>
                        <tr>
                            <td style="padding: 8px 0;">🕐 <strong>Waktu Penitipan:</strong></td>
                            <td style="padding: 8px 0;">{{ $sessionTime }}</td>
                        </tr>
                    </table>
                </div>

                <!-- Alert -->
                <div style="background-color: #fffbeb; border-left: 4px solid #f59e0b; padding: 15px; margin-bottom: 25px;">
                    <p style="margin: 0; color: #b45309; font-weight: bold;">
                        ⚠️ Loker akan tetap terkunci sampai barang Anda diambil.
                    </p>
                </div>

                <p style="font-size: 16px; margin-bottom: 0;">
                    Silakan datang ke lokasi loker dan tap kartu Anda kembali untuk mengambil barang Anda.
                </p>
            </td>
        </tr>
        
        <!-- Footer -->
        <tr>
            <td style="background-color: #f9fafb; padding: 20px; text-align: center; border-top: 1px solid #e5e7eb;">
                <p style="margin: 0; color: #6b7280; font-size: 13px;">
                    Email ini dikirim otomatis oleh sistem Titip.In.<br>
                    Mohon untuk tidak membalas email ini.
                </p>
            </td>
        </tr>
    </table>

</body>
</html>
