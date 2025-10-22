<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>{{ $subject ?? 'Notifikasi' }}</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <style>
    @media (max-width: 620px){
      .container{ width:100% !important; }
      .card{ padding:20px !important; }
      .title{ font-size:18px !important; }
      .btn{ width:100% !important; text-align:center !important; }
    }
  </style>
</head>
<body style="margin:0;padding:0;background:#FFFFFF;font-family:Arial,Helvetica,sans-serif;color:#0f1f22;">
  <!-- preheader (disembunyikan) -->
  <div style="display:none;max-height:0;overflow:hidden;opacity:0;">
    {{ $title ?? 'Notifikasi Aktivitas' }} · {{ $boardName ?? '' }} {{ !empty($cardTitle) ? '• '.$cardTitle : '' }}
  </div>

  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#FFFFFF;">
    <tr>
      <td align="center" style="padding:28px 14px;">
        <table role="presentation" class="container" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;">
          <!-- header -->
          <tr>
            <td style="background:#1e8c94;border-radius:12px 12px 0 0;padding:18px 20px;text-align:left;
                       border:1px solid #E6EBF1;border-bottom:0;">
              <div style="display:inline-block;background:#ffffff22;color:#fff;border-radius:8px;padding:8px 12px;font-weight:700;font-size:13px;letter-spacing:.4px;text-transform:uppercase;">
                MSJ Management Project
              </div>
              <div style="color:#E9F6F7;margin-top:8px;font-size:13px;">
                Ringkasan aktivitas terbaru Anda
              </div>
            </td>
          </tr>

          <!-- card body -->
          <tr>
            <td class="card" style="background:#FFFFFF;border-radius:0 0 12px 12px;padding:26px;
                                     border:1px solid #E6EBF1;border-top:0;
                                     box-shadow:0.2 6px 16px rgba(16,24,40,0.06);">
              <h3 class="title" style="margin:0 0 14px;font-size:20px;line-height:1.35;color:#0f1f22;">
                {{ $title ?? 'Notifikasi Aktivitas' }}
              </h3>

              <!-- badges -->
              @if(!empty($boardName) || !empty($cardTitle))
                <div style="margin:0 0 14px;">
                  @if(!empty($boardName))
                    <span style="display:inline-block;background:#F0FBFC;color:#0b5860;border:1px solid #bfe7eb;border-radius:999px;padding:6px 10px;font-size:12px;margin-right:6px;">
                      Board: {{ $boardName }}
                    </span>
                  @endif
                  @if(!empty($cardTitle))
                    <span style="display:inline-block;background:#F7FAFC;color:#243B53;border:1px solid #E1E8ED;border-radius:999px;padding:6px 10px;font-size:12px;">
                      Kartu: {{ $cardTitle }}
                    </span>
                  @endif
                </div>
              @endif

              @if(!empty($actorName))
                <p style="margin:0 0 8px;font-size:13px;color:#4a5d60;">
                  Pelaku: <strong style="color:#0f1f22;">{{ $actorName }}</strong>
                </p>
              @endif

              <div style="margin:12px 0 18px;font-size:14px;line-height:1.6;color:#0f1f22;">
                {{ $pesan ?? '' }}
              </div>

              @if(!empty($actionUrl))
                <div style="margin:10px 0 6px;">
                  <a href="{{ $actionUrl }}" target="_blank"
                     class="btn"
                     style="display:inline-block;background:#1e8c94;color:#FFFFFF;text-decoration:none;
                            padding:12px 18px;border-radius:10px;font-weight:700;font-size:14px;letter-spacing:.2px;">
                    {{ $actionText ?? 'Lihat' }}
                  </a>
                </div>
                <div style="margin:10px 0 0;font-size:12px;color:#6B778C;word-break:break-all;line-height:1.4;">
                  Atau salin tautan: <span style="color:#1e8c94;">{{ $actionUrl }}</span>
                </div>
              @endif

              <!-- divider -->
              <div style="height:1px;background:#EEF2F4;margin:22px 0;"></div>

              <div style="font-size:12px;color:#70838a;">
                Anda menerima email ini karena ada aktivitas terkait akun Anda di MSJ Management Project.
              </div>
            </td>
          </tr>

          <!-- footer -->
          <tr>
            <td style="text-align:center;padding:14px 8px;color:#9BB0B7;font-size:12px;">
              © {{ date('Y') }} MSJ Management Project • Otomatis, jangan balas email ini.
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>