<?php include_once __DIR__ . '/compliance/config.php'; $ickUrl = rtrim($ICK['site_url'], '/'); ?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Privacy Policy | Iconique by Dr. B.K. Garg</title>
    <meta name="description" content="How Iconique by Dr. B.K. Garg collects, uses, stores and protects your personal data under the Digital Personal Data Protection Act, 2023, and how you can exercise your rights.">
    <link rel="canonical" href="<?php echo $ickUrl; ?>/privacy-policy.php">
    <?php include 'header.php';?>
    <style>
      .ick-policy{max-width:900px;margin:40px auto 60px;padding:0 16px;font-family:Montserrat,Arial,sans-serif;color:#333;line-height:1.7;font-size:15px}
      .ick-policy h1{font-size:30px;margin-bottom:4px}
      .ick-policy h2{font-size:21px;margin:32px 0 10px;color:#111}
      .ick-policy h3{font-size:17px;margin:20px 0 8px;color:#111}
      .ick-policy ul{padding-left:22px}
      .ick-policy li{margin-bottom:6px}
      .ick-policy table{width:100%;border-collapse:collapse;margin:10px 0 16px;font-size:14px}
      .ick-policy th,.ick-policy td{border:1px solid #ddd;padding:8px 10px;vertical-align:top;text-align:left}
      .ick-policy th{background:#f5f1e8}
      .ick-policy .ick-meta{color:#777;font-size:13.5px}
      .ick-policy .ick-box{background:#faf7f0;border-left:4px solid #d1ad6c;padding:12px 16px;margin:16px 0}
      .ick-policy button.ick-link{background:none;border:0;padding:0;color:#8a6a2c;text-decoration:underline;font:inherit;cursor:pointer}
    </style>
  </head>
  <body>
    <div class="cover-container d-flex mx-auto flex-column">
      <?php include 'nav.php'; ?>
      <main class="ick-policy">
        <h1>Privacy Policy</h1>
        <p class="ick-meta">Last updated: <?php echo htmlspecialchars($ICK['policy_updated']); ?></p>

        <div class="ick-box">
          <strong>In short:</strong> we collect only the details you choose to give us (such as your name, phone number, email and the treatment you are interested in) so that we can reply to you and arrange your consultation. We ask for your consent before we collect them, we do not sell your data, and you can ask us to see, correct or delete it, or withdraw your consent, at any time.
        </div>

        <h2>1. Who we are</h2>
        <p><?php echo htmlspecialchars($ICK['clinic_name']); ?> ("we", "us", "our") is a plastic, cosmetic and hair-restoration practice led by <?php echo htmlspecialchars($ICK['doctor_name']); ?>. For the purposes of the Digital Personal Data Protection Act, 2023 ("DPDP Act") and the Digital Personal Data Protection Rules, 2025, we are the <strong>Data Fiduciary</strong> for personal data collected through this website (<?php echo htmlspecialchars(preg_replace('#^https?://#', '', $ickUrl)); ?>), its landing pages and its forms.</p>
        <p>Clinic addresses:</p>
        <ul><?php foreach ($ICK['addresses'] as $a) { echo '<li>' . htmlspecialchars($a) . '</li>'; } ?></ul>

        <h2>2. Personal data we collect</h2>
        <table>
          <tr><th>Category</th><th>Examples</th><th>When</th></tr>
          <tr><td>Identity and contact details</td><td>Name, mobile / WhatsApp number, email address</td><td>When you submit an enquiry, call-back, appointment or online-consultation form, or contact us by phone, WhatsApp or chat</td></tr>
          <tr><td>Health-related information you share</td><td>The procedure or concern you are enquiring about, your message, and any photographs or reports you choose to send us</td><td>Only if you provide it in a form, message, chat or consultation</td></tr>
          <tr><td>Appointment details</td><td>Preferred clinic, date and time slot, booking ID</td><td>When you book an appointment or online consultation</td></tr>
          <tr><td>Payment confirmation</td><td>Transaction reference for online-consultation fees</td><td>When you pay by UPI / payment app. We do not receive or store your card or bank credentials.</td></tr>
          <tr><td>Chat conversations</td><td>Messages and contact details typed into the live-chat window</td><td>Only if you allow live-chat cookies and start a chat</td></tr>
          <tr><td>Technical and usage data</td><td>Pages visited, device and browser type, approximate location, cookie identifiers</td><td>Only for the optional cookie categories you allow (see section 10)</td></tr>
        </table>
        <p>Please share only the information needed for your enquiry. Detailed medical history is best discussed during your consultation.</p>

        <h2>3. Why we use your personal data</h2>
        <ul>
          <li>To respond to your enquiry or call-back request and answer your questions.</li>
          <li>To schedule, confirm, reschedule or remind you about appointments and online consultations.</li>
          <li>To provide consultation and treatment, and to maintain the medical records we are required to keep.</li>
          <li>To process online-consultation payments and keep accounting records required by law.</li>
          <li>With your separate consent only: to understand how our website is used (analytics) and to measure our advertising (marketing cookies).</li>
        </ul>
        <p>We will not use your data for any purpose that is not compatible with the purpose for which you gave it, and we will not send you promotional messages unless you have separately agreed to receive them.</p>

        <h2>4. Our legal basis: your consent</h2>
        <p>We process your personal data on the basis of your <strong>consent</strong> (Section 6 of the DPDP Act), which you give by ticking the consent box on our forms or by choosing your cookie preferences. Your consent is free, specific, informed and limited to the purposes described here. In limited cases the law permits processing without consent, for example to respond to a medical emergency, to comply with a law or court order, or to meet our legal obligations to keep medical and financial records (Section 7 of the DPDP Act).</p>
        <h3>Withdrawing consent</h3>
        <p>You may withdraw your consent at any time, as easily as you gave it: email or call us using the details in section 12, or change your choices through <button type="button" class="ick-link" data-ick-open-cookies>Cookie Settings</button>. Withdrawal does not affect processing already carried out, and we may still keep records we are legally required to keep. If you withdraw consent we may be unable to respond to your enquiry or provide a service that depends on it.</p>

        <h2>5. Who we share your data with</h2>
        <p>We do <strong>not</strong> sell or rent your personal data. We share it only with service providers (Data Processors) that help us run the website and the clinic, under contracts that require them to protect it and use it only on our instructions:</p>
        <ul>
          <li><strong>Website hosting and email</strong> providers, which store website data and deliver enquiry notification emails to the clinic.</li>
          <li><strong>Google</strong> (Google Workspace / Sheets for recording enquiries; Google Analytics, Google Tag Manager and Google Ads only if you allow those cookies).</li>
          <li><strong>Our patient-enquiry management (CRM) provider</strong>, which helps our team track and respond to enquiries.</li>
          <li><strong>Meta Platforms</strong> (Facebook / Instagram Pixel) only if you allow marketing cookies, and <strong>WhatsApp</strong> if you choose to contact us there.</li>
          <li><strong>tawk.to</strong> live chat, only if you allow live-chat cookies.</li>
          <li><strong>Payment service providers</strong> for online-consultation payments.</li>
        </ul>
        <p>We may also disclose personal data where required by law, to a court or government authority, or to protect the rights, safety or property of our patients, staff or the public.</p>

        <h2>6. Transfers outside India</h2>
        <p>Some of our service providers (for example Google, Meta and tawk.to) may store or process data on servers outside India. Such transfers take place only as permitted under Section 16 of the DPDP Act and any restrictions notified by the Government of India.</p>

        <h2>7. How long we keep your data</h2>
        <ul>
          <li><strong>Enquiries that do not lead to a consultation:</strong> kept for up to 12 months from our last interaction, then deleted, unless you ask us to delete them sooner.</li>
          <li><strong>Patient and consultation records:</strong> kept for the period required by medical-records rules and other applicable laws (at least three years from the date of the last consultation under the Indian Medical Council (Professional Conduct, Etiquette and Ethics) Regulations, and longer where another law requires).</li>
          <li><strong>Financial records:</strong> kept for the period required by tax and accounting laws.</li>
          <li><strong>Cookie choices:</strong> your consent record is kept for 6 months, after which we ask again.</li>
        </ul>
        <p>When data is no longer needed for its purpose or legally required, we erase it and ask our processors to do the same.</p>

        <h2>8. How we protect your data</h2>
        <p>We use reasonable security safeguards appropriate to the sensitivity of health-related information, including encrypted (HTTPS) connections, access restricted to staff who need the data, password-protected accounts and contractual obligations on our processors. If a personal data breach occurs, we will inform affected individuals and the Data Protection Board of India as required by the DPDP Act and Rules.</p>

        <h2>9. Your rights</h2>
        <p>Under the DPDP Act you have the right to:</p>
        <ul>
          <li><strong>Access</strong> a summary of the personal data we hold about you, how we have processed it, and with whom it has been shared (Section 11).</li>
          <li><strong>Correction, completion, updating and erasure</strong> of your personal data, subject to records we are legally required to keep (Section 12).</li>
          <li><strong>Grievance redressal</strong> by contacting us using the details below (Section 13).</li>
          <li><strong>Nominate</strong> another person to exercise these rights on your behalf in the event of your death or incapacity (Section 14).</li>
          <li><strong>Withdraw consent</strong> at any time (see section 4).</li>
        </ul>
        <p>To exercise any right, contact us using section 12. We may need to verify your identity before acting on a request. We will respond as soon as possible and in any case within the time limit set by the DPDP Rules (currently 90 days). You also have a duty not to provide false information or file frivolous complaints (Section 15).</p>

        <h2>10. Cookies and similar technologies</h2>
        <p id="cookies">Cookies are small files stored on your device. We use strictly necessary cookies to run the website. All other cookies are <strong>off by default</strong> and are set only if you choose to allow them in our cookie banner. You can change or withdraw your choice at any time from <button type="button" class="ick-link" data-ick-open-cookies>Cookie Settings</button> (also linked in every page footer).</p>
        <table>
          <tr><th>Category</th><th>Provider / cookies</th><th>Purpose</th><th>Default</th></tr>
          <tr><td>Strictly necessary</td><td>This website: <code>ick_consent</code></td><td>Remembers your cookie choices (6 months)</td><td>Always on</td></tr>
          <tr><td>Analytics</td><td>Google Analytics / Tag Manager: <code>_ga</code>, <code>_ga_*</code>, <code>_gid</code></td><td>Counts visits and shows how pages are used, so we can improve the site</td><td>Off</td></tr>
          <tr><td>Marketing</td><td>Google Ads: <code>_gcl_*</code>; Meta Pixel: <code>_fbp</code>, <code>_fbc</code></td><td>Measures whether our adverts lead to enquiries and lets these platforms personalise ads</td><td>Off</td></tr>
          <tr><td>Live chat</td><td>tawk.to: <code>TawkConnectionTime</code>, <code>twk_*</code>, <code>__tawkuuid</code></td><td>Runs the live-chat window and keeps your conversation connected</td><td>Off</td></tr>
        </table>
        <p>Embedded YouTube videos are loaded in privacy-enhanced mode (youtube-nocookie.com), and embedded Google Maps are subject to Google's own privacy policy. You can also block or delete cookies through your browser settings.</p>

        <h2>11. Children</h2>
        <p>Our website is not intended for children. We do not knowingly collect personal data of anyone under 18 without verifiable consent from a parent or lawful guardian, as required by Section 9 of the DPDP Act. Enquiries about treatment for a minor must be made by the parent or lawful guardian. We do not track the behaviour of children or target advertising at them.</p>

        <h2>12. Contact us and grievance redressal</h2>
        <p>For any question, request or complaint about your personal data, please contact:</p>
        <ul>
          <?php if ($ICK['grievance_name'] !== '') { echo '<li><strong>Contact person:</strong> ' . htmlspecialchars($ICK['grievance_name']) . '</li>'; } ?>
          <?php if ($ICK['grievance_email'] !== '') { echo '<li><strong>Email:</strong> <a href="mailto:' . htmlspecialchars($ICK['grievance_email']) . '">' . htmlspecialchars($ICK['grievance_email']) . '</a></li>'; } ?>
          <li><strong>Phone:</strong> <a href="tel:<?php echo preg_replace('/[^0-9+]/', '', $ICK['phone']); ?>"><?php echo htmlspecialchars($ICK['phone']); ?></a></li>
          <li><strong>Post:</strong> <?php echo htmlspecialchars($ICK['clinic_name'] . ', ' . $ICK['addresses'][0]); ?></li>
        </ul>
        <p>If you are not satisfied with our response, you may file a complaint with the <strong>Data Protection Board of India</strong> after first contacting us.</p>

        <h2>13. Changes to this policy</h2>
        <p>We may update this policy from time to time. The "Last updated" date above shows when it was last changed. If we make a significant change to how we use your personal data, we will ask for your consent again where required.</p>
      </main>
    </div>
    <?php include 'footer.php';?>
  </body>
</html>
