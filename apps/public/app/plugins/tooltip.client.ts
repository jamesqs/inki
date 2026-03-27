interface TooltipHTMLElement extends HTMLElement {
  _tooltipCleanup?: () => void
}

export default defineNuxtPlugin((nuxtApp) => {
  nuxtApp.vueApp.directive('tooltip', {
    mounted(el: TooltipHTMLElement, binding) {
      const text = binding.value || el.getAttribute('data-tooltip')
      if (!text) return

      let tooltip: HTMLDivElement | null = null
      let arrow: HTMLDivElement | null = null

      const showTooltip = () => {
        // Create tooltip
        tooltip = document.createElement('div')
        tooltip.className =
          'fixed z-[9999] px-3 py-2 text-xs font-medium text-white bg-gray-800 rounded-lg shadow-lg pointer-events-none whitespace-nowrap'
        tooltip.textContent = text
        tooltip.style.opacity = '0'
        tooltip.style.transition = 'opacity 0.15s'

        // Create arrow
        arrow = document.createElement('div')
        arrow.className = 'fixed z-[9999] pointer-events-none'
        arrow.style.width = '0'
        arrow.style.height = '0'
        arrow.style.borderLeft = '6px solid transparent'
        arrow.style.borderRight = '6px solid transparent'
        arrow.style.borderTop = '6px solid #1f2937'
        arrow.style.opacity = '0'
        arrow.style.transition = 'opacity 0.15s'

        document.body.appendChild(tooltip)
        document.body.appendChild(arrow)

        // Position tooltip
        const rect = el.getBoundingClientRect()
        const tooltipRect = tooltip.getBoundingClientRect()

        let top = rect.top - tooltipRect.height - 8
        let left = rect.left + rect.width / 2 - tooltipRect.width / 2

        // If tooltip goes above viewport, show below
        if (top < 4) {
          top = rect.bottom + 8
          arrow.style.borderTop = 'none'
          arrow.style.borderBottom = '6px solid #1f2937'
          arrow.style.top = `${rect.bottom + 2}px`
        } else {
          arrow.style.top = `${rect.top - 8}px`
        }

        // Keep within viewport horizontally
        if (left < 4) left = 4
        if (left + tooltipRect.width > window.innerWidth - 4) {
          left = window.innerWidth - tooltipRect.width - 4
        }

        tooltip.style.top = `${top}px`
        tooltip.style.left = `${left}px`
        arrow.style.left = `${rect.left + rect.width / 2 - 6}px`

        // Fade in
        requestAnimationFrame(() => {
          if (tooltip) tooltip.style.opacity = '1'
          if (arrow) arrow.style.opacity = '1'
        })
      }

      const hideTooltip = () => {
        if (tooltip) {
          tooltip.remove()
          tooltip = null
        }
        if (arrow) {
          arrow.remove()
          arrow = null
        }
      }

      el.addEventListener('mouseenter', showTooltip)
      el.addEventListener('mouseleave', hideTooltip)

      // Store cleanup function
      el._tooltipCleanup = () => {
        el.removeEventListener('mouseenter', showTooltip)
        el.removeEventListener('mouseleave', hideTooltip)
        hideTooltip()
      }
    },
    unmounted(el: TooltipHTMLElement) {
      if (el._tooltipCleanup) {
        el._tooltipCleanup()
      }
    },
  })
})
