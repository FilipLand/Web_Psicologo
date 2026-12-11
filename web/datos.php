<?php
// Contenido de tratamientos reutilizado en las tarjetas, el menú y sus páginas de detalle.
$tratamientos = [
    'ansiedad' => [
        'title' => 'Ansiedad y estrés',
        'short' => 'Comprender lo que activa la ansiedad y encontrar recursos que encajen contigo.',
        'cardDescription' => 'Explorar las señales de ansiedad y las situaciones que la alimentan para construir recursos de regulación y descanso.',
        'intro' => 'Un espacio para entender cómo se manifiestan la ansiedad y el estrés en tu vida y qué puede ayudarte a recuperar margen de calma.',
        'color' => 'cyan',
        'icon' => '01',
        'body' => [
            'La ansiedad puede aparecer como preocupación constante, tensión, dificultad para descansar o sensación de estar siempre en alerta. No se vive igual en todas las personas.',
            'En consulta podemos explorar cuándo aparece, qué significado tiene para ti y qué estrategias de regulación pueden ser útiles. El proceso se adapta a tus circunstancias y no sustituye una valoración sanitaria.',
        ],
    ],
    'estado-animo' => [
        'title' => 'Estado de ánimo',
        'short' => 'Acompañar etapas de tristeza, desmotivación o cambios emocionales.',
        'cardDescription' => 'Un espacio para entender etapas de tristeza, desmotivación o cambios emocionales y valorar apoyos adecuados.',
        'intro' => 'Cuando cuesta encontrar energía o disfrutar de las cosas, merece la pena detenerse y escuchar qué está pasando.',
        'color' => 'mint',
        'icon' => '02',
        'body' => [
            'El estado de ánimo puede verse afectado por experiencias vitales, salud, vínculos y muchos otros factores. No hay una única explicación ni una solución universal.',
            'La terapia ofrece un espacio para poner en palabras lo que estás viviendo y valorar próximos pasos. Si hay un malestar intenso o persistente, es importante consultar con un profesional sanitario.',
        ],
    ],
    'autoestima' => [
        'title' => 'Autoestima y autoconocimiento',
        'short' => 'Revisar la relación contigo, tus límites y las exigencias que te impones.',
        'cardDescription' => 'Revisar la relación contigo, tus límites y las exigencias que pueden estar dificultando tu bienestar.',
        'intro' => 'Conocerte mejor puede ayudarte a tomar decisiones más alineadas con lo que necesitas y valoras.',
        'color' => 'blue',
        'icon' => '03',
        'body' => [
            'La autoestima no consiste en sentirse bien todo el tiempo. También tiene que ver con reconocer tus necesidades, tratarte con respeto y aceptar que puedes equivocarte.',
            'Podemos identificar las exigencias y los mensajes aprendidos que influyen en tu forma de verte, y explorar maneras más amables y realistas de relacionarte contigo.',
        ],
    ],
    'relaciones' => [
        'title' => 'Relaciones y límites',
        'short' => 'Entender patrones de vínculo y comunicar necesidades con claridad.',
        'cardDescription' => 'Comprender patrones de vínculo y practicar formas de comunicar necesidades y establecer límites saludables.',
        'intro' => 'Los vínculos pueden ser una fuente de apoyo y también generar dudas, tensión o desgaste.',
        'color' => 'mint',
        'icon' => '04',
        'body' => [
            'Explorar cómo te relacionas puede ayudarte a reconocer qué necesitas, cómo pides apoyo y qué límites te gustaría cuidar.',
            'El trabajo terapéutico no busca juzgar tus relaciones, sino ampliar la comprensión y practicar alternativas que respeten tu bienestar y el de las otras personas.',
        ],
    ],
    'duelo' => [
        'title' => 'Duelo y etapas de cambio',
        'short' => 'Transitar pérdidas, separaciones y cambios vitales sin imponer plazos.',
        'cardDescription' => 'Acompañamiento respetuoso para transitar pérdidas, separaciones y cambios vitales sin imponer plazos.',
        'intro' => 'Los cambios importantes pueden remover muchas emociones. No hay una única forma ni un calendario correcto para atravesarlos.',
        'color' => 'cyan',
        'icon' => '05',
        'body' => [
            'Una pérdida o una transición puede afectar a distintas áreas de la vida. Cada persona necesita un espacio y un ritmo propios para elaborar lo que ha ocurrido.',
            'La terapia puede ofrecer compañía y escucha durante este proceso, respetando tu historia y las maneras en que encuentras sentido y apoyo.',
        ],
    ],
    'deporte' => [
        'title' => 'Bienestar y deporte',
        'short' => 'Abordar motivación, presión, confianza y equilibrio personal.',
        'cardDescription' => 'Apoyo psicológico para deportistas y personas activas: motivación, presión, confianza y equilibrio personal.',
        'intro' => 'El bienestar psicológico forma parte de una relación sostenible con el deporte y la actividad física.',
        'color' => 'blue',
        'icon' => '06',
        'body' => [
            'La presión por rendir, una lesión, la falta de motivación o el equilibrio entre entrenamiento y descanso pueden afectar a cómo vives el deporte.',
            'El acompañamiento puede ayudarte a comprender estos retos y desarrollar recursos acordes con tus objetivos. La atención deportiva no reemplaza el asesoramiento médico ni el entrenamiento profesional.',
        ],
    ],
];

// Artículos del blog, organizados por ruta para alimentar la plantilla compartida.
$articulos = [
    'articulo-ansiedad' => [
        'category' => 'Ansiedad · 4 min de lectura',
        'title' => 'Cuando la mente no para: empezar por observar',
        'intro' => 'Una pausa breve puede ayudarte a notar qué ocurre en el cuerpo y qué necesitas ahora, sin exigirte resolverlo todo.',
        'body' => [
            'Cuando los pensamientos se acumulan, a veces ayuda desplazar la atención hacia algo concreto y cercano: el apoyo de los pies, la temperatura del aire o los sonidos del entorno.',
            'No se trata de eliminar lo que sientes ni de que una técnica funcione para todo el mundo. Puede ser simplemente una manera de tomar perspectiva y reconocer qué necesitas.',
            'Si el malestar persiste o interfiere en tu vida cotidiana, consulta con un profesional sanitario. Este texto es informativo y no sustituye una valoración individual.',
        ],
    ],
    'articulo-limites' => [
        'category' => 'Autocuidado · 3 min de lectura',
        'title' => 'Poner límites también es cuidar el vínculo',
        'intro' => 'Decir lo que necesitas puede ser difícil. La claridad y el respeto pueden convivir en una misma conversación.',
        'body' => [
            'Un límite expresa algo importante sobre tu tiempo, tus necesidades o aquello que puedes ofrecer. No siempre resulta sencillo identificarlo, y comunicarlo puede despertar emociones distintas.',
            'Puede ayudar pensar en una situación concreta y expresar tu necesidad de forma directa y respetuosa. No existe una frase perfecta: el contexto, la relación y la seguridad son importantes.',
            'Si una relación te hace sentir en peligro, busca apoyo de personas o servicios de confianza.',
        ],
    ],
    'articulo-deporte' => [
        'category' => 'Deporte · 5 min de lectura',
        'title' => 'Rendimiento y bienestar pueden ir de la mano',
        'intro' => 'Descansar, recuperarse y disfrutar también forman parte de una relación sostenible con el deporte.',
        'body' => [
            'Entrenar implica esfuerzo, pero también escuchar las señales del cuerpo, recuperarse y ajustar las expectativas. El descanso no es un premio: es parte del cuidado.',
            'El rendimiento no define tu valor como persona. Si la presión, una lesión o la actividad física afectan a tu salud o a tu vida diaria, busca asesoramiento de profesionales cualificados.',
            'Las necesidades cambian entre personas y etapas. Un plan razonable tiene en cuenta tanto tus objetivos como tu bienestar.',
        ],
    ],
];

// Registro de rutas y metadatos. El campo file apunta a una plantilla fija, nunca a la URL recibida.
$paginas = [
    'inicio' => [
        'title' => 'Psicología para personas adultas, a tu ritmo',
        'description' => 'Un espacio de acompañamiento psicológico cercano para comprender lo que te ocurre y explorar nuevas formas de cuidarte.',
        'eyebrow' => 'Psicología cercana, a tu ritmo',
        'file' => 'inicio.php',
    ],
    'psicologo' => [
        'title' => 'Un poco sobre mí',
        'description' => 'Conoce la forma de trabajar, los valores y el enfoque de Álvaro Martín.',
        'eyebrow' => 'Psicólogo',
        'file' => 'secciones.php',
    ],
    'tratamientos' => [
        'title' => '¿Qué te gustaría trabajar?',
        'description' => 'Conoce las áreas de acompañamiento psicológico para personas adultas.',
        'eyebrow' => 'Acompañamiento psicológico',
        'file' => 'tratamientos.php',
    ],
    'testimonios' => [
        'title' => 'La confianza se construye',
        'description' => 'Información sobre privacidad y testimonios en el acompañamiento psicológico.',
        'eyebrow' => 'Testimonios',
        'file' => 'secciones.php',
    ],
    'tv-prensa' => [
        'title' => 'Divulgación con rigor',
        'description' => 'Información sobre colaboraciones, entrevistas y divulgación en medios.',
        'eyebrow' => 'TV & prensa',
        'file' => 'secciones.php',
    ],
    'formulario' => [
        'title' => 'Empecemos con una conversación',
        'description' => 'Formulario de contacto para solicitar información sobre acompañamiento psicológico.',
        'eyebrow' => 'Primer paso',
        'file' => 'secciones.php',
    ],
    'tarifa' => [
        'title' => 'Información clara, sin sorpresas',
        'description' => 'Consulta la información orientativa sobre tarifas y condiciones de las sesiones.',
        'eyebrow' => 'Tarifa',
        'file' => 'secciones.php',
    ],
    'blog' => [
        'title' => 'Ideas para cuidar de ti',
        'description' => 'Lecturas de psicología y bienestar para reflexionar, con información general.',
        'eyebrow' => 'Blog',
        'file' => 'blog.php',
    ],
    'contacto' => [
        'title' => 'Aquí puedes empezar',
        'description' => 'Información de contacto y vías para consultar sobre el acompañamiento.',
        'eyebrow' => 'Contacto',
        'file' => 'secciones.php',
    ],
    'aviso-legal' => [
        'title' => 'Aviso legal',
        'description' => 'Información legal sobre la titularidad y las condiciones de uso del sitio.',
        'eyebrow' => 'Información legal',
        'file' => 'secciones.php',
    ],
    'privacidad' => [
        'title' => 'Política de privacidad',
        'description' => 'Información sobre privacidad y tratamiento de datos personales.',
        'eyebrow' => 'Tu privacidad',
        'file' => 'secciones.php',
    ],
    'cookies' => [
        'title' => 'Política de cookies',
        'description' => 'Información sobre cookies y las preferencias de privacidad de este sitio.',
        'eyebrow' => 'Tu privacidad',
        'file' => 'secciones.php',
    ],
    'accesibilidad' => [
        'title' => 'Accesibilidad para todas las personas',
        'description' => 'Medidas de accesibilidad y diseño inclusivo adoptadas en este sitio web.',
        'eyebrow' => 'Accesibilidad',
        'file' => 'secciones.php',
    ],
];

// Construye enlaces internos usando rutas de la lista anterior.
function urlPagina($pagina)
{
    return 'index.php?pagina=' . rawurlencode($pagina);
}