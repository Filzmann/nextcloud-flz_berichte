const root = document.getElementById('flz-berichte-app')
if (root) {
  const status = document.getElementById('flz-berichte-status')
  if (status) {
    status.textContent = window.FlzBerichte.l10n.t('Pilot ZM-05 – Aggregierte Berichte: Seite betriebsbereit, fachliche Funktionen folgen.')
  }
}
