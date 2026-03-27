import i18n from 'i18next'
import { initReactI18next } from 'react-i18next'
import { getLocales } from 'expo-localization'

import hu from './locales/hu.json'
import en from './locales/en.json'

const deviceLanguage = getLocales()[0]?.languageCode ?? 'hu'

i18n.use(initReactI18next).init({
  resources: {
    hu: { translation: hu },
    en: { translation: en },
  },
  lng: deviceLanguage === 'hu' ? 'hu' : 'en',
  fallbackLng: 'hu',
  interpolation: {
    escapeValue: false,
  },
})

export default i18n
