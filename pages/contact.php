<section class="page-intro contact-intro">
  <p class="eyebrow">CONTACT</p>
  <h1>Let's make software<br><span>work better.</span></h1>
  <p class="lead">Interested in discussing QA leadership, software quality, testing strategy, or engineering opportunities? I'd be happy to connect.</p>
</section>

<section class="contact-editorial editorial-rule">
  <div class="contact-details">
    <p class="eyebrow">01 / START A CONVERSATION</p>
    <h2>Let's connect.</h2>
    <p>Open to meaningful conversations about quality and technology.</p>
    <div class="contact-links">
      <a href="mailto:anisaalmahfudi@gmail.com">
        <span class="contact-brand-icon contact-brand-icon-email" aria-hidden="true"><i data-lucide="mail"></i></span>
        <span class="contact-link-content"><span class="contact-link-label">EMAIL</span><span>anisaalmahfudi@gmail.com ↗</span></span>
      </a>
      <a href="https://www.linkedin.com/in/anisa-almahfudi/" target="_blank" rel="noopener noreferrer">
        <span class="contact-brand-icon contact-brand-icon-linkedin" aria-hidden="true"><b>in</b></span>
        <span class="contact-link-content"><span class="contact-link-label">LINKEDIN</span><span>Connect on LinkedIn ↗</span></span>
      </a>
      <a href="https://wa.me/6285174267163" target="_blank" rel="noopener noreferrer">
        <span class="contact-brand-icon contact-brand-icon-whatsapp" aria-hidden="true"><i data-lucide="message-circle"></i></span>
        <span class="contact-link-content"><span class="contact-link-label">WHATSAPP</span><span>+6285174267163 ↗</span></span>
      </a>
      <!-- <a href="https://github.com/" target="_blank" rel="noopener noreferrer">
        <span class="contact-link-label">GITHUB</span>
        <span>Explore my GitHub ↗</span>
      </a> -->
    </div>
  </div>
  <div class="contact-form-panel">
    <p class="eyebrow">02 / SEND A MESSAGE</p>
    <h2>Get in touch.</h2>
    <p class="form-intro">Have a question or an opportunity? Send me a message.</p>
    <form id="contact-form" class="contact-form">
      <div class="form-field">
        <label for="from_name">Your name</label>
        <input id="from_name" name="from_name" type="text" autocomplete="name" placeholder="Enter your name" required maxlength="100">
      </div>
      <div class="form-field">
        <label for="reply_to">Email address</label>
        <input id="reply_to" name="reply_to" type="email" autocomplete="email" placeholder="Enter your email" required maxlength="150">
      </div>
      <div class="form-field">
        <label for="subject">Subject</label>
        <input id="subject" name="subject" type="text" placeholder="What is this regarding?" required maxlength="150">
      </div>
      <div class="form-field">
        <label for="message">Message</label>
        <textarea id="message" name="message" rows="5" placeholder="Write your message here..." required maxlength="5000"></textarea>
      </div>
      <div class="contact-honeypot" aria-hidden="true">
        <label for="website">Leave this field empty</label>
        <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
      </div>
      <button class="contact-submit" type="submit">
        <span class="button-label">Send Message</span>
        <span aria-hidden="true">↗</span>
      </button>
      <p id="contact-form-status" class="contact-form-status" role="status" aria-live="polite"></p>
    </form>
  </div>
</section>
<script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js"></script>
<script src="assets/js/contact.js" defer></script>
