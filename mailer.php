<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require_once 'PHPMailer/src/Exception.php';
require_once 'PHPMailer/src/PHPMailer.php';
require_once 'PHPMailer/src/SMTP.php';

function sendWelcomeEmail($studentName, $studentEmail, $course)
{
    $mail = new PHPMailer(true);
    try {
        // SMTP Configuration — paste your Mailtrap credentials here
        $mail->isSMTP();
        $mail->Host = 'sandbox.smtp.mailtrap.io';
        $mail->SMTPAuth = true;
        $mail->Username = 'YOUR_MAILTRAP_USERNAME';
        $mail->Password = 'YOUR_MAILTRAP_PASSWORD';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 2525;

        // Sender and recipient
        $mail->setFrom('admin@sms.com', 'SMS Admin');
        $mail->addAddress($studentEmail, $studentName);

        // Email content
        $mail->isHTML(true);
        $mail->Subject = 'Welcome to Student Management System';
        $mail->Body = getWelcomeEmailTemplate(
            $studentName,
            $course
        );
        $mail->AltBody = "Hello $studentName, welcome to SMS! " .
            "You have been enrolled in $course.";

        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}

function sendDeleteEmail($studentName, $studentEmail, $course)
{
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'sandbox.smtp.mailtrap.io';
        $mail->SMTPAuth = true;
        $mail->Username = 'a99be594b60bb7';
        $mail->Password = 'be92615aa04b41';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 2525;

        $mail->setFrom('admin@sms.com', 'SMS Admin');
        $mail->addAddress($studentEmail, $studentName);

        $mail->isHTML(true);
        $mail->Subject = 'Your Student Record Has Been Removed';
        $mail->Body = getDeleteEmailTemplate(
            $studentName,
            $course
        );
        $mail->AltBody = "Hello $studentName, your record has been " .
            "removed from the system.";

        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}

function getWelcomeEmailTemplate($name, $course)
{
    return '
    <!DOCTYPE html>
    <html>
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    </head>
    <body style="margin:0;padding:0;background:#f0f4f8;
                 font-family:Arial,sans-serif;">

      <!-- WRAPPER -->
      <table width="100%" cellpadding="0" cellspacing="0"
             style="background:#f0f4f8;padding:32px 16px;">
        <tr>
          <td align="center">
            <table width="600" cellpadding="0" cellspacing="0"
                   style="max-width:600px;width:100%;">

              <!-- HEADER -->
              <tr>
                <td style="background:#1a56a0;border-radius:12px 12px 0 0;
                            padding:32px;text-align:center;">
                  <div style="font-size:40px;margin-bottom:8px;">🎓</div>
                  <h1 style="color:#ffffff;font-size:22px;margin:0;
                              font-weight:600;">
                    Welcome to SMS!
                  </h1>
                  <p style="color:#bfdbfe;font-size:14px;margin:8px 0 0;">
                    Student Management System
                  </p>
                </td>
              </tr>

              <!-- BODY -->
              <tr>
                <td style="background:#ffffff;padding:32px;">
                  <p style="font-size:15px;color:#374151;margin:0 0 16px;">
                    Dear <strong>' . htmlspecialchars($name) . '</strong>,
                  </p>
                  <p style="font-size:14px;color:#6b7280;
                             line-height:1.7;margin:0 0 24px;">
                    You have been successfully registered in the
                    Student Management System. Here are your
                    enrollment details:
                  </p>

                  <!-- DETAILS BOX -->
                  <table width="100%" cellpadding="0" cellspacing="0"
                         style="background:#f8fafc;border-radius:10px;
                                border:1px solid #e5e7eb;
                                margin-bottom:24px;">
                    <tr>
                      <td style="padding:16px 20px;">
                        <table width="100%">
                          <tr>
                            <td style="font-size:13px;color:#6b7280;
                                        padding:6px 0;width:40%;">
                              👤 Full Name
                            </td>
                            <td style="font-size:13px;color:#1a1a2e;
                                        font-weight:500;padding:6px 0;">
                              ' . htmlspecialchars($name) . '
                            </td>
                          </tr>
                          <tr>
                            <td style="font-size:13px;color:#6b7280;
                                        padding:6px 0;
                                        border-top:1px solid #e5e7eb;">
                              📚 Course
                            </td>
                            <td style="font-size:13px;color:#1a1a2e;
                                        font-weight:500;padding:6px 0;
                                        border-top:1px solid #e5e7eb;">
                              ' . htmlspecialchars($course) . '
                            </td>
                          </tr>
                          <tr>
                            <td style="font-size:13px;color:#6b7280;
                                        padding:6px 0;
                                        border-top:1px solid #e5e7eb;">
                              📅 Enrolled On
                            </td>
                            <td style="font-size:13px;color:#1a1a2e;
                                        font-weight:500;padding:6px 0;
                                        border-top:1px solid #e5e7eb;">
                              ' . date('F j, Y') . '
                            </td>
                          </tr>
                        </table>
                      </td>
                    </tr>
                  </table>

                  <!-- CTA -->
                  <p style="font-size:14px;color:#6b7280;
                             line-height:1.7;margin:0 0 24px;">
                    Your enrollment has been confirmed.
                    If you have any questions please contact
                    your administrator.
                  </p>

                  <div style="text-align:center;">
                    <span style="display:inline-block;
                                  background:#1a56a0;
                                  color:#ffffff;
                                  padding:12px 32px;
                                  border-radius:8px;
                                  font-size:14px;
                                  font-weight:500;">
                      ✅ Enrollment Confirmed
                    </span>
                  </div>
                </td>
              </tr>

              <!-- FOOTER -->
              <tr>
                <td style="background:#f8fafc;
                            border-radius:0 0 12px 12px;
                            border-top:1px solid #e5e7eb;
                            padding:20px 32px;text-align:center;">
                  <p style="font-size:12px;color:#9ca3af;margin:0;">
                    This is an automated message from
                    Student Management System.
                  </p>
                  <p style="font-size:12px;color:#9ca3af;margin:6px 0 0;">
                    © ' . date('Y') . ' SMS Admin
                  </p>
                </td>
              </tr>

            </table>
          </td>
        </tr>
      </table>

    </body>
    </html>';
}

function getDeleteEmailTemplate($name, $course)
{
    return '
    <!DOCTYPE html>
    <html>
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    </head>
    <body style="margin:0;padding:0;background:#f0f4f8;
                 font-family:Arial,sans-serif;">
      <table width="100%" cellpadding="0" cellspacing="0"
             style="background:#f0f4f8;padding:32px 16px;">
        <tr>
          <td align="center">
            <table width="600" cellpadding="0" cellspacing="0"
                   style="max-width:600px;width:100%;">

              <!-- HEADER -->
              <tr>
                <td style="background:#991b1b;
                            border-radius:12px 12px 0 0;
                            padding:32px;text-align:center;">
                  <div style="font-size:40px;margin-bottom:8px;">📋</div>
                  <h1 style="color:#ffffff;font-size:22px;
                              margin:0;font-weight:600;">
                    Record Removed
                  </h1>
                  <p style="color:#fecaca;font-size:14px;margin:8px 0 0;">
                    Student Management System
                  </p>
                </td>
              </tr>

              <!-- BODY -->
              <tr>
                <td style="background:#ffffff;padding:32px;">
                  <p style="font-size:15px;color:#374151;margin:0 0 16px;">
                    Dear <strong>' . htmlspecialchars($name) . '</strong>,
                  </p>
                  <p style="font-size:14px;color:#6b7280;
                             line-height:1.7;margin:0 0 24px;">
                    Your student record has been removed from the
                    Student Management System on
                    <strong>' . date('F j, Y') . '</strong>.
                  </p>

                  <table width="100%" cellpadding="0" cellspacing="0"
                         style="background:#fef2f2;border-radius:10px;
                                border:1px solid #fecaca;
                                margin-bottom:24px;">
                    <tr>
                      <td style="padding:16px 20px;">
                        <table width="100%">
                          <tr>
                            <td style="font-size:13px;color:#991b1b;
                                        padding:6px 0;width:40%;">
                              👤 Name
                            </td>
                            <td style="font-size:13px;color:#1a1a2e;
                                        font-weight:500;padding:6px 0;">
                              ' . htmlspecialchars($name) . '
                            </td>
                          </tr>
                          <tr>
                            <td style="font-size:13px;color:#991b1b;
                                        padding:6px 0;
                                        border-top:1px solid #fecaca;">
                              📚 Course
                            </td>
                            <td style="font-size:13px;color:#1a1a2e;
                                        font-weight:500;padding:6px 0;
                                        border-top:1px solid #fecaca;">
                              ' . htmlspecialchars($course) . '
                            </td>
                          </tr>
                        </table>
                      </td>
                    </tr>
                  </table>

                  <p style="font-size:14px;color:#6b7280;
                             line-height:1.7;margin:0;">
                    If you believe this was done in error,
                    please contact your administrator immediately.
                  </p>
                </td>
              </tr>

              <!-- FOOTER -->
              <tr>
                <td style="background:#f8fafc;
                            border-radius:0 0 12px 12px;
                            border-top:1px solid #e5e7eb;
                            padding:20px 32px;text-align:center;">
                  <p style="font-size:12px;color:#9ca3af;margin:0;">
                    This is an automated message from
                    Student Management System.
                  </p>
                  <p style="font-size:12px;color:#9ca3af;margin:6px 0 0;">
                    © ' . date('Y') . ' SMS Admin
                  </p>
                </td>
              </tr>

            </table>
          </td>
        </tr>
      </table>
    </body>
    </html>';
}
?>