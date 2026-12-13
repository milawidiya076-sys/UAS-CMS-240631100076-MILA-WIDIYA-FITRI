/* ==========================================================
   Jurnal Saku Widiya — interaksi kecil
   1. Animasi muncul saat scroll (IntersectionObserver)
   2. Angka berhitung naik
   3. Progress bar & masthead saat scroll
   4. Modal konfirmasi hapus
   ========================================================== */
(function () {
	'use strict';

	var hematGerak = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	// Judul hero muncul setelah halaman dimuat
	window.addEventListener('load', function () {
		document.body.classList.add('is-loaded');
	});
	setTimeout(function () { document.body.classList.add('is-loaded'); }, 600);

	// ---------- 1 & 2. Reveal + counter ----------
	function formatAngka(n) {
		return Math.round(n).toLocaleString('id-ID');
	}

	function jalankanCounter(el) {
		var target = parseInt(el.getAttribute('data-count'), 10) || 0;
		var prefix = el.getAttribute('data-prefix') || '';
		if (hematGerak || target === 0) {
			el.textContent = prefix + formatAngka(target);
			return;
		}
		var durasi = 1400, mulai = null;
		function langkah(waktu) {
			if (!mulai) mulai = waktu;
			var p = Math.min((waktu - mulai) / durasi, 1);
			var ease = 1 - Math.pow(1 - p, 3);
			el.textContent = prefix + formatAngka(target * ease);
			if (p < 1) requestAnimationFrame(langkah);
		}
		requestAnimationFrame(langkah);
	}

	var elemenReveal = document.querySelectorAll('.reveal');

	function tampilkan(el) {
		el.classList.add('is-visible');
		el.querySelectorAll('[data-count]').forEach(jalankanCounter);
	}

	if (hematGerak || !('IntersectionObserver' in window)) {
		elemenReveal.forEach(tampilkan);
	} else {
		var pengamat = new IntersectionObserver(function (entri) {
			entri.forEach(function (e) {
				if (e.isIntersecting) {
					tampilkan(e.target);
					pengamat.unobserve(e.target);
				}
			});
		}, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });

		elemenReveal.forEach(function (el) { pengamat.observe(el); });
	}

	// ---------- 3. Progress bar & masthead ----------
	var bar = document.querySelector('.scroll-progress span');
	var masthead = document.getElementById('masthead');
	var antre = false;

	function saatScroll() {
		var tinggi = document.documentElement.scrollHeight - window.innerHeight;
		var persen = tinggi > 0 ? window.scrollY / tinggi : 0;
		if (bar) bar.style.transform = 'scaleX(' + persen + ')';
		if (masthead) masthead.classList.toggle('is-scrolled', window.scrollY > 40);
		antre = false;
	}

	window.addEventListener('scroll', function () {
		if (!antre) { requestAnimationFrame(saatScroll); antre = true; }
	}, { passive: true });
	saatScroll();

	// ---------- 4. Modal konfirmasi hapus ----------
	var modal = document.getElementById('modalHapus');
	if (modal) {
		modal.addEventListener('show.bs.modal', function (event) {
			var tombol = event.relatedTarget;
			document.getElementById('hapusNama').textContent = '"' + tombol.getAttribute('data-nama') + '"';
			document.getElementById('formHapus').setAttribute('action', tombol.getAttribute('data-url'));
		});
	}
})();
