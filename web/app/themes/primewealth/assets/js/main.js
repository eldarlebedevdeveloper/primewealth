document.addEventListener('DOMContentLoaded', () => {
  const burgerToggle = document.querySelector('.header__burger-toggle')
  const mobileMenu = document.querySelector('.header__mobile-menu')
  const header = document.getElementById('header')

  if (burgerToggle && mobileMenu) {
    burgerToggle.addEventListener('click', () => {
      burgerToggle.classList.toggle('is-active')
      mobileMenu.classList.toggle('is-open')
      header.classList.toggle('mobile-menu-active')

      document.body.classList.toggle('no-scroll')
    })

    mobileMenu.addEventListener('click', (event) => {
      if (event.target === mobileMenu) {
        burgerToggle.classList.remove('is-active')
        mobileMenu.classList.remove('is-open')
        header.classList.remove('mobile-menu-active')
        document.body.classList.remove('no-scroll')
      }
    })

    const mobileNavLinks = mobileMenu.querySelectorAll(
      '.mobile-header-navigation a'
    )
    mobileNavLinks.forEach((link) => {
      link.addEventListener('click', () => {
        burgerToggle.classList.remove('is-active')
        mobileMenu.classList.remove('is-open')
        header.classList.remove('mobile-menu-active')
        document.body.classList.remove('no-scroll')
      })
    })
  }
})
