import { select, addClass, removeClass, selectAll , toggleClass } from '../lib/dom'

export default (el) => {
    const headerTopEl = select('.js-site-header-top', el)
    const toggleNavMobile = select('.js-toggle-nav-mobile', el)
    const navMobile = select('.js-site-header-nav-mobile', el)

    let lastScroll = 0
    let headerTopHeight = headerTopEl ? headerTopEl.offsetHeight : 0

    window.addEventListener('scroll', () => {
        const currentScroll = window.pageYOffset

        if (currentScroll > 5) {
            addClass('is-scroll', el)

            if (headerTopEl) {
                headerTopEl.style.height = '0px'
            }
        } else {
            removeClass('is-scroll', el)

            if (headerTopEl) {
                headerTopEl.style.height = headerTopHeight + 'px'
            }
        }

        lastScroll = currentScroll
    })

    window.addEventListener('resize', () => {
        if (headerTopEl && window.pageYOffset <= 5) {
            headerTopHeight = headerTopEl.scrollHeight
            headerTopEl.style.height = headerTopHeight + 'px'
        }

        if (toggleNavMobile && navMobile) {
          removeClass('is-active', toggleNavMobile)
          removeClass('is-active', navMobile)
          removeClass('is-active-nav-mobile', el)
        }
    })

    const menuItems = selectAll('.site-header__navigation > .menu-item-has-children', el)

    if (menuItems && menuItems.length > 0) {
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
        window.addEventListener('resize', handlerPositionRight, true)
    }

    if (toggleNavMobile && navMobile) {
        toggleNavMobile.addEventListener('click', (e) => {
            e.preventDefault()
            toggleClass('is-active', toggleNavMobile)
            toggleClass('is-active', navMobile)
            toggleClass('is-active-nav-mobile', el)
        })
    }
}
