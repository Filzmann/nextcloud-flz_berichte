const root = document.getElementById('flz-berichte-app')
if (root) {
  const status = document.getElementById('flz-berichte-status')
  if (status) {
    status.textContent = window.FlzBerichte.l10n.t('Pilot ZM-05 – Aggregierte Berichte: Seite betriebsbereit, fachliche Funktionen folgen.')
  }
  initDemoPack()
}

// Demo-Pack (DC-01): Installation und Bereinigung im Admin-Bereich erst nach ausdrücklicher
// Bestätigung; serverseitig erzwingt DemoAdminController zusätzlich Admin-Recht und CSRF.
function initDemoPack() {
  const demoStatus = document.getElementById('flz-berichte-demo-status')
  const demoNotice = document.getElementById('flz-berichte-demo-notice')
  const demoConfirm = document.getElementById('flz-berichte-demo-confirm')
  const demoInstall = document.getElementById('flz-berichte-demo-install')
  const demoCleanupConfirm = document.getElementById('flz-berichte-demo-cleanup-confirm')
  const demoCleanup = document.getElementById('flz-berichte-demo-cleanup')
  if (!demoStatus || !demoInstall || !demoCleanup) return
  const l10n = window.FlzBerichte.l10n
  const api = new window.OCA.FlzBerichte.Shared.api.ApiClient({appId: 'flz_berichte'})
  const notice = message => {
    if (!demoNotice) return
    demoNotice.hidden = false
    demoNotice.textContent = message
  }
  if (demoConfirm) {
    demoConfirm.addEventListener('change', () => { demoInstall.disabled = !demoConfirm.checked })
    demoInstall.addEventListener('click', async () => {
      if (demoInstall.disabled || !demoConfirm.checked) return
      demoStatus.textContent = l10n.t('Demo-Daten werden installiert …')
      try {
        await api.request('/api/admin/demo-pack/install', {method: 'POST', body: JSON.stringify({confirmed: true})})
        demoStatus.textContent = l10n.t('Demo-Pack ist aktiv.')
        notice(l10n.t('Die synthetischen Demodaten wurden installiert.'))
      } catch (error) {
        demoStatus.textContent = l10n.t('Demo-Pack ist nicht aktiv.')
        notice(error instanceof Error ? error.message : l10n.t('Demo-Daten konnten nicht installiert werden.'))
      }
    })
  }
  if (demoCleanupConfirm) {
    demoCleanupConfirm.addEventListener('change', () => { demoCleanup.disabled = !demoCleanupConfirm.checked })
    demoCleanup.addEventListener('click', async () => {
      if (demoCleanup.disabled || !demoCleanupConfirm.checked) return
      demoStatus.textContent = l10n.t('Demo-Daten werden entfernt …')
      try {
        await api.request('/api/admin/demo-pack/cleanup', {method: 'POST', body: JSON.stringify({confirmed: true})})
        demoStatus.textContent = l10n.t('Demo-Pack ist nicht aktiv.')
        notice(l10n.t('Die synthetischen Demodaten wurden entfernt.'))
      } catch (error) {
        notice(error instanceof Error ? error.message : l10n.t('Demo-Daten konnten nicht entfernt werden.'))
      }
    })
  }
}
