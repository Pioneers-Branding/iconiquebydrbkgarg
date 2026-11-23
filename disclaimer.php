<?php include_once __DIR__ . '/compliance/config.php'; $ickUrl = rtrim($ICK['site_url'], '/'); ?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Medical Disclaimer | Iconique by Dr. B.K. Garg</title>
    <meta name="description" content="Medical, AI-generated content and website disclaimer for Iconique by Dr. B.K. Garg.">
    <link rel="canonical" href="<?php echo $ickUrl; ?>/disclaimer.php">
    <?php include 'header.php';?>
    <style>
      .ick-policy{max-width:900px;margin:40px auto 60px;padding:0 16px;font-family:Montserrat,Arial,sans-serif;color:#333;line-height:1.7;font-size:15px}
      .ick-policy h1{font-size:30px;margin-bottom:12px}
      .ick-policy h2{font-size:20px;margin:28px 0 10px;color:#111}
    </style>
  </head>
  <body>
    <div class="cover-container d-flex mx-auto flex-column">
      <?php include 'nav.php'; ?>
      <main class="ick-policy">
        <h1>Disclaimer</h1>

        <h2>Medical information</h2>
        <p>The content on this website, including text, graphics, images, videos and blog articles, is provided for general information and awareness only. It is not medical advice and is not a substitute for an in-person consultation, diagnosis or treatment by a qualified medical practitioner. Do not ignore professional medical advice or delay seeking it because of something you have read here. In a medical emergency, contact your nearest hospital or call 112 / 108 immediately.</p>

        <h2>Results vary</h2>
        <p>Every patient is different. The suitability, risks, recovery time and outcome of any procedure depend on individual factors and can only be assessed after a medical consultation. No particular result is promised or guaranteed. All surgical and non-surgical procedures carry risks, which your doctor will explain to you before you decide to go ahead.</p>

        <h2>AI-generated content</h2>
        <p>Certain images, illustrations, or textual content on this website may be generated or assisted by artificial intelligence (AI). Such content is intended for informational and illustrative purposes only. AI-generated images do not depict actual patients or real treatment results, and AI-assisted text does not replace advice from a qualified doctor.</p>

        <h2>Costs</h2>
        <p>Any costs or price ranges mentioned on this website are indicative only and may change. The actual cost of treatment depends on your individual assessment and treatment plan, and is confirmed only after consultation.</p>

        <h2>Professional standards</h2>
        <p>This website is intended to provide factual information about the practice and the services it offers, in line with the ethical guidelines of the National Medical Commission (NMC). It does not intend to solicit patients, make comparative or superlative claims, or offer inducements of any kind.<?php if ($ICK['doctor_reg_no'] !== '') { echo ' ' . htmlspecialchars($ICK['doctor_name']) . ' &mdash; Registration No. ' . htmlspecialchars($ICK['doctor_reg_no']) . '.'; } ?></p>

        <h2>External links</h2>
        <p>Links to third-party websites are provided for convenience. We are not responsible for the content or privacy practices of those websites.</p>

        <h2>Your privacy</h2>
        <p>Read our <a href="<?php echo $ickUrl; ?>/privacy-policy.php">Privacy Policy</a> to learn how we handle personal data you share with us.</p>
      </main>
    </div>
    <?php include 'footer.php';?>
  </body>
</html>
