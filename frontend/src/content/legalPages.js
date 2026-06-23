export const LEGAL_PAGES = {
  privacidad: {
    title: 'Política de privacidad',
    updated: '22 de junio de 2026',
    sections: [
      {
        heading: '1. Responsable del tratamiento',
        body: 'JobTrack es un proyecto académico desarrollado en el ciclo formativo de Desarrollo de Aplicaciones Web (DAW). Para consultas sobre privacidad puedes escribir a hola@jobtrack.app.',
      },
      {
        heading: '2. Datos que recogemos',
        body: 'Al registrarte tratamos tu dirección de correo electrónico, contraseña (almacenada de forma cifrada) y, si lo eliges, tu identificador de Google OAuth. En tu perfil puedes añadir rol objetivo, skills, preferencias laborales y un CV en PDF o DOCX. Las candidaturas que importes incluyen título, empresa, URL de la oferta y metadatos extraídos automáticamente.',
      },
      {
        heading: '3. Finalidad y base legal',
        body: 'Usamos tus datos para gestionar tu cuenta, organizar candidaturas en el kanban, calcular encaje con ofertas y, si lo solicitas, generar textos con IA (comparador, seguimientos y cartas). La base legal es la ejecución del servicio que aceptas al crear la cuenta.',
      },
      {
        heading: '4. Conservación y seguridad',
        body: 'Conservamos los datos mientras mantengas la cuenta activa. Puedes exportar tu información o solicitar la eliminación completa desde Ajustes → Cuenta. Las comunicaciones con el servidor usan HTTPS en entornos de producción.',
      },
      {
        heading: '5. Terceros',
        body: 'Para importar ofertas consultamos portales públicos (LinkedIn, Indeed) mediante nuestro scraper. Las funciones de IA envían fragmentos anonimizados de tu perfil y ofertas a DeepSeek únicamente cuando las invocas. No vendemos datos a terceros.',
      },
      {
        heading: '6. Tus derechos',
        body: 'Puedes acceder, rectificar, exportar y suprimir tus datos desde la aplicación. También puedes presentar una reclamación ante la Agencia Española de Protección de Datos (www.aepd.es).',
      },
    ],
  },
  terminos: {
    title: 'Términos de uso',
    updated: '22 de junio de 2026',
    sections: [
      {
        heading: '1. Aceptación',
        body: 'Al crear una cuenta en JobTrack aceptas estos términos. Si no estás de acuerdo, no utilices el servicio.',
      },
      {
        heading: '2. Descripción del servicio',
        body: 'JobTrack es una herramienta de organización personal de búsqueda de empleo. No somos una agencia de colocación ni garantizamos entrevistas u ofertas laborales.',
      },
      {
        heading: '3. Cuenta de usuario',
        body: 'Eres responsable de mantener la confidencialidad de tus credenciales. Debes proporcionar un email válido y no suplantar la identidad de otras personas.',
      },
      {
        heading: '4. Uso permitido',
        body: 'Puedes importar ofertas para uso personal, organizar tu pipeline de candidaturas y utilizar las funciones de IA como apoyo. Está prohibido el uso automatizado masivo, la reventa del servicio o intentos de acceso no autorizado.',
      },
      {
        heading: '5. Contenido e IA',
        body: 'Los textos generados por IA son orientativos. Revisa siempre cartas y mensajes antes de enviarlos. JobTrack no se hace responsable de decisiones tomadas únicamente en base a recomendaciones automáticas.',
      },
      {
        heading: '6. Limitación de responsabilidad',
        body: 'El servicio se ofrece «tal cual», sin garantías de disponibilidad continua. En la medida permitida por la ley, JobTrack no será responsable de daños indirectos derivados del uso de la plataforma.',
      },
    ],
  },
  cookies: {
    title: 'Política de cookies',
    updated: '22 de junio de 2026',
    sections: [
      {
        heading: '1. ¿Qué son las cookies?',
        body: 'Son pequeños archivos que el navegador guarda en tu dispositivo. JobTrack usa almacenamiento local y cookies técnicas necesarias para el funcionamiento.',
      },
      {
        heading: '2. Cookies que utilizamos',
        body: 'Token de sesión (JWT) en localStorage para mantener tu inicio de sesión. Preferencia de tema claro/oscuro. Estado de alertas leídas en la bandeja. Ninguna cookie de publicidad o seguimiento de terceros.',
      },
      {
        heading: '3. Cómo gestionarlas',
        body: 'Puedes eliminar el almacenamiento local desde las herramientas de tu navegador; esto cerrará tu sesión y restablecerá preferencias locales. El servicio no funcionará correctamente sin las cookies técnicas esenciales.',
      },
    ],
  },
  'aviso-legal': {
    title: 'Aviso legal',
    updated: '22 de junio de 2026',
    sections: [
      {
        heading: 'Titular del sitio',
        body: 'Denominación: JobTrack (proyecto académico DAW). Contacto: hola@jobtrack.app · Madrid, España.',
      },
      {
        heading: 'Objeto',
        body: 'Este sitio web da información sobre JobTrack y permite el registro y uso de la aplicación de gestión de candidaturas.',
      },
      {
        heading: 'Propiedad intelectual',
        body: 'El diseño, código y contenidos originales son propiedad de los autores del proyecto, salvo librerías de terceros con sus propias licencias (Vue, PrimeVue, etc.).',
      },
      {
        heading: 'Enlaces externos',
        body: 'Las ofertas importadas enlazan a portales de terceros (LinkedIn, Indeed). JobTrack no controla su contenido ni sus políticas.',
      },
    ],
  },
}

export const LEGAL_SLUGS = Object.keys(LEGAL_PAGES)
