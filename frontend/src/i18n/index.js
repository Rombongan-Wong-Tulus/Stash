import i18n from 'i18next'
import { initReactI18next } from 'react-i18next'

const resources = {
  en: { translation: { appName: 'Stash', language: 'Bahasa Indonesia', loading: 'Loading', empty: 'Nothing here yet', error: 'Something went wrong', success: 'Success' } },
  id: { translation: { appName: 'Stash', language: 'English', loading: 'Memuat', empty: 'Belum ada data', error: 'Terjadi kesalahan', success: 'Berhasil' } },
}

export default i18n.use(initReactI18next).init({ resources, lng: 'en', fallbackLng: 'en', interpolation: { escapeValue: false } })
