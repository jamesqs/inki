const TURNSTILE_SCRIPT_URL = 'https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit'

let scriptLoaded = false
let scriptLoading = false
const loadCallbacks: (() => void)[] = []

function loadScript(): Promise<void> {
  if (scriptLoaded) return Promise.resolve()

  return new Promise((resolve) => {
    if (scriptLoading) {
      loadCallbacks.push(resolve)
      return
    }

    scriptLoading = true
    const script = document.createElement('script')
    script.src = TURNSTILE_SCRIPT_URL
    script.async = true
    script.defer = true
    script.onload = () => {
      scriptLoaded = true
      scriptLoading = false
      resolve()
      loadCallbacks.forEach((cb) => cb())
      loadCallbacks.length = 0
    }
    document.head.appendChild(script)
  })
}

declare global {
  interface Window {
    turnstile: {
      render: (
        container: string | HTMLElement,
        options: {
          sitekey: string
          callback: (token: string) => void
          'expired-callback'?: () => void
          'error-callback'?: () => void
          theme?: 'light' | 'dark' | 'auto'
          size?: 'normal' | 'compact' | 'invisible'
          action?: string
          language?: string
        }
      ) => string
      reset: (widgetId: string) => void
      remove: (widgetId: string) => void
    }
  }
}

export function useTurnstile(action?: string, options?: { size?: 'normal' | 'compact' | 'invisible' }) {
  const config = useRuntimeConfig()
  const siteKey = config.public.turnstileSiteKey as string
  const token = ref('')
  const widgetId = ref<string | null>(null)
  const isReady = ref(false)

  const render = async (container: string | HTMLElement) => {
    if (!siteKey) {
      // No site key configured — only skip in development
      if (import.meta.dev) {
        isReady.value = true
        token.value = 'dev-bypass'
        return
      }
      // In production, fail closed — do not allow bypass
      console.error('Turnstile site key missing in production!')
      return
    }

    await loadScript()

    if (widgetId.value) {
      window.turnstile.remove(widgetId.value)
    }

    widgetId.value = window.turnstile.render(container, {
      sitekey: siteKey,
      callback: (t: string) => {
        token.value = t
      },
      'expired-callback': () => {
        token.value = ''
      },
      'error-callback': () => {
        token.value = ''
      },
      theme: 'light',
      size: options?.size ?? 'normal',
      language: 'hu',
      action,
    })

    isReady.value = true
  }

  const reset = () => {
    token.value = ''
    if (widgetId.value) {
      window.turnstile.reset(widgetId.value)
    }
  }

  const getToken = () => token.value

  onUnmounted(() => {
    if (widgetId.value) {
      window.turnstile.remove(widgetId.value)
    }
  })

  return {
    token,
    isReady,
    render,
    reset,
    getToken,
  }
}
