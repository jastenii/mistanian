 <!DOCTYPE html>
  <html lang="en">

  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Jasteninai CV</title>
    <link rel="stylesheet" href="style.css" />
  </head>

  <body>

    <video class="bg-video" autoplay muted loop playsinline>
      <source src="ess.mp4" type="video/mp4" />
    </video>

    <aside class="side-panel">
      <div class="brand">
        <div class="brand-label">CLOSE YOUR EYES AND MAKE A WISH</div>
      </div>

      <div class="side-steps">
        <div class="step active">
          <div class="step-dot"></div>
          <div class="step-label">Fill in details</div>
        </div>
        <div class="step">
          <div class="step-dot"></div>
          <div class="step-label">Preview CV</div>
        </div>
        <div class="step">
          <div class="step-dot"></div>
          <div class="step-label">Download / Share</div>
        </div>
      </div>

      <div class="side-footer">
        
      </div>
    </aside>

    <div class="main">
      <div class="top-bar">
        <h1>
          <div class="top-bar-title">Curriculum Vitae Form</div>
        </h1>
        <div class="top-bar-tag">Step 1 of 1</div>
      </div>

      <div class="form-body">
        <div class="form-header">
          <h2>JASTENI<br><span>CV</span></h2>
        </div>

        <form action="mista.php" method="POST" enctype="multipart/form-data">

          <div class="form-section-label"><span>Personal</span></div>
          <div class="grid">
            <div class="field">
              <label for="name">Name</label>
              <input type="text" id="name" name="name" placeholder="e.g. Mista Vi Britannia" required />
            </div>
            <div class="field">
              <label for="position">Position</label>
              <input type="text" id="position" name="position" placeholder="e.g. Web Developer" />
            </div>
            <div class="field">
              <label for="phone">Phone</label>
              <input type="tel" id="phone" name="phone" placeholder="e.g. +63 912 345 6789" />
            </div>
            <div class="field">
              <label for="email">Email</label>
              <input type="email" id="email" name="email" placeholder="e.g. killer_pro214x@email.com" />
            </div>
            <div class="field">
              <label for="location">Location</label>
              <input type="text" id="location" name="location" placeholder="e.g. Hiroshima, Japan" />
            </div>
            <div class="field">
              <label for="profile">Profile / Summary</label>
              <input type="text" id="profile" name="profile" placeholder="Brief personal statement" />
            </div>
          </div>

          <div class="form-section-label"><span>Background</span></div>
          <div class="grid">
            <div class="field">
              <label for="skills">Skills</label>
              <input type="text" id="skills" name="skills" placeholder="e.g. PHP, CSS, MySQL…" />
            </div>
            <div class="field">
              <label for="languages">Languages</label>
              <input type="text" id="languages" name="languages" placeholder="e.g. Filipino, English" />
            </div>
            <div class="field">
              <label for="experience">Work Experience</label>
              <input type="text" id="experience" name="experience" placeholder="Company — Role (Year)" />
            </div>
            <div class="field">
              <label for="education">Education</label>
              <input type="text" id="education" name="education" placeholder="Degree — School (Year)" />
            </div>
            <div class="field">
              <label for="hobbies">Hobbies</label>
              <input type="text" id="hobbies" name="hobbies" placeholder="e.g. Photography, Coding…" />
            </div>
          </div>

          <div class="form-section-label"><span>Photo</span></div>
          <div class="file-upload">
            <input type="file" id="photo" name="photo" accept="image/*"
              onchange="document.getElementById('file-chosen').textContent = this.files[0] ? '✓ ' + this.files[0].name : ''" />
            <div class="file-upload-face">
              <div class="file-icon">📷</div>
              <div>
                <div class="file-text-main">Select an image to upload</div>
              </div>
            </div>
          </div>
          <div id="file-chosen"></div>

          <div class="submit-row">
            <button type="submit">Generate CV</button>

          </div>
        </form>
      </div>
    </div>
  </body>
  </html>