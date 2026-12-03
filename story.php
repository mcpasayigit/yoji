<?php
include 'header.php';
?>
<section  class="page-header bg-video-wrap">
	<!-- <video src="https://yoji.com.tr/wp-content/uploads/2022/06/banner_our_story.mp4" loop muted autoplay></video> -->
	<div  class="page-header-background" style="background: url(/wp-content/uploads/revize/story-banner.jpg); display: block !important;"></div>
</section>

<section class="yj-page-head">
	<div class="wrapper">
		<h1 class="page-title"><span class="underlined" data-aos="line-text"><b><?= yj_h($yj_t(['tr' => 'Hikayemiz', 'en' => 'Our story'])) ?></b></span></h1>
		<h3 class="sub-title"><?= $yj_t(['tr' => 'Sadece bir <b>kaseden</b> fazlası.', 'en' => 'More than just a <b>Bowl.</b>']) ?></h3>
	</div>
</section>

			<section  class="heart-section">
			<div  class="wrapper">
				<div  class="yoji-cup-plain"></div>
				<div  class="heart-box">
					<h4 data-aos="fade-up" data-aos-delay="200" data-aos-duration="800" data-aos-once="true"><?= $yj_t(['tr' => 'Damak zevki senden,<br><span class="underlined" data-aos="line-text"><b>neşe Yoji’den.</b></span>', 'en' => 'You bring your taste.<br><span class="underlined" data-aos="line-text"><b>Yoji brings the joy.</b></span>']) ?> </h4>
<?php if ($yj_lang === 'en'): ?>
<p>Life gives us enough things to take seriously and Yo-Ji is not one of them.<br>
Plans. Deadlines. Decisions. Rules. All the things we should do, shouldn't do, should eat, shouldn't eat.<br>
Yoji is a little break from all that.<br>
You start with a cup and a world of tasty possibilities. You pick your froyo, add something fruity or something crunchy or something chocolatey. You mix things that make perfect sense or absolutely no sense at all. You keep it simple or you pile it high.<br>
There is no recipe for a Yoji.<br>
Because Yoji is more than what's in the cup. It's choosing exactly what you feel like. Trying something new and making it yours.<br>
We bring the ingredients. You bring your taste and your curiosity.<br>
<b>Yoji brings the joy.</b></p>
<?php else: ?>
<p>Hayatta ciddiye almamız gereken çok şey var ve Yo-Ji bunlardan biri değil.<br>
Planlar, yetişmesi gereken işler, kararlar, kurallar… Yapmamız gerekenler, yapmamamız gerekenler; yememiz gerekenler, yemememiz gerekenler.<br>
Yoji, tüm bunlara verilen küçük bir mola.<br>
Yolculuğunuz bir kap ve sayısız lezzetli olasılık ile başlıyor. Frozen yoğurdunuzu seçiyorsunuz. Biraz meyve, biraz çıtırtı, belki bolca çikolata ekliyorsunuz. Birbirine çok yakışan tatları ya da yan yana gelmesi kimsenin aklına gelmeyecek lezzetleri buluşturuyorsunuz. Bazen sade oluyor, bazen dolup taşıyor.<br>
Yoji’nin tarifi yok.<br>
Çünkü Yoji, eklediklerinden çok daha fazlası. O an içinden geleni seçmek, yeni tatlar keşfetmek, kendi lezzetini kendi zevkine göre yaratmak demek.<br>
Sen büyük bir merakla Yo-Ji’ye gelirsin. Biz malzemeleri getiririz.<br>
<b>Yoji neşe getirir.</b></p>
<?php endif; ?>
				</div>
			</div>
		</section>
	

<?php
include 'footer.php';
?>