<?php

header('Content-Type: text/html; charset=UTF-8');

$photoHTML = '';
if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
    $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $mime = mime_content_type($_FILES['photo']['tmp_name']);
    if (in_array($mime, $allowed) && $_FILES['photo']['size'] <= 5 * 1024 * 1024) {
        $imageData = base64_encode(file_get_contents($_FILES['photo']['tmp_name']));
        $photoHTML = '<img src="data:' . htmlspecialchars($mime) . ';base64,' . $imageData . '" alt="Profile Photo" />';
    }
}

function clean($val) {
    return htmlspecialchars(trim($val ?? ''), ENT_QUOTES, 'UTF-8');
}

$fullName  = clean($_POST['name']     ?? '');
$jobTitle  = clean($_POST['position'] ?? '');
$email     = clean($_POST['email']    ?? '');
$phone     = clean($_POST['phone']    ?? '');
$location  = clean($_POST['location'] ?? '');
$summary   = clean($_POST['profile']  ?? '');

$skillsRaw  = clean($_POST['skills']     ?? '');
$languages  = clean($_POST['languages']  ?? '');
$experience = clean($_POST['experience'] ?? '');
$education  = clean($_POST['education']  ?? '');
$hobbies    = clean($_POST['hobbies']    ?? '');

$skills = $skillsRaw ? array_filter(array_map('trim', explode(',', $skillsRaw))) : [];

$words    = preg_split('/\s+/', trim($fullName));
$initials = '';
foreach (array_slice($words, 0, 2) as $w) {
    $initials .= mb_strtoupper(mb_substr($w, 0, 1));
}
if (!$initials) $initials = '?';

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= $fullName ?: 'My CV' ?> — CV</title>
  <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500&display=swap" rel="stylesheet"/>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --ink:          #1a1a2e;
      --paper:        #faf8f4;
      --accent:       #f364bc;
      --muted:        #7a7066;
      --border:       #e0d9d0;
      --sidebar:      #1a1a2e;
      --sidebar-text: #f0ebe3;
    }

    body {
      background: var(--paper);
      color: var(--ink);
      font-family: 'DM Sans', sans-serif;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 40px 20px;

}

      body {
  padding: 40px 20px;
  background: #ccc; 
}

    .print-bar {
      width: 100%;
      max-width: 860px;
      margin-bottom: 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 10px;
    }

    .btn {
      padding: 9px 22px;
      border-radius: 6px;
      border: none;
      cursor: pointer;
      font-family: 'DM Sans', sans-serif;
      font-size: 13px;
      font-weight: 500;
      transition: all 0.2s;
      text-decoration: none;
      display: inline-block;
    }

  .btn-outline {
  background: hotpink;
  border: 1px solid hotpink;
  color: #fff;
}
.btn-outline:hover { 
  background: rgb(255, 20, 147);
  border-color: rgb(255, 20, 147); 
  color: #fff; 
}
    .btn-primary {
      background: var(--ink);
      color: #fff;
    }
    .btn-primary:hover { background: var(--accent); }

   .cv-card {
    width: 210mm;
    min-height: 297mm;
    max-width: 210mm;
    background: #fff;
    box-shadow: 0 8px 40px rgba(26,26,46,0.12);
    border-radius: 4px;
    display: grid;
    grid-template-columns: 260px 1fr;
    overflow: hidden;
    }

  .sidebar {
  background: var(--sidebar);
  color: var(--sidebar-text);
  padding: 40px 28px;
  min-height: 297mm;
}

    .photo-wrap {
      width: 180px;
      height: 180px;
      border-radius: 50%;
      overflow: hidden;
      border: 3px solid var(--accent);
      margin: 0 auto 20px;
      background: #2e2e4e;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 36px;
      font-family: 'DM Serif Display', serif;
      color: var(--sidebar-text);
    }

    .photo-wrap img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .sidebar h1 {
      font-family: 'DM Serif Display', serif;
      font-size: 30px;
      line-height: 1.2;
      text-align: center;
      margin-bottom: 4px;
    }

    .job-title {
      text-align: center;
      font-size: 20px;
      color: var(--accent);
      font-weight: 500;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      margin-bottom: 110px;
    }

    .sidebar-section { margin-bottom: 26px; }

   .sidebar-heading {
  font-size: 20px;
  font-weight: 500;
  letter-spacing: 0.15em;
  text-transform: uppercase;
  color: var(--accent);
  margin-bottom: 10px;
  padding: 6px 12px;
  border: 1px solid var(--accent);
  border-radius: 6px;
  background: rgba(255, 0, 150, 0.1);
}

    .contact-item {
      display: flex;
      align-items: flex-start;
      gap: 8px;
      margin-bottom: 9px;
      font-size: 13px;
      color: rgba(240,235,227,0.85);
      word-break: break-word;
    }

    .contact-item .icon { flex-shrink: 0; font-size: 13px; margin-top: 1px; }
    .contact-item a { color: inherit; text-decoration: none; }
    .contact-item a:hover { color: var(--accent); }

    .skill-pill {
      display: inline-block;
      background: rgba(200,82,42,0.18);
      color: #f0a080;
      border-radius: 20px;
      padding: 4px 11px;
      font-size: 12px;
      font-weight: 500;
      margin: 3px 3px 3px 0;
    }

    .plain-text {
      font-size: 13px;
      color: rgba(240,235,227,0.8);
      line-height: 1.65;
    }

    .main {
  padding: 44px 40px;
  min-height: 297mm;
  background: var(--paper);
}

    .section { margin-bottom: 34px; }

    .section-heading {
      font-family: 'DM Serif Display', serif;
      font-size: 30px;
      color: var(--ink);
      margin-bottom: 14px;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .section-heading::after {
      content: '';
      flex: 1;
      height: 1px;
      background: var(--border);
    }

    .summary-text {
      font-size: 14px;
      line-height: 1.75;
      color: #444;
      font-weight: 300;
    }

    .entry {
      margin-bottom: 16px;
      position: relative;
      padding-left: 16px;
    }

    .entry::before {
      content: '';
      position: absolute;
      left: 0;
      top: 6px;
      width: 6px;
      height: 6px;
      border-radius: 50%;
      background: var(--accent);
    }

    .entry-text {
      font-size: 14px;
      color: #444;
      line-height: 1.65;
      font-weight: 300;
    }

    .cv-card {
  width: 210mm;
  min-height: 297mm;
  max-width: 210mm;
  background: #fff;
  box-shadow: 0 0 15px rgba(255, 105, 180, 0.7),
              0 0 40px rgba(255, 105, 180, 0.4),
              0 0 80px rgba(255, 105, 180, 0.2);
  border-radius: 4px;
  display: grid;
  grid-template-columns: 260px 1fr;
  overflow: hidden;

  box-shadow: 0 0 15px rgba(255, 0, 150, 0.7),
            0 0 40px rgba(255, 0, 150, 0.4),
            0 0 80px rgba(255, 0, 150, 0.2);
}

    .bgg-video {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
  z-index: -1;
}

    @media print {
      body { padding: 0; background: white; }
      .print-bar { display: none; }
      .cv-card { box-shadow: none; }
    }

    @media (max-width: 640px) {
      .cv-card { grid-template-columns: 1fr; }
      .sidebar { padding: 32px 24px; }
      .main { padding: 32px 24px; }
    }
  </style>
</head>
<body>

<body>

  <video class="bgg-video" autoplay muted loop playsinline>
    <source src="yuno.mp4" type="video/mp4" />
  </video>

<div class="print-bar">
  <a href="index.php" class="btn btn-outline">← Back to Form</a>
  <button class="btn btn-primary" onclick="window.print()">Print / Save PDF</button>
</div>

<div class="cv-card">

  <aside class="sidebar">

    <div class="photo-wrap">
      <?php if ($photoHTML): ?>
        <?= $photoHTML ?>
      <?php else: ?>
        <?= $initials ?>
      <?php endif; ?>
    </div>

    <h1><?= $fullName ?: 'Your Name' ?></h1>
    <?php if ($jobTitle): ?>
      <div class="job-title"><?= $jobTitle ?></div>
    <?php endif; ?>

    <div class="sidebar-section">
      <div class="sidebar-heading">Contact</div>
      <?php if ($email): ?>
        <div class="contact-item">
          <span class="icon">✉</span>
          <a href="mailto:<?= $email ?>"><?= $email ?></a>
        </div>
      <?php endif; ?>
      <?php if ($phone): ?>
        <div class="contact-item"><span class="icon">📞</span><?= $phone ?></div>
      <?php endif; ?>
      <?php if ($location): ?>
        <div class="contact-item"><span class="icon">📍</span><?= $location ?></div>
      <?php endif; ?>
    </div>

    <?php if ($skills): ?>
    <div class="sidebar-section">
      <div class="sidebar-heading">Skills</div>
      <?php foreach ($skills as $skill): ?>
        <span class="skill-pill"><?= clean($skill) ?></span>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php if ($languages): ?>
    <div class="sidebar-section">
      <div class="sidebar-heading">Languages</div>
      <p class="plain-text"><?= $languages ?></p>
    </div>
    <?php endif; ?>

    <?php if ($hobbies): ?>
    <div class="sidebar-section">
      <div class="sidebar-heading">Hobbies</div>
      <p class="plain-text"><?= $hobbies ?></p>
    </div>
    <?php endif; ?>

  </aside>

  <main class="main">

    <?php if ($summary): ?>
    <div class="section">
      <div class="section-heading">About</div>
      <p class="summary-text"><?= nl2br($summary) ?></p>
    </div>
    <?php endif; ?>

    <?php if ($experience): ?>
    <div class="section">
      <div class="section-heading">Experience</div>
      <?php foreach (array_filter(array_map('trim', explode(',', $experience))) as $item): ?>
        <div class="entry">
          <div class="entry-text"><?= clean($item) ?></div>
        </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php if ($education): ?>
    <div class="section">
      <div class="section-heading">Education</div>
      <?php foreach (array_filter(array_map('trim', explode(',', $education))) as $item): ?>
        <div class="entry">
          <div class="entry-text"><?= clean($item) ?></div>
        </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

  </main>
</div>

</body>
</html>
