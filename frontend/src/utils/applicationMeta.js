import { EMPLOYMENT_TYPE_MAP } from '../constants/employmentTypes'

export function employmentTypeLabel(key) {
  if (!key) return null
  return EMPLOYMENT_TYPE_MAP[key] || key
}

export function formatSalary(app) {
  const min = app?.salary_min
  const max = app?.salary_max
  const currency = app?.salary_currency || ''

  if (min == null && max == null) return null

  const fmt = (n) =>
    new Intl.NumberFormat('es-ES', { maximumFractionDigits: 0 }).format(n)

  if (min != null && max != null && min !== max) {
    return `${currency} ${fmt(min)}–${fmt(max)}`.trim()
  }

  const amount = max ?? min
  return `${currency} ${fmt(amount)}`.trim()
}

export function remoteLabel(isRemote) {
  if (isRemote === true) return 'Remoto'
  if (isRemote === false) return 'Presencial'
  return null
}

export function experienceLabel(years) {
  if (years == null || years === '') return null
  const n = Number(years)
  if (Number.isNaN(n)) return null
  if (n === 0) return 'Junior / sin exp.'
  return `${n}+ años`
}

export function applicationMetaItems(app) {
  const items = []

  if (app.location) items.push({ icon: '📍', text: app.location })
  const emp = employmentTypeLabel(app.employment_type)
  if (emp) items.push({ icon: '💼', text: emp })
  const remote = remoteLabel(app.is_remote)
  if (remote) items.push({ icon: '🏠', text: remote })
  const exp = experienceLabel(app.experience_years)
  if (exp) items.push({ icon: '⏱', text: exp })
  const salary = formatSalary(app)
  if (salary) items.push({ icon: '💰', text: salary })
  if (app.date_posted) {
    items.push({ icon: '📅', text: `Publicada ${app.date_posted.slice(0, 10)}` })
  }

  return items
}

export function applicationMetaLine(app) {
  return applicationMetaItems(app)
    .map((item) => item.text)
    .join(' · ')
}

/** Texto completo de la oferta importada (descripción scrapeada o notas). */
export function offerDescriptionText(app) {
  if (!app) return ''
  const description = app.job_description?.trim()
  if (description) return description
  return app.notes?.trim() || ''
}

export function parseSkillsText(text) {
  return String(text || '')
    .split(',')
    .map((s) => s.trim())
    .filter(Boolean)
}

export function skillsToText(skills) {
  return Array.isArray(skills) ? skills.join(', ') : ''
}

export function applicationFieldsFromImport(application, jobPosting) {
  return {
    location: application?.location || jobPosting?.location || '',
    employment_type: application?.employment_type || '',
    is_remote:
      application?.is_remote === true
        ? 'true'
        : application?.is_remote === false
          ? 'false'
          : '',
    experience_years: application?.experience_years ?? '',
    skillsText: skillsToText(application?.skills),
    qualifications: application?.qualifications || '',
    salary_min: application?.salary_min ?? jobPosting?.salary_min ?? '',
    salary_max: application?.salary_max ?? jobPosting?.salary_max ?? '',
    salary_currency: application?.salary_currency || jobPosting?.salary_currency || '',
    date_posted: application?.date_posted ? application.date_posted.slice(0, 10) : '',
  }
}

export function payloadFromForm(form) {
  return {
    title: form.title,
    company: form.company || null,
    notes: form.notes || null,
    status: form.status,
    next_followup_at: form.next_followup_at,
    location: form.location || null,
    employment_type: form.employment_type || null,
    is_remote: form.is_remote === '' ? null : form.is_remote === 'true',
    experience_years: form.experience_years === '' ? null : Number(form.experience_years),
    skills: parseSkillsText(form.skillsText),
    qualifications: form.qualifications || null,
    salary_min: form.salary_min === '' ? null : Number(form.salary_min),
    salary_max: form.salary_max === '' ? null : Number(form.salary_max),
    salary_currency: form.salary_currency || null,
    date_posted: form.date_posted || null,
    recruiter_name: form.recruiter_name || null,
    recruiter_email: form.recruiter_email || null,
    recruiter_phone: form.recruiter_phone || null,
  }
}
