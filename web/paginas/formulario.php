<section class="section-wrap contact-form-section" id="formulario" aria-labelledby="form-title">
    <div class="section-kicker">05 <span>·</span> Primer paso</div>
    <div class="form-layout">
        <div>
            <h2 id="form-title">Empecemos con una <span>conversación</span>.</h2>
            <p class="lead">Déjame una forma de contacto y te responderé para acordar una primera llamada informativa.</p>
            <p>No incluyas información clínica ni detalles íntimos en este formulario. En esta maqueta, tus datos no se envían ni se almacenan.</p>
            <p class="small-copy">La elección de cookies es independiente de tu solicitud de contacto. Rechazarlas no limita el formulario.</p>
        </div>
        <form class="contact-form" id="contact-form" action="#" method="post">
            <div class="field">
                <label for="nombre">Nombre</label>
                <input id="nombre" name="nombre" type="text" autocomplete="name" required minlength="2" maxlength="80">
            </div>
            <div class="field">
                <label for="correo">Correo electrónico</label>
                <input id="correo" name="correo" type="email" autocomplete="email" required maxlength="120">
            </div>
            <div class="field">
                <label for="telefono">Teléfono <span class="optional">(opcional)</span></label>
                <input id="telefono" name="telefono" type="tel" autocomplete="tel" inputmode="tel" maxlength="24">
            </div>
            <div class="field consent-field">
                <input id="consentimiento" name="consentimiento" type="checkbox" required>
                <label for="consentimiento">He leído la <a href="<?php echo urlPagina('privacidad'); ?>">política de privacidad</a> y consiento que se utilicen mis datos para responder a esta solicitud.</label>
            </div>
            <button class="button button-dark" type="submit" disabled>Solicitar contacto <span aria-hidden="true">↗</span></button>
            <p class="form-status" id="form-status" role="status" aria-live="polite"></p>
            <p class="small-copy">La identidad del responsable y el canal de contacto deben verificarse antes de activar envíos reales. Si necesitas ayuda urgente, contacta con emergencias (112) o con los servicios sanitarios de tu zona.</p>
        </form>
    </div>
</section>