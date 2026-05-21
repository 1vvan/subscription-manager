export function formatDate(dateStr, timezone = 'UTC') {
  if (!dateStr) return ''
  return new Intl.DateTimeFormat(undefined, {
    year: 'numeric', month: 'short', day: 'numeric',
    timeZone: timezone,
  }).format(new Date(dateStr))
}

export function daysUntil(dateStr, timezone = 'UTC') {
  const now = new Date(new Intl.DateTimeFormat('en-CA', { timeZone: timezone }).format(new Date()))
  const target = new Date(dateStr)
  return Math.ceil((target - now) / 86400000)
}
