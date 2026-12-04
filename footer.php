<footer class="yj-footer" data-wpr-lazyrender="1">
  <div class="yj-footer__main">

    <div class="yj-footer__intro">
      <a class="yj-footer__logo" href="/" aria-label="Yo-Ji">
        <img src="/wp-content/uploads/revize/yoji-logo-2026.png" alt="Yo-Ji" width="300" height="147" loading="lazy" decoding="async">
      </a>
      <h2 class="yj-footer__title"><?= $yj_t(['tr' => 'Yo-Ji ile hayata<br>lezzetli bir mola.', 'en' => 'A little break,<br>your taste.']) ?></h2>
      <p class="yj-footer__text"><?= yj_h($yj_t(['tr' => 'Sen büyük bir merakla Yo-Ji’ye gelirsin. Biz malzemeleri getiririz.', 'en' => 'We bring the ingredients. You bring your taste and your curiosity.'])) ?></p>
      <p class="yj-footer__tag"><?= yj_h($yj_t(['tr' => 'Yoji neşe getirir.', 'en' => 'Yo-Ji brings joy.'])) ?></p>
      <p class="yj-footer__loc">
        <span><svg class="pin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.6"/></svg><?= yj_h($yj_t(['tr' => 'Alaçatı, Türkiye’de doğdu.', 'en' => 'Born in Alaçatı, Türkiye.'])) ?></span>
        <svg class="line" viewBox="0 0 160 14" preserveAspectRatio="none" aria-hidden="true"><path d="M3 9c20-6 34 3 54-1s34 4 54-1 30 2 46-1"/></svg>
      </p>
    </div>

    <div class="yj-footer__art" role="img" aria-label="<?= yj_h($yj_t(['tr' => 'Yo-Ji ekibi', 'en' => 'Yo-Ji team'])) ?>"></div>

    <div class="yj-footer__card">
      <div class="yj-footer__cols">
        <div class="yj-footer__col">
          <h3 class="yj-footer__colhead"><span>Explore</span></h3>
          <ul>
            <li><a href="/products.php#frozen-yogurt"><?= yj_h($yj_t(['tr' => 'Dondurulmuş Yoğurt', 'en' => 'Frozen Yogurt'])) ?></a></li>
            <li><a href="/products.php#frozen-yogurt">Açaí</a></li>
            <li><a href="/products.php#toppings"><?= yj_h($yj_t(['tr' => 'Toppingler', 'en' => 'Toppings'])) ?></a></li>
            <li><a href="/products.php#sauces"><?= yj_h($yj_t(['tr' => 'Soslar', 'en' => 'Sauces'])) ?></a></li>
          </ul>
        </div>
        <div class="yj-footer__col">
          <h3 class="yj-footer__colhead"><span>Yoji</span></h3>
          <ul>
            <li><a href="/story.php"><?= yj_h($yj_t(['tr' => 'Hikayemiz', 'en' => 'Our Story'])) ?></a></li>
            <li><a href="/locations.php"><?= yj_h($yj_t(['tr' => 'Şubeler', 'en' => 'Locations'])) ?></a></li>
            <li><a href="/contact.php#yoji-faq"><?= yj_h($yj_t(['tr' => 'SSS', 'en' => 'FAQs'])) ?></a></li>
            <li><a href="/contact.php"><?= yj_h($yj_t(['tr' => 'İletişim', 'en' => 'Contact'])) ?></a></li>
          </ul>
        </div>
      </div>
      <div class="yj-footer__meta">
        <div class="yj-footer__social">
          <a href="https://www.instagram.com/yojifrozen/" target="_blank" rel="noopener" aria-label="Instagram"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.3" cy="6.7" r="1.1" fill="currentColor" stroke="none"/></svg></a>
          <a href="https://www.tiktok.com/yojifrozen/" target="_blank" rel="noopener" aria-label="TikTok"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M16.6 3h-3.1v12.3a2.8 2.8 0 1 1-2.8-2.8c.3 0 .6 0 .8.1V9.4a5.9 5.9 0 1 0 5.1 5.8V9.1c1.1.8 2.5 1.3 3.9 1.3V7.3c-2.1 0-3.9-1.8-3.9-4.3z"/></svg></a>
          <a href="https://www.facebook.com/yojifrozen/" target="_blank" rel="noopener" aria-label="Facebook"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M14 8V6.4c0-.8.2-1.2 1.3-1.2H17V2h-2.6C11.2 2 10 3.6 10 6v2H7.5v3.3H10V22h4V11.3h2.8L17.3 8H14z"/></svg></a>
        </div>
        <div class="yj-footer__lang"><a class="<?= $yj_lang === 'tr' ? 'is-active' : '' ?>" href="?lang=tr" hreflang="tr">TR</a> / <a class="<?= $yj_lang === 'en' ? 'is-active' : '' ?>" href="?lang=en" hreflang="en">EN</a></div>
      </div>
    </div>
  </div>

  <div class="yj-footer__bar">
    <span>© 2026 YO-JI. <?= yj_h($yj_t(['tr' => 'Tüm hakları saklıdır.', 'en' => 'All rights reserved.'])) ?></span>
    <ul class="yj-footer__legal">
      <li><a href="https://yoji.com.tr/privacy-policy/"><?= yj_h($yj_t(['tr' => 'Gizlilik Politikası', 'en' => 'Privacy Policy'])) ?></a></li>
      <li><a href="#"><?= yj_h($yj_t(['tr' => 'Çerez Politikası', 'en' => 'Cookie Policy'])) ?></a></li>
      <li><a href="#">KVKK</a></li>
    </ul>
  </div>
</footer>

<script type="speculationrules">
{"prefetch":[{"source":"document","where":{"and":[{"href_matches":"/*"},{"not":{"href_matches":["/wp-*.php","/wp-admin/*","/wp-content/uploads/*","/wp-content/*","/wp-content/plugins/*","/wp-content/themes/yoji/*","/*\\?(.+)"]}},{"not":{"selector_matches":"a[rel~=\"nofollow\"]"}},{"not":{"selector_matches":".no-prefetch, .no-prefetch a"}}]},"eagerness":"conservative"}]}
</script>
<script id="wp-hooks-js" src="https://yoji.com.tr/wp-includes/js/dist/hooks.min.js?ver=f0f188028580e8dc1255"></script>
<script id="wp-i18n-js" src="https://yoji.com.tr/wp-includes/js/dist/i18n.min.js?ver=1dfe7db3940c23ea9216"></script>




<script id="wpcf7cf-scripts-js-extra">
var wpcf7cf_global_settings = {"ajaxurl":"https://yoji.com.tr/wp-admin/admin-ajax.php"};
//# sourceURL=wpcf7cf-scripts-js-extra
</script>

<script id="cf7mls-js-extra">
var cf7mls_object = {"ajax_url":"https://yoji.com.tr/wp-json/","is_rtl":"","disable_submit":"true","cf7mls_error_message":"","scroll_step":"true","scroll_first_error":"true","disable_enter_key":"false","check_step_before_submit":"true"};
//# sourceURL=cf7mls-js-extra
</script>

<!-- Tema JS paketi (Swiper, AOS + init, main.js). Kaynak tema klasöründe, cache bağımsız. -->
<script src="https://yoji.com.tr/wp-content/themes/yoji/js/yoji-bundle.js" defer></script>
<!-- Bundle'daki CF7 çekirdeği wpcf7.cached=1 ile geliyor ve sayfa yüklenince
     WordPress REST'ine "refill" isteği atıyor. Düz PHP sitede böyle bir uç nokta
     olmadığı için HTML dönüyor ve konsola JSON hatası düşüyor. Kapatıyoruz.
     (defer olduğu için bundle DOMContentLoaded'dan önce çalışır, load'dan önce yetişiriz.) -->
<script>
/* Menüde "Ürünler": üzerine gelince alt menü açılır (fare destekleyen cihazlarda),
   dokunmatikte ilk dokunuş açar, ikincisi sayfaya gider.
   Tema paketi menü linklerine kendi yönlendirmesini bağladığı için dinleyiciyi
   YAKALAMA (capture) aşamasında kuruyoruz; aksi halde direkt sayfaya gidiyor. */
document.addEventListener('DOMContentLoaded', function () {
  var menu = document.getElementById('menu-main-menu');
  if (!menu) return;
  var parents = menu.querySelectorAll('.menu-item-has-children > a');
  if (!parents.length) return;

  function closeAll(except) {
    parents.forEach(function (o) {
      if (o === except) return;
      o.classList.remove('active');
      o.setAttribute('aria-expanded', 'false');
    });
  }
  function openOne(a) {
    closeAll(a);
    a.classList.add('active');
    a.setAttribute('aria-expanded', 'true');
  }

  parents.forEach(function (a) { a.setAttribute('aria-expanded', 'false'); });

  /* capture: tema paketinin kendi click yonlendirmesinden once calissin */
  document.addEventListener('click', function (e) {
    var a = e.target.closest ? e.target.closest('#menu-main-menu .menu-item-has-children > a') : null;
    if (a) {
      if (a.classList.contains('active')) return;   /* zaten acik -> sayfaya git */
      e.preventDefault();
      e.stopPropagation();
      openOne(a);
      return;
    }
    if (!e.target.closest || !e.target.closest('#menu-main-menu .menu-item-has-children')) closeAll(null);
  }, true);

  /* fare destekleyen cihazlarda uzerine gelince acilsin */
  if (window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
    parents.forEach(function (a) {
      var li = a.parentElement;
      li.addEventListener('mouseenter', function () { openOne(a); });
      li.addEventListener('mouseleave', function () {
        a.classList.remove('active');
        a.setAttribute('aria-expanded', 'false');
      });
    });
  }
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
  if (!window.wpcf7) return;
  wpcf7.cached = 0;  /* önbellek "refill" isteğini kapat */
  /* Bundle'daki CF7 çekirdeği .wpcf7-form sınıflı formları başlatıp WordPress
     REST'ine istek atıyor (bu sitede WP yok -> JSON hatası) ve forma kalıcı
     'submitting' sınıfı ekleyebiliyor. CF7'nin DOMContentLoaded dinleyicisi
     bizimkinden SONRA çalıştığı için sınıfı bu tik boyunca kaldırıp aynı frame
     içinde geri veriyoruz: CF7 formu görmez, görsel olarak hiçbir şey değişmez. */
  var w = document.querySelectorAll('.wpcf7');   /* CF7 çekirdeği ".wpcf7 > form" ile arıyor */
  if (!w.length) return;
  w.forEach(function (el) { el.classList.remove('wpcf7'); });
  setTimeout(function () { w.forEach(function (el) { el.classList.add('wpcf7'); }); }, 0);
});
</script></body>

</html>