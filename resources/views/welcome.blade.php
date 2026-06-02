<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Afriza Briliansyah Lubis — Game Developer</title>
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Syne:wght@400;600;800&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
  :root {
    --neon: #00f5a0; --neon2: #00d9ff;
    --bg: #050a0e; --bg2: #0a1520; --bg3: #0f1e2e;
    --text: #e8f4f8; --muted: #6a8fa8;
  }
  html { scroll-behavior: smooth; }
  body { font-family: 'Syne', sans-serif; background: var(--bg); color: var(--text); overflow-x: hidden; cursor: none; }
  #cursor { width: 12px; height: 12px; background: var(--neon); border-radius: 50%; position: fixed; top: 0; left: 0; pointer-events: none; z-index: 9999; mix-blend-mode: screen; }
  #cursor-ring { width: 36px; height: 36px; border: 1px solid var(--neon2); border-radius: 50%; position: fixed; top: 0; left: 0; pointer-events: none; z-index: 9998; transition: transform 0.15s ease, width 0.2s, height 0.2s; mix-blend-mode: screen; }
  body::before { content: ''; position: fixed; inset: 0; background-image: linear-gradient(rgba(0,245,160,0.03) 1px, transparent 1px), linear-gradient(90deg, rgba(0,245,160,0.03) 1px, transparent 1px); background-size: 40px 40px; pointer-events: none; z-index: 0; }
  nav { position: fixed; top: 0; left: 0; right: 0; z-index: 100; display: flex; align-items: center; justify-content: space-between; padding: 1.2rem 3rem; background: rgba(5,10,14,0.9); backdrop-filter: blur(12px); border-bottom: 1px solid rgba(0,245,160,0.1); }
  .logo { font-family: 'Orbitron', monospace; font-size: 1rem; font-weight: 700; color: var(--neon); letter-spacing: 0.2em; }
  .logo span { color: var(--neon2); }
  .nav-links { display: flex; gap: 2.5rem; }
  .nav-links a { font-size: 0.75rem; letter-spacing: 0.15em; text-transform: uppercase; color: var(--muted); text-decoration: none; transition: color 0.2s; font-weight: 600; position: relative; padding-bottom: 4px; }
  .nav-links a::after { content: ''; position: absolute; bottom: 0; left: 0; width: 0; height: 1px; background: var(--neon); transition: width 0.3s; }
  .nav-links a:hover { color: var(--neon); }
  .nav-links a:hover::after { width: 100%; }
  section { position: relative; z-index: 1; }

  /* HERO */
  #hero { min-height: 100vh; display: flex; align-items: center; padding: 8rem 3rem 4rem; overflow: hidden; }
  .hero-inner { display: flex; align-items: center; justify-content: space-between; gap: 4rem; width: 100%; }
  .hero-left { flex: 1; }
  .hero-right { flex-shrink: 0; }
  .hero-label { font-family: 'Orbitron', monospace; font-size: 0.65rem; letter-spacing: 0.4em; color: var(--neon); margin-bottom: 1.5rem; display: flex; align-items: center; gap: 1rem; }
  .hero-label::before { content: ''; display: inline-block; width: 40px; height: 1px; background: var(--neon); }
  .hero-name { font-family: 'Orbitron', monospace; font-size: clamp(2rem, 4.5vw, 4.2rem); font-weight: 900; line-height: 1.05; margin-bottom: 0.5rem; color: var(--text); }
  .hero-name .highlight { color: var(--neon); display: block; }
  .hero-name .hollow { color: transparent; -webkit-text-stroke: 1px rgba(255,255,255,0.2); display: block; }
  .hero-title { font-size: 0.9rem; letter-spacing: 0.3em; text-transform: uppercase; color: var(--neon2); margin: 1.5rem 0 2rem; font-weight: 600; }
  .hero-desc { max-width: 480px; color: var(--muted); line-height: 1.8; font-size: 0.9rem; margin-bottom: 2.5rem; }
  .hero-cta { display: flex; gap: 1rem; flex-wrap: wrap; }
  .btn { padding: 0.8rem 2rem; font-family: 'Syne', sans-serif; font-size: 0.8rem; font-weight: 700; letter-spacing: 0.15em; text-transform: uppercase; border: none; cursor: pointer; transition: all 0.2s; text-decoration: none; display: inline-block; }
  .btn-primary { background: var(--neon); color: var(--bg); clip-path: polygon(0 0, calc(100% - 12px) 0, 100% 12px, 100% 100%, 12px 100%, 0 calc(100% - 12px)); }
  .btn-primary:hover { background: var(--neon2); transform: translateY(-2px); }
  .btn-outline { background: transparent; color: var(--neon); border: 1px solid var(--neon); clip-path: polygon(0 0, calc(100% - 12px) 0, 100% 12px, 100% 100%, 12px 100%, 0 calc(100% - 12px)); }
  .btn-outline:hover { background: rgba(0,245,160,0.1); transform: translateY(-2px); }

  /* PHOTO FRAME */
  .photo-frame { position: relative; width: 280px; height: 340px; }
  .photo-frame::before { content: ''; position: absolute; inset: -2px; background: linear-gradient(135deg, var(--neon), var(--neon2), transparent, var(--neon)); clip-path: polygon(0 0, calc(100% - 20px) 0, 100% 20px, 100% 100%, 20px 100%, 0 calc(100% - 20px)); z-index: 0; animation: rotateBorder 4s linear infinite; }
  @keyframes rotateBorder { 0% { filter: hue-rotate(0deg); } 100% { filter: hue-rotate(360deg); } }
  .photo-frame::after { content: ''; position: absolute; top: 10px; left: 10px; right: -10px; bottom: -10px; border: 1px solid rgba(0,245,160,0.15); clip-path: polygon(0 0, calc(100% - 20px) 0, 100% 20px, 100% 100%, 20px 100%, 0 calc(100% - 20px)); z-index: -1; }
  .photo-inner { position: relative; width: 100%; height: 100%; clip-path: polygon(0 0, calc(100% - 20px) 0, 100% 20px, 100% 100%, 20px 100%, 0 calc(100% - 20px)); overflow: hidden; z-index: 1; background: var(--bg3); }
  .photo-inner img { width: 100%; height: 100%; object-fit: cover; object-position: center t    op; display: block; filter: contrast(1.05) saturate(0.9); }
  .photo-inner::after { content: ''; position: absolute; inset: 0; background: repeating-linear-gradient(0deg, transparent, transparent 2px, rgba(0,0,0,0.07) 2px, rgba(0,0,0,0.07) 4px); pointer-events: none; }
  .photo-placeholder { width: 100%; height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 1rem; }
  .photo-placeholder .icon { font-size: 3.5rem; }
  .photo-placeholder p { font-family: 'Orbitron', monospace; font-size: 0.55rem; letter-spacing: 0.2em; text-align: center; color: rgba(0,245,160,0.35); line-height: 2; }
  .photo-hud { position: absolute; bottom: -1rem; right: -1rem; background: var(--bg2); border: 1px solid rgba(0,245,160,0.2); padding: 0.4rem 0.75rem; z-index: 2; }
  .photo-hud span { font-family: 'Orbitron', monospace; font-size: 0.55rem; letter-spacing: 0.2em; color: var(--neon); text-transform: uppercase; }
  .scanline { position: absolute; left: 0; right: 0; height: 2px; background: linear-gradient(90deg, transparent, var(--neon), transparent); opacity: 0.25; animation: scan 5s linear infinite; pointer-events: none; }
  @keyframes scan { from { top: 8rem; } to { top: 100%; } }

  .section-label { font-family: 'Orbitron', monospace; font-size: 0.6rem; letter-spacing: 0.5em; color: var(--neon); text-transform: uppercase; margin-bottom: 1rem; }
  .section-title { font-family: 'Orbitron', monospace; font-size: clamp(1.5rem, 3vw, 2.5rem); font-weight: 900; margin-bottom: 3rem; color: var(--text); }
  .section-title span { color: var(--neon2); }

  #about { padding: 6rem 3rem; background: var(--bg2); border-top: 1px solid rgba(0,245,160,0.08); border-bottom: 1px solid rgba(0,245,160,0.08); }
  .about-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: start; }
  .about-text p { color: var(--muted); line-height: 1.9; font-size: 0.95rem; margin-bottom: 1.2rem; }
  .about-text p strong { color: var(--neon); font-weight: 700; }
  .about-info { display: flex; flex-direction: column; gap: 1rem; }
  .info-row { display: flex; align-items: center; gap: 1rem; padding: 0.75rem 1rem; background: var(--bg3); border-left: 2px solid var(--neon); clip-path: polygon(0 0, 100% 0, 100% calc(100% - 8px), calc(100% - 8px) 100%, 0 100%); }
  .info-key { font-size: 0.65rem; letter-spacing: 0.2em; text-transform: uppercase; color: var(--muted); min-width: 80px; font-family: 'Orbitron', monospace; }
  .info-val { font-size: 0.9rem; color: var(--text); font-weight: 600; }

  #games { padding: 6rem 3rem; }
  .games-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; margin-top: 1rem; }
  .game-card { background: var(--bg2); border: 1px solid rgba(0,245,160,0.1); padding: 2rem 1.5rem; position: relative; overflow: hidden; transition: border-color 0.3s, transform 0.2s; clip-path: polygon(0 0, calc(100% - 16px) 0, 100% 16px, 100% 100%, 16px 100%, 0 calc(100% - 16px)); }
  .game-card:hover { border-color: var(--neon); transform: translateY(-4px); }
  .game-card::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 2px; background: linear-gradient(90deg, var(--neon), var(--neon2)); opacity: 0; transition: opacity 0.3s; }
  .game-card:hover::before { opacity: 1; }
  .game-icon { font-size: 2.5rem; margin-bottom: 1rem; display: block; }
  .game-name { font-family: 'Orbitron', monospace; font-size: 0.85rem; font-weight: 700; color: var(--neon); letter-spacing: 0.1em; margin-bottom: 0.5rem; }
  .game-genre { font-size: 0.7rem; letter-spacing: 0.2em; text-transform: uppercase; color: var(--muted); margin-bottom: 1rem; }
  .game-desc { font-size: 0.82rem; color: var(--muted); line-height: 1.7; }
  .game-tag { display: inline-block; margin-top: 1rem; padding: 0.25rem 0.75rem; font-size: 0.65rem; letter-spacing: 0.15em; text-transform: uppercase; background: rgba(0,245,160,0.08); color: var(--neon); border: 1px solid rgba(0,245,160,0.2); }

  #skills { padding: 6rem 3rem; background: var(--bg2); border-top: 1px solid rgba(0,245,160,0.08); border-bottom: 1px solid rgba(0,245,160,0.08); }
  .skills-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem; }
  .skill-block { padding: 1.5rem; background: var(--bg3); border: 1px solid rgba(0,217,255,0.1); position: relative; }
  .skill-block::after { content: ''; position: absolute; bottom: 0; right: 0; width: 16px; height: 16px; border-bottom: 2px solid var(--neon2); border-right: 2px solid var(--neon2); }
  .skill-name { font-family: 'Orbitron', monospace; font-size: 0.7rem; letter-spacing: 0.15em; color: var(--neon2); margin-bottom: 0.75rem; text-transform: uppercase; }
  .skill-bar-track { height: 4px; background: rgba(255,255,255,0.05); overflow: hidden; margin-bottom: 0.5rem; }
  .skill-bar-fill { height: 100%; background: linear-gradient(90deg, var(--neon), var(--neon2)); }
  .skill-pct { font-family: 'Orbitron', monospace; font-size: 0.7rem; color: var(--neon); text-align: right; }

  #contact { padding: 6rem 3rem; text-align: center; }
  .contact-box { max-width: 600px; margin: 0 auto; padding: 3rem; background: var(--bg2); border: 1px solid rgba(0,245,160,0.15); clip-path: polygon(0 0, calc(100% - 24px) 0, 100% 24px, 100% 100%, 24px 100%, 0 calc(100% - 24px)); position: relative; }
  .contact-box::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 2px; background: linear-gradient(90deg, var(--neon), var(--neon2), var(--neon)); }
  .contact-email { font-family: 'Orbitron', monospace; font-size: 0.9rem; color: var(--neon); letter-spacing: 0.1em; margin: 1.5rem 0; }
  .contact-social { display: flex; justify-content: center; gap: 1rem; margin-top: 2rem; flex-wrap: wrap; }
  .social-link { padding: 0.5rem 1.25rem; font-size: 0.7rem; letter-spacing: 0.2em; text-transform: uppercase; color: var(--muted); border: 1px solid rgba(255,255,255,0.1); text-decoration: none; font-weight: 700; transition: all 0.2s; }
  .social-link:hover { color: var(--neon); border-color: var(--neon); }

  footer { padding: 1.5rem 3rem; border-top: 1px solid rgba(0,245,160,0.08); display: flex; justify-content: space-between; align-items: center; position: relative; z-index: 1; }
  .footer-logo { font-family: 'Orbitron', monospace; font-size: 0.7rem; color: var(--muted); letter-spacing: 0.2em; }
  .footer-copy { font-size: 0.7rem; color: var(--muted); }

  @media (max-width: 900px) {
    .hero-inner { flex-direction: column; align-items: flex-start; gap: 2.5rem; }
    .hero-right { align-self: center; }
    .photo-frame { width: 220px; height: 265px; }
    .about-grid { grid-template-columns: 1fr; }
    .games-grid { grid-template-columns: 1fr; }
    .skills-grid { grid-template-columns: 1fr; }
  }
  @media (max-width: 768px) {
    nav { padding: 1rem 1.5rem; }
    .nav-links { display: none; }
    #hero, #about, #games, #skills, #contact { padding-left: 1.5rem; padding-right: 1.5rem; }
    footer { flex-direction: column; gap: 0.5rem; text-align: center; }

.game-icon-img {
  width: 60px;
  height: 60px;
  object-fit: contain;  /* pastikan ini ada */
  margin-bottom: 1rem;
  display: block;
  filter: drop-shadow(0 0 8px var(--neon));
}
    
  }
</style>
</head>
<body>
<div id="cursor"></div>
<div id="cursor-ring"></div>

<nav>
  <div class="logo">Peshong<span>.</span>DEV</div>
  <div class="nav-links">
    <a href="#about">About</a>
    <a href="#games">Games</a>
    <a href="#skills">Skills</a>
    <a href="#contact">Contact</a>
  </div>
</nav>

<section id="hero">
  <div class="scanline"></div>
  <div class="hero-inner">

    <!-- KIRI: nama & teks -->
    <div class="hero-left">
      <div class="hero-label">Game Developer — Binjai, Indonesia</div>
      <h1 class="hero-name">
        <span class="highlight">AFRIZA</span>
        <span>BRILIANSYAH</span>
        <span class="hollow">LUBIS</span>
      </h1>
      <p class="hero-title">Crafting Worlds · Writing Systems · Building Games</p>
      <p class="hero-desc">Seorang game developer yang passionate dalam menciptakan pengalaman bermain yang imersif. Dari mechanics yang solid hingga world-building yang detail — setiap baris kode adalah bagian dari sebuah cerita.</p>
      <div class="hero-cta">
        <a href="#games" class="btn btn-primary">Lihat Karya</a>
        <a href="#contact" class="btn btn-outline">Hubungi Saya</a>
      </div>
    </div>

    <!-- KANAN: foto -->
    <div class="hero-right">
      <div class="photo-frame">
        <div class="photo-inner">
          <!--
            ================================================
            CARA PASANG FOTO:
            1. Ganti "foto-kamu.jpg" dengan nama file foto kamu
            2. Taruh foto di folder yang SAMA dengan file HTML ini
            Contoh: src="afriza.png"
            ================================================
          -->
          <img src="{{ asset('images/profile.jpg') }}" alt="Afriza Briliansyah Lubis"
            onerror="this.parentElement.innerHTML='<div class=\'photo-placeholder\'><div class=\'icon\'>👤</div><p>Ganti src=&quot;foto-kamu.jpg&quot;<br>dengan nama file foto kamu</p></div>'">
        </div>
        <div class="photo-hud"><span></span></div>
      </div>
    </div>

  </div>
</section>

<section id="about">
  <div class="section-label">// 001 — About Me</div>
  <h2 class="section-title">Siapa <span>Afriza?</span></h2>
  <div class="about-grid">
    <div class="about-text">
      <p>Halo! Aku <strong>Afriza Briliansyah Lubis</strong>, seorang game developer yang berbasis di Binjai, Indonesia. Dunia game bukan hanya pekerjaan buat aku — itu adalah passion yang sudah mengakar sejak lama.</p>
      <p>Aku percaya bahwa game yang bagus bukan cuma soal grafis yang indah, tapi tentang <strong>gameplay loop yang memuaskan</strong>, sistem yang kohesif, dan momen-momen yang tak terlupakan.</p>
      <p>Di luar coding, aku aktif sebagai gamer — main <strong>Apex Legends</strong> untuk adrenalin, <strong>Black Desert Online</strong> untuk depth dan progression, dan <strong>osu!</strong> untuk melatih presisi dan rhythm.</p>
    </div>
    <div class="about-info">
      <div class="info-row"><span class="info-key">Name</span><span class="info-val">Afriza Briliansyah Lubis</span></div>
      <div class="info-row"><span class="info-key">Role</span><span class="info-val">Game Developer</span></div>
      <div class="info-row"><span class="info-key">Location</span><span class="info-val">Binjai, North Sumatra</span></div>
      <div class="info-row"><span class="info-key">Status</span><span class="info-val" style="color:var(--neon)">Available for work ●</span></div>
      <div class="info-row"><span class="info-key">Engine</span><span class="info-val">Unity · Unreal · Godot</span></div>
      <div class="info-row"><span class="info-key">Lang</span><span class="info-val">C# · C++ · GDScript</span></div>
    </div>
  </div>
</section>

<section id="games">
  <div class="section-label">// 002 — Games I Play</div>
  <h2 class="section-title">My <span>Gaming Arsenal</span></h2>
  <div class="games-grid">
    <div class="game-card">
      <img src="{{ asset('images/apex.png') }}" alt="Apex Legends" class="game-icon-img">
      <div class="game-name">Apex Legends</div>
      <div class="game-genre">Battle Royale · FPS</div>
      <p class="game-desc">Game BR yang mengajarkan pentingnya team communication, split-second decision making, dan movement mechanics. Setiap match adalah lesson dalam game design.</p>
      <span class="game-tag">Ranked Player</span>
    </div>
    <div class="game-card">
    <img src="{{ asset('images/bdo.png') }}" alt="BDO" class="game-icon-img" style="width: 315px; height: 315px;">
      <div class="game-name">Black Desert Online</div>
      <div class="game-genre">MMORPG · Open World</div>
      <p class="game-desc">Salah satu MMORPG dengan sistem progression dan combat paling dalam. Inspirasi luar biasa untuk sistem economy, crafting, dan player progression.</p>
      <span class="game-tag">Veteran Player</span>
    </div>
    <div class="game-card">
      <img src="{{ asset('images/osu.png') }}" alt="osu!" class="game-icon-img">
      <div class="game-name">osu!</div>
      <div class="game-genre">Rhythm Game</div>
      <p class="game-desc">Game rhythm yang melatih koordinasi tangan-mata dan sense of timing. Studi kasus menarik dalam responsive input system dan audio-visual sync.</p>
      <span class="game-tag">Rhythm Enjoyer</span>
    </div>
  </div>
</section>

<section id="skills">
  <div class="section-label">// 003 — Skills</div>
  <h2 class="section-title">Tech <span>Stack</span></h2>
  <div class="skills-grid">
    <div class="maskill-block" style="padding:1.5rem;background:var(--bg3);border:1px solid rgba(0,217,255,0.1);position:relative;">
      <div style="font-family:'Orbitron',monospace;font-size:0.7rem;letter-spacing:0.15em;color:var(--neon2);margin-bottom:0.75rem;text-transform:uppercase;">Unity Engine</div>
      <div style="height:4px;background:rgba(255,255,255,0.05);overflow:hidden;margin-bottom:0.5rem;"><div style="width:90%;height:100%;background:linear-gradient(90deg,var(--neon),var(--neon2));"></div></div>
      <div style="font-family:'Orbitron',monospace;font-size:0.7rem;color:var(--neon);text-align:right;">90%</div>
    </div>
    <div style="padding:1.5rem;background:var(--bg3);border:1px solid rgba(0,217,255,0.1);position:relative;">
      <div style="font-family:'Orbitron',monospace;font-size:0.7rem;letter-spacing:0.15em;color:var(--neon2);margin-bottom:0.75rem;text-transform:uppercase;">C# Programming</div>
      <div style="height:4px;background:rgba(255,255,255,0.05);overflow:hidden;margin-bottom:0.5rem;"><div style="width:85%;height:100%;background:linear-gradient(90deg,var(--neon),var(--neon2));"></div></div>
      <div style="font-family:'Orbitron',monospace;font-size:0.7rem;color:var(--neon);text-align:right;">85%</div>
    </div>
    <div style="padding:1.5rem;background:var(--bg3);border:1px solid rgba(0,217,255,0.1);position:relative;">
      <div style="font-family:'Orbitron',monospace;font-size:0.7rem;letter-spacing:0.15em;color:var(--neon2);margin-bottom:0.75rem;text-transform:uppercase;">Unreal Engine</div>
      <div style="height:4px;background:rgba(255,255,255,0.05);overflow:hidden;margin-bottom:0.5rem;"><div style="width:70%;height:100%;background:linear-gradient(90deg,var(--neon),var(--neon2));"></div></div>
      <div style="font-family:'Orbitron',monospace;font-size:0.7rem;color:var(--neon);text-align:right;">70%</div>
    </div>
    <div style="padding:1.5rem;background:var(--bg3);border:1px solid rgba(0,217,255,0.1);position:relative;">
      <div style="font-family:'Orbitron',monospace;font-size:0.7rem;letter-spacing:0.15em;color:var(--neon2);margin-bottom:0.75rem;text-transform:uppercase;">Game Design</div>
      <div style="height:4px;background:rgba(255,255,255,0.05);overflow:hidden;margin-bottom:0.5rem;"><div style="width:80%;height:100%;background:linear-gradient(90deg,var(--neon),var(--neon2));"></div></div>
      <div style="font-family:'Orbitron',monospace;font-size:0.7rem;color:var(--neon);text-align:right;">80%</div>
    </div>
    <div style="padding:1.5rem;background:var(--bg3);border:1px solid rgba(0,217,255,0.1);position:relative;">
      <div style="font-family:'Orbitron',monospace;font-size:0.7rem;letter-spacing:0.15em;color:var(--neon2);margin-bottom:0.75rem;text-transform:uppercase;">C++ / Blueprint</div>
      <div style="height:4px;background:rgba(255,255,255,0.05);overflow:hidden;margin-bottom:0.5rem;"><div style="width:65%;height:100%;background:linear-gradient(90deg,var(--neon),var(--neon2));"></div></div>
      <div style="font-family:'Orbitron',monospace;font-size:0.7rem;color:var(--neon);text-align:right;">65%</div>
    </div>
    <div style="padding:1.5rem;background:var(--bg3);border:1px solid rgba(0,217,255,0.1);position:relative;">
      <div style="font-family:'Orbitron',monospace;font-size:0.7rem;letter-spacing:0.15em;color:var(--neon2);margin-bottom:0.75rem;text-transform:uppercase;">Godot / GDScript</div>
      <div style="height:4px;background:rgba(255,255,255,0.05);overflow:hidden;margin-bottom:0.5rem;"><div style="width:75%;height:100%;background:linear-gradient(90deg,var(--neon),var(--neon2));"></div></div>
      <div style="font-family:'Orbitron',monospace;font-size:0.7rem;color:var(--neon);text-align:right;">75%</div>
    </div>
  </div>
</section>

<section id="contact">
  <div class="section-label" style="text-align:center">// 004 — Contact</div>
  <h2 class="section-title" style="text-align:center">Let's <span>Build Together</span></h2>
  <div class="contact-box">
    <p style="color:var(--muted);font-size:0.9rem;line-height:1.8;">Punya proyek game keren? Mau kolaborasi atau sekedar ngobrol soal game design? Aku selalu open untuk diskusi!</p>
    <div class="contact-email">brilianvivo990@gmail.com</div>
    <a href="mailto:brilianvivo990@gmail.com" class="btn btn-primary">Kirim Pesan</a>
    <div class="contact-social">
      <a href="https://github.com/peshong" class="social-link">GitHub</a>
      <a href="https://www.instagram.com/absl_26/" class="social-link">Instagram</a>
      <a href="https://discord.com/users/pecong_" class="social-link">Discord</a>
      <a href="https://wa.me/6289646871008" class="social-link">WhatsApp</a>
    </div>
  </div>
</section>

<footer>
  <div class="footer-logo">Peshong © 2026</div>
  <div class="footer-copy">Made with passion — Binjai, Indonesia</div>
</footer>

<script>
  const cursor = document.getElementById('cursor');
  const ring = document.getElementById('cursor-ring');
  let mx = 0, my = 0, rx = 0, ry = 0;
  document.addEventListener('mousemove', e => {
    mx = e.clientX; my = e.clientY;
    cursor.style.transform = `translate(${mx-6}px,${my-6}px)`;
  });
  (function animRing() {
    rx += (mx - rx) * 0.15;
    ry += (my - ry) * 0.15;
    ring.style.transform = `translate(${rx-18}px,${ry-18}px)`;
    requestAnimationFrame(animRing);
  })();

  // Smooth scroll untuk semua anchor link termasuk nav
  document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
      e.preventDefault();
      const target = document.querySelector(a.getAttribute('href'));
      if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  });
</script>
</body>
</html>
