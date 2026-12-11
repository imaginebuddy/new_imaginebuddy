<!-- Floating WhatsApp Button -->
<div class="floating_btn">
  <a href="https://wa.me/919243356898"
     target="_blank"
     rel="noopener noreferrer"
     aria-label="Talk to us on WhatsApp"
     class="floating_btn_link">
    <div class="contact_icon">
      <i class="bi bi-whatsapp" aria-hidden="true"></i>
    </div>
  </a>
  <p class="text_icon">Talk to us?</p>
</div>

<style>
.floating_btn {
  position: fixed;
  bottom: 20px;
  right: 20px;
  width: 100px;
  height: 100px;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  z-index: 1035;
}

.floating_btn_link {
  text-decoration: none;
}

.floating_btn .contact_icon {
  position: relative;
  background-color: #42db87;
  color: #ffffff;
  width: 60px;
  height: 60px;
  font-size: 28px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 4px 12px rgba(66, 219, 135, 0.35);
  transition: transform 0.25s ease, background-color 0.25s ease;
}

.floating_btn .contact_icon::before {
  content: "";
  position: absolute;
  inset: 0;
  border-radius: 50%;
  background-color: rgba(66, 219, 135, 0.55);
  z-index: -1;
  pointer-events: none;
  will-change: transform, opacity;
  animation: whatsapp-pulsing 1.25s infinite cubic-bezier(0.66, 0, 0, 1);
}

.floating_btn .contact_icon:hover {
  transform: scale(1.06);
  background-color: #36c977;
}

.floating_btn .text_icon {
  margin-top: 8px;
  margin-bottom: 0;
  color: #707070;
  font-size: 13px;
  font-weight: 500;
  line-height: 1.2;
  white-space: nowrap;
  text-align: center;
}

[data-bs-theme="dark"] .floating_btn .text_icon {
  color: #cbd5e1;
}

@keyframes whatsapp-pulsing {
  0% {
    transform: scale(1);
    opacity: 0.85;
  }
  100% {
    transform: scale(1.65);
    opacity: 0;
  }
}

@media (max-width: 575.98px) {
  .floating_btn {
    bottom: 14px;
    right: 12px;
    width: 84px;
    height: 84px;
  }

  .floating_btn .contact_icon {
    width: 52px;
    height: 52px;
    font-size: 24px;
  }

  .floating_btn .text_icon {
    font-size: 12px;
    margin-top: 6px;
  }
}

@media print {
  .floating_btn {
    display: none !important;
  }
}
</style>
