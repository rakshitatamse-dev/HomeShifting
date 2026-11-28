<?php
session_start();
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Terms and Conditions - Manzill</title>
      <link rel="stylesheet" href="css/terms.css">
</head>
<body>
  <div class="container">
    <h1>Terms and Conditions</h1>
    <p><strong>Effective Date:</strong> [Insert Date]</p>

    <p>Welcome to <strong>Manzill</strong>, your trusted home shifting service. By accessing or using our website, mobile application, or services (collectively, the “Service”), you agree to be bound by these Terms and Conditions (“Terms”). If you do not agree with these Terms, please do not use our services.</p>

    <h2>1. Eligibility</h2>
    <p>You must be at least 18 years old to create an account and use <strong>Manzill</strong>. By registering, you confirm that the information provided is accurate and that you are legally capable of entering into binding agreements.</p>

    <h2>2. User Account</h2>
    <ul>
      <li>You are responsible for maintaining the confidentiality of your account credentials.</li>
      <li>You agree to provide accurate, current, and complete information during registration.</li>
      <li>Any unauthorized use of your account must be reported to us immediately.</li>
    </ul>

    <h2>3. Services Offered</h2>
    <p><strong>Manzill</strong> provides home relocation and shifting services through a centralized system managed by the admin. Users can:</p>
    <ul>
      <li>Browse available services</li>
      <li>Book a home shifting service</li>
      <li>Receive booking confirmation from the admin</li>
      <li>Provide feedback and ratings after service completion</li>
    </ul>
    <p>All vehicle assignments and scheduling are handled by the <strong>Manzill</strong> admin team.</p>

    <h2>4. Booking Process</h2>
    <ul>
      <li>Users can request a service booking by filling out the required form.</li>
      <li>All bookings are subject to admin approval and availability.</li>
      <li>Cancellation or changes to bookings must be communicated in advance.</li>
    </ul>

    <h2>5. Responsibilities and Conduct</h2>
    <p>By using <strong>Manzill</strong>, you agree to:</p>
    <ul>
      <li>Use the platform only for lawful purposes</li>
      <li>Not attempt to interfere with the operation or security of the system</li>
      <li>Not misrepresent any information while registering or booking</li>
    </ul>
    <p>We reserve the right to suspend or terminate your account if you violate these rules.</p>

    <h2>6. Admin Rights</h2>
    <p>The <strong>Manzill</strong> admin has full authority over:</p>
    <ul>
      <li>Managing bookings</li>
      <li>Assigning transport and services</li>
      <li>Approving or rejecting user requests</li>
      <li>Handling service-related issues or complaints</li>
    </ul>
    <p>Users are expected to cooperate respectfully with the admin decisions.</p>

    <h2>7. Feedback and Reviews</h2>
    <ul>
      <li>Users are encouraged to provide honest feedback after a completed service.</li>
      <li>Reviews must not contain offensive, abusive, or misleading content.</li>
      <li><strong>Manzill</strong> reserves the right to remove or edit reviews that violate our content policies.</li>
    </ul>

    <h2>8. Data Privacy</h2>
    <p>We are committed to protecting your personal information. Please review our <a href="#">Privacy Policy</a> to understand how your data is collected, used, and stored.</p>

    <h2>9. Limitation of Liability</h2>
    <ul>
      <li><strong>Manzill</strong> shall not be held responsible for any delay or failure in service caused by external factors (e.g., weather, traffic, government restrictions).</li>
      <li>Damages caused due to incorrect information provided by users.</li>
      <li>Unauthorized access to user accounts due to weak passwords or negligence.</li>
    </ul>
    <p>To the maximum extent permitted by law, our liability is limited to service-level resolutions only.</p>

    <h2>10. Changes to Terms</h2>
    <p>We may update these Terms from time to time. All changes will be posted on this page, and continued use of <strong>Manzill</strong> after such updates implies acceptance.</p>

    <h2>11. Contact Us</h2>
    <div class="contact-info">
      <p>If you have any questions or concerns about these Terms, please contact us at:</p>
      <p>📧 <a href="mailto:support@manzill.com">support@manzill.com</a></p>
      <p>📞 [Insert Contact Number]</p>
    </div>
  </div>
</body>
</html>
