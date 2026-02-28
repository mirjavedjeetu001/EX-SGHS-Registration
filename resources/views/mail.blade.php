<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta http-equiv="x-ua-compatible" content="ie=edge">
<title>EX-SGHS Registration Confirmation</title>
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
a[x-apple-data-detectors] { font-family: inherit !important; font-size: inherit !important; font-weight: inherit !important; line-height: inherit !important; color: inherit !important; text-decoration: none !important; }
div[style*="margin: 16px 0;"] { margin: 0 !important; }
body { width: 100% !important; height: 100% !important; padding: 0 !important; margin: 0 !important; }
table { border-collapse: collapse !important; }
a { color: #1a82e2; }
</style>
</head>
<body style="background-color:#e9ecef; margin:0; padding:0;">

  <div style="display:none; max-width:0; max-height:0; overflow:hidden; font-size:1px; line-height:1px; color:#fff; opacity:0;">
    EX-SGHS Membership Registration Confirmed
  </div>

  <table border="0" cellpadding="0" cellspacing="0" width="100%">

    <!-- LOGO -->
    <tr>
      <td align="center" bgcolor="#e9ecef" style="padding:32px 16px 16px;">
        <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width:600px;">
          <tr>
            <td align="center">
              <img src="https://ex-students-sghs.org/old_website/assets/uploads/media-uploader/logo-png1667227905.png"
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
            <td bgcolor="#1e40af" style="padding:24px 32px; border-radius:8px 8px 0 0;">
              <h1 style="margin:0; font-family:'Source Sans Pro',Helvetica,Arial,sans-serif; font-size:24px; font-weight:700; color:#ffffff; letter-spacing:-0.5px;">
                Registration Confirmed ✓
              </h1>
              <p style="margin:6px 0 0; font-family:'Source Sans Pro',Helvetica,Arial,sans-serif; font-size:15px; color:#bfdbfe;">
                Welcome to the EX-SGHS alumni network, {{ $data1['name'] }}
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
              <p style="margin:0 0 20px;">Your membership registration has been confirmed. Here are your details:</p>

              <!-- Details table -->
              <table border="0" cellpadding="0" cellspacing="0" width="100%" style="border:1px solid #e5e7eb; border-radius:8px; overflow:hidden;">
                <tr style="background-color:#f9fafb;">
                  <td style="padding:12px 16px; font-family:'Source Sans Pro',Helvetica,Arial,sans-serif; font-size:14px; color:#6b7280; width:45%; border-bottom:1px solid #e5e7eb;">
                    Member ID
                  </td>
                  <td style="padding:12px 16px; font-family:'Source Sans Pro',Helvetica,Arial,sans-serif; font-size:14px; color:#111827; font-weight:700; border-bottom:1px solid #e5e7eb;">
                    {{ $data1['UserId'] }}
                  </td>
                </tr>
                <tr>
                  <td style="padding:12px 16px; font-family:'Source Sans Pro',Helvetica,Arial,sans-serif; font-size:14px; color:#6b7280; border-bottom:1px solid #e5e7eb;">
                    User ID / Phone
                  </td>
                  <td style="padding:12px 16px; font-family:'Source Sans Pro',Helvetica,Arial,sans-serif; font-size:14px; color:#111827; font-weight:700; border-bottom:1px solid #e5e7eb;">
                    {{ $data1['number'] }}
                  </td>
                </tr>
                <tr style="background-color:#f9fafb;">
                  <td style="padding:12px 16px; font-family:'Source Sans Pro',Helvetica,Arial,sans-serif; font-size:14px; color:#6b7280; border-bottom:1px solid #e5e7eb;">
                    Password
                  </td>
                  <td style="padding:12px 16px; font-family:'Source Sans Pro',Helvetica,Arial,sans-serif; font-size:14px; color:#111827; font-weight:700; border-bottom:1px solid #e5e7eb;">
                    {{ $data1['password'] }}
                  </td>
                </tr>
                <tr>
                  <td style="padding:12px 16px; font-family:'Source Sans Pro',Helvetica,Arial,sans-serif; font-size:14px; color:#6b7280; border-bottom:1px solid #e5e7eb;">
                    Registration Amount
                  </td>
                  <td style="padding:12px 16px; font-family:'Source Sans Pro',Helvetica,Arial,sans-serif; font-size:14px; color:#059669; font-weight:700; border-bottom:1px solid #e5e7eb;">
                    ৳{{ $data1['Amount'] }}
                  </td>
                </tr>
                <tr style="background-color:#f9fafb;">
                  <td style="padding:12px 16px; font-family:'Source Sans Pro',Helvetica,Arial,sans-serif; font-size:14px; color:#6b7280;">
                    Donation
                  </td>
                  <td style="padding:12px 16px; font-family:'Source Sans Pro',Helvetica,Arial,sans-serif; font-size:14px; color:#111827; font-weight:700;">
                    ৳{{ $data1['Donation'] }}
                  </td>
                </tr>
              </table>

              <p style="margin:24px 0 8px; font-family:'Source Sans Pro',Helvetica,Arial,sans-serif; font-size:15px; color:#374151;">
                You can update your profile at any time by visiting:
              </p>
              <p style="margin:0;">
                <a href="https://reg.ex-students-sghs.org/Member-login"
                   style="color:#1d4ed8; font-weight:600; text-decoration:none;">
                  https://reg.ex-students-sghs.org/Member-login
                </a>
              </p>
            </td>
          </tr>

          <!-- Closing --}}
          <tr>
            <td bgcolor="#ffffff" style="padding:0 32px 32px; font-family:'Source Sans Pro',Helvetica,Arial,sans-serif; font-size:15px; color:#374151; border-bottom:3px solid #1e40af;">
              <p style="margin:0 0 4px; font-weight:700;">Best Wishes,</p>
              <p style="margin:0; color:#6b7280; font-size:14px;">Ex-Students' Association of Satkhira Govt. High School</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>

    <!-- FOOTER -->
    <tr>
      <td align="center" bgcolor="#e9ecef" style="padding:24px 16px 40px;">
        <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width:600px;">
          <tr>
            <td align="center" style="font-family:'Source Sans Pro',Helvetica,Arial,sans-serif; font-size:13px; color:#9ca3af; line-height:20px;">
              <p style="margin:0 0 6px;">Contact Us: 01811480222 &nbsp;|&nbsp; 01748959858</p>
              <p style="margin:0; font-size:12px;">© {{ date('Y') }} EX-SGHS. All rights reserved.</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>

  </table>
</body>
</html>
