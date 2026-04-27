import { createI18n } from 'vue-i18n'
import en from './en'
import am from './am'
import om from './om'

const saved = localStorage.getItem('lang') || 'am'

const i18n = createI18n({
  legacy: false,
  locale: saved,
  fallbackLocale: 'en',
  messages: { en, am, om },
})

export default i18n
