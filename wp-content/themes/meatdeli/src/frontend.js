import 'swiper/css'
import 'swiper/css/navigation'
import 'swiper/css/pagination'
import './postcss/frontend.css'

import init from 'lib/init-blocks'

document.addEventListener('DOMContentLoaded', () => {
	init({
		block: 'blocks'
	}).mount()

	const animations = document.querySelectorAll('.is-animation')
	function isInViewport (el) {
		const rect = el.getBoundingClientRect()
		return rect.top < window.innerHeight && rect.bottom > 0
	}
	function handleScroll () {
		animations.forEach(el => {
			if (isInViewport(el)) {
				el.classList.add('faded')
			}
		})
	}

	window.addEventListener('scroll', handleScroll)
	window.addEventListener('load', handleScroll)
})
