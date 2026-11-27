<!doctype html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Celebrity House Mali : promotion de produits, animation commerciale et événementiel à Bamako.">
  <title>Celebrity House Mali — Promotion & événementiel</title>

  <style>
    :root {
      --dark: #1c1020;
      --dark-soft: #30172d;
      --pink: #bd2865;
      --gold: #f5b957;
      --cream: #fffaf5;
      --text: #261b29;
      --muted: #665a67;
    }

    * { box-sizing: border-box; }

    html { scroll-behavior: smooth; }

    body {
      margin: 0;
      font-family: Arial, Helvetica, sans-serif;
      color: var(--text);
      background: var(--cream);
      line-height: 1.6;
    }

    button, input, textarea, select { font: inherit; }
    a { color: inherit; text-decoration: none; }
    img { max-width: 100%; display: block; }

    :focus-visible {
      outline: 3px solid var(--gold);
      outline-offset: 4px;
    }

    .container {
      width: min(1180px, calc(100% - 40px));
      margin-inline: auto;
    }

    .skip-link {
      position: absolute;
      left: 12px;
      top: -60px;
      padding: 10px 16px;
      background: white;
      z-index: 100;
    }

    .skip-link:focus { top: 12px; }

    .site-header {
      position: relative;
      z-index: 10;
      background: var(--dark);
      color: white;
    }

    .header-inner {
      min-height: 82px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 24px;
    }

    .brand {
      font-weight: 900;
      font-size: 1.2rem;
      letter-spacing: -.04em;
      white-space: nowrap;
    }

    .brand span { color: var(--gold); }

    .nav {
      display: flex;
      align-items: center;
      gap: 28px;
    }

    .nav a:not(.button):hover { color: var(--gold); }

    .menu-toggle {
      display: none;
      background: transparent;
      border: 1px solid #ffffff70;
      border-radius: 8px;
      color: white;
      padding: 8px 12px;
      cursor: pointer;
    }

    .button {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-height: 48px;
      padding: 11px 22px;
      border: 2px solid transparent;
      border-radius: 999px;
      background: var(--pink);
      color: white;
      font-weight: 700;
      text-align: center;
      cursor: pointer;
      transition: transform .2s, background .2s;
    }

    .button:hover {
      transform: translateY(-2px);
      background: #a91c56;
    }

    .button-outline {
      background: transparent;
      border-color: var(--gold);
      color: white;
    }

    .button-outline:hover { background: #ffffff19; }

    .hero {
      position: relative;
      overflow: hidden;
      isolation: isolate;
      background:
        radial-gradient(circle at 80% 28%, #e44b9580 0, transparent 27%),
        radial-gradient(circle at 72% 75%, #eaa14765 0, transparent 25%),
        linear-gradient(115deg, #1c1020 25%, #491735 68%, #251124);
      color: white;
    }

    .hero::after {
      content: "";
      position: absolute;
      z-index: -1;
      right: -12%;
      bottom: -36%;
      width: 72%;
      aspect-ratio: 1;
      border: 2px solid #f5b95770;
      border-radius: 50%;
      box-shadow: 0 0 0 50px #f5b9570c, 0 0 0 105px #ffffff09;
    }

    .hero-inner {
      min-height: 590px;
      display: grid;
      grid-template-columns: 1.1fr .9fr;
      align-items: center;
      gap: 50px;
      padding-block: 85px;
    }

    .eyebrow {
      color: var(--gold);
      font-weight: 800;
      letter-spacing: .17em;
      text-transform: uppercase;
      font-size: .8rem;
    }

    h1, h2, h3, p { margin-top: 0; }

    h1 {
      max-width: 740px;
      font-size: clamp(3.1rem, 7vw, 6.2rem);
      line-height: 1.02;
      letter-spacing: -.065em;
      margin-bottom: 26px;
    }

    h1 em {
      color: var(--gold);
      font-style: normal;
    }

    .hero-copy > p:not(.eyebrow) {
      max-width: 530px;
      font-size: 1.15rem;
      color: #f1e7ef;
    }

    .actions {
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
      margin-top: 30px;
    }

    .hero-art {
      min-height: 390px;
      display: grid;
      place-items: center;
      position: relative;
    }

    .hero-art::before {
      content: "";
      width: min(100%, 460px);
      aspect-ratio: 1;
      border-radius: 45% 55% 47% 53%;
      background:
        linear-gradient(145deg, #f5b957bb, transparent 48%),
        radial-gradient(circle at 65% 68%, #ff4294, transparent 38%),
        #75214e;
      transform: rotate(-13deg);
      filter: drop-shadow(0 35px 55px #10081699);
    }

    .art-label {
      position: absolute;
      width: min(80%, 340px);
      padding: 28px;
      border: 1px solid #ffffff60;
      border-radius: 18px;
      background: #201021b8;
      backdrop-filter: blur(12px);
      box-shadow: 0 22px 70px #0005;
    }

    .art-label strong {
      display: block;
      font-size: clamp(1.6rem, 3vw, 2.4rem);
      line-height: 1.15;
    }

    .art-label span {
      display: block;
      margin-top: 18px;
      color: var(--gold);
      font-weight: 700;
    }

    section { scroll-margin-top: 25px; }

    .section { padding-block: 100px; }

    .section-heading {
      display: flex;
      justify-content: space-between;
      align-items: end;
      gap: 35px;
      margin-bottom: 38px;
    }

    .section-heading h2 {
      margin-bottom: 0;
      font-size: clamp(2.2rem, 4vw, 3.6rem);
      line-height: 1.08;
      letter-spacing: -.05em;
    }

    .section-heading p {
      max-width: 400px;
      margin-bottom: 0;
      color: var(--muted);
    }

    .cards {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 18px;
    }

    .service-card {
      min-height: 290px;
      display: flex;
      flex-direction: column;
      justify-content: end;
      padding: 30px;
      border-radius: 18px;
      color: white;
      background:
        radial-gradient(circle at 85% 15%, #f5b9579c, transparent 24%),
        linear-gradient(135deg, #78304b, #231225);
    }

    .service-card:nth-child(2) {
      background:
        radial-gradient(circle at 25% 25%, #f5b95790, transparent 25%),
        linear-gradient(135deg, #51204a, #241126);
    }

    .service-card:nth-child(3) {
      background:
        radial-gradient(circle at 80% 25%, #d9438aa0, transparent 27%),
        linear-gradient(135deg, #642041, #20101f);
    }

    .service-card .number {
      margin-bottom: auto;
      color: var(--gold);
      font-weight: 800;
    }

    .service-card h3 {
      font-size: 1.6rem;
      line-height: 1.15;
      margin-bottom: 10px;
    }

    .service-card p { margin-bottom: 0; color: #f5eaf1; }

    .dark-section {
      background: var(--dark);
      color: white;
    }

    .dark-section .section-heading p { color: #d3c3cf; }

    .gallery {
      display: grid;
      grid-template-columns: 1.4fr 1fr;
      gap: 18px;
    }

    .gallery-tile {
      min-height: 270px;
      padding: 28px;
      display: flex;
      flex-direction: column;
      justify-content: end;
      border-radius: 18px;
      background:
        radial-gradient(circle at 80% 20%, #f5b957b0, transparent 25%),
        linear-gradient(140deg, #9f275d, #37152e);
    }

    .gallery-tile:first-child { min-height: 390px; }

    .gallery-tile:nth-child(2) {
      background:
        radial-gradient(circle at 15% 25%, #f5b9578c, transparent 30%),
        linear-gradient(140deg, #613253, #251228);
    }

    .gallery-tile small {
      color: var(--gold);
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: .1em;
    }

    .gallery-tile h3 {
      max-width: 430px;
      margin: 8px 0 0;
      font-size: clamp(1.5rem, 3vw, 2.2rem);
      line-height: 1.15;
    }

    .note {
      margin: 22px 0 0;
      color: #dacbd6;
      font-size: .9rem;
    }

    .news-card {
      min-height: 240px;
      padding: 30px;
      border: 1px solid #e9dce5;
      border-radius: 18px;
      background: white;
    }

    .news-card .tag {
      display: inline-block;
      padding: 5px 12px;
      margin-bottom: 30px;
      border-radius: 999px;
      color: var(--dark);
      background: var(--gold);
      font-weight: 700;
      font-size: .85rem;
    }

    .news-card h3 {
      font-size: 1.5rem;
      line-height: 1.2;
      margin-bottom: 10px;
    }

    .news-card p { color: var(--muted); }

    .contact-section {
      background: linear-gradient(120deg, #4a1739, #921d58);
      color: white;
    }

    .contact-layout {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 60px;
      align-items: start;
    }

    .contact-layout h2 {
      font-size: clamp(2.5rem, 5vw, 4rem);
      line-height: 1.08;
      letter-spacing: -.05em;
    }

    .contact-layout p { color: #f5e7f0; }

    .contact-form {
      padding: 30px;
      border-radius: 18px;
      background: white;
      color: var(--text);
    }

    .field { margin-bottom: 18px; }

    .field label {
      display: block;
      font-weight: 700;
      margin-bottom: 6px;
    }

    .field input, .field select, .field textarea {
      width: 100%;
      padding: 12px 14px;
      border: 1px solid #cfc3cb;
      border-radius: 8px;
      background: white;
      color: var(--text);
    }

    .field textarea {
      min-height: 110px;
      resize: vertical;
    }

    .contact-form .button { width: 100%; }

    .form-note {
      margin: 12px 0 0;
      color: var(--muted);
      font-size: .85rem;
    }

    .footer {
      background: #160c19;
      color: white;
      padding-block: 34px;
    }

    .footer-inner {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 20px;
    }

    .footer p { margin: 0; color: #c8bac6; }

    @media (max-width: 850px) {
      .menu-toggle { display: block; }

      .nav {
        display: none;
        position: absolute;
        top: 82px;
        left: 0;
        right: 0;
        padding: 24px 20px;
        flex-direction: column;
        align-items: stretch;
        gap: 18px;
        background: var(--dark);
      }

      .nav.is-open { display: flex; }

      .hero-inner {
        grid-template-columns: 1fr;
        min-height: auto;
        gap: 10px;
        padding-block: 70px 45px;
      }

      .hero-art { min-height: 270px; }
      .hero-art::before { width: 260px; }

      .cards { grid-template-columns: 1fr; }

      .gallery, .contact-layout {
        grid-template-columns: 1fr;
        gap: 18px;
      }

      .section-heading {
        display: block;
      }

      .section-heading p { margin-top: 16px; }
    }

    @media (max-width: 520px) {
      .container { width: min(100% - 32px, 1180px); }
      .section { padding-block: 70px; }
      .brand { font-size: 1rem; }
      .actions { flex-direction: column; }
      .actions .button { width: 100%; }
      .hero-art { min-height: 230px; }
      .art-label { padding: 20px; }
      .contact-form { padding: 22px; }
    }

    @media (prefers-reduced-motion: reduce) {
      html { scroll-behavior: auto; }
      .button { transition: none; }
    }
  </style>
</head>

<body>
  <a class="skip-link" href="#contenu">Aller au contenu</a>

  <header class="site-header">
    <div class="container header-inner">
      <a class="brand" href="#accueil" aria-label="Celebrity House Mali, accueil">
        CELEBRITY HOUSE <span>MALI</span>
      </a>

      <button
        class="menu-toggle"
        type="button"
        aria-controls="navigation"
        aria-expanded="false"
      >Menu</button>

      <nav class="nav" id="navigation" aria-label="Navigation principale">
        <a href="#accueil">Accueil</a>
        <a href="#services">Services</a>
        <a href="#realisations">Réalisations</a>
        <a href="#actualites">Actualités</a>
        <a href="#contact" class="button">Parlons de votre projet</a>
      </nav>
    </div>
  </header>

  <main id="contenu">
    <section class="hero" id="accueil" aria-labelledby="hero-title">
      <div class="container hero-inner">
        <div class="hero-copy">
          <p class="eyebrow">Promotion · Animation · Événementiel</p>
          <h1 id="hero-title">Faites rayonner <em>vos idées.</em></h1>
          <p>
            Celebrity House Mali accompagne la promotion de produits
            et les projets événementiels à Bamako.
          </p>
          <div class="actions">
            <a class="button" href="#contact">Présenter mon projet</a>
            <a class="button button-outline" href="#realisations">
              Découvrir nos réalisations
            </a>
          </div>
        </div>

        <div class="hero-art" aria-hidden="true">
          <div class="art-label">
            <strong>Des idées qui rencontrent leur public.</strong>
            <span>Celebrity House Mali</span>
          </div>
        </div>
      </div>
    </section>

    <section class="section" id="services" aria-labelledby="services-title">
      <div class="container">
        <div class="section-heading">
          <h2 id="services-title">Ce que nous faisons</h2>
          <p>
            Une première présentation des activités de l’agence,
            à préciser avec son équipe.
          </p>
        </div>

        <div class="cards">
          <article class="service-card">
            <span class="number">01</span>
            <h3>Promotion de produits</h3>
            <p>Présenter des produits au public et développer leur visibilité.</p>
          </article>

          <article class="service-card">
            <span class="number">02</span>
            <h3>Animation commerciale</h3>
            <p>Créer des rencontres entre les marques et leurs clients sur le terrain.</p>
          </article>

          <article class="service-card">
            <span class="number">03</span>
            <h3>Événementiel</h3>
            <p>Accompagner la préparation et la promotion d’événements.</p>
          </article>
        </div>
      </div>
    </section>

    <section class="section dark-section" id="realisations" aria-labelledby="realisations-title">
      <div class="container">
        <div class="section-heading">
          <h2 id="realisations-title">Sur le terrain</h2>
          <p>Un espace pour montrer les opérations et événements de l’agence en images.</p>
        </div>

        <div class="gallery">
          <article class="gallery-tile">
            <small>Exemple à confirmer</small>
            <h3>Promotion du thé Idéal Plus à Bamako</h3>
          </article>

          <article class="gallery-tile">
            <small>Galerie à compléter</small>
            <h3>Les prochaines réalisations de Celebrity House Mali</h3>
          </article>
        </div>

        <p class="note">
          Les visuels actuels sont décoratifs. Les photos réelles et les détails
          des projets seront ajoutés après validation.
        </p>
      </div>
    </section>

    <section class="section" id="actualites" aria-labelledby="actualites-title">
      <div class="container">
        <div class="section-heading">
          <h2 id="actualites-title">Actualités & événements</h2>
          <p>Les annonces et les temps forts de l’agence trouveront leur place ici.</p>
        </div>
        <div class="cards" id="news-list" aria-live="polite"></div>
      </div>
    </section>

    <section class="section contact-section" id="contact" aria-labelledby="contact-title">
      <div class="container contact-layout">
        <div>
          <p class="eyebrow">Contact</p>
          <h2 id="contact-title">Donnons vie à votre projet.</h2>
          <p>
            Une promotion, une animation ou un événement en préparation ?
            Décrivez votre besoin pour engager la discussion.
          </p>
        </div>

        <form class="contact-form" id="contact-form">
          <div class="field">
            <label for="name">Votre nom</label>
            <input id="name" name="name" required autocomplete="name">
          </div>

          <div class="field">
            <label for="phone">Votre téléphone</label>
            <input id="phone" name="phone" type="tel" required autocomplete="tel">
          </div>

          <div class="field">
            <label for="project">Votre projet</label>
            <select id="project" name="project" required>
              <option value="">Choisir un type de projet</option>
              <option>Promotion de produits</option>
              <option>Animation commerciale</option>
              <option>Événementiel</option>
              <option>Autre projet</option>
            </select>
          </div>

          <div class="field">
            <label for="message">Quelques détails</label>
            <textarea id="message" name="message" required></textarea>
          </div>

          <button class="button" type="submit">Préparer mon message WhatsApp</button>
          <p class="form-note">
            Le bouton ouvre WhatsApp avec un message prérempli.
            Vous pourrez le relire avant de l’envoyer.
          </p>
        </form>
      </div>
    </section>
  </main>

  <footer class="footer">
    <div class="container footer-inner">
      <a class="brand" href="#accueil">CELEBRITY HOUSE <span>MALI</span></a>
      <p>© <span id="year"></span> Celebrity House Mali · Bamako</p>
      <a href="https://www.facebook.com/celebrityhousemali"
         target="_blank" rel="noopener noreferrer">Facebook</a>
    </div>
  </footer>
    <script src="actualites.js" defer></script>
    <script>
    const menuButton = document.querySelector(".menu-toggle");
    const navigation = document.querySelector("#navigation");

    menuButton.addEventListener("click", () => {
      const isOpen = navigation.classList.toggle("is-open");
      menuButton.setAttribute("aria-expanded", String(isOpen));
    });

    navigation.querySelectorAll("a").forEach((link) => {
      link.addEventListener("click", () => {
        navigation.classList.remove("is-open");
        menuButton.setAttribute("aria-expanded", "false");
      });
    });

    document.querySelector("#year").textContent = new Date().getFullYear();

    document.querySelector("#contact-form").addEventListener("submit", (event) => {
      event.preventDefault();

      const form = event.currentTarget;
      if (!form.reportValidity()) return;

      const data = new FormData(form);
      const message = [
        "Bonjour Celebrity House Mali,",
        "",
        "Je souhaite vous parler d'un projet.",
        `Nom : ${data.get("name")}`,
        `Téléphone : ${data.get("phone")}`,
        `Type de projet : ${data.get("project")}`,
        `Détails : ${data.get("message")}`
      ].join("\n");

      // Numéro trouvé dans une fiche publique : à confirmer avec l'agence.
      const whatsappNumber = "22364031695";
      const url = `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(message)}`;

      window.open(url, "_blank", "noopener,noreferrer");
    });
    </script>
</body>
</html>