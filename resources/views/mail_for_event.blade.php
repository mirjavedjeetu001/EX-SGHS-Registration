<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta http-equiv="x-ua-compatible" content="ie=edge">
<title>EX-SGHS Event Registration Confirmation</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style type="text/css">
@media screen {
  @font-face {
    font-family: 'Source Sans Pro';
    font-style: normal;
    font-weight: 400;
    src: local('Source Sans Pro Regular'), url(https://fonts.gstatic.com/s/sourcesanspro/v10/ODelI1aHBYDBqgeIAH2zlBM0YzuT7MdOe03otPbuUS0.woff) format('woff');
  }
  @font-face {
    font-family: 'Source Sans Pro';
    font-style: normal;
    font-weight: 700;
    src: local('Source Sans Pro Bold'), url(https://fonts.gstatic.com/s/sourcesanspro/v10/toadOcfmlt9b38dHJxOBGFkQc6VGVFSmCnC_l7QZG60.woff) format('woff');
  }
}
body, table, td, a { -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%; }
table, td { mso-table-rspace: 0pt; mso-table-lspace: 0pt; }
img { -ms-interpolation-mode: bicubic; height: auto; line-height: 100%; border: 0; outline: none; text-decoration: none; }
body { width: 100% !important; height: 100% !important; padding: 0 !important; margin: 0 !important; }
table { border-collapse: collapse !important; }
a { color: #1a82e2; }
</style>
</head>
<body style="background-color:#e9ecef; margin:0; padding:0;">

  <div style="display:none; max-width:0; max-height:0; overflow:hidden; font-size:1px; line-height:1px; color:#fff; opacity:0;">
    EX-SGHS Event Registration Confirmed - {{ $data1['event_title'] }}
  </div>

  <table border="0" cellpadding="0" cellspacing="0" width="100%">

    <!-- LOGO -->
    <tr>
      <td align="center" bgcolor="#e9ecef" style="padding:32px 16px 16px;">
        <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width:600px;">
          <tr>
            <td align="center">
              <img src="https://ex-students-sghs.org/Uploads/Banner/1704208549.png"
                   alt="EX-SGHS" border="0" width="180"
                   style="display:block; width:180px; max-width:180px;" />
              <p style="margin:8px 0 0; font-family:'Source Sans Pro',Helvetica,Arial,sans-serif; font-size:13px; color:#6b7280;">
                Ex-Students' Association of Satkhira Govt. High School
              </p>
            </td>
          </tr>
        </table>
      </td>
    </tr>

    <!-- HEADER BAND -->
    <tr>
      <td align="center" bgcolor="#e9ecef">
        <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width:600px;">
          <tr>
            <td bgcolor="#059669" style="padding:24px 32px; border-radius:8px 8px 0 0;">
              <h1 style="margin:0; font-family:'Source Sans Pro',Helvetica,Arial,sans-serif; font-size:24px; font-weight:700; color:#ffffff; letter-spacing:-0.5px;">
                🎉 Event Registration Confirmed!
              </h1>
              <p style="margin:6px 0 0; font-family:'Source Sans Pro',Helvetica,Arial,sans-serif; font-size:15px; color:#d1fae5;">
                {{ $data1['event_title'] }}
              </p>
            </td>
          </tr>
        </table>
      </td>
    </tr>

    <!-- BODY -->
    <tr>
      <td align="center" bgcolor="#e9ecef">
        <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width:600px;">
          <tr>
            <td bgcolor="#ffffff" style="padding:32px; font-family:'Source Sans Pro',Helvetica,Arial,sans-serif; font-size:16px; line-height:24px; color:#374151;">
              <p style="margin:0 0 20px;">প্রিয় {{ $data1['name'] }},</p>
              <p style="margin:0 0 20px;">আপনার ইভেন্ট রেজিস্ট্রেশন সফলভাবে সম্পন্ন হয়েছে। নিচে আপনার টোকেন ও বিস্তারিত তথ্য দেওয়া হলো:</p>

              <!-- TOKEN HIGHLIGHT -->
              <table border="0" cellpadding="0" cellspacing="0" width="100%" style="margin:0 0 24px;">
                <tr>
                  <td align="center" style="padding:24px; background:#ecfdf5; border-radius:12px; border:2px dashed #10b981;">
                    <p style="margin:0 0 8px; font-family:'Source Sans Pro',Helvetica,Arial,sans-serif; font-size:14px; color:#059669; font-weight:600;">
                      আপনার টোকেন নম্বর
                    </p>
                    <p style="margin:0; font-family:'Source Sans Pro',Helvetica,Arial,sans-serif; font-size:32px; color:#047857; font-weight:700; letter-spacing:2px;">
                      {{ $data1['token'] }}
                    </p>
                  </td>
                </tr>
              </table>

              <!-- Details table -->
              <table border="0" cellpadding="0" cellspacing="0" width="100%" style="border:1px solid #e5e7eb; border-radius:8px; overflow:hidden; margin-bottom:24px;">
                <tr style="background-color:#f9fafb;">
                  <td colspan="2" style="padding:12px 16px; font-family:'Source Sans Pro',Helvetica,Arial,sans-serif; font-size:16px; color:#111827; font-weight:700; border-bottom:1px solid #e5e7eb;">
                    📋 Registration Details
                  </td>
                </tr>
                <tr>
                  <td style="padding:12px 16px; font-family:'Source Sans Pro',Helvetica,Arial,sans-serif; font-size:14px; color:#6b7280; width:45%; border-bottom:1px solid #e5e7eb;">
                    নাম / Name
                  </td>
                  <td style="padding:12px 16px; font-family:'Source Sans Pro',Helvetica,Arial,sans-serif; font-size:14px; color:#111827; font-weight:600; border-bottom:1px solid #e5e7eb;">
                    {{ $data1['name'] }}
                  </td>
                </tr>
                <tr style="background-color:#f9fafb;">
                  <td style="padding:12px 16px; font-family:'Source Sans Pro',Helvetica,Arial,sans-serif; font-size:14px; color:#6b7280; border-bottom:1px solid #e5e7eb;">
                    মেম্বার আইডি / Member ID
                  </td>
                  <td style="padding:12px 16px; font-family:'Source Sans Pro',Helvetica,Arial,sans-serif; font-size:14px; color:#111827; font-weight:600; border-bottom:1px solid #e5e7eb;">
                    {{ $data1['user_id'] }}
                  </td>
                </tr>
                <tr>
                  <td style="padding:12px 16px; font-family:'Source Sans Pro',Helvetica,Arial,sans-serif; font-size:14px; color:#6b7280; border-bottom:1px solid #e5e7eb;">
                    মোবাইল / Phone
                  </td>
                  <td style="padding:12px 16px; font-family:'Source Sans Pro',Helvetica,Arial,sans-serif; font-size:14px; color:#111827; font-weight:600; border-bottom:1px solid #e5e7eb;">
                    {{ $data1['phone'] }}
                  </td>
                </tr>
                <tr style="background-color:#f9fafb;">
                  <td style="padding:12px 16px; font-family:'Source Sans Pro',Helvetica,Arial,sans-serif; font-size:14px; color:#6b7280; border-bottom:1px solid #e5e7eb;">
                    ব্যাচ / Batch
                  </td>
                  <td style="padding:12px 16px; font-family:'Source Sans Pro',Helvetica,Arial,sans-serif; font-size:14px; color:#111827; font-weight:600; border-bottom:1px solid #e5e7eb;">
                    {{ $data1['batch'] }}
                  </td>
                </tr>
                <tr>
                  <td style="padding:12px 16px; font-family:'Source Sans Pro',Helvetica,Arial,sans-serif; font-size:14px; color:#6b7280; border-bottom:1px solid #e5e7eb;">
                    ইভেন্ট / Event
                  </td>
                  <td style="padding:12px 16px; font-family:'Source Sans Pro',Helvetica,Arial,sans-serif; font-size:14px; color:#111827; font-weight:600; border-bottom:1px solid #e5e7eb;">
                    {{ $data1['event_title'] }}
                  </td>
                </tr>
                @if(isset($data1['event_date']))
                <tr style="background-color:#f9fafb;">
                  <td style="padding:12px 16px; font-family:'Source Sans Pro',Helvetica,Arial,sans-serif; font-size:14px; color:#6b7280; border-bottom:1px solid #e5e7eb;">
                    তারিখ / Date
                  </td>
                  <td style="padding:12px 16px; font-family:'Source Sans Pro',Helvetica,Arial,sans-serif; font-size:14px; color:#111827; font-weight:600; border-bottom:1px solid #e5e7eb;">
                    {{ $data1['event_date'] }}
                  </td>
                </tr>
                @endif
                @if(isset($data1['event_place']))
                <tr>
                  <td style="padding:12px 16px; font-family:'Source Sans Pro',Helvetica,Arial,sans-serif; font-size:14px; color:#6b7280; border-bottom:1px solid #e5e7eb;">
                    স্থান / Place
                  </td>
                  <td style="padding:12px 16px; font-family:'Source Sans Pro',Helvetica,Arial,sans-serif; font-size:14px; color:#111827; font-weight:600; border-bottom:1px solid #e5e7eb;">
                    {{ $data1['event_place'] }}
                  </td>
                </tr>
                @endif
              </table>

              <!-- Invoice Details -->
              <table border="0" cellpadding="0" cellspacing="0" width="100%" style="border:1px solid #e5e7eb; border-radius:8px; overflow:hidden; margin-bottom:24px;">
                <tr style="background-color:#fef3c7;">
                  <td colspan="2" style="padding:12px 16px; font-family:'Source Sans Pro',Helvetica,Arial,sans-serif; font-size:16px; color:#92400e; font-weight:700; border-bottom:1px solid #fcd34d;">
                    💰 Payment Invoice
                  </td>
                </tr>
                <tr>
                  <td style="padding:12px 16px; font-family:'Source Sans Pro',Helvetica,Arial,sans-serif; font-size:14px; color:#6b7280; border-bottom:1px solid #e5e7eb;">
                    রেজিস্ট্রেশন ফি / Registration Fee
                  </td>
                  <td style="padding:12px 16px; font-family:'Source Sans Pro',Helvetica,Arial,sans-serif; font-size:14px; color:#111827; font-weight:600; border-bottom:1px solid #e5e7eb; text-align:right;">
                    ৳{{ number_format($data1['registration_fee'] ?? 0) }}
                  </td>
                </tr>
                @if(isset($data1['guest_count']) && $data1['guest_count'] > 0)
                <tr style="background-color:#f9fafb;">
                  <td style="padding:12px 16px; font-family:'Source Sans Pro',Helvetica,Arial,sans-serif; font-size:14px; color:#6b7280; border-bottom:1px solid #e5e7eb;">
                    গেস্ট ({{ $data1['guest_count'] }} জন × ৳{{ number_format($data1['guest_fee'] ?? 0) }})
                  </td>
                  <td style="padding:12px 16px; font-family:'Source Sans Pro',Helvetica,Arial,sans-serif; font-size:14px; color:#111827; font-weight:600; border-bottom:1px solid #e5e7eb; text-align:right;">
                    ৳{{ number_format(($data1['guest_count'] ?? 0) * ($data1['guest_fee'] ?? 0)) }}
                  </td>
                </tr>
                @endif
                @if(isset($data1['donation_amount']) && $data1['donation_amount'] > 0)
                <tr>
                  <td style="padding:12px 16px; font-family:'Source Sans Pro',Helvetica,Arial,sans-serif; font-size:14px; color:#6b7280; border-bottom:1px solid #e5e7eb;">
                    অনুদান / Donation
                  </td>
                  <td style="padding:12px 16px; font-family:'Source Sans Pro',Helvetica,Arial,sans-serif; font-size:14px; color:#111827; font-weight:600; border-bottom:1px solid #e5e7eb; text-align:right;">
                    ৳{{ number_format($data1['donation_amount']) }}
                  </td>
                </tr>
                @endif
                <tr style="background-color:#dcfce7;">
                  <td style="padding:16px; font-family:'Source Sans Pro',Helvetica,Arial,sans-serif; font-size:16px; color:#166534; font-weight:700;">
                    মোট / Total Paid
                  </td>
                  <td style="padding:16px; font-family:'Source Sans Pro',Helvetica,Arial,sans-serif; font-size:20px; color:#166534; font-weight:700; text-align:right;">
                    ৳{{ number_format($data1['total_amount'] ?? 0) }}
                  </td>
                </tr>
              </table>

              <p style="margin:0 0 16px; font-size:14px; color:#6b7280;">
                ইভেন্টে প্রবেশের সময় এই টোকেন দেখাতে হবে। টোকেন ডাউনলোড করতে নিচের বাটনে ক্লিক করুন:
              </p>

              <!-- View Token Button -->
              <table border="0" cellpadding="0" cellspacing="0" width="100%">
                <tr>
                  <td align="center">
                    <a href="https://ex-students-sghs.org/verify-registration" target="_blank" style="display:inline-block; padding:16px 32px; background:#059669; color:#ffffff; font-family:'Source Sans Pro',Helvetica,Arial,sans-serif; font-size:16px; font-weight:700; text-decoration:none; border-radius:8px;">
                      টোকেন দেখুন / View Token
                    </a>
                  </td>
                </tr>
              </table>

            </td>
          </tr>
        </table>
      </td>
    </tr>

    <!-- FOOTER -->
    <tr>
      <td align="center" bgcolor="#e9ecef" style="padding:24px;">
        <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width:600px;">
          <tr>
            <td align="center" style="padding:16px; font-family:'Source Sans Pro',Helvetica,Arial,sans-serif; font-size:12px; color:#6b7280;">
              <p style="margin:0 0 8px;">
                <strong>Ex-Students' Association of Satkhira Govt. High School</strong>
              </p>
              <p style="margin:0 0 8px;">
                📞 01811480222 | ✉️ exstudents.sghs@gmail.com
              </p>
              <p style="margin:0;">
                <a href="https://ex-students-sghs.org" style="color:#059669;">ex-students-sghs.org</a>
              </p>
            </td>
          </tr>
        </table>
      </td>
    </tr>

  </table>
</body>
</html>
