import { mkdir } from 'node:fs/promises'

const url = process.env.SCREENSHOT_URL || 'https://stash.biz.id/'
const output = new URL('../docs/screenshots/', import.meta.url).pathname.replace(/^\/(?=[A-Z]:)/, '')

let chromium
try {
  ({ chromium } = await import('playwright'))
} catch {
  console.error('Playwright belum terpasang. Jalankan: npm install --save-dev playwright && npx playwright install chromium')
  process.exit(1)
}

await mkdir(output, { recursive: true })
const browser = await chromium.launch()

for (const view of [
  { name: 'desktop', width: 1440, height: 900, deviceScaleFactor: 1 },
  { name: 'mobile', width: 390, height: 844, deviceScaleFactor: 1 },
]) {
  const page = await browser.newPage(view)
  await page.goto(url, { waitUntil: 'networkidle', timeout: 30_000 })
  await page.screenshot({ path: `${output}${view.name}.png`, fullPage: true })
  await page.close()
}

await browser.close()
console.log(`Screenshot tersimpan di ${output}`)
