<?php
require_once __DIR__ . '/includes/config.php';
$page_title = 'Convert Searches to WhatsApp Requests';
$page_desc = 'IdleForged builds conversion-focused landing pages for local service businesses, designed to turn Google searches into direct WhatsApp estimate requests.';
require_once __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/nav.php';
?>

<!-- HERO -->
<section class="hero" aria-labelledby="hero-headline">

  <!-- Animated background canvas -->
  <div class="hero-bg" aria-hidden="true">
    <div class="hero-blob hero-blob-1"></div>
    <div class="hero-blob hero-blob-2"></div>
    <div class="hero-blob hero-blob-3"></div>
    <div class="hero-grid"></div>
  </div>

  <div class="container hero-content">
    <div class="row align-items-center gy-5">

      <!-- Left: copy -->
      <div class="col-lg-6 hero-text-col">
        <div class="hero-eyebrow">
          <span class="hero-eyebrow-dot"></span>
          WhatsApp-first conversions
        </div>
        <h1 class="hero-title" id="hero-headline">
          Turn your Google searches into
          <em>direct estimate requests</em>
        </h1>
        <p class="lead">
          We build focused landing pages for service businesses, roofing, solar, borehole, and more. Visitors land, trust you fast, and tap to WhatsApp.
        </p>
        <div class="hero-actions">
          <a href="<?= whatsapp_link() ?>" class="btn btn-wa btn-lg" target="_blank" rel="noopener">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" style="margin-right:8px;vertical-align:-2px" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
            Chat on WhatsApp
          </a>
          <a href="<?= BASE_URL ?>/demos.php" class="btn btn-hero-outline btn-lg">
            View demos
          </a>
        </div>
        <div class="hero-meta">
          <div class="hero-meta-item">
            <span class="hero-meta-dot"></span>
            Live in 48 hrs
          </div>
          <div class="hero-meta-sep">·</div>
          <div class="hero-meta-item">
            <span class="hero-meta-dot"></span>
            Replies within 1 business day
          </div>
        </div>
      </div>

      <!-- Right: WhatsApp phone mockup -->
      <div class="col-lg-6 d-flex justify-content-center align-items-center">
        <div class="phone-wrap" role="img" aria-label="Live WhatsApp chat demo, a customer requests a roofing estimate and receives an instant reply">

          <!-- Phone shell -->
          <div class="phone-shell">
            <!-- Side buttons -->
            <div class="phone-btn-vol"></div>
            <div class="phone-btn-power"></div>

            <!-- Screen -->
            <div class="phone-screen">

              <!-- Status bar -->
              <div class="phone-status">
                <span class="phone-time" id="phoneTime">9:41</span>
                <div class="phone-status-icons">
                  <svg width="14" height="10" viewBox="0 0 14 10" fill="white" aria-hidden="true"><rect x="0" y="3" width="2" height="7" rx="1" opacity=".4"/><rect x="3" y="2" width="2" height="8" rx="1" opacity=".6"/><rect x="6" y="1" width="2" height="9" rx="1" opacity=".8"/><rect x="9" y="0" width="2" height="10" rx="1"/></svg>
                  <svg width="12" height="10" viewBox="0 0 12 10" fill="white" aria-hidden="true"><path d="M6 2.5A5 5 0 0 1 10.5 5l1.2-1.2A6.5 6.5 0 0 0 6 1a6.5 6.5 0 0 0-5.7 2.8L1.5 5A5 5 0 0 1 6 2.5zm0 2.5a2.5 2.5 0 0 1 2 1l1.2-1.2A4 4 0 0 0 6 3.5a4 4 0 0 0-3.2 1.3L4 6a2.5 2.5 0 0 1 2-1zm0 2a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/></svg>
                  <svg width="20" height="10" viewBox="0 0 20 10" fill="none" aria-hidden="true"><rect x="0" y="1" width="16" height="8" rx="2" stroke="white" stroke-width="1.2" opacity=".6"/><rect x="1" y="2" width="11" height="6" rx="1.2" fill="white"/><path d="M17.5 3.5v3a1.5 1.5 0 0 0 0-3z" fill="white" opacity=".5"/></svg>
                </div>
              </div>

              <!-- WhatsApp header bar -->
              <div class="wa-header">
                <div class="wa-back">
                  <svg width="10" height="16" viewBox="0 0 10 16" fill="white" aria-hidden="true"><path d="M8 14L2 8l6-6" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="none"/></svg>
                </div>
                <div class="wa-avatar">IF</div>
                <div class="wa-contact-info">
                  <div class="wa-contact-name">IdleForged Roofing</div>
                  <div class="wa-contact-status" id="waStatus">online</div>
                </div>
                <div class="wa-header-icons">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="white" aria-hidden="true"><path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
                </div>
              </div>

              <!-- Chat area -->
              <div class="wa-chat" id="waChat">
                <div class="wa-date-sep">Today</div>
                <!-- Messages injected by JS -->
              </div>

              <!-- Typing indicator -->
              <div class="wa-typing" id="waTyping" style="display:none;">
                <div class="typing-bubble">
                  <span></span><span></span><span></span>
                </div>
              </div>

              <!-- Input bar -->
              <div class="wa-input-bar">
                <div class="wa-input-field">
                  <span class="wa-input-placeholder" id="waInputPlaceholder">Type a message</span>
                  <span class="wa-input-cursor" id="waInputCursor"></span>
                  <span class="wa-input-text" id="waInputText"></span>
                </div>
                <button class="wa-send-btn" aria-label="Send" tabindex="-1">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="white" aria-hidden="true"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg>
                </button>
              </div>

            </div>
            <!-- Dynamic island / notch -->
            <div class="phone-notch"></div>
          </div>

          <!-- Floating elements around phone -->
          <div class="phone-float phone-float-1" aria-hidden="true">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="#128C7E"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
            New lead
          </div>
          <div class="phone-float phone-float-2" aria-hidden="true">
            ✅ Estimate sent
          </div>
          <div class="phone-float phone-float-3" aria-hidden="true">
            📍 Lagos, NG
          </div>

        </div>
      </div>

    </div>
  </div>
</section>

<style>
/* ====================================================
   HERO, Immersive animated hero with phone mockup
   ==================================================== */

.hero {
    position: relative;
    min-height: 100vh;
    display: flex;
    align-items: center;
    padding: 6rem 0 4rem;
    overflow: hidden;
    margin-top: -72px;
    background: #0d1117;
}

/* ---- Animated background ---- */
.hero-bg {
  position: absolute;
  inset: 0;
  pointer-events: none;
  z-index: 0;
}

.hero-grid {
  position: absolute;
  inset: 0;
  background-image:
    linear-gradient(rgba(42,110,187,0.08) 1px, transparent 1px),
    linear-gradient(90deg, rgba(42,110,187,0.08) 1px, transparent 1px);
  background-size: 48px 48px;
  mask-image: radial-gradient(ellipse 80% 80% at 50% 50%, black 40%, transparent 100%);
}

.hero-blob {
  position: absolute;
  border-radius: 50%;
  filter: blur(80px);
  opacity: 0.55;
  animation: blobFloat 18s ease-in-out infinite;
}

.hero-blob-1 {
  width: 600px;
  height: 600px;
  background: radial-gradient(circle, #0b3d6b 0%, transparent 70%);
  top: -200px;
  right: -100px;
  animation-delay: 0s;
  animation-duration: 20s;
}

.hero-blob-2 {
  width: 500px;
  height: 500px;
  background: radial-gradient(circle, #075e54 0%, transparent 70%);
  bottom: -150px;
  left: -80px;
  animation-delay: -7s;
  animation-duration: 16s;
}

.hero-blob-3 {
  width: 350px;
  height: 350px;
  background: radial-gradient(circle, #1a3a5c 0%, transparent 70%);
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  animation-delay: -3s;
  animation-duration: 22s;
}

@keyframes blobFloat {
  0%, 100% { transform: translate(0, 0) scale(1); }
  25%       { transform: translate(30px, -20px) scale(1.04); }
  50%       { transform: translate(-20px, 30px) scale(0.97); }
  75%       { transform: translate(15px, 15px) scale(1.02); }
}

.hero-content { position: relative; z-index: 1; }

/* ---- Text side ---- */
.hero-text-col { color: #fff; }

.hero-eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 0.6rem;
  background: rgba(18,140,126,0.18);
  border: 1px solid rgba(18,140,126,0.35);
  color: #4ADE80;
  font-size: 0.8rem;
  font-weight: 600;
  padding: 0.38rem 1rem;
  border-radius: 999px;
  margin-bottom: 1.6rem;
  letter-spacing: 0.04em;
}

.hero-eyebrow-dot {
  width: 7px;
  height: 7px;
  background: #4ADE80;
  border-radius: 50%;
  display: inline-block;
  animation: pulse-dot 2s ease-in-out infinite;
  flex-shrink: 0;
}

@keyframes pulse-dot {
  0%, 100% { box-shadow: 0 0 0 0 rgba(74,222,128,0.6); }
  50%       { box-shadow: 0 0 0 6px rgba(74,222,128,0); }
}

.hero-title {
  font-family: var(--font-display);
  font-weight: 700;
  font-size: clamp(2.2rem, 4.5vw, 3.4rem);
  line-height: 1.1;
  color: #fff;
  margin-bottom: 1.25rem;
}

.hero-title em {
  font-style: italic;
  background: linear-gradient(135deg, #4ADE80, #22d3ee);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.hero-text-col .lead {
  color: rgba(255,255,255,0.65);
  font-size: 1.05rem;
  max-width: 480px;
}

.hero-actions {
  display: flex;
  gap: 0.85rem;
  flex-wrap: wrap;
  margin-top: 2.25rem;
}

.btn-hero-outline {
  border: 1.5px solid rgba(255,255,255,0.25);
  color: #fff !important;
  background: rgba(255,255,255,0.05);
  backdrop-filter: blur(6px);
  border-radius: 999px;
  font-weight: 600;
  transition: all 220ms ease;
  text-decoration: none !important;
}
.btn-hero-outline:hover {
  background: rgba(255,255,255,0.12);
  border-color: rgba(255,255,255,0.45);
  transform: translateY(-1px);
}

.hero-meta {
  display: flex;
  align-items: center;
  gap: 0.6rem;
  margin-top: 1.75rem;
  font-size: 0.8rem;
  color: rgba(255,255,255,0.4);
}

.hero-meta-item {
  display: flex;
  align-items: center;
  gap: 0.4rem;
}

.hero-meta-dot {
  width: 5px;
  height: 5px;
  background: rgba(255,255,255,0.3);
  border-radius: 50%;
  display: inline-block;
}

.hero-meta-sep { color: rgba(255,255,255,0.2); }

/* ====================================================
   PHONE MOCKUP
   ==================================================== */
.phone-wrap {
  position: relative;
  display: inline-block;
  padding: 30px;
}

.phone-shell {
  position: relative;
  width: 280px;
  height: 580px;
  background: linear-gradient(145deg, #2a2a2a 0%, #111 60%, #1a1a1a 100%);
  border-radius: 44px;
  box-shadow:
    0 0 0 1px rgba(255,255,255,0.08),
    0 0 0 2px rgba(0,0,0,0.9),
    inset 0 0 0 1px rgba(255,255,255,0.05),
    0 40px 80px rgba(0,0,0,0.7),
    0 8px 30px rgba(0,0,0,0.5);
  padding: 14px 10px 14px;
  animation: phoneFloat 6s ease-in-out infinite;
}

@keyframes phoneFloat {
  0%, 100% { transform: translateY(0) rotate(0deg); }
  33%       { transform: translateY(-8px) rotate(0.5deg); }
  66%       { transform: translateY(-4px) rotate(-0.3deg); }
}

/* Side buttons */
.phone-btn-vol {
  position: absolute;
  left: -3px;
  top: 110px;
  width: 3px;
  height: 60px;
  background: #1a1a1a;
  border-radius: 3px 0 0 3px;
  box-shadow: 0 30px 0 #1a1a1a;
}

.phone-btn-power {
  position: absolute;
  right: -3px;
  top: 140px;
  width: 3px;
  height: 50px;
  background: #1a1a1a;
  border-radius: 0 3px 3px 0;
}

/* Dynamic island */
.phone-notch {
  position: absolute;
  top: 20px;
  left: 50%;
  transform: translateX(-50%);
  width: 100px;
  height: 28px;
  background: #000;
  border-radius: 14px;
  z-index: 10;
  box-shadow: 0 0 0 1px rgba(255,255,255,0.04);
}

/* Screen */
.phone-screen {
  width: 100%;
  height: 100%;
  background: #ECE5DD;
  border-radius: 34px;
  overflow: hidden;
  display: flex;
  flex-direction: column;
  position: relative;
}

/* Status bar */
.phone-status {
  background: #128C7E;
  padding: 36px 18px 6px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-shrink: 0;
}

.phone-time {
  color: #fff;
  font-size: 12px;
  font-weight: 600;
  font-family: var(--font-body);
}

.phone-status-icons {
  display: flex;
  align-items: center;
  gap: 5px;
}

/* WhatsApp header */
.wa-header {
  background: #128C7E;
  padding: 6px 14px 10px;
  display: flex;
  align-items: center;
  gap: 8px;
  flex-shrink: 0;
}

.wa-back {
  opacity: 0.9;
  padding: 2px 2px 2px 0;
}

.wa-avatar {
  width: 36px;
  height: 36px;
  background: linear-gradient(135deg, #075E54, #128C7E);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #fff;
  font-size: 11px;
  font-weight: 700;
  font-family: var(--font-display);
  flex-shrink: 0;
  box-shadow: 0 0 0 2px rgba(255,255,255,0.15);
}

.wa-contact-info { flex: 1; min-width: 0; }

.wa-contact-name {
  color: #fff;
  font-size: 13px;
  font-weight: 600;
  font-family: var(--font-body);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.wa-contact-status {
  color: rgba(255,255,255,0.75);
  font-size: 10px;
  font-family: var(--font-body);
}

.wa-header-icons { opacity: 0.8; }

/* Chat background wallpaper */
.wa-chat {
  flex: 1;
  overflow-y: auto;
  padding: 10px 10px 6px;
  display: flex;
  flex-direction: column;
  gap: 4px;
  background:
    url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='80' height='80' viewBox='0 0 80 80'%3E%3Cpath d='M40 5c19.33 0 35 15.67 35 35S59.33 75 40 75 5 59.33 5 40 20.67 5 40 5zm0 3C22.33 8 8 22.33 8 40s14.33 32 32 32 32-14.33 32-32S57.67 8 40 8z' fill='%23c8ddd0' fill-opacity='.12'/%3E%3C/svg%3E"),
    #DFD3C3;
  scrollbar-width: none;
}
.wa-chat::-webkit-scrollbar { display: none; }

/* Date separator */
.wa-date-sep {
  text-align: center;
  font-size: 10px;
  color: #6d6d6d;
  background: rgba(255,255,255,0.75);
  padding: 3px 10px;
  border-radius: 6px;
  align-self: center;
  margin: 4px 0 6px;
  font-family: var(--font-body);
  box-shadow: 0 1px 2px rgba(0,0,0,0.07);
}

/* Chat bubbles */
.wa-msg {
  display: flex;
  flex-direction: column;
  max-width: 78%;
  animation: msgAppear 0.3s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
  opacity: 0;
}

@keyframes msgAppear {
  from { opacity: 0; transform: scale(0.85) translateY(6px); }
  to   { opacity: 1; transform: scale(1) translateY(0); }
}

.wa-msg.incoming { align-self: flex-start; }
.wa-msg.outgoing { align-self: flex-end; }

.wa-bubble {
  padding: 7px 10px 16px;
  border-radius: 10px;
  font-size: 11.5px;
  line-height: 1.5;
  font-family: var(--font-body);
  position: relative;
  word-break: break-word;
}

.wa-msg.incoming .wa-bubble {
  background: #fff;
  border-bottom-left-radius: 3px;
  box-shadow: 0 1px 2px rgba(0,0,0,0.12);
  color: #111;
}

.wa-msg.outgoing .wa-bubble {
  background: #D9FDD3;
  border-bottom-right-radius: 3px;
  box-shadow: 0 1px 2px rgba(0,0,0,0.12);
  color: #111;
}

.wa-bubble-time {
  position: absolute;
  bottom: 4px;
  right: 8px;
  font-size: 9px;
  color: rgba(0,0,0,0.35);
  display: flex;
  align-items: center;
  gap: 2px;
  white-space: nowrap;
}

.wa-tick {
  display: inline-flex;
}

/* Typing indicator */
.wa-typing {
  padding: 6px 10px 4px;
  flex-shrink: 0;
}

.typing-bubble {
  background: #fff;
  border-radius: 10px;
  border-bottom-left-radius: 3px;
  padding: 10px 14px;
  display: inline-flex;
  gap: 4px;
  align-items: center;
  box-shadow: 0 1px 2px rgba(0,0,0,0.12);
}

.typing-bubble span {
  width: 7px;
  height: 7px;
  background: #999;
  border-radius: 50%;
  animation: typingDot 1.2s ease-in-out infinite;
}
.typing-bubble span:nth-child(2) { animation-delay: 0.2s; }
.typing-bubble span:nth-child(3) { animation-delay: 0.4s; }

@keyframes typingDot {
  0%, 100% { transform: translateY(0); opacity: 0.4; }
  40%       { transform: translateY(-5px); opacity: 1; }
}

/* Input bar */
.wa-input-bar {
  background: #F0F0F0;
  padding: 8px 10px;
  display: flex;
  align-items: center;
  gap: 8px;
  flex-shrink: 0;
  border-top: 1px solid rgba(0,0,0,0.06);
}

.wa-input-field {
  flex: 1;
  background: #fff;
  border-radius: 22px;
  padding: 8px 14px;
  font-size: 11.5px;
  font-family: var(--font-body);
  color: #333;
  min-height: 36px;
  display: flex;
  align-items: center;
  box-shadow: 0 1px 3px rgba(0,0,0,0.07);
  position: relative;
  overflow: hidden;
}

.wa-input-placeholder {
  color: #aaa;
  pointer-events: none;
}

.wa-input-text {
  color: #111;
}

.wa-input-cursor {
  display: inline-block;
  width: 1.5px;
  height: 14px;
  background: #128C7E;
  margin-left: 1px;
  vertical-align: middle;
  animation: blink 1s step-end infinite;
}

.wa-input-cursor.hidden { opacity: 0; }

@keyframes blink {
  0%, 100% { opacity: 1; }
  50%       { opacity: 0; }
}

.wa-send-btn {
  width: 38px;
  height: 38px;
  background: #128C7E;
  border: none;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  cursor: default;
  box-shadow: 0 2px 6px rgba(18,140,126,0.4);
}

/* ---- Floating chips around phone ---- */
.phone-float {
  position: absolute;
  background: rgba(15, 23, 42, 0.85);
  backdrop-filter: blur(10px);
  border: 1px solid rgba(255,255,255,0.1);
  color: rgba(255,255,255,0.9);
  font-size: 11px;
  font-weight: 600;
  font-family: var(--font-body);
  padding: 7px 13px;
  border-radius: 20px;
  white-space: nowrap;
  box-shadow: 0 8px 24px rgba(0,0,0,0.3);
  display: flex;
  align-items: center;
  gap: 6px;
}

.phone-float-1 {
  top: 20px;
  right: -30px;
  animation: floatChip 4s ease-in-out infinite;
  animation-delay: 0.5s;
  color: #4ADE80;
  border-color: rgba(74,222,128,0.25);
}

.phone-float-2 {
  bottom: 140px;
  right: -40px;
  animation: floatChip 5s ease-in-out infinite;
  animation-delay: 1.5s;
}

.phone-float-3 {
  bottom: 60px;
  left: -20px;
  animation: floatChip 4.5s ease-in-out infinite;
  animation-delay: 0s;
}

@keyframes floatChip {
  0%, 100% { transform: translateY(0); }
  50%       { transform: translateY(-8px); }
}

/* Mobile adjustments */
@media (max-width: 991px) {
  .hero { min-height: auto; padding: 7rem 0 3rem; }
  .phone-shell { width: 240px; height: 490px; }
  .phone-float-1 { right: -10px; top: 5px; }
  .phone-float-2 { right: -10px; }
  .phone-float-3 { left: -5px; }
}

@media (max-width: 480px) {
  .phone-float { display: none; }
  .phone-shell { width: 220px; height: 450px; }
}
</style>

<script>
// ============================================================
// Live WhatsApp chat animation
// ============================================================
(function() {
  const chat = document.getElementById('waChat');
  const typing = document.getElementById('waTyping');
  const waStatus = document.getElementById('waStatus');
  const waInputText = document.getElementById('waInputText');
  const waInputPlaceholder = document.getElementById('waInputPlaceholder');
  const waInputCursor = document.getElementById('waInputCursor');
  if (!chat) return;

  // Update clock
  function updateClock() {
    const el = document.getElementById('phoneTime');
    if (!el) return;
    const now = new Date();
    let h = now.getHours(), m = now.getMinutes();
    el.textContent = (h < 10 ? '0' : '') + h + ':' + (m < 10 ? '0' : '') + m;
  }
  updateClock();
  setInterval(updateClock, 30000);

  const script = [
    { type: 'incoming', delay: 1200,  text: 'Hi, I need a roofing estimate for my 3-bedroom flat in Lekki.' },
    { type: 'status',   delay: 1600,  status: 'typing...' },
    { type: 'typing',   delay: 1600 },
    { type: 'outgoing', delay: 3200,  text: 'Hi! Thanks for reaching out. We cover Lekki. What\'s the roof type, flat concrete, zinc, or shingles?' },
    { type: 'status',   delay: 500,   status: 'online' },
    { type: 'incoming', delay: 3500,  text: 'It\'s zinc. About 200sqm.' },
    { type: 'status',   delay: 800,   status: 'typing...' },
    { type: 'typing',   delay: 800 },
    { type: 'outgoing', delay: 2800,  text: 'Perfect. We can do a site visit this week. Are you available Thursday or Friday morning?' },
    { type: 'status',   delay: 500,   status: 'online' },
    { type: 'incoming', delay: 2800,  text: 'Thursday at 10am works great!' },
    { type: 'status',   delay: 700,   status: 'typing...' },
    { type: 'typing',   delay: 700 },
    { type: 'outgoing', delay: 2000,  text: 'Confirmed ✅ Thursday 10am. We\'ll send you our address shortly.' },
    { type: 'status',   delay: 400,   status: 'online' },
    { type: 'reset',    delay: 5000 },
  ];

  let step = 0;
  let resetTimer = null;

  function getTime() {
    const now = new Date();
    let h = now.getHours(), m = now.getMinutes();
    return (h < 10 ? '0' : '') + h + ':' + (m < 10 ? '0' : '') + m;
  }

  function appendMsg(type, text) {
    const wrap = document.createElement('div');
    wrap.className = 'wa-msg ' + type;
    const tick = type === 'outgoing'
      ? '<span class="wa-tick"><svg width="14" height="9" viewBox="0 0 14 9" fill="none"><path d="M1 4l3 3 9-7" stroke="#53bdeb" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M5 4l3 3 5-6" stroke="#53bdeb" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span>'
      : '';
    wrap.innerHTML = `<div class="wa-bubble">${text}<span class="wa-bubble-time">${getTime()}${tick}</span></div>`;
    chat.appendChild(wrap);
    chat.scrollTop = chat.scrollHeight;
  }

  function showTyping() {
    typing.style.display = 'block';
    chat.scrollTop = chat.scrollHeight;
  }

  function hideTyping() {
    typing.style.display = 'none';
  }

  // Simulate typing in input
  function typeInInput(text, cb) {
    waInputPlaceholder.style.display = 'none';
    waInputCursor.classList.remove('hidden');
    let i = 0;
    const interval = setInterval(() => {
      if (i < text.length) {
        waInputText.textContent += text[i];
        i++;
      } else {
        clearInterval(interval);
        setTimeout(() => {
          waInputText.textContent = '';
          waInputCursor.classList.add('hidden');
          waInputPlaceholder.style.display = '';
          if (cb) cb();
        }, 300);
      }
    }, 38);
  }

  function runStep() {
    if (step >= script.length) return;
    const s = script[step];
    step++;

    setTimeout(() => {
      if (s.type === 'typing') {
        showTyping();
      } else if (s.type === 'status') {
        waStatus.textContent = s.status;
        hideTyping();
      } else if (s.type === 'incoming') {
        hideTyping();
        appendMsg('incoming', s.text);
      } else if (s.type === 'outgoing') {
        hideTyping();
        typeInInput(s.text, () => appendMsg('outgoing', s.text));
      } else if (s.type === 'reset') {
        // Fade out, clear, restart
        chat.style.transition = 'opacity 0.6s';
        chat.style.opacity = '0';
        setTimeout(() => {
          // Clear all messages except date separator
          const dateSep = chat.querySelector('.wa-date-sep');
          chat.innerHTML = '';
          if (dateSep) chat.appendChild(dateSep);
          chat.style.opacity = '1';
          step = 0;
          waStatus.textContent = 'online';
          runStep();
        }, 700);
        return;
      }
      runStep();
    }, s.delay);
  }

  // Start after short delay
  setTimeout(runStep, 600);
})();
</script>

<!-- TRUST STRIP -->
<section class="trust-strip" aria-label="Why IdleForged">
  <div class="container">
    <div class="row gy-4">
      <div class="col-sm-6 col-lg-3 reveal">
        <div class="trust-item">
          <div class="trust-icon"><i class="bi bi-lightning-charge-fill" aria-hidden="true"></i></div>
          <div>
            <h6>Live in 48 hours</h6>
            <p>From briefing to live page. No long design cycles.</p>
          </div>
        </div>
      </div>
      <div class="col-sm-6 col-lg-3 reveal reveal-delay-1">
        <div class="trust-item">
          <div class="trust-icon"><i class="bi bi-whatsapp" aria-hidden="true"></i></div>
          <div>
            <h6>WhatsApp-first design</h6>
            <p>Every page is built around one action: tap to request an estimate.</p>
          </div>
        </div>
      </div>
      <div class="col-sm-6 col-lg-3 reveal reveal-delay-2">
        <div class="trust-item">
          <div class="trust-icon"><i class="bi bi-bar-chart-fill" aria-hidden="true"></i></div>
          <div>
            <h6>Trackable results</h6>
            <p>Know which traffic source sends the most requests. Optional lead log included.</p>
          </div>
        </div>
      </div>
      <div class="col-sm-6 col-lg-3 reveal reveal-delay-3">
        <div class="trust-item">
          <div class="trust-icon"><i class="bi bi-phone-fill" aria-hidden="true"></i></div>
          <div>
            <h6>Mobile-first pages</h6>
            <p>Your customers browse on phones. So are your pages. Fast, clean, clear.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- HOW IT WORKS -->
<section class="section-py" aria-labelledby="how-heading">
  <div class="container">
    <div class="row justify-content-center mb-5">
      <div class="col-lg-7 text-center">
        <span class="section-label">The process</span>
        <h2 class="section-title" id="how-heading">Three steps from brief to live</h2>
        <p class="section-intro mx-auto">We keep it simple. You run the business. We handle the conversion page.</p>
      </div>
    </div>
    <div class="row gy-4 steps-row position-relative">
      <div class="step-connector"></div>
      <div class="step-connector" style="left: calc(53.33% - 22px);"></div>
      <div class="col-lg-4 reveal">
        <div class="card-if h-100">
          <div class="step-number">1</div>
          <h3>Audit</h3>
          <p class="text-muted" style="font-size:0.92rem;">We look at your current online presence, what exists, what's missing, what's losing you leads. You fill a short brief. We ask a few specific questions.</p>
          <p style="font-size:0.85rem; color: var(--text-light);">Takes about 15 minutes on your end.</p>
        </div>
      </div>
      <div class="col-lg-4 reveal reveal-delay-1">
        <div class="card-if h-100">
          <div class="step-number">2</div>
          <h3>Build</h3>
          <p class="text-muted" style="font-size:0.92rem;">We write the copy, structure the page, and optimize for WhatsApp conversions. You see a working version before it goes live. Feedback handled same day.</p>
          <p style="font-size:0.85rem; color: var(--text-light);">Typically done within 48 hours.</p>
        </div>
      </div>
      <div class="col-lg-4 reveal reveal-delay-2">
        <div class="card-if h-100">
          <div class="step-number">3</div>
          <h3>Launch</h3>
          <p class="text-muted" style="font-size:0.92rem;">Page goes live on your subdomain or domain. We connect your WhatsApp. If you have ads running or want to start, we set up the tracking link. Done.</p>
          <p style="font-size:0.85rem; color: var(--text-light);">Optional ad setup available from day one.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- WHAT WE MEASURE -->
<section class="section-py bg-alt" aria-labelledby="metrics-heading">
  <div class="container">
    <div class="row justify-content-center mb-5">
      <div class="col-lg-7 text-center">
        <span class="section-label">Accountability</span>
        <h2 class="section-title" id="metrics-heading">What we track, and what it means</h2>
        <p class="section-intro mx-auto">We don't just build and disappear. These are the numbers that tell you if the page is doing its job.</p>
      </div>
    </div>
    <div class="row gy-4">
      <div class="col-md-4 reveal">
        <div class="metric-card">
          <div class="metric-icon"><i class="bi bi-cursor-fill" aria-hidden="true"></i></div>
          <h5>Inquiry rate</h5>
          <p class="text-muted" style="font-size:0.88rem;">What percentage of visitors tap your WhatsApp button. A baseline lets you see if changes improve it, or if traffic quality is the issue.</p>
        </div>
      </div>
      <div class="col-md-4 reveal reveal-delay-1">
        <div class="metric-card">
          <div class="metric-icon"><i class="bi bi-stopwatch-fill" aria-hidden="true"></i></div>
          <h5>Time to first response</h5>
          <p class="text-muted" style="font-size:0.88rem;">How fast you (or your team) reply to a new WhatsApp message. Faster response means fewer cold leads. We help you see the pattern.</p>
        </div>
      </div>
      <div class="col-md-4 reveal reveal-delay-2">
        <div class="metric-card">
          <div class="metric-icon"><i class="bi bi-funnel-fill" aria-hidden="true"></i></div>
          <h5>Lead source quality</h5>
          <p class="text-muted" style="font-size:0.88rem;">Where your best leads come from, Google, referral, a specific ad. Optional UTM tracking shows which channels earn their spend and which don't.</p>
        </div>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-lg-8 offset-lg-2">
        <div class="notice">
          <strong>Honest note:</strong> We don't guarantee specific lead volumes. No one can, it depends on your service area, competition, and ad budget. What we can guarantee is a page built correctly to convert the traffic that does arrive.
        </div>
      </div>
    </div>
  </div>
</section>

<!-- PRICING -->
<section class="section-py" id="pricing" aria-labelledby="pricing-heading">
  <div class="container">
    <div class="row justify-content-center mb-5">
      <div class="col-lg-7 text-center">
        <span class="section-label">Packages</span>
        <h2 class="section-title" id="pricing-heading">Straightforward pricing</h2>
        <p class="section-intro mx-auto">Pick the package that fits where your business is right now. You can start small and add on later.</p>
      </div>
    </div>
    <div class="row gy-4 align-items-stretch">

      <!-- Capture Page -->
      <div class="col-lg-4 reveal">
        <div class="pricing-card">
          <h5>Capture Page</h5>
          <div class="pricing-price">₦120,000 <small>one-time</small></div>
          <p style="font-size:0.85rem; color:var(--text-muted);">A focused single-page site. One service, one city, one WhatsApp CTA. Done right.</p>
          <ul class="pricing-list">
            <li><i class="bi bi-check-circle-fill icon-check" aria-hidden="true"></i> 1 conversion-focused landing page</li>
            <li><i class="bi bi-check-circle-fill icon-check" aria-hidden="true"></i> WhatsApp button with prefilled message</li>
            <li><i class="bi bi-check-circle-fill icon-check" aria-hidden="true"></i> Mobile-first responsive build</li>
            <li><i class="bi bi-check-circle-fill icon-check" aria-hidden="true"></i> Basic on-page SEO setup</li>
            <li><i class="bi bi-check-circle-fill icon-check" aria-hidden="true"></i> Deployed to subdomain</li>
            <li><i class="bi bi-dash-circle icon-opt" aria-hidden="true"></i> Lead tracking, not included</li>
            <li><i class="bi bi-dash-circle icon-opt" aria-hidden="true"></i> Ads setup, not included</li>
          </ul>
          <a href="<?= whatsapp_link('Hi IdleForged, I\'m interested in the Capture Page package.') ?>" class="btn btn-outline-primary w-100" target="_blank" rel="noopener">
            Get started
          </a>
        </div>
      </div>

      <!-- Growth System -->
      <div class="col-lg-4 reveal reveal-delay-1">
        <div class="pricing-card featured">
          <span class="pricing-badge">Most popular</span>
          <h5>Growth System</h5>
          <div class="pricing-price">₦180,000 <small>one-time</small></div>
          <p style="font-size:0.85rem; color:var(--text-muted);">The Capture Page plus lead logging and traffic tracking. You'll know where every inquiry came from.</p>
          <ul class="pricing-list">
            <li><i class="bi bi-check-circle-fill icon-check" aria-hidden="true"></i> Everything in Capture Page</li>
            <li><i class="bi bi-check-circle-fill icon-check" aria-hidden="true"></i> UTM lead tracking setup</li>
            <li><i class="bi bi-check-circle-fill icon-check" aria-hidden="true"></i> Google Analytics 4 connection</li>
            <li><i class="bi bi-check-circle-fill icon-check" aria-hidden="true"></i> WhatsApp click tracking</li>
            <li><i class="bi bi-check-circle-fill icon-check" aria-hidden="true"></i> 30-day check-in call</li>
            <li><i class="bi bi-dash-circle icon-opt" aria-hidden="true"></i> Ads setup, optional add-on</li>
          </ul>
          <a href="<?= whatsapp_link('Hi IdleForged, I\'m interested in the Growth System package.') ?>" class="btn btn-wa w-100" target="_blank" rel="noopener">
            <i class="bi bi-whatsapp me-1" aria-hidden="true"></i> Get started
          </a>
        </div>
      </div>

      <!-- Lead Engine -->
      <div class="col-lg-4 reveal reveal-delay-2">
        <div class="pricing-card">
          <h5>Lead Engine</h5>
          <div class="pricing-price">₦250,000 <small>one-time</small></div>
          <p style="font-size:0.85rem; color:var(--text-muted);">Full setup: page, tracking, and Google Ads or Meta Ads configured and ready to run. You manage the ad spend.</p>
          <ul class="pricing-list">
            <li><i class="bi bi-check-circle-fill icon-check" aria-hidden="true"></i> Everything in Growth System</li>
            <li><i class="bi bi-check-circle-fill icon-check" aria-hidden="true"></i> Google Ads or Meta Ads setup</li>
            <li><i class="bi bi-check-circle-fill icon-check" aria-hidden="true"></i> Keyword research for your niche</li>
            <li><i class="bi bi-check-circle-fill icon-check" aria-hidden="true"></i> Conversion-optimized ad copy</li>
            <li><i class="bi bi-check-circle-fill icon-check" aria-hidden="true"></i> 60-day check-in call</li>
            <li><i class="bi bi-info-circle icon-opt" aria-hidden="true"></i> Ad spend is paid to Google/Meta directly by you</li>
          </ul>
          <a href="<?= whatsapp_link('Hi IdleForged, I\'m interested in the Lead Engine package.') ?>" class="btn btn-outline-primary w-100" target="_blank" rel="noopener">
            Get started
          </a>
        </div>
      </div>

    </div>
    <div class="row mt-4">
      <div class="col-12 text-center">
        <p class="text-muted" style="font-size:0.85rem;">All prices are one-time setup fees. Monthly ad spend (if running ads) is paid separately, directly to Google or Meta. No hidden retainers.</p>
      </div>
    </div>
  </div>
</section>

<!-- FAQ -->
<section class="section-py bg-alt" aria-labelledby="faq-heading">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <span class="section-label">Common questions</span>
        <h2 class="section-title" id="faq-heading">Straight answers</h2>
        <div class="accordion mt-4" id="faqAccordion">

          <div class="accordion-item">
            <h3 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="false">
                I already have a website. Why do I need this?
              </button>
            </h3>
            <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
              <div class="accordion-body">
                Most service business websites were built to look good, not to convert visitors. If people are landing on your site and leaving without sending a message, the issue is usually the page, not the traffic. A focused landing page solves one problem: getting a visitor to contact you via WhatsApp. It doesn't replace your main site; it handles paid or local search traffic more effectively.
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h3 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2" aria-expanded="false">
                How long does it take to go live?
              </button>
            </h3>
            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
              <div class="accordion-body">
                Typically 48 hours from the point we have your information, your service, service area, photos if you have them, and a few key details about what makes you the right choice. We send a preview before launching. You review it, request changes, and we publish.
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h3 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3" aria-expanded="false">
                Who owns the page after it's built?
              </button>
            </h3>
            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
              <div class="accordion-body">
                You do. Once payment is complete, the page files are yours. If you want to host it yourself, we'll hand over the files. If we host it for you on a subdomain of idleforged.com during the launch period, we'll migrate it to your own domain whenever you're ready.
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h3 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4" aria-expanded="false">
                Do I have to run ads?
              </button>
            </h3>
            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
              <div class="accordion-body">
                No. The Capture Page and Growth System packages don't include ads and don't require them. If you already get traffic from Google search, referrals, or social media, a better page will improve how many of those visitors contact you. Ads are an optional add-on in the Lead Engine package, and even then, you control the spend.
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h3 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5" aria-expanded="false">
                What do you need from me to get started?
              </button>
            </h3>
            <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
              <div class="accordion-body">
                A completed brief (we send you a short form), your WhatsApp number, your service area, your main service offering, and any photos you have of past work. That's the minimum. The more you can tell us about why customers choose you, the better the copy will be.
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h3 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq6" aria-expanded="false">
                How do I know the page is actually getting results?
              </button>
            </h3>
            <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
              <div class="accordion-body">
                From the Growth System package upward, we install click tracking on the WhatsApp button. You'll see how many people clicked it, where they came from, and on what device. We also set up Google Analytics 4 so you have a baseline from day one. For the Capture Page, you can track manually through WhatsApp Business or we can add the analytics layer as a small add-on.
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</section>

<!-- FINAL CTA -->
<section class="section-py">
  <div class="container">
    <div class="cta-section reveal">
      <span class="section-label" style="color:rgba(255,255,255,0.5);">Ready to start</span>
      <h2 class="mb-3 mt-2">Let's find out what your page should be doing</h2>
      <p class="mb-4">Send us a message on WhatsApp or run the free audit to see where your biggest gaps are.</p>
      <div class="d-flex justify-content-center gap-3 flex-wrap">
        <a href="<?= whatsapp_link() ?>" class="btn btn-wa btn-lg" target="_blank" rel="noopener">
          <i class="bi bi-whatsapp me-2" aria-hidden="true"></i> Chat on WhatsApp
        </a>
        <a href="<?= BASE_URL ?>/audit.php" class="btn btn-outline-secondary btn-lg" style="border-color:rgba(255,255,255,0.3); color:#fff;">
          Run free audit
        </a>
        <a href="<?= BASE_URL ?>/contact.php" class="btn btn-outline-secondary btn-lg" style="border-color:rgba(255,255,255,0.3); color:#fff;">
          Send a message
        </a>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
