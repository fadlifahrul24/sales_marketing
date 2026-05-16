<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #334155; }
        .container { max-width: 600px; margin: 0 auto; border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden; }
        .header { background-color: #2563eb; color: #ffffff; padding: 20px; text-align: center; }
        .content { padding: 30px; background-color: #ffffff; }
        .footer { background-color: #f8fafc; padding: 15px; text-align: center; font-size: 12px; color: #94a3b8; }
        .data-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        .data-table td { padding: 10px; border-bottom: 1px solid #f1f5f9; }
        .label { color: #64748b; font-weight: 500; width: 150px; }
        .value { color: #0f172a; font-weight: 600; }
        .btn { display: inline-block; padding: 12px 24px; background-color: #2563eb; color: #ffffff; text-decoration: none; border-radius: 8px; font-weight: bold; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2 style="margin: 0;">🚀 Prospek Baru Masuk</h2>
        </div>
        <div class="content">
            <p>Halo <strong>{{ Auth::user()->name ?? 'Admin' }}</strong>,</p>
            <p>Seseorang baru saja mengirimkan permintaan melalui sistem. Berikut adalah detail datanya:</p>
            
            <table class="data-table">
                <tr>
                    <td class="label">Nama Klien</td>
                    <td class="value">{{ $lead->client_name }}</td>
                </tr>
                <tr>
                    <td class="label">Instansi/PT</td>
                    <td class="value">{{ $lead->company_name }}</td>
                </tr>
                <tr>
                    <td class="label">Nomor WA</td>
                    <td class="value">{{ $lead->phone }}</td>
                </tr>
                <tr>
                    <td class="label">Range Budget</td>
                    <td class="value">{{ $lead->budget_range }}</td>
                </tr>
                <tr>
                    <td class="label">Kebutuhan</td>
                    <td class="value">{{ $lead->message_detail }}</td>
                </tr>
            </table>

            <div style="text-align: center;">
                <a href="{{ url('/admin/leads') }}" class="btn">Buka CRM Meffa Suite</a>
            </div>
        </div>
        <div class="footer">
            Sistem ini dikirim secara otomatis. Mohon segera direspon untuk menjaga kepuasan klien.
        </div>
    </div>
</body>
</html>