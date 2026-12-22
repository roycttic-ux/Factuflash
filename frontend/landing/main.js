// This page is served both from the production root and Vite's /landing/ entry.
const appBase = location.pathname.includes('/landing/')
  ? location.pathname.slice(0, location.pathname.indexOf('/landing/')) + '/'
  : '/app/'
function updateAppLinks() {
  document.querySelectorAll('[data-app]').forEach(link => {
    const plan = link.dataset.plan ? `?plan=${encodeURIComponent(link.dataset.plan)}` : ''
    link.href = `${appBase}#/${link.dataset.app}${plan}`
  })
}

const billingOptions = document.querySelectorAll('[data-billing]')
const billingAmount = document.getElementById('billing-amount')
const billingPeriod = document.getElementById('billing-period')
const billingDetail = document.getElementById('billing-detail')
const annualNote = document.getElementById('annual-note')
const paidPlanCta = document.getElementById('paid-plan-cta')

function selectBillingPeriod(period) {
  const annual = period === 'annual'
  billingOptions.forEach(option => {
    const selected = option.dataset.billing === period
    option.classList.toggle('is-active', selected)
    option.setAttribute('aria-pressed', String(selected))
  })
  billingAmount.textContent = annual ? '240.000' : '20.000'
  billingPeriod.textContent = annual ? '/ año' : '/ mes'
  billingDetail.textContent = annual
    ? 'ARS · pago por 12 meses, cobrado por adelantado.'
    : 'ARS · renovación mensual.'
  annualNote.hidden = !annual
  paidPlanCta.dataset.plan = period
  paidPlanCta.innerHTML = `Elegir ${annual ? 'anual' : 'mensual'} <span aria-hidden="true">→</span>`
  updateAppLinks()
}

billingOptions.forEach(option => option.addEventListener('click', () => selectBillingPeriod(option.dataset.billing)))
selectBillingPeriod('monthly')
const toggle = document.querySelector('.menu-toggle')
const navigation = document.querySelector('.nav-links')
function closeMenu() {
  toggle.setAttribute('aria-expanded', 'false')
  toggle.setAttribute('aria-label', 'Abrir menú')
  navigation.classList.remove('open')
}
toggle.addEventListener('click', () => {
  const open = toggle.getAttribute('aria-expanded') !== 'true'
  toggle.setAttribute('aria-expanded', String(open))
  toggle.setAttribute('aria-label', open ? 'Cerrar menú' : 'Abrir menú')
  navigation.classList.toggle('open', open)
})
navigation.addEventListener('click', event => {
  if (event.target.closest('a')) closeMenu()
})
document.addEventListener('keydown', event => {
  if (event.key === 'Escape') { closeMenu(); toggle.focus() }
})
document.getElementById('year').textContent = String(new Date().getFullYear())
