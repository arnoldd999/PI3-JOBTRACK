import { isProfileCompleteForCompare } from './profile'

const TYPE_ICONS = {
  followup_due: 'pi pi-exclamation-circle',
  interview: 'pi pi-calendar',
  checklist: 'pi pi-list-check',
  profile_incomplete: 'pi pi-user',
}

export function buildInboxItems({ applications, profile, analyticsSummary }) {
  const items = []
  const now = Date.now()

  for (const app of analyticsSummary?.followups_due || []) {
    const at = app.next_followup_at
    items.push({
      id: `followup-${app.id}`,
      type: 'followup_due',
      title: 'Follow-up pendiente',
      body: `${app.title || 'Candidatura'}${app.company ? ` · ${app.company}` : ''}`,
      severity: 'warn',
      icon: TYPE_ICONS.followup_due,
      applicationId: app.id,
      at,
      sortKey: at ? new Date(at).getTime() : now,
    })
  }

  for (const app of analyticsSummary?.upcoming_interviews || []) {
    const at = app.interview_at
    items.push({
      id: `interview-${app.id}`,
      type: 'interview',
      title: 'Entrevista próxima',
      body: `${app.title || 'Candidatura'}${app.company ? ` · ${app.company}` : ''}`,
      severity: 'success',
      icon: TYPE_ICONS.interview,
      applicationId: app.id,
      at,
      sortKey: at ? new Date(at).getTime() : now + 86400000,
    })
  }

  for (const app of applications) {
    const checklist = app.checklist
    if (!Array.isArray(checklist) || checklist.length === 0) continue
    const pending = checklist.filter((t) => !t.done)
    if (pending.length === 0) continue

    items.push({
      id: `checklist-${app.id}`,
      type: 'checklist',
      title: `Tareas pendientes (${pending.length})`,
      body: `${app.title || 'Candidatura'}: ${pending[0].text}${pending.length > 1 ? ` +${pending.length - 1}` : ''}`,
      severity: 'info',
      icon: TYPE_ICONS.checklist,
      applicationId: app.id,
      sortKey: now + pending.length,
    })
  }

  if (!isProfileCompleteForCompare(profile)) {
    items.push({
      id: 'profile-incomplete',
      type: 'profile_incomplete',
      title: 'Perfil incompleto',
      body: 'Completa skills, experiencia y modalidad para el comparador IA.',
      severity: 'info',
      icon: TYPE_ICONS.profile_incomplete,
      sortKey: now - 1,
    })
  }

  return items.sort((a, b) => a.sortKey - b.sortKey)
}
