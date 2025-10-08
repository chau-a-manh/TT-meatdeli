import { select, addClass, removeClass, selectAll } from '../lib/dom'

const body = document.body

export default el => {
    const menuItems = selectAll(' .navigation > .menu-item-has-children', el)
    const scrollUp = 'scroll-up'
    const scrollDown = 'scroll-down'
    const fixedHeader = 'is-fixed-header'
    const maxHeight = el.offsetHeight

    let lastScroll = 0
    if (menuItems) {
        const handlerPositionRight = () => {
            menuItems.forEach(menuItem => {
                const menuItemOffsetRight = el.offsetWidth - menuItem.offsetLeft
                if (menuItemOffsetRight < 220) {
                    addClass('sub-menu-position-right', menuItem)
                    removeClass('sub-menu-position-right-2', menuItem)
                } else if (menuItemOffsetRight < 440) {
                    removeClass('sub-menu-position-right', menuItem)
                    addClass('sub-menu-position-right-2', menuItem)
                } else {
                    removeClass('sub-menu-position-right', menuItem)
                    removeClass('sub-menu-position-right-2', menuItem)
                }
            })
        }

        handlerPositionRight()

        window.addEventListener(
            'resize',
            () => {
                handlerPositionRight()
            },
            true
        )
    }

    window.addEventListener('scroll', () => {
        if (window.scrollY > maxHeight * 3) {
            el.style.height = maxHeight + 'px'
            addClass(fixedHeader, body)
            addClass('sticky-header', el)
            const currentScroll = window.pageYOffset
            if (currentScroll <= 0) {
                removeClass(scrollUp, body)
                return
            }

            if (
                currentScroll > lastScroll &&
                !body.classList.contains(scrollDown)
            ) {
                // down
                removeClass(scrollUp, body)
                addClass(scrollDown, body)
            } else if (
                currentScroll < lastScroll &&
                body.classList.contains(scrollDown)
            ) {
                // up
                removeClass(scrollDown, body)
                addClass(scrollUp, body)
            }
            lastScroll = currentScroll
        } else {
            removeClass(scrollUp, body)
            removeClass(fixedHeader, body)
            removeClass('sticky-header', el)
            el.style.height = null
        }
    })
}
