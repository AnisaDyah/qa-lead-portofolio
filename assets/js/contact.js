const EMAILJS_CONFIG = {
  publicKey: "8reB_l78eQDA_lcLg",
  serviceId: "service_v3d53a3",
  templateId: "template_v6kh9gk"
};

document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("contact-form");
  const status = document.getElementById("contact-form-status");
  if (!form || !status) return;
  const button = form.querySelector('button[type="submit"]');
  const label = button.querySelector(".button-label");
  const configured = Object.values(EMAILJS_CONFIG).every(v => v && !v.startsWith("YOUR_EMAILJS_"));
  if (configured && window.emailjs) emailjs.init({ publicKey: EMAILJS_CONFIG.publicKey });

  form.addEventListener("submit", async event => {
    event.preventDefault();
    status.className = "contact-form-status";
    status.textContent = "";
    if (form.elements.website.value.trim()) return;
    if (!configured || !window.emailjs) {
      status.classList.add("is-error");
      status.textContent = "The form is not connected yet. Please email anisaalmahfudi@gmail.com directly.";
      return;
    }
    button.disabled = true;
    label.textContent = "Sending...";
    try {
      await emailjs.sendForm(EMAILJS_CONFIG.serviceId, EMAILJS_CONFIG.templateId, form);
      form.reset();
      status.classList.add("is-success");
      status.textContent = "Thank you! Your message has been sent successfully.";
    } catch (error) {
      console.error("EmailJS submission failed:", error);
      status.classList.add("is-error");
      status.textContent = "Sorry, your message could not be sent. Please try again or email me directly.";
    } finally {
      button.disabled = false;
      label.textContent = "Send Message";
    }
  });
});
