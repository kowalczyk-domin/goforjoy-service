<!DOCTYPE html>
<html lang="pl">
  <head>
    <!-- GOOGLE CONSENT MODE v2 -->
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}

  // DOMYŚLNIE: brak zgody
  gtag("consent", "default", {
    ad_storage: "denied",
    analytics_storage: "denied",
    ad_user_data: "denied",
    ad_personalization: "denied"
  });
</script>

<!-- GA4 – NIE AKTYWNE do czasu zgody -->
<script
  id="ga4-script"
  type="text/plain"
  data-id="G-W3T5593JP1"
></script>

    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="css/main.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Lora:wght@400;700&display=swap"
      rel="stylesheet"
    />
    <link rel="icon" href="imgs/navbar/logo.png" type="image/png">


    <title>GoForJoy – ręcznie tworzone produkty relaksacyjne</title>

    <!-- SEO -->
    <meta property="og:title" content="GoForJoy – ręcznie tworzone produkty relaksacyjne" />
    <meta name="og:description" content="GoForJoy to ręcznie tworzone produkty relaksacyjne i wyjątkowe rękodzieło. Poznaj nasze produkty, opinie klientów i skontaktuj się z nami." />
    <meta property="og:url" content="https://goforjoy.pl/">
    <meta property="og:type" content="website">
    <meta property="og:image" content="https://goforjoy.pl/imgs/navbar/logo.png">
    <meta name="keywords" content="GFJ, produkty, rękodzieło" />

    <!-- GA4 (placeholder) -->
    <!-- <script>/* GA4 CODE */</script> -->
  </head>

  <body>
    <div id="maintenance-overlay">
  <div class="maintenance-box horizontal">

    <!-- LEWA STRONA -->
    <div class="maintenance-left">
      <img src="imgs/navbar/logo.png" alt="GoForJoy" class="maintenance-logo">
    </div>

    <!-- PRAWA STRONA -->
    <div class="maintenance-right">
      <h1>🚧 Strona w przebudowie</h1>
      <p>
        Pracujemy nad ulepszeniami.<br>
        Wrócimy wkrótce!
      </p>
      <div id="clock"></div>
    </div>

  </div>
</div>



    <!-- NAVBAR STICKY -->
    <header>
        <nav class="navbar">
          <div class="navbar-left">
            <img src="imgs/navbar/logo.png" class="logo" alt="Logo GoForJoy – ręcznie tworzone produkty relaksacyjne" onclick="window.location.href='/admin/login.php'"/>
            <span class="brand-mobile">Relaks na każdy dzień</span>
          </div>

          <button class="hamburger" id="hamburger">
            <span></span>
            <span></span>
            <span></span>
          </button>

          <ul class="nav-links" id="nav-links">
            <li><a href="#products">Produkty GFJ</a></li>
            <li><a href="#about">O nas</a></li>
            <li><a href="#recommended">Polecamy</a></li>
            <li><a href="#contact">Kontakt</a></li>
            <li><a href="#cooperation">Współpraca</a></li>
          </ul>
        </nav>
    </header>

    <!-- HERO SECTION -->
    <section id="hero" class="fullscreen">
      <div class="hero-content">
        <!-- ZDJĘCIE 1 -->
        <img src="dynamic-content/hero-1.png" alt="Ręcznie tworzone produkty relaksacyjne GoForJoy – fotografia marki" class="hero-img-1" />
<h1 class="hero-h1">
      Ręcznie tworzone produkty relaksacyjne
    </h1>


        <!-- ZDJĘCIE 2 - NOWE -->
        <div class="hero-shape"></div>
        <img src="dynamic-content/hero-2.png" alt="Detale rękodzieła GoForJoy – produkty relaksacyjne handmade" class="hero-img-2" />
      </div>
      <!-- TREŚĆ -->
      <p></p>
    </section>

    <!-- PRODUKTY GFJ – KARUZELA -->
    <section id="products" class="fullscreen">
      <h2>Produkty GFJ</h2>

      <div class="carousel">
        <button class="prev-old">‹</button>

        <div class="carousel-track">
          <!-- Produkt (dynamiczny z panelu admina) -->

          <div class="product-image-wrapper">
            <div class="product-shape"></div>
            <img
              src="products/product-2.png"
              alt="Ręcznie robiony produkt relaksacyjny GoForJoy – handmade"
              class="product-img"
            />
          </div>
          <div class="product-info">
            <h3>Nazwa produktu</h3>
            <span class="price">199 zł</span>
            <p>
              Lorem ipsum dolor sit amet, consectetur adipiscing elit. Maecenas
              felis massa, porttitor vel suscipit ac, commodo id est.
            </p>
          </div>
          <div class="carousel-controls">
            <button class="control prev-product">‹</button>
            <button class="control next-product">›</button>
          </div>
        </div>

        <button class="next-old">›</button>
      </div>
      <!-- NOWE PRZYCISKI -->
    </section>

    <!-- PARĘ SŁÓW O NAS -->
    <section id="about" class="fullscreen">
      <div class="about-header"><h2>Parę słów o nas</h2></div>

      <!-- A: 3 AKAPITY -->

      <div class="about-text">
        <div class="text-box">
          <img src="" class="about-icon" />

          <p class="line1"></p>

          <p class="line2"></p>
        </div>

        <div class="text-box">
          <img src="" class="about-icon" />

          <p class="line1"></p>

          <p class="line2"></p>
        </div>

        <div class="text-box">
          <img src="" class="about-icon" />

          <p class="line1"></p>

          <p class="line2"></p>
        </div>
      </div>

      <!-- B: ZDJĘCIE + PODKŁADKA -->
      <div class="about-image-wrapper">
        <div class="image-bg"></div>
        <img src="" alt="Zespół GoForJoy tworzący ręcznie produkty relaksacyjne" class="about-image" />
      </div>
    </section>

    <!-- REKOMENDOWANE PRODUKTY -->
    <section id="recommended" class="fullscreen">
      <h2>Polecane produkty</h2>
      <div class="recommended-wrapper">
        <!-- === ITEM 1 === -->
        <div class="recommended-item">
          <!-- Wiersz 1 -->
          <div class="row-top">
            <!-- Lewy tekst -->
            <div class="left-content">
              <h3></h3>
              <p></p>
            </div>

            <!-- Prawy obraz -->
            <div class="right-image">
              <img src="imgs/rec/rec-1.png" alt="Ręcznie wykonany produkt relaksacyjny GoForJoy – propozycja premium" />
            </div>

            <!-- PODKŁADKA — dynamiczna między środkami obu kolumn -->
            <div class="mid-shape"></div>
          </div>

          <!-- Wiersz 2: dodatkowy opis -->
          <div class="row-bottom">
            <p></p>
          </div>
        </div>

        <!-- === ITEM 2 (analogicznie) === -->
        <div class="recommended-item">
          <div class="row-top">
            <div class="left-image">
              <img src="imgs/rec/rec-2.png" alt="Polecany produkt relaksacyjny GoForJoy – rękodzieło handmade" />
            </div>

            <div class="right-content">
              <h3></h3>
              <p></p>
            </div>

            <div class="mid-shape"></div>
          </div>

          <div class="row-bottom">
            <p></p>
          </div>
        </div>
      </div>
    </section>

    <!-- OPINIE KLIENTÓW -->
    <section id="reviews" class="fullscreen">
      <h2>Opinie klientów</h2>

      <div class="reviews-container">
        <div class="review">
          <p>
            "Maecenas felis massa, porttitor vel suscipit ac, commodo id est."
          </p>
          <div class="stars">★★★★★</div>
          <span class="client-name">Asia</span>
        </div>
        <div class="review">
          <p>
            "Maecenas felis massa, porttitor vel suscipit ac, commodo id est."
          </p>
          <div class="stars">★★★★★</div>
          <span class="client-name">Basia</span>
        </div>
        <div class="review">
          <p>
            "Maecenas felis massa, porttitor vel suscipit ac, commodo id est."
          </p>
          <div class="stars">★★★★★</div>
          <span class="client-name">Kasia</span>
        </div>
      </div>
    </section>

    <!-- KONTAKT -->
    <section id="contact" class="fullscreen">
      <h2>Kontakt</h2>

      <form id="contact-form">
        <label>Imię <input type="text" name="name" required /></label>
        <label>E-mail <input type="email" name="email" required /></label>

        <label
          >Typ zgłoszenia
          <select name="type">
            <option>Opinia</option>
            <option>Zamówienie</option>
            <option>Dostępność</option>
            <option>Potrzebne informacje</option>
          </select>
        </label>

        <label
          >Wiadomość
          <textarea name="message" required></textarea>
        </label>

        <label class="checkbox">
          <input type="checkbox" required />
          Akceptuję politykę prywatności
        </label>

        <button type="submit">Wyślij</button>
      </form>

      <div id="confirmation" style="display: none">
        Dziękujemy! Wiadomość została wysłana.
      </div>
    </section>

    <!-- WSPÓŁPRACA – ACCORDION -->
    <section id="cooperation" class="fullscreen">
      <h2>Współpraca</h2>

      <div class="coop-wrapper">
        <!-- 1. WPROWADZENIE -->
        <div class="coop-box intro">
          <p></p>
        </div>

        <!-- 2. ZDJĘCIE -->
        <div class="coop-image">
          <img src="" alt="Relaks z ręcznie wykonaną poduszką GoForJoy" />
        </div>

        <!-- 3. DROPDOWN #1 -->
        <div class="coop-dropdown">
          <button class="dropdown-toggle">
            Sprawdź dlaczego warto z nami współpracować?
            <span class="arrow">▼</span>
          </button>

          <div class="dropdown-content">
            <div class="reason">
              <img
                src="imgs/coop/pointer.png"
                alt="Powód współpracy z marką GoForJoy"
                class="reason-icon"
              />
              <p></p>
            </div>

            <div class="reason">
              <img
                src="imgs/coop/pointer.png"
                alt="Powód współpracy z marką GoForJoy"
                class="reason-icon"
              />
              <p></p>
            </div>

            <div class="reason">
              <img
                src="imgs/coop/pointer.png"
                alt="Powód współpracy z marką GoForJoy"
                class="reason-icon"
              />
              <p></p>
            </div>

            <div class="reason">
              <img
                src="imgs/coop/pointer.png"
                alt="Powód współpracy z marką GoForJoy"
                class="reason-icon"
              />
              <p></p>
            </div>
          </div>
        </div>

        <!-- 3. DROPDOWN #2 -->
        <div class="coop-dropdown coop-carousel">
          <button class="dropdown-toggle">
            Dla kogo tworzymy?
            <span class="arrow">▼</span>
          </button>

          <div class="dropdown-content categories">
            <div class="category-card">
              <div class="card-inner">
                <div class="card-text">
                  <h3></h3>
                  <p></p>
                </div>

                <div class="card-image">
                  <img src="" alt="Produkty relaksacyjne GoForJoy dla klientów indywidualnych" />
                </div>
              </div>

              <div class="card-nav">
                <button class="nav-btn-prev">Wstecz</button>
                <button class="nav-btn-next">Do przodu</button>
              </div>
            </div>
          </div>
        </div>
        <!-- 5. ZAPRASZAMY DO KONTAKTU -->
        <div class="coop-box contact-box">
          <h3>Zapraszamy do kontaktu</h3>
          <p></p>
          <h3 class="ending"></h3>
        </div>
      </div>
    </section>

    <!-- FOOTER -->
<footer>
  <p>© 2025 GFJ – Wszystkie prawa zastrzeżone.</p>

  <div class="footer-links">
    <a href="#" class="open-privacy">Polityka Prywatności</a>
    <span>•</span>
    <a href="#" id="reset-cookies">Cofnij zgodę na cookies</a>
  </div>
</footer>



    <!-- OVERLAY (tło za panelem) -->
    <div id="mobile-overlay"></div>

    <!-- PANEL MENU Z PRAWEJ -->
    <nav id="mobile-menu">
      <ul>
        <li>
          <a href="#hero">
            <img src="icons-svg/start.svg" class="menu-icon" alt="Start – strona główna GoForJoy"/>Start</a
          >
        </li>
        <li>
          <a href="#products"
            ><img src="icons-svg/products.svg" class="menu-icon" alt="Produkty GoForJoy"/>Produkty GFJ</a
          >
        </li>
        <li>
          <a href="#about"
            ><img src="icons-svg/about.svg" class="menu-icon" alt="O nas – GoForJoy" />O nas</a
          >
        </li>
        <li>
          <a href="#recommended"
            ><img src="icons-svg/recommended.svg" class="menu-icon" alt="Polecane produkty GoForJoy" />Polecane</a
          >
        </li>
        <li>
          <a href="#reviews"
            ><img src="icons-svg/review.svg" class="menu-icon" alt="Opinie klientów GoForJoy" />Opinie klientów</a
          >
        </li>
        <li>
          <a href="#contact"
            ><img src="icons-svg/contact.svg" class="menu-icon" alt="Kontakt z GoForJoy" />Kontakt</a
          >
        </li>
        <li>
          <a href="#cooperation"
            ><img src="icons-svg/coop.svg" class="menu-icon" alt="Współpraca z marką GoForJoy" />Współpraca</a
          >
        </li>
      </ul>
    </nav>
    <!-- COOKIES BANNER -->
    <div id="cookie-banner" class="cookie-banner">
      <div class="cookie-text">
        🍪 Serwis wykorzystuje cookies niezbędne do prawidłowego funkcjonowania strony oraz cookies analityczne, które są przetwarzane wyłącznie po uzyskaniu zgody użytkownika.
Szczegóły znajdziesz w 
        <a href="#" class="open-privacy">Polityce Prywatności</a>.
      </div>

      <div class="cookie-buttons">
        <button id="cookie-accept" class="cookie-btn accept">Akceptuję</button>
        <button id="cookie-decline" class="cookie-btn decline">Odrzucam</button>
      </div>
    </div>

    <!-- PRIVACY POPUP OVERLAY -->
    <div id="privacy-overlay" class="privacy-overlay"></div>

    <!-- PRIVACY POPUP MODAL -->
    <div id="privacy-modal" class="privacy-modal">
      <div class="privacy-content">
        <button id="close-privacy" class="close-privacy">✕</button>

        <h2>Polityka Prywatności</h2>

        <div class="privacy-scroll">
  <p><strong>Data aktualizacji: 12.12.2025 r.</strong></p>

  <h3>1. Informacje ogólne</h3>
  <p>
    Niniejsza Polityka Prywatności określa zasady przetwarzania danych osobowych
    użytkowników serwisu <strong>GoForJoy.pl</strong> oraz wykorzystywania plików
    cookies.
  </p>

  <h3>2. Administrator danych</h3>
  <p>Administratorem danych osobowych użytkowników serwisu są:</p>
  <ul>
    <li><strong>Marlena Krzysik</strong></li>
    <li><strong>Marlena Marczak</strong></li>
  </ul>
  <p>
    Kontakt w sprawach związanych z ochroną danych osobowych:<br />
    e-mail: <strong>goforjoy@yahoo.com</strong>
  </p>

  <h3>3. Zakres przetwarzanych danych</h3>
  <p>Za pośrednictwem formularza kontaktowego przetwarzane mogą być:</p>
  <ul>
    <li>imię,</li>
    <li>adres e-mail,</li>
    <li>typ zgłoszenia,</li>
    <li>treść wiadomości.</li>
  </ul>

  <p>Podczas korzystania ze strony mogą być zbierane również dane techniczne:</p>
  <ul>
    <li>adres IP (w formie zanonimizowanej),</li>
    <li>informacje o urządzeniu i przeglądarce,</li>
    <li>cookies techniczne,</li>
    <li>cookies analityczne – wyłącznie po wyrażeniu zgody.</li>
  </ul>

  <h3>4. Cele i podstawy prawne przetwarzania</h3>
  <ul>
    <li>
      <strong>Obsługa zapytań przesyłanych przez formularz kontaktowy</strong>
      – art. 6 ust. 1 lit. b RODO (działania na żądanie użytkownika).
    </li>
    <li>
      <strong>Zapewnienie prawidłowego działania serwisu</strong>
      – art. 6 ust. 1 lit. f RODO (prawnie uzasadniony interes administratora).
    </li>
    <li>
      <strong>Analiza statystyk ruchu na stronie (Google Analytics 4)</strong>
      – art. 6 ust. 1 lit. a RODO (zgoda użytkownika).
    </li>
  </ul>

  <h3>5. Odbiorcy danych</h3>
  <p>Dane mogą być przekazywane następującym podmiotom:</p>
  <ul>
    <li><strong>home.pl</strong> – dostawca hostingu,</li>
    <li>
      <strong>Google Ireland Ltd.</strong> – w zakresie korzystania z Google
      Analytics 4, wyłącznie po wyrażeniu zgody,
    </li>
    <li>organy publiczne – jeżeli obowiązek taki wynika z przepisów prawa.</li>
  </ul>
  <p>Dane nie są sprzedawane ani wykorzystywane do celów marketingowych.</p>

  <h3>6. Okres przechowywania danych</h3>
  <ul>
    <li>dane z formularza kontaktowego – maksymalnie do 12 miesięcy,</li>
    <li>cookies analityczne – zgodnie z polityką Google,</li>
    <li>cookies techniczne – do czasu ich wygaśnięcia lub usunięcia.</li>
  </ul>

  <h3>7. Prawa użytkownika</h3>
  <p>Użytkownik ma prawo do:</p>
  <ul>
    <li>dostępu do danych,</li>
    <li>ich sprostowania,</li>
    <li>usunięcia danych,</li>
    <li>ograniczenia przetwarzania,</li>
    <li>wniesienia sprzeciwu,</li>
    <li>przenoszenia danych,</li>
    <li>cofnięcia zgody w dowolnym momencie.</li>
  </ul>
  <p>
    W celu realizacji swoich praw należy skontaktować się pod adresem:
    <strong>goforjoy@yahoo.com</strong>.
  </p>

  <h3>8. Cookies</h3>
  <p>Serwis wykorzystuje:</p>
  <ul>
    <li>
      <strong>cookies niezbędne</strong> – wymagane do prawidłowego działania
      strony,
    </li>
    <li>
      <strong>cookies analityczne</strong> – wykorzystywane wyłącznie po
      wyrażeniu zgody użytkownika.
    </li>
  </ul>
  <p>
    Zgoda na cookies analityczne może zostać cofnięta w dowolnym momencie poprzez
    kliknięcie przycisku <strong>„Reset Cookies”</strong> dostępnego w stopce
    strony.
  </p>

  <h3>9. Przekazywanie danych poza EOG</h3>
  <p>
    Korzystanie z Google Analytics 4 może wiązać się z przekazywaniem danych do
    państw trzecich (np. USA). Przekazywanie odbywa się zgodnie z obowiązującymi
    mechanizmami ochrony danych przewidzianymi przez prawo UE.
  </p>

  <h3>10. Dobrowolność podania danych</h3>
  <p>
    Podanie danych osobowych jest dobrowolne, jednak niezbędne do skorzystania z
    formularza kontaktowego.
  </p>

  <h3>11. Profilowanie</h3>
  <p>
    Serwis nie stosuje profilowania ani zautomatyzowanego podejmowania decyzji.
  </p>

  <h3>12. Zmiany polityki prywatności</h3>
  <p>
    Polityka Prywatności może być aktualizowana. Aktualna wersja jest zawsze
    dostępna na stronie GoForJoy.pl.
  </p>
</div>

      </div>
    </div>

    <!-- MENU + SCROLL -->
    <script src="js/menu.js"></script>
    <script src="js/smooth-scroll.js"></script>

    <!-- BLOKADA DESKTOPU -->
    <script src="js/block.js"></script>

    <!-- SEKCJE DYNAMICZNE -->
    <script src="js/products.js"></script>
    <script src="js/recommended.js"></script>
    <script src="js/coop-carousel.js"></script>
    <script src="js/coop-main.js"></script>
    <script src="js/about.js"></script>
    <script src="js/hero.js"></script>
    <script src="js/reviews.js"></script>
    <script src="js/contact.js"></script>
    <script src="js/privacy.js"></script>

    <!-- RODO + GA4 -->
    <script src="js/cookies.js"></script>
  </body>
</html>
