const hungarianCharMap: Record<string, string> = {
  á: 'a', Á: 'a', é: 'e', É: 'e', í: 'i', Í: 'i',
  ó: 'o', Ó: 'o', ö: 'o', Ö: 'o', ő: 'o', Ő: 'o',
  ú: 'u', Ú: 'u', ü: 'u', Ü: 'u', ű: 'u', Ű: 'u',
}

export function slugify(text: string): string {
  return text
    .toString()
    .trim()
    .replace(/[áÁéÉíÍóÓöÖőŐúÚüÜűŰ]/g, (char) => hungarianCharMap[char] || char)
    .toLowerCase()
    .replace(/\s+/g, '-')
    .replace(/[^\w-]+/g, '')
    .replace(/--+/g, '-')
    .replace(/^-+/, '')
    .replace(/-+$/, '')
}

export function truncate(text: string, length: number, suffix: string = '...'): string {
  if (text.length <= length) return text
  return text.slice(0, length - suffix.length) + suffix
}

export function capitalize(text: string): string {
  if (!text) return text
  return text.charAt(0).toUpperCase() + text.slice(1).toLowerCase()
}

export function titleCase(text: string): string {
  return text.toLowerCase().split(' ').map((word) => capitalize(word)).join(' ')
}

export function getFilename(path: string): string {
  return path.split('/').pop() || path
}

export function getFileExtension(filename: string): string {
  const parts = filename.split('.')
  return parts.length > 1 ? parts.pop()!.toLowerCase() : ''
}

export function removeFileExtension(filename: string): string {
  const lastDotIndex = filename.lastIndexOf('.')
  if (lastDotIndex === -1) return filename
  return filename.slice(0, lastDotIndex)
}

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

export function kebabToCamel(str: string): string {
  return str.replace(/-([a-z])/g, (_match, letter) => letter.toUpperCase())
}

export function camelToKebab(str: string): string {
  return str.replace(/([a-z])([A-Z])/g, '$1-$2').toLowerCase()
}

export function stripHtml(html: string): string {
  const div = document.createElement('div')
  div.innerHTML = html
  return div.textContent || div.innerText || ''
}

export function escapeHtml(text: string): string {
  const div = document.createElement('div')
  div.textContent = text
  return div.innerHTML
}
