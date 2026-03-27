/**
 * Convert a string to a URL-friendly slug
 * @param text - The text to convert to a slug
 * @returns A URL-friendly slug
 */
export function slugify(text: string): string {
  // Hungarian character map (both lowercase and uppercase)
  const hungarianCharMap: Record<string, string> = {
    á: 'a',
    Á: 'a',
    é: 'e',
    É: 'e',
    í: 'i',
    Í: 'i',
    ó: 'o',
    Ó: 'o',
    ö: 'o',
    Ö: 'o',
    ő: 'o',
    Ő: 'o',
    ú: 'u',
    Ú: 'u',
    ü: 'u',
    Ü: 'u',
    ű: 'u',
    Ű: 'u',
  }

  return (
    text
      .toString()
      .trim()
      // Replace Hungarian accented characters (before lowercasing to handle uppercase too)
      .replace(/[áÁéÉíÍóÓöÖőŐúÚüÜűŰ]/g, (char) => hungarianCharMap[char] || char)
      .toLowerCase()
      // Replace spaces and special characters with hyphens
      .replace(/\s+/g, '-')
      .replace(/[^\w-]+/g, '')
      .replace(/--+/g, '-')
      .replace(/^-+/, '')
      .replace(/-+$/, '')
  )
}

/**
 * Truncate text to a specified length
 * @param text - The text to truncate
 * @param length - Maximum length
 * @param suffix - Suffix to add when truncated (default: '...')
 * @returns Truncated text
 */
export function truncate(text: string, length: number, suffix: string = '...'): string {
  if (text.length <= length) {
    return text
  }
  return text.substring(0, length - suffix.length) + suffix
}

/**
 * Capitalize the first letter of a string
 * @param text - The text to capitalize
 * @returns Capitalized text
 */
export function capitalize(text: string): string {
  if (!text) return text
  return text.charAt(0).toUpperCase() + text.slice(1).toLowerCase()
}

/**
 * Convert text to title case
 * @param text - The text to convert
 * @returns Title case text
 */
export function titleCase(text: string): string {
  return text
    .toLowerCase()
    .split(' ')
    .map((word) => capitalize(word))
    .join(' ')
}

/**
 * Extract filename from a path or URL
 * @param path - The file path or URL
 * @returns The filename
 */
export function getFilename(path: string): string {
  return path.split('/').pop() || path
}

/**
 * Get file extension from filename
 * @param filename - The filename
 * @returns The file extension (without dot)
 */
export function getFileExtension(filename: string): string {
  const parts = filename.split('.')
  return parts.length > 1 ? parts.pop()!.toLowerCase() : ''
}

/**
 * Remove file extension from filename
 * @param filename - The filename
 * @returns Filename without extension
 */
export function removeFileExtension(filename: string): string {
  const lastDotIndex = filename.lastIndexOf('.')
  if (lastDotIndex === -1) return filename
  return filename.substring(0, lastDotIndex)
}

/**
 * Generate a random string
 * @param length - Length of the string
 * @param chars - Characters to use (default: alphanumeric)
 * @returns Random string
 */
export function randomString(
  length: number = 8,
  chars: string = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789',
): string {
  let result = ''
  for (let i = 0; i < length; i++) {
    result += chars.charAt(Math.floor(Math.random() * chars.length))
  }
  return result
}

/**
 * Check if a string is a valid email
 * @param email - Email to validate
 * @returns True if valid email
 */
export function isValidEmail(email: string): boolean {
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
  return emailRegex.test(email)
}

/**
 * Check if a string is a valid URL
 * @param url - URL to validate
 * @returns True if valid URL
 */
export function isValidUrl(url: string): boolean {
  try {
    new URL(url)
    return true
  } catch {
    return false
  }
}

/**
 * Format a number as currency
 * @param amount - Amount to format
 * @param currency - Currency code (default: HUF)
 * @param locale - Locale (default: hu-HU)
 * @returns Formatted currency string
 */
export function formatCurrency(amount: number, currency: string = 'HUF', locale: string = 'hu-HU'): string {
  return new Intl.NumberFormat(locale, {
    style: 'currency',
    currency,
    minimumFractionDigits: 0,
    maximumFractionDigits: 0,
  }).format(amount)
}

/**
 * Format file size in human-readable format
 * @param bytes - Size in bytes
 * @param decimals - Number of decimal places (default: 2)
 * @returns Formatted size string
 */
export function formatFileSize(bytes: number, decimals: number = 2): string {
  if (bytes === 0) return '0 Bytes'

  const k = 1024
  const dm = decimals < 0 ? 0 : decimals
  const sizes = ['Bytes', 'KB', 'MB', 'GB', 'TB', 'PB', 'EB', 'ZB', 'YB']

  const i = Math.floor(Math.log(bytes) / Math.log(k))

  return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i]
}

/**
 * Parse a query string into an object
 * @param queryString - Query string to parse
 * @returns Object with query parameters
 */
export function parseQueryString(queryString: string): Record<string, string> {
  const params: Record<string, string> = {}
  const searchParams = new URLSearchParams(queryString)

  for (const [key, value] of searchParams) {
    params[key] = value
  }

  return params
}

/**
 * Convert an object to a query string
 * @param params - Object to convert
 * @returns Query string
 */
export function objectToQueryString(params: Record<string, unknown>): string {
  const searchParams = new URLSearchParams()

  for (const [key, value] of Object.entries(params)) {
    if (value !== null && value !== undefined) {
      searchParams.append(key, String(value))
    }
  }

  return searchParams.toString()
}

/**
 * Escape HTML characters in a string
 * @param text - Text to escape
 * @returns Escaped text
 */
export function escapeHtml(text: string): string {
  const div = document.createElement('div')
  div.textContent = text
  return div.innerHTML
}

/**
 * Strip HTML tags from a string
 * @param html - HTML string
 * @returns Plain text
 */
export function stripHtml(html: string): string {
  const div = document.createElement('div')
  div.innerHTML = html
  return div.textContent || div.innerText || ''
}

/**
 * Convert kebab-case to camelCase
 * @param str - String to convert
 * @returns camelCase string
 */
export function kebabToCamel(str: string): string {
  return str.replace(/-([a-z])/g, (match, letter) => letter.toUpperCase())
}

/**
 * Convert camelCase to kebab-case
 * @param str - String to convert
 * @returns kebab-case string
 */
export function camelToKebab(str: string): string {
  return str.replace(/([a-z])([A-Z])/g, '$1-$2').toLowerCase()
}
