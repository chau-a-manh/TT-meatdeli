import { select, getData } from 'lib/dom';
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

		breakpoints: {
			768: {
				slidesPerView: 2, 
				spaceBetween: 20,
			},
			1024: {
				slidesPerView: 3,
				spaceBetween: 30,
			},
		},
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
};
