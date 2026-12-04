<?php
include 'header.php';
?>

<section  class="page-header">
   <div  class="page-header-background" style="background: url(/wp-content/uploads/revize/contact-banner.jpg);"></div>
</section>

<section class="yj-page-head">
   <div class="wrapper">
      <h1 class="page-title"><span class="underlined" data-aos="line-text"><b><?= yj_h($yj_t(['tr' => 'İletişim', 'en' => 'Contact us'])) ?></b></span></h1>
   </div>
</section>

<section  class="contact-section">
   <div  class="wrapper">
      <div  class="grid-box link-box-yoji row-2 story">

         <div class="row-list no-animate" data-aos="fade-up" data-aos-delay="600" data-aos-duration="600" data-aos-once="true">
            <a href="mailto:career@yoji.com.tr">
               <div class="row" style="background: url(/wp-content/uploads/revize/career.jpg);"></div>
               <span class="name-links name-links--below"><span class="underlined" data-aos="line-text"><b><?= yj_h($yj_t(['tr' => 'Kariyer', 'en' => 'Careers'])) ?></b></span></span>
            </a>
            <p style="text-align: center;"><?= yj_h($yj_t(['tr' => 'Bizimle çalışmak ister misin?', 'en' => 'Want to work with us?'])) ?></p>
            <a href="mailto:career@yoji.com.tr" class="read-more"><?= yj_h($yj_t(['tr' => 'BAŞVUR', 'en' => 'APPLY NOW'])) ?></a>
         </div>

         <div class="row-list no-animate" data-aos="fade-up" data-aos-delay="800" data-aos-duration="600" data-aos-once="true">
            <a href="https://wa.me/905322314198?text=Merhaba%2C%20Yo-Ji%20franchise%20f%C4%B1rsatlar%C4%B1%20hakk%C4%B1nda%20bilgi%20almak%20istiyorum." target="_blank" rel="noopener">
               <div class="row" style="background: url(/wp-content/uploads/revize/franchise.jpg);"></div>
               <span class="name-links name-links--below"><span class="underlined" data-aos="line-text"><b><?= yj_h($yj_t(['tr' => 'Franchise', 'en' => 'Franchising'])) ?></b></span></span>
            </a>
            <p style="text-align: center;"><?= yj_h($yj_t(['tr' => 'Kendi Yoji şubeni açmak ister misin? Franchise fırsatlarımız hakkında konuşmak ve seni tanımak isteriz. Bizimle iletişime geç!', 'en' => 'Interested in opening your own Yoji? We offer franchise opportunities and would love to hear from you. Get in touch!'])) ?></p>
            <a href="https://wa.me/905322314198?text=Merhaba%2C%20Yo-Ji%20franchise%20f%C4%B1rsatlar%C4%B1%20hakk%C4%B1nda%20bilgi%20almak%20istiyorum." target="_blank" rel="noopener" class="read-more"><?= yj_h($yj_t(['tr' => 'BİLGİ AL', 'en' => 'ENQUIRE NOW'])) ?></a>
         </div>

      </div>
   </div>
</section>

<section  class="contact-form-section" id="contact-form-section">
   <div  class="wrapper">

      <div  class="contact-form-box">

<!-- WhatsApp formu: data-whatsapp = ülke kodu ile başlayan numara, + ve boşluk olmadan (örn. 905551112233) -->
<div class="wpcf7">
<!-- CF7 çekirdeği bu bloğu arıyor; yoksa null hatası veriyor. Ekran okuyucular için de doğru. -->
<div class="screen-reader-response"><p role="status" aria-live="polite" aria-atomic="true"></p><ul></ul></div>
<form class="wpcf7-form" id="yj-wa-form" data-whatsapp="905322314198" aria-label="Contact form" novalidate>
<!-- Temadaki CF7 koşullu-alan betiği .wpcf7-form sınıflı her formu başlatmaya çalışıyor.
     Bu form gerçek bir CF7 formu olmadığı için aşağıdaki boş yapılandırma veriliyor;
     betik hata vermek yerine sessizce devre dışı kalır. -->
<input type="hidden" name="_wpcf7cf_options" value='{"form_id":0,"conditions":[],"settings":{"animation":"no-animation","animation_intime":0,"animation_outtime":0}}' />
<input type="hidden" name="_wpcf7cf_hidden_group_fields" value="[]" />
<input type="hidden" name="_wpcf7cf_hidden_groups" value="[]" />
<input type="hidden" name="_wpcf7cf_visible_groups" value="[]" />
<input type="hidden" name="_wpcf7cf_repeaters" value="[]" />
<input type="hidden" name="_wpcf7cf_steps" value="[]" />
<p><b><?= yj_h($yj_t(['tr' => 'Merhaba!', 'en' => 'Hi there!'])) ?></b><br />
<?= yj_h($yj_t(['tr' => 'Benim adım', 'en' => 'My name is'])) ?> <span class="wpcf7-form-control-wrap"><input size="40" maxlength="80" class="wpcf7-form-control wpcf7-text your-name" aria-required="true" placeholder="<?= yj_h($yj_t(['tr' => 'Adın Soyadın', 'en' => 'Your name'])) ?>" value="" type="text" name="name" autocomplete="name" /></span><br />
<?= yj_h($yj_t(['tr' => 'Yoji ekibiyle konuşmak istediğim konu:', 'en' => 'and I want to chat to the yo-team about'])) ?> <span class="wpcf7-form-control-wrap"><select class="wpcf7-form-control wpcf7-select limit contact-subject" aria-required="true" name="subject">
<option value="" disabled selected><?= yj_h($yj_t(['tr' => 'Konu seç', 'en' => 'Choose a topic'])) ?></option>
<option value="Soru / Geri bildirim"><?= yj_h($yj_t(['tr' => 'Soru / Geri bildirim', 'en' => 'Question or Feedback'])) ?></option>
<option value="Şube ve çalışma saatleri"><?= yj_h($yj_t(['tr' => 'Şube ve çalışma saatleri', 'en' => 'Locations &amp; opening hours'])) ?></option>
<option value="İş birliği"><?= yj_h($yj_t(['tr' => 'İş birliği', 'en' => 'Collaboration'])) ?></option>
<option value="Diğer"><?= yj_h($yj_t(['tr' => 'Diğer', 'en' => 'Something else'])) ?></option>
</select></span>
</p>
<p><span class="wpcf7-form-control-wrap"><textarea cols="40" rows="10" maxlength="1000" class="wpcf7-form-control wpcf7-textarea your-message" aria-required="true" placeholder="<?= yj_h($yj_t(['tr' => 'Size söylemek istediklerim...', 'en' => 'My message is...'])) ?>" name="message"></textarea></span>
<span class="send-btn"><input class="wpcf7-form-control wpcf7-submit" type="submit" value="<?= yj_h($yj_t(['tr' => 'GÖNDER', 'en' => 'Send'])) ?>" /></span>
</p>
<div class="wpcf7-response-output" aria-hidden="true"></div>
<p class="form-processing"><?= yj_h($yj_t(['tr' => 'WhatsApp açılıyor...', 'en' => 'Opening WhatsApp...'])) ?>
</p>
<p class="form-success" role="status" aria-live="polite"><?= yj_h($yj_t(['tr' => 'Teşekkürler! WhatsApp açılıyor, oradan göndere basman yeter.', 'en' => 'Thank you! WhatsApp is opening, just press send there.'])) ?>
</p>
</form>
</div>

      </div>
   </div>
</section>

<section  class="faq-section" id="yoji-faq">
   <div  class="wrapper">
      <h3 class="title-faq"><span class="underlined" data-aos="line-text"><b><?= yj_h($yj_t(['tr' => 'SSS', 'en' => 'FAQs'])) ?></b></span></h3>
      <div  class="grid-box row-2-1">
                     <div class="container">
                                 
                  <div class="panels">
                     <div class="relative">
                        <div class="panel-heading">
                           <span class="panel-title"><?= yj_h($yj_t(['tr' => 'Yoji deneyimi nasıl işliyor?', 'en' => 'How does Yoji work?'])) ?></span>
                        </div>
                     </div>

                     <div class="panel-collapse">
                        <div class="panel-body">
                           <p><?= yj_h($yj_t(['tr' => 'Frozen Yogurt veya Açaí lezzetini seçerek başla. Ardından sevdiğin meyveleri, topping’leri ve sosları ekleyerek tamamen sana özel bir Yo-Ji yarat.', 'en' => 'Start with your favourite Frozen Yogurt or Açaí, then add fruit, toppings and sauces to create a bowl entirely your own.'])) ?></p>
                        </div>
                     </div>
                  </div>

                  <div class="panels">
                     <div class="relative">
                        <div class="panel-heading">
                           <span class="panel-title"><?= yj_h($yj_t(['tr' => 'Vegan veya süt ürünü içermeyen seçenekleriniz var mı?', 'en' => 'Do you offer vegan or dairy-free options?'])) ?></span>
                        </div>
                     </div>

                     <div class="panel-collapse">
                        <div class="panel-body">
                           <p><?= yj_h($yj_t(['tr' => 'Bazı ürünlerimiz vegan veya süt ürünü içermeyen seçeneklerden oluşabilir. Ürün çeşitlerimiz değişiklik gösterebildiği için sipariş vermeden önce mağazalarımızdaki ürün bilgilerini inceleyebilir veya ekibimize danışabilirsin.', 'en' => 'Selected products may be vegan or dairy-free. Our range can vary, so please check the product information in store or ask our team before ordering.'])) ?></p>
                        </div>
                     </div>
                  </div>

                  <div class="panels">
                     <div class="relative">
                        <div class="panel-heading">
                           <span class="panel-title"><?= yj_h($yj_t(['tr' => 'Ürünleriniz glutensiz mi?', 'en' => 'Are your products gluten-free?'])) ?></span>
                        </div>
                     </div>

                     <div class="panel-collapse">
                        <div class="panel-body">
                           <p><?= yj_h($yj_t(['tr' => 'Bazı içeriklerimiz gluten içermeyebilir. Ancak ürünlerimiz ortak bir alanda hazırlanır ve sunulur. Gluten alerjin veya intoleransın varsa kaseni hazırlamadan önce ekibimize danışmanı öneririz.', 'en' => 'Some of our ingredients may not contain gluten, but our products are prepared and served in a shared environment. If you have an allergy or intolerance, please speak to our team before making your bowl.'])) ?></p>
                        </div>
                     </div>
                  </div>

                  <div class="panels">
                     <div class="relative">
                        <div class="panel-heading">
                           <span class="panel-title"><?= yj_h($yj_t(['tr' => 'Alerjen bilgilerine nereden ulaşabilirim?', 'en' => 'Where can I find allergen information?'])) ?></span>
                        </div>
                     </div>

                     <div class="panel-collapse">
                        <div class="panel-body">
                           <p><?= yj_h($yj_t(['tr' => 'Alerjen bilgilerine mağazalarımızdan ulaşabilirsin. Ekibimiz, bazlarımızın, topping’lerimizin ve soslarımızın içerikleri ile alerjen bilgileri konusunda sana yardımcı olacaktır.', 'en' => 'Allergen information is available in store. Our team can help you check the ingredients and allergen details of our bases, toppings and sauces.'])) ?></p>
                        </div>
                     </div>
                  </div>

                  <div class="panels">
                     <div class="relative">
                        <div class="panel-heading">
                           <span class="panel-title"><?= yj_h($yj_t(['tr' => 'Frozen Yogurt ve Açaí’yi aynı kasede karıştırabilir miyim?', 'en' => 'Can I mix Frozen Yogurt and Açaí in the same bowl?'])) ?></span>
                        </div>
                     </div>

                     <div class="panel-collapse">
                        <div class="panel-body">
                           <p><?= yj_h($yj_t(['tr' => 'Elbette! Yoji’de lezzetin kurallarını sen belirlersin. Bazlarını karıştır, favori lezzetlerini ekle ve Yo-Ji’ni tam istediğin gibi yarat.', 'en' => 'Absolutely. There are no rules at Yoji. Mix your bases, add your favourites and make it exactly the way you like it.'])) ?></p>
                        </div>
                     </div>
                  </div>

                  <div class="panels">
                     <div class="relative">
                        <div class="panel-heading">
                           <span class="panel-title"><?= yj_h($yj_t(['tr' => 'Topping ve sos çeşitleriniz değişiyor mu?', 'en' => 'Do your toppings and sauces change?'])) ?></span>
                        </div>
                     </div>

                     <div class="panel-collapse">
                        <div class="panel-body">
                           <p><?= yj_h($yj_t(['tr' => 'Evet! Bazı lezzetlerimiz ve topping çeşitlerimiz mevsime, ürün bulunabilirliğine ve Yoji menüsüne eklenen yeni lezzetlere göre değişiklik gösterebilir.', 'en' => 'Yes. Some flavours and toppings may change depending on season, availability and new additions to the Yoji menu.'])) ?></p>
                        </div>
                     </div>
                  </div>

                  <div class="panels">
                     <div class="relative">
                        <div class="panel-heading">
                           <span class="panel-title"><?= yj_h($yj_t(['tr' => 'Taze meyve kullanıyor musunuz?', 'en' => 'Do you use fresh fruit?'])) ?></span>
                        </div>
                     </div>

                     <div class="panel-collapse">
                        <div class="panel-body">
                           <p><?= yj_h($yj_t(['tr' => 'Evet! Topping ve sos çeşitlerimizin yanı sıra taze meyve seçenekleri de sunuyoruz. Meyve çeşitlerimiz mevsime ve mağazalarımıza göre değişiklik gösterebilir.', 'en' => 'We offer fresh fruit selections alongside our toppings and sauces. Available fruits may change seasonally and by location.'])) ?></p>
                        </div>
                     </div>
                  </div>

                  <div class="panels">
                     <div class="relative">
                        <div class="panel-heading">
                           <span class="panel-title"><?= yj_h($yj_t(['tr' => 'Bana en yakın Yoji’yi nasıl bulabilirim?', 'en' => 'Where can I find the nearest Yoji?'])) ?></span>
                        </div>
                     </div>

                     <div class="panel-collapse">
                        <div class="panel-body">
                           <p><?= yj_h($yj_t(['tr' => 'Mağazalarımızı, adreslerimizi ve çalışma saatlerimizi keşfetmek için Lokasyonlar sayfamızı ziyaret edebilirsin.', 'en' => 'Visit our Locations page to see our current stores, addresses and opening hours.'])) ?></p>
                        </div>
                     </div>
                  </div>

                  <div class="panels">
                     <div class="relative">
                        <div class="panel-heading">
                           <span class="panel-title"><?= yj_h($yj_t(['tr' => 'Yoji’ye gelmeden önce menüyü inceleyebilir miyim?', 'en' => 'Can I check the menu before visiting?'])) ?></span>
                        </div>
                     </div>

                     <div class="panel-collapse">
                        <div class="panel-body">
                           <p><?= yj_h($yj_t(['tr' => 'Elbette! Frozen Yogurt, Açaí, topping ve sos çeşitlerimizi web sitemiz üzerinden keşfedebilirsin. Ürün çeşitlerimiz mağazalarımıza göre değişiklik gösterebilir.', 'en' => 'Yes. You can explore our Frozen Yogurt, Açaí, toppings and sauces on our website. Product availability may vary by location.'])) ?></p>
                        </div>
                     </div>
                  </div>

                  <div class="panels">
                     <div class="relative">
                        <div class="panel-heading">
                           <span class="panel-title"><?= yj_h($yj_t(['tr' => 'Gıda alerjim varsa ne yapmalıyım?', 'en' => 'What if I have a food allergy?'])) ?></span>
                        </div>
                     </div>

                     <div class="panel-collapse">
                        <div class="panel-body">
                           <p><?= yj_h($yj_t(['tr' => 'Sipariş vermeden önce lütfen ekibimizi bilgilendir. Ürünlerimiz ortak hazırlık ve self-servis alanlarında sunulduğu için alerjenler arasında çapraz temas meydana gelebilir.', 'en' => 'Please let our team know before ordering. Because ingredients are handled in a shared preparation and self-service environment, cross-contact between allergens may occur.'])) ?></p>
                        </div>
                     </div>
                  </div>
                     </div>
      </div>
   </div>
</section>

<script>
/* ---- FAQ akordiyon: temanın birleştirilmiş JS paketinden bağımsız çalışır ---- */
(function () {
  function toggle(head) {
    var panel = head.closest('.panels');
    var body = panel && panel.querySelector('.panel-collapse');
    if (!body) return;
    var open = !body.classList.contains('collapse');
    body.classList.toggle('collapse', open);
    head.classList.toggle('change_icon', open);
    head.setAttribute('aria-expanded', open ? 'true' : 'false');
  }
  document.querySelectorAll('.panel-heading').forEach(function (h) {
    h.setAttribute('role', 'button');
    h.setAttribute('tabindex', '0');
    h.setAttribute('aria-expanded', 'false');
  });
  /* capture + stopPropagation: eski tema handler'ı da yüklenirse çift tetiklenip akordiyonu geri kapatmasın */
  document.addEventListener('click', function (e) {
    var head = e.target.closest('.panel-heading');
    if (!head) return;
    e.stopPropagation();
    toggle(head);
  }, true);
  document.addEventListener('keydown', function (e) {
    if (e.key !== 'Enter' && e.key !== ' ') return;
    var head = e.target.closest && e.target.closest('.panel-heading');
    if (!head) return;
    e.preventDefault();
    toggle(head);
  });
})();

/* ---- İletişim formu -> WhatsApp ---- */
(function () {
  var form = document.getElementById('yj-wa-form');
  if (!form) return;
  var YJ_SENT_MSG = <?= json_encode($yj_t([
    'tr' => 'Teşekkürler! Mesajın WhatsApp\'ta açıldı; oradan gönderebilirsin.',
    'en' => 'Thanks! Your message is open in WhatsApp \u2014 just hit send there.'
  ]), JSON_UNESCAPED_UNICODE) ?>;

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    /* Temadaki CF7 çekirdeği de bu forma submit dinleyicisi bağlıyor ve forma
       'submitting' sınıfı ekliyor; WordPress olmadığı için o sınıf hiç kalkmıyor
       ve tema CSS'i alanları gizli bırakıyor. Kendi dinleyicimiz önce kayıtlı
       olduğu için burada zinciri kesiyoruz. */
    e.stopImmediatePropagation();
    form.classList.remove('submitting');
    var f = form.elements, first = null;
    ['name', 'subject', 'message'].forEach(function (n) {
      var bad = !String(f[n].value || '').trim();
      f[n].classList.toggle('wpcf7-not-valid', bad);
      if (bad && !first) first = f[n];
    });
    if (first) { first.focus(); return; }
    var num = (form.getAttribute('data-whatsapp') || '').replace(/\D/g, '');
    if (!/^\d{11,15}$/.test(num)) {
      alert('WhatsApp numarası tanımlı değil (form üzerindeki data-whatsapp).');
      return;
    }
    var text = 'Merhaba Yoji ekibi! 👋\n\n' +
      'Ad: ' + f.name.value.trim() + '\n' +
      'Konu: ' + f.subject.value + '\n\n' +
      f.message.value.trim();
    var url = 'https://wa.me/' + num + '?text=' + encodeURIComponent(text);
    form.classList.add('sent');
    var out = form.querySelector('.wpcf7-response-output');
    if (out) { out.textContent = YJ_SENT_MSG; out.hidden = false; }
    var w = window.open(url, '_blank');
    if (w) { w.opener = null; } else { window.location.href = url; }
    setTimeout(function () {
      form.classList.remove('sent');
      form.reset();
      if (out) { out.textContent = ''; }
    }, 6000);
  });
  form.addEventListener('input', function (e) { e.target.classList.remove('wpcf7-not-valid'); });
})();
</script>

<?php
include 'footer.php';
?>