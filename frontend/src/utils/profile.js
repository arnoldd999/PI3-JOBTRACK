export function isProfileCompleteForCompare(profile) {
  if (!profile) return false
  const skills = profile.skills || []
  return (
    Array.isArray(skills) &&
    skills.length > 0 &&
    profile.experience_years != null &&
    Boolean(profile.remote_preference)
  )
}

export function isOnboardingNeeded(profile) {
  if (!profile) return true
  return profile.onboarding_completed !== true
}
