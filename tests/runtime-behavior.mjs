import fs from 'node:fs'
import vm from 'node:vm'
import assert from 'node:assert/strict'
import {fileURLToPath} from 'node:url'

const l10nPath = fileURLToPath(new URL('../js/shared/l10n.js', import.meta.url))
const apiClientPath = fileURLToPath(new URL('../js/shared/api-client.js', import.meta.url))
const appPath = fileURLToPath(new URL('../js/app.js', import.meta.url))
const l10nSource = fs.readFileSync(l10nPath, 'utf8')
const apiClientSource = fs.readFileSync(apiClientPath, 'utf8')
const appSource = fs.readFileSync(appPath, 'utf8')
const enCatalog = JSON.parse(fs.readFileSync(new URL('../l10n/en.json', import.meta.url), 'utf8')).translations

const IDS = [
  'flz-berichte-app', 'flz-berichte-status',
  'flz-berichte-demo-status', 'flz-berichte-demo-notice', 'flz-berichte-demo-confirm',
  'flz-berichte-demo-install', 'flz-berichte-demo-cleanup-confirm', 'flz-berichte-demo-cleanup',
]

function makeEl(id) {
    return {
        id, textContent: '', innerHTML: '', hidden: false, checked: false, disabled: true,
        handlers: {}, attrs: {},
        setAttribute(n, v) { this.attrs[n] = String(v) },
        getAttribute(n) { return n in this.attrs ? this.attrs[n] : null },
        addEventListener(type, fn) { (this.handlers[type] ??= []).push(fn) },
        async dispatch(type) { for (const fn of this.handlers[type] ?? []) await fn({ preventDefault() {} }) },
    }
}

const flush = async () => { for (let i = 0; i < 10; i++) await new Promise(resolve => setTimeout(resolve, 0)) }

function run(locale, withTranslations, demoResponse) {
    const elements = Object.fromEntries(IDS.map(id => [id, makeEl(id)]))
    const window = {}
    if (withTranslations) {
        window.t = (app, key) => (app === 'flz_berichte' && enCatalog[key]) ? enCatalog[key] : key
    }
    window.fetch = async (url) => String(url).includes('demo-pack')
        ? (demoResponse ?? { ok: true, text: async () => JSON.stringify({ ok: true }) })
        : { ok: true, text: async () => JSON.stringify({}) }
    const context = {
        window,
        document: {
            documentElement: { dataset: { locale }, lang: locale.split(/[-_]/)[0] },
            getElementById: id => elements[id] ?? null,
        },
        Intl,
        Date,
        console,
        OC: { generateUrl: (path) => path, requestToken: 'test-request-token' },
    }
    vm.runInNewContext(l10nSource, context, { filename: l10nPath })
    vm.runInNewContext(apiClientSource, context, { filename: apiClientPath })
    vm.runInNewContext(appSource, context, { filename: appPath })
    return { elements, flush }
}

const english = run('en-GB', true)
assert.ok(english.elements['flz-berichte-status'].textContent.includes('page ready'), `en-Render muss den en-Katalogtext liefern, got: ${english.elements['flz-berichte-status'].textContent}`)
const german = run('de-DE', false)
assert.ok(german.elements['flz-berichte-status'].textContent.includes('Seite betriebsbereit'), `de-Render muss den deutschen Quelltext liefern, got: ${german.elements['flz-berichte-status'].textContent}`)

// Demo-Pack-Verdrahtung (DC-01): ohne Bestätigung bleibt der Install-Button deaktiviert und klickt ins Leere.
const demo = run('de-DE', false)
const confirmInstall = demo.elements['flz-berichte-demo-confirm']
const installBtn = demo.elements['flz-berichte-demo-install']
const cleanupBtn = demo.elements['flz-berichte-demo-cleanup']
assert.equal(installBtn.disabled, true, 'Install-Button startet deaktiviert (Template-Attribut).')
await installBtn.dispatch('click')
await demo.flush()
assert.notEqual(demo.elements['flz-berichte-demo-status'].textContent, 'Demo-Pack ist aktiv.', 'Ohne Bestätigung darf kein Install ausgelöst werden.')
confirmInstall.checked = true
await confirmInstall.dispatch('change')
assert.equal(installBtn.disabled, false, 'Nach Bestätigung muss der Install-Button aktiv sein.')
await installBtn.dispatch('click')
await demo.flush()
assert.equal(demo.elements['flz-berichte-demo-status'].textContent, 'Demo-Pack ist aktiv.', 'Install muss den aktiven Status melden.')
assert.ok(demo.elements['flz-berichte-demo-notice'].textContent.includes('installiert'), 'Erfolg muss im Hinweis bestätigt werden.')

const failing = run('de-DE', false, { ok: false, status: 500, text: async () => JSON.stringify({ error: 'Demo-Daten konnten nicht installiert werden.' }) })
failing.elements['flz-berichte-demo-confirm'].checked = true
await failing.elements['flz-berichte-demo-confirm'].dispatch('change')
await failing.elements['flz-berichte-demo-install'].dispatch('click')
await failing.flush()
assert.equal(failing.elements['flz-berichte-demo-status'].textContent, 'Demo-Pack ist nicht aktiv.', 'Fehler muss den inaktiven Status melden.')
assert.ok(failing.elements['flz-berichte-demo-notice'].textContent.includes('nicht installiert'), 'Fehlermeldung muss im Hinweis landen.')

// Cleanup-Pfad: bestätigt auslösen und Status zurücksetzen.
const cleanup = run('de-DE', false)
cleanup.elements['flz-berichte-demo-cleanup-confirm'].checked = true
await cleanup.elements['flz-berichte-demo-cleanup-confirm'].dispatch('change')
assert.equal(cleanupBtn.disabled, true, 'Cleanup-Button des anderen Laufs bleibt unberührt.')
assert.equal(cleanup.elements['flz-berichte-demo-cleanup'].disabled, false, 'Nach Bestätigung muss der Cleanup-Button aktiv sein.')
await cleanup.elements['flz-berichte-demo-cleanup'].dispatch('click')
await cleanup.flush()
assert.equal(cleanup.elements['flz-berichte-demo-status'].textContent, 'Demo-Pack ist nicht aktiv.', 'Cleanup muss den inaktiven Status melden.')
console.log('runtime-behavior: OK')
