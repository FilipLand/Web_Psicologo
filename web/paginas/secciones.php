<?php global $paginaActual; ?>
<!-- Plantilla común de las páginas informativas y legales seleccionadas por el router. -->
<?php if ($paginaActual === 'psicologo'): ?>
    <!-- Presentación profesional y descripción del enfoque terapéutico. -->
    <section class="section-wrap about-section" aria-labelledby="about-title">
        <div class="section-kicker">01 <span>·</span> Sobre mí</div>
        <div class="about-grid">
            <div class="about-visual">
                <img src="imagenes/marca-consulta.svg" alt="" width="150" height="150" loading="lazy">
                <p class="visual-caption">La relación terapéutica importa.</p>
            </div>
            <div class="about-copy">
                <h2 id="about-title">Hola, soy <span>Álvaro</span>.</h2>
                <p class="lead">Acompaño procesos personales con respeto, curiosidad y una mirada atenta a la historia de cada persona.</p>
                <p>La terapia no consiste en darte respuestas prefabricadas. Es un espacio confidencial para poner palabras a lo que te ocurre, reconocer patrones y explorar cambios posibles en un entorno sin juicios.</p>
                <p>Mi propuesta combina escucha activa, objetivos acordados y herramientas psicológicas ajustadas a tus necesidades. Revisaremos juntos el proceso para que tenga sentido para ti.</p>
                <a class="text-link" href="<?php echo urlPagina('tratamientos'); ?>">Ver en qué puedo acompañarte <span aria-hidden="true">→</span></a>
                <p class="demo-note">Perfil ficticio de muestra. Sustituir por nombre, formación, número de colegiado y habilitación sanitaria verificados antes de publicar.</p>
            </div>
        </div>
    </section>
<?php elseif ($paginaActual === 'testimonios'): ?>
    <!-- La sección informa de la política de privacidad sin publicar testimonios ficticios. -->
    <section class="section-wrap testimonials-section" aria-labelledby="testimonials-title">
        <div class="section-kicker">03 <span>·</span> Confianza</div>
        <div class="testimonial-layout">
            <div>
                <h2 id="testimonials-title">La experiencia es <span>personal</span>.</h2>
                <p class="lead">Cada proceso terapéutico es distinto. El vínculo, el ritmo y los objetivos se construyen contigo.</p>
            </div>
            <div class="testimonial-note">
                <span class="quote-mark" aria-hidden="true">“</span>
                <p>No publicamos reseñas clínicas inventadas ni información que pueda identificar a pacientes.</p>
                <p class="small-copy">Si en el futuro se incluyen testimonios auténticos, serán voluntarios, autorizados y anonimizados con cuidado. No condicionarán la atención.</p>
            </div>
        </div>
    </section>
<?php elseif ($paginaActual === 'tv-prensa'): ?>
    <!-- Apartado reservado para colaboraciones públicas que puedan comprobarse. -->
    <section class="press-section" aria-labelledby="press-title">
        <div class="section-wrap press-inner">
            <div class="section-kicker">04 <span>·</span> Divulgación</div>
            <div>
                <h2 id="press-title">TV <span>&amp;</span> prensa</h2>
                <p class="lead">Psicología explicada con rigor, claridad y sin promesas mágicas.</p>
                <p>Este espacio se reserva para entrevistas, artículos y colaboraciones que puedan verificarse. No se muestran apariciones ni medios ficticios.</p>
                <a class="button button-dark" href="<?php echo urlPagina('contacto'); ?>">Contacto para medios <span aria-hidden="true">↗</span></a>
            </div>
            <div class="press-mark" aria-hidden="true">IDEAS<br>QUE<br>ACOMPAÑAN</div>
        </div>
    </section>
<?php elseif ($paginaActual === 'formulario'): ?>
    <!-- Formulario de demostración: los datos no se envían ni se guardan en esta etapa. -->
    <section class="section-wrap contact-form-section" aria-labelledby="form-title">
        <div class="section-kicker">05 <span>·</span> Primer paso</div>
        <div class="form-layout">
            <div>
                <h2 id="form-title">Empecemos con una <span>conversación</span>.</h2>
                <p class="lead">Déjame una forma de contacto y te responderé para acordar una primera llamada informativa.</p>
                <p>No incluyas información clínica ni detalles íntimos en este formulario. En esta maqueta, tus datos no se envían ni se almacenan.</p>
                <p class="small-copy">La elección de cookies es independiente de tu solicitud de contacto. Rechazarlas no limita el formulario.</p>
            </div>
            <form class="contact-form" id="contact-form" action="#" method="post" aria-describedby="form-instructions">
                <p class="form-instructions" id="form-instructions">Los campos marcados como «obligatorio» deben completarse.</p>
                <div class="field">
                    <label for="nombre">Nombre <span class="required">(obligatorio)</span></label>
                    <input id="nombre" name="nombre" type="text" autocomplete="name" required minlength="2" maxlength="80" aria-describedby="nombre-hint nombre-error">
                    <p class="field-hint" id="nombre-hint">Escribe al menos 2 caracteres.</p>
                    <p class="field-error" id="nombre-error" hidden></p>
                </div>
                <div class="field">
                    <label for="correo">Correo electrónico <span class="required">(obligatorio)</span></label>
                    <input id="correo" name="correo" type="email" autocomplete="email" required maxlength="120" aria-describedby="correo-hint correo-error">
                    <p class="field-hint" id="correo-hint">Introduce una dirección de correo válida.</p>
                    <p class="field-error" id="correo-error" hidden></p>
                </div>
                <div class="field">
                    <label for="telefono">Teléfono <span class="optional">(opcional)</span></label>
                    <input id="telefono" name="telefono" type="tel" autocomplete="tel" inputmode="tel" maxlength="24">
                </div>
                <div class="field consent-field">
                    <input id="consentimiento" name="consentimiento" type="checkbox" required aria-describedby="consentimiento-hint consentimiento-error">
                    <label for="consentimiento">He leído la <a href="<?php echo urlPagina('privacidad'); ?>">política de privacidad</a> y consiento que se utilicen mis datos para responder a esta solicitud. <span class="required">(obligatorio)</span></label>
                    <p class="field-hint" id="consentimiento-hint">Marca esta casilla para continuar.</p>
                    <p class="field-error" id="consentimiento-error" hidden></p>
                </div>
                <button class="button button-dark" type="submit" disabled>Solicitar contacto <span aria-hidden="true">↗</span></button>
                <p class="form-status" id="form-status" role="status" aria-live="polite"></p>
                <p class="small-copy">La identidad del responsable y el canal de contacto deben verificarse antes de activar envíos reales. Si necesitas ayuda urgente, contacta con emergencias (112) o con los servicios sanitarios de tu zona.</p>
            </form>
        </div>
    </section>
<?php elseif ($paginaActual === 'tarifa'): ?>
    <!-- Información orientativa de precio y condiciones de la primera sesión. -->
    <section class="pricing-section" aria-labelledby="pricing-title">
        <div class="section-wrap pricing-inner">
            <div>
                <div class="section-kicker">06 <span>·</span> Transparencia</div>
                <h2 id="pricing-title">Un proceso, <span>sin sorpresas</span>.</h2>
                <p class="lead">La primera conversación sirve para conocernos y resolver tus dudas, sin compromiso.</p>
            </div>
            <div class="price-card">
                <p class="price-label">Sesión individual · 50 minutos</p>
                <p class="price">60 <span>€</span></p>
                <p>Precio de muestra, pendiente de confirmación por el profesional. Antes de empezar, recibirás información sobre duración, forma de pago y cancelaciones.</p>
                <a class="button button-dark" href="<?php echo urlPagina('formulario'); ?>">Consultar disponibilidad <span aria-hidden="true">↗</span></a>
            </div>
        </div>
    </section>
<?php elseif ($paginaActual === 'contacto'): ?>
    <!-- Datos de contacto provisionales hasta que se verifiquen los datos reales. -->
    <section class="contact-section" aria-labelledby="contact-title">
        <div class="section-wrap contact-inner">
            <div>
                <div class="section-kicker">08 <span>·</span> Contacto</div>
                <h2 id="contact-title">Aquí puedes <span>empezar</span>.</h2>
                <p class="lead">Para consultas generales o colaboraciones, utiliza el formulario. Los datos de contacto reales se añadirán cuando se verifiquen.</p>
            </div>
            <div class="contact-details">
                <p><strong>Correo:</strong> pendiente de configurar</p>
                <p><strong>Ubicación:</strong> por confirmar</p>
                <p><strong>Horario:</strong> se acuerda según disponibilidad</p>
                <a class="button button-dark" href="<?php echo urlPagina('formulario'); ?>">Ir al formulario <span aria-hidden="true">↗</span></a>
            </div>
        </div>
    </section>
<?php elseif ($paginaActual === 'accesibilidad'): ?>
    <!-- Declaración informativa de las medidas de accesibilidad incluidas en la maqueta. -->
    <section class="section-wrap accessibility-section page-section" aria-labelledby="accessibility-title">
        <div class="section-kicker">Diseño inclusivo</div>
        <h2 id="accessibility-title">Una web para <span>todas las personas</span>.</h2>
        <p>La maqueta se ha diseñado tomando como referencia WCAG 2.2 niveles A y AA. La conformidad debe verificarse de nuevo con el contenido, dispositivos y tecnologías de asistencia reales antes de publicar; no se declara una certificación automática.</p>
        <ul class="accessibility-list">
            <li>Enlace para saltar al contenido, foco visible y menú y diálogo de cookies operables con teclado.</li>
            <li>Estructura semántica, encabezados jerárquicos y regiones con nombre.</li>
            <li>Campos obligatorios identificados, con etiquetas, instrucciones y errores asociados.</li>
            <li>Diseño adaptable, ampliación de texto y reflujo en pantallas estrechas.</li>
            <li>Alternativas textuales según finalidad; ilustraciones decorativas con alternativa vacía.</li>
            <li>Respeto de la preferencia del sistema para reducir movimiento.</li>
        </ul>
        <p class="small-copy">Se recomienda repetir pruebas de contraste, teclado, zoom al 200 %, lector de pantalla y dispositivos reales tras cada cambio.</p>
    </section>
<!-- Los textos legales se agrupan aquí para conservar rutas separadas sin duplicar plantillas. -->
<?php elseif ($paginaActual === 'aviso-legal'): ?>
    <!-- Aviso legal que debe completarse con los datos reales antes de publicar. -->
    <section class="section-wrap legal-section page-section" aria-labelledby="legal-title">
        <h2 id="legal-title">Aviso legal</h2>
        <p class="legal-updated">Información legal de la plantilla · revisar y completar antes de publicar</p>
        <p>En cumplimiento de la Ley 34/2002, de servicios de la sociedad de la información y de comercio electrónico (LSSI-CE), se informa de que esta web es una maqueta de demostración y no identifica todavía a un prestador real. No debe ponerse en producción hasta sustituir y verificar todos los campos indicados.</p>
        <dl class="legal-details">
            <div><dt>Titular / responsable del sitio</dt><dd>[Nombre y apellidos o razón social]</dd></div>
            <div><dt>NIF/CIF</dt><dd>[NIF/CIF del titular]</dd></div>
            <div><dt>Domicilio profesional</dt><dd>[Dirección completa, municipio, provincia y código postal]</dd></div>
            <div><dt>Correo electrónico de contacto</dt><dd>[Dirección de correo profesional operativa]</dd></div>
            <div><dt>Datos profesionales</dt><dd>[Titulación, número de colegiación y colegio profesional, si procede]</dd></div>
            <div><dt>Autorización sanitaria</dt><dd>[Centro, número de registro/autorización y autoridad competente, cuando resulte exigible]</dd></div>
        </dl>
        <h3>Condiciones de uso</h3>
        <p>El acceso a la web implica un uso responsable de sus contenidos. La información publicada es divulgativa, no constituye diagnóstico ni tratamiento individual y no sustituye una consulta sanitaria. No se garantiza la disponibilidad ininterrumpida del sitio. El titular deberá revisar derechos de propiedad intelectual, enlaces de terceros y cualquier servicio integrado antes de publicarlo.</p>
        <p>En caso de que se presten servicios profesionales a distancia, deberán publicarse además las condiciones aplicables, precios completos, procedimiento de contratación, cancelación y desistimiento cuando corresponda, de conformidad con la normativa vigente.</p>
    </section>
<?php elseif ($paginaActual === 'privacidad'): ?>
    <!-- Plantilla RGPD/LOPDGDD para adaptar al responsable y al tratamiento real. -->
    <section class="section-wrap legal-section page-section" aria-labelledby="privacy-title">
        <h2 id="privacy-title">Política de privacidad</h2>
        <p class="legal-updated">Plantilla informativa: completar con el tratamiento real antes de recoger datos</p>
        <p>Esta sección describe la información que debe facilitarse conforme al Reglamento (UE) 2016/679 (RGPD) y a la Ley Orgánica 3/2018 (LOPDGDD). En esta maqueta el formulario no transmite ni almacena datos. No añadas un servicio de envío hasta configurar las siguientes obligaciones.</p>
        <dl class="legal-details">
            <div><dt>Responsable</dt><dd>[Nombre o razón social y datos de contacto del responsable]</dd></div>
            <div><dt>Delegado/a de protección de datos</dt><dd>[Datos de contacto, si se ha designado]</dd></div>
            <div><dt>Finalidades</dt><dd>Responder solicitudes de contacto y, únicamente si se habilita expresamente, gestionar la relación profesional. No solicitar información clínica mediante este formulario.</dd></div>
            <div><dt>Base jurídica</dt><dd>Medidas precontractuales solicitadas por la persona interesada y, cuando proceda, consentimiento explícito para el tratamiento de datos de salud (artículos 6 y 9 RGPD). Determinar la base aplicable con asesoramiento profesional.</dd></div>
            <div><dt>Destinatarios y encargados</dt><dd>[Proveedores, servicios de alojamiento y correo, contratos de encargado y transferencias internacionales, si las hubiera]</dd></div>
            <div><dt>Conservación</dt><dd>[Plazos o criterios de conservación según la finalidad y obligaciones profesionales/sanitarias aplicables]</dd></div>
            <div><dt>Derechos</dt><dd>Acceso, rectificación, supresión, oposición, limitación y portabilidad cuando proceda, mediante [canal de ejercicio de derechos]. También se puede reclamar ante la <a href="https://www.aepd.es">Agencia Española de Protección de Datos (AEPD)</a>.</dd></div>
        </dl>
        <p>Facilitar los datos de contacto será voluntario, aunque algunos campos podrían ser necesarios para responder. No se tomarán decisiones automatizadas. La casilla de privacidad no sustituye el consentimiento explícito que pueda requerirse para tratar datos de salud.</p>
    </section>
<?php elseif ($paginaActual === 'cookies'): ?>
    <!-- Explica el uso actual de almacenamiento local y las cookies futuras. -->
    <section class="section-wrap legal-section page-section" aria-labelledby="cookies-title">
        <h2 id="cookies-title">Política de cookies</h2>
        <p class="legal-updated">Actualizada: diciembre de 2026 · verificar al incorporar herramientas externas</p>
        <p>En su estado de demostración, el sitio no instala cookies de analítica, publicidad ni seguimiento. El aviso inicial permite aceptar o rechazar cookies opcionales futuras; ninguna cookie opcional se activa por la elección guardada actualmente. La preferencia se recuerda en el almacenamiento local del navegador, no mediante una cookie.</p>
        <h3>Cookies y tecnologías de almacenamiento</h3>
        <p>Antes de publicar, inventaría cada cookie o tecnología similar que se incorpore: nombre, proveedor, finalidad, duración, tipo y si es propia o de terceros. Las tecnologías no necesarias deben permanecer desactivadas hasta obtener consentimiento informado, libre, específico y revocable conforme al artículo 22.2 de la LSSI-CE y a la guía vigente de la AEPD. No se deben incluir cookies opcionales en la categoría de necesarias.</p>
        <h3>Cómo cambiar tu decisión</h3>
        <p>Usa el enlace «Preferencias de cookies» del pie para volver a abrir el panel y actualizar tu elección. También puedes borrar los datos del sitio desde los ajustes del navegador. La elección de cookies es independiente del consentimiento de privacidad del formulario.</p>
    </section>
<?php else: ?>
    <!-- Ruta alternativa de 404 seleccionada por el router principal. -->
    <section class="section-wrap not-found-section page-section">
        <p class="section-kicker">404 · Página no encontrada</p>
        <h2>Esta página se ha <span>perdido un poco</span>.</h2>
        <p class="lead">La dirección puede haber cambiado o ya no estar disponible. Puedes volver al inicio y buscar desde allí.</p>
        <a class="button button-dark" href="<?php echo urlPagina('inicio'); ?>">Volver al inicio <span aria-hidden="true">↗</span></a>
    </section>
<?php endif; ?>
