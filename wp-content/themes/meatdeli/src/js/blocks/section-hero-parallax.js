import { selectAll, on } from 'lib/dom'

export default (el) => {
  const images = selectAll('.img-parallax', el)
  if (!images || images.length === 0) return

  const handleParallax = () => {
    const scrollY = window.scrollY
    const winH = window.innerHeight

    images.forEach((img) => {
      const rect = img.getBoundingClientRect()
      const offsetTop = rect.top + window.scrollY
      const height = img.offsetHeight
      const speed = parseFloat(img.dataset.speed) || 0.3

      if (scrollY + winH > offsetTop && scrollY < offsetTop + height) {
        const move = (scrollY - offsetTop) * speed
        img.style.transform = `translateY(${move}px) translateX(-50%)`
      }
    })
  }

  on('scroll', handleParallax, window)
  on('resize', handleParallax, window)

  handleParallax()
}
