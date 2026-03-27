export interface ReviewTemplate {
  id: string
  label: string
  text: string
}

const STORAGE_KEY_SUGGESTIONS = 'inki-suggestion-templates'
const STORAGE_KEY_REJECTIONS = 'inki-rejection-templates'

const defaultSuggestionTemplates: ReviewTemplate[] = [
  {
    id: '1',
    label: 'Fotók',
    text: 'A fotók minősége javítható lenne. Kérjük, töltsön fel élesebb, jobb megvilágítású képeket.',
  },
  {
    id: '2',
    label: 'Leírás',
    text: 'A leírás túl rövid. Kérjük, bővítse ki részletesebb információkkal az ingatlanról.',
  },
  { id: '3', label: 'Ár', text: 'Az ár a piaci értékhez képest magasnak tűnik. Érdemes lehet felülvizsgálni.' },
  { id: '4', label: 'Alaprajz', text: 'Az alaprajz feltöltése segítené az érdeklődőket a tájékozódásban.' },
]

const defaultRejectionTemplates: ReviewTemplate[] = [
  {
    id: '1',
    label: 'Rossz fotók',
    text: 'A fotók nem felelnek meg a minőségi követelményeknek. Kérjük, töltsön fel jobb minőségű képeket.',
  },
  { id: '2', label: 'Megtévesztő', text: 'A hirdetés megtévesztő információkat tartalmaz.' },
  { id: '3', label: 'Duplikált', text: 'Azonos ingatlan már létezik a rendszerben.' },
  { id: '4', label: 'Spam', text: 'A leírás spam vagy reklám jellegű tartalmat tartalmaz.' },
]

export const useReviewTemplates = () => {
  const suggestionTemplates = useState<ReviewTemplate[]>('suggestion-templates', () => [])
  const rejectionTemplates = useState<ReviewTemplate[]>('rejection-templates', () => [])

  const loadTemplates = () => {
    if (import.meta.client) {
      const storedSuggestions = localStorage.getItem(STORAGE_KEY_SUGGESTIONS)
      const storedRejections = localStorage.getItem(STORAGE_KEY_REJECTIONS)

      suggestionTemplates.value = storedSuggestions ? JSON.parse(storedSuggestions) : defaultSuggestionTemplates

      rejectionTemplates.value = storedRejections ? JSON.parse(storedRejections) : defaultRejectionTemplates
    }
  }

  const saveSuggestionTemplates = (templates: ReviewTemplate[]) => {
    suggestionTemplates.value = templates
    if (import.meta.client) {
      localStorage.setItem(STORAGE_KEY_SUGGESTIONS, JSON.stringify(templates))
    }
  }

  const saveRejectionTemplates = (templates: ReviewTemplate[]) => {
    rejectionTemplates.value = templates
    if (import.meta.client) {
      localStorage.setItem(STORAGE_KEY_REJECTIONS, JSON.stringify(templates))
    }
  }

  const addSuggestionTemplate = (template: Omit<ReviewTemplate, 'id'>) => {
    const newTemplate = { ...template, id: Date.now().toString() }
    const updated = [...suggestionTemplates.value, newTemplate]
    saveSuggestionTemplates(updated)
    return newTemplate
  }

  const addRejectionTemplate = (template: Omit<ReviewTemplate, 'id'>) => {
    const newTemplate = { ...template, id: Date.now().toString() }
    const updated = [...rejectionTemplates.value, newTemplate]
    saveRejectionTemplates(updated)
    return newTemplate
  }

  const updateSuggestionTemplate = (id: string, template: Partial<ReviewTemplate>) => {
    const updated = suggestionTemplates.value.map((t) => (t.id === id ? { ...t, ...template } : t))
    saveSuggestionTemplates(updated)
  }

  const updateRejectionTemplate = (id: string, template: Partial<ReviewTemplate>) => {
    const updated = rejectionTemplates.value.map((t) => (t.id === id ? { ...t, ...template } : t))
    saveRejectionTemplates(updated)
  }

  const deleteSuggestionTemplate = (id: string) => {
    const updated = suggestionTemplates.value.filter((t) => t.id !== id)
    saveSuggestionTemplates(updated)
  }

  const deleteRejectionTemplate = (id: string) => {
    const updated = rejectionTemplates.value.filter((t) => t.id !== id)
    saveRejectionTemplates(updated)
  }

  const resetToDefaults = () => {
    saveSuggestionTemplates(defaultSuggestionTemplates)
    saveRejectionTemplates(defaultRejectionTemplates)
  }

  // Load on init
  if (import.meta.client && suggestionTemplates.value.length === 0) {
    loadTemplates()
  }

  return {
    suggestionTemplates: computed(() => suggestionTemplates.value),
    rejectionTemplates: computed(() => rejectionTemplates.value),
    loadTemplates,
    saveSuggestionTemplates,
    saveRejectionTemplates,
    addSuggestionTemplate,
    addRejectionTemplate,
    updateSuggestionTemplate,
    updateRejectionTemplate,
    deleteSuggestionTemplate,
    deleteRejectionTemplate,
    resetToDefaults,
  }
}
