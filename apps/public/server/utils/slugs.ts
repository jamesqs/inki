// Hungarian property type slug mappings
export const propertyTypeSlugMap: Record<string, string> = {
  // Hungarian value -> URL slug
  lakás: 'lakas',
  ház: 'haz',
  iroda: 'iroda',
  üzlet: 'uzlet',
  nyaraló: 'nyaralo',
  'mezőgazdasági ingatlan': 'mezogazdasagi-ingatlan',
  telek: 'telek',
  garázs: 'garazs',
  raktár: 'raktar',
}

// Reverse mapping: URL slug -> Hungarian value
export const propertyTypeValueMap: Record<string, string> = {
  lakas: 'lakás',
  haz: 'ház',
  iroda: 'iroda',
  uzlet: 'üzlet',
  nyaralo: 'nyaraló',
  'mezogazdasagi-ingatlan': 'mezőgazdasági ingatlan',
  telek: 'telek',
  garazs: 'garázs',
  raktar: 'raktár',
}

// Location slug mappings
export const locationSlugMap: Record<string, string> = {
  // Hungarian value -> URL slug
  'budapest-i-kerulet': 'budapest-i-kerulet',
  'budapest-ii-kerulet': 'budapest-ii-kerulet',
  'budapest-iii-kerulet': 'budapest-iii-kerulet',
  'budapest-iv-kerulet': 'budapest-iv-kerulet',
  'budapest-v-kerulet': 'budapest-v-kerulet',
  'budapest-vi-kerulet': 'budapest-vi-kerulet',
  'budapest-vii-kerulet': 'budapest-vii-kerulet',
  'budapest-viii-kerulet': 'budapest-viii-kerulet',
  'budapest-ix-kerulet': 'budapest-ix-kerulet',
  'budapest-x-kerulet': 'budapest-x-kerulet',
  'budapest-xi-kerulet': 'budapest-xi-kerulet',
  'budapest-xii-kerulet': 'budapest-xii-kerulet',
  'budapest-xiii-kerulet': 'budapest-xiii-kerulet',
  'budapest-xiv-kerulet': 'budapest-xiv-kerulet',
  'budapest-xv-kerulet': 'budapest-xv-kerulet',
  'budapest-xvi-kerulet': 'budapest-xvi-kerulet',
  'budapest-xvii-kerulet': 'budapest-xvii-kerulet',
  'budapest-xviii-kerulet': 'budapest-xviii-kerulet',
  'budapest-xix-kerulet': 'budapest-xix-kerulet',
  'budapest-xx-kerulet': 'budapest-xx-kerulet',
  'budapest-xxi-kerulet': 'budapest-xxi-kerulet',
  'budapest-xxii-kerulet': 'budapest-xxii-kerulet',
  'budapest-xxiii-kerulet': 'budapest-xxiii-kerulet',
  debrecen: 'debrecen',
  szeged: 'szeged',
  miskolc: 'miskolc',
  pécs: 'pecs',
  győr: 'gyor',
  nyíregyháza: 'nyiregyhaza',
  kecskemét: 'kecskemet',
  székesfehérvár: 'szekesfehervar',
  szombathely: 'szombathely',
  szolnok: 'szolnok',
  tatabánya: 'tatabanya',
  kaposvár: 'kaposvar',
  békéscsaba: 'bekescsaba',
  zalaegerszeg: 'zalaegerszeg',
  sopron: 'sopron',
  eger: 'eger',
  veszprém: 'veszprem',
  salgótarján: 'salgotarjan',
  balatonfüred: 'balatonfured',
}

// Reverse mapping: URL slug -> Hungarian value
export const locationValueMap: Record<string, string> = {
  'budapest-i-kerulet': 'budapest-i-kerulet',
  'budapest-ii-kerulet': 'budapest-ii-kerulet',
  'budapest-iii-kerulet': 'budapest-iii-kerulet',
  'budapest-iv-kerulet': 'budapest-iv-kerulet',
  'budapest-v-kerulet': 'budapest-v-kerulet',
  'budapest-vi-kerulet': 'budapest-vi-kerulet',
  'budapest-vii-kerulet': 'budapest-vii-kerulet',
  'budapest-viii-kerulet': 'budapest-viii-kerulet',
  'budapest-ix-kerulet': 'budapest-ix-kerulet',
  'budapest-x-kerulet': 'budapest-x-kerulet',
  'budapest-xi-kerulet': 'budapest-xi-kerulet',
  'budapest-xii-kerulet': 'budapest-xii-kerulet',
  'budapest-xiii-kerulet': 'budapest-xiii-kerulet',
  'budapest-xiv-kerulet': 'budapest-xiv-kerulet',
  'budapest-xv-kerulet': 'budapest-xv-kerulet',
  'budapest-xvi-kerulet': 'budapest-xvi-kerulet',
  'budapest-xvii-kerulet': 'budapest-xvii-kerulet',
  'budapest-xviii-kerulet': 'budapest-xviii-kerulet',
  'budapest-xix-kerulet': 'budapest-xix-kerulet',
  'budapest-xx-kerulet': 'budapest-xx-kerulet',
  'budapest-xxi-kerulet': 'budapest-xxi-kerulet',
  'budapest-xxii-kerulet': 'budapest-xxii-kerulet',
  'budapest-xxiii-kerulet': 'budapest-xxiii-kerulet',
  debrecen: 'debrecen',
  szeged: 'szeged',
  miskolc: 'miskolc',
  pecs: 'pécs',
  gyor: 'győr',
  nyiregyhaza: 'nyíregyháza',
  kecskemet: 'kecskemét',
  szekesfehervar: 'székesfehérvár',
  szombathely: 'szombathely',
  szolnok: 'szolnok',
  tatabanya: 'tatabánya',
  kaposvar: 'kaposvár',
  bekescsaba: 'békéscsaba',
  zalaegerszeg: 'zalaegerszeg',
  sopron: 'sopron',
  eger: 'eger',
  veszprem: 'veszprém',
  salgotarjan: 'salgótarján',
  balatonfured: 'balatonfüred',
}

// Utility functions
export function slugify(text: string): string {
  return text
    .toLowerCase()
    .normalize('NFD')
    .replace(/[\u0300-\u036f]/g, '') // Remove diacritics
    .replace(/[^\w\s-]/g, '') // Remove special characters
    .replace(/[\s_-]+/g, '-') // Replace spaces and underscores with hyphens
    .replace(/^-+|-+$/g, '') // Remove leading/trailing hyphens
}

export function getPropertyTypeSlug(hungarianValue: string): string {
  return propertyTypeSlugMap[hungarianValue] || slugify(hungarianValue)
}

export function getPropertyTypeValue(slug: string): string {
  return propertyTypeValueMap[slug] || slug
}

export function getLocationSlug(hungarianValue: string): string {
  return locationSlugMap[hungarianValue] || slugify(hungarianValue)
}

export function getLocationValue(slug: string): string {
  return locationValueMap[slug] || slug
}
