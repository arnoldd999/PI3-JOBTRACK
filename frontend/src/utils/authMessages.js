const AUTH_ERROR_MAP = {
  'Invalid credentials': 'Email o contraseña incorrectos',
  'Invalid email address': 'Introduce un email válido',
  'Password must be at least 8 characters': 'La contraseña debe tener al menos 8 caracteres',
  'Email already registered': 'Este email ya está registrado',
  'This account uses Google sign-in': 'Esta cuenta usa Google. Inicia sesión con Google.',
  'Missing Google credential': 'No se recibió el token de Google',
  'Invalid Google token': 'Token de Google inválido o caducado',
  'Google account email not verified': 'El email de Google no está verificado',
  'Google account conflict for this email': 'Conflicto de cuenta Google para este email',
  'GOOGLE_CLIENT_ID is not configured': 'Google OAuth no está configurado en el servidor',
  'SSL error verifying Google token. Set DEEPSEEK_SSL_VERIFY=false or SSL_CA_FILE in backend/.env (Windows dev).':
    'Error SSL al verificar Google. Reinicia Slim tras configurar DEEPSEEK_SSL_VERIFY=false en backend/.env',
}

export function translateAuthError(message) {
  if (!message) return 'Ha ocurrido un error'
  return AUTH_ERROR_MAP[message] || message
}
