import { select, getData, addClass, on } from 'lib/dom';
import Swiper from 'swiper';
import { Autoplay, Navigation } from 'swiper/modules';

export default (el) => {
	const swiperEl = select('.js-swiper', el);
	if (!swiperEl) return;

	const swiperSettings = getData('settings', swiperEl)
		? JSON.parse(getData('settings', swiperEl))
		: {};

	const swiperOptions = {
		modules: [Navigation],
		slidesPerView: swiperSettings.slidesPerView || 1,
		spaceBetween: swiperSettings.spaceBetween || 0,
		loop: swiperSettings.loop ?? true,
	};

	if (swiperSettings.navigation) {
		swiperOptions.navigation = {
			nextEl: '.swiper-button-next',
			prevEl: '.swiper-button-prev',
		};
	}

	if (swiperSettings.autoplay) {
		swiperOptions.modules.push(Autoplay);
		swiperOptions.autoplay = {
			delay: swiperSettings.autoplay,
			disableOnInteraction: false,
		};
	}

	new Swiper(swiperEl, swiperOptions);

	const scrollBtnEl = select('.js-scroll-to-next-section', el);
	if (scrollBtnEl) {
		const nextSection = el.nextElementSibling;
		if (!nextSection) {
			addClass('d-none', scrollBtnEl);
		} else {
			on(
				'click',
				function (e) {
					e.preventDefault();
					nextSection.scrollIntoView({
						behavior: 'smooth',
						block: 'start',
					});
				},
				scrollBtnEl
			);
		}
	}
};
