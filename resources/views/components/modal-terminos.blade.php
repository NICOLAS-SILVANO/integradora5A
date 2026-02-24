{{-- Modal de Términos y Condiciones --}}
<div id="termsModal" class="modal-overlay">
    <div class="modal-container modal-container--large">
        <div class="modal-header">
            <h2 class="modal-title">Términos y Condiciones</h2>
            <button type="button" class="modal-close" id="closeTermsModal" aria-label="Cerrar">&times;</button>
        </div>
        <div class="modal-body">
            @include('legal.terminos-content')
            
            <div class="text-center mt-4 small text-muted">
                <p>Si deseas leer la versión completa en una página separada, <a href="{{ route('legal.terminos') }}" target="_blank" class="link-primary">haz clic aquí</a></p>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-secondary" id="declineTerms">No acepto</button>
            <button type="button" class="btn-primary" id="acceptTerms">He leído y acepto</button>
        </div>
    </div>
</div>

{{-- Modal de Política de Privacidad --}}
<div id="privacyModal" class="modal-overlay">
    <div class="modal-container modal-container--large">
        <div class="modal-header">
            <h2 class="modal-title">Política de Privacidad</h2>
            <button type="button" class="modal-close" id="closePrivacyModal" aria-label="Cerrar">&times;</button>
        </div>
        <div class="modal-body">
            @include('legal.privacidad-content')
            
            <div class="text-center mt-4 small text-muted">
                <p>Si deseas leer la versión completa en una página separada, <a href="{{ route('legal.privacidad') }}" target="_blank" class="link-primary">haz clic aquí</a></p>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-primary" id="closePrivacy">He leído esta política</button>
        </div>
    </div>
</div>

{{-- Modal de Política de Cookies --}}
<div id="cookiesModal" class="modal-overlay">
    <div class="modal-container modal-container--large">
        <div class="modal-header">
            <h2 class="modal-title">Política de Cookies</h2>
            <button type="button" class="modal-close" id="closeCookiesModal" aria-label="Cerrar">&times;</button>
        </div>
        <div class="modal-body">
            @include('legal.cookies-content')
            
            <div class="text-center mt-4 small text-muted">
                <p>Si deseas leer la versión completa en una página separada, <a href="{{ route('legal.cookies') }}" target="_blank" class="link-primary">haz clic aquí</a></p>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-primary" id="closeCookies">He leído esta política</button>
        </div>
    </div>
</div>

{{-- Modal de Aviso Legal --}}
<div id="legalModal" class="modal-overlay">
    <div class="modal-container modal-container--large">
        <div class="modal-header">
            <h2 class="modal-title">Aviso Legal</h2>
            <button type="button" class="modal-close" id="closeLegalModal" aria-label="Cerrar">&times;</button>
        </div>
        <div class="modal-body">
            @include('legal.aviso-legal-content')
            
            <div class="text-center mt-4 small text-muted">
                <p>Si deseas leer la versión completa en una página separada, <a href="{{ route('legal.aviso-legal') }}" target="_blank" class="link-primary">haz clic aquí</a></p>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-primary" id="closeLegal">He leído este aviso</button>
        </div>
    </div>
</div>
<div id="termsModal" class="modal-overlay">
    <div class="modal-container">
        <div class="modal-header">
            <h2 class="modal-title">Términos y Condiciones</h2>
            <button type="button" class="modal-close" id="closeTermsModal" aria-label="Cerrar">&times;</button>
        </div>
        <div class="modal-body">
            <h3>1. Aceptación de los Términos</h3>
            <p>
                Al crear una cuenta y utilizar Patitas Perdidas, aceptas cumplir con estos términos y condiciones. 
                Si no estás de acuerdo con alguno de estos términos, no podrás utilizar nuestros servicios.
            </p>

            <h3>2. Uso del Servicio</h3>
            <p>
                Patitas Perdidas es una plataforma diseñada para ayudar a reunir mascotas perdidas con sus dueños. 
                Te comprometes a:
            </p>
            <ul>
                <li>Usar la plataforma de manera responsable y legal</li>
                <li>Proporcionar información veraz y actualizada</li>
                <li>No usar el servicio para actividades fraudulentas o dañinas</li>
                <li>Respetar los derechos de otros usuarios</li>
            </ul>

            <h3>3. Información de Mascotas</h3>
            <p>
                Al reportar una mascota perdida o encontrada, te comprometes a proporcionar información precisa, 
                actualizada y completa. Reservamos el derecho de verificar la información proporcionada.
            </p>

            <h3>4. Privacidad y Datos Personales</h3>
            <p>
                Respetamos tu privacidad y protegemos tus datos personales de acuerdo con nuestra Política de Privacidad. 
                Al usar nuestros servicios, aceptas la recopilación y uso de información según lo descrito en dicha política.
            </p>

            <h3>5. Responsabilidades y Limitaciones</h3>
            <p>
                Patitas Perdidas actúa únicamente como intermediario entre usuarios. No somos responsables por:
            </p>
            <ul>
                <li>Encuentros o transacciones entre usuarios</li>
                <li>La veracidad de la información proporcionada por otros usuarios</li>
                <li>Cualquier daño o pérdida resultante del uso de la plataforma</li>
            </ul>
            <p>
                Recomendamos siempre usar tu mejor criterio y tomar precauciones al contactar con otros usuarios.
            </p>

            <h3>6. Contenido del Usuario</h3>
            <p>
                Eres responsable del contenido que publicas en la plataforma. Al publicar contenido, garantizas que 
                tienes los derechos necesarios y autorizas a Patitas Perdidas a usar dicho contenido para los fines del servicio.
            </p>

            <h3>7. Modificaciones del Servicio</h3>
            <p>
                Nos reservamos el derecho de modificar, suspender o descontinuar cualquier parte del servicio en cualquier momento, 
                con o sin previo aviso.
            </p>

            <h3>8. Suspensión de Cuentas</h3>
            <p>
                Podemos suspender o terminar tu cuenta si violas estos términos o si tu comportamiento es perjudicial 
                para otros usuarios o para el servicio.
            </p>

            <h3>9. Contacto</h3>
            <p>
                Si tienes preguntas sobre estos términos, puedes contactarnos a través del formulario de contacto en la plataforma.
            </p>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-secondary" id="declineTerms">No acepto</button>
            <button type="button" class="btn-primary" id="acceptTerms">Acepto los términos</button>
        </div>
    </div>
</div>

{{-- Modal de Política de Privacidad --}}
<div id="privacyModal" class="modal-overlay">
    <div class="modal-container">
        <div class="modal-header">
            <h2 class="modal-title">Política de Privacidad</h2>
            <button type="button" class="modal-close" id="closePrivacyModal" aria-label="Cerrar">&times;</button>
        </div>
        <div class="modal-body">
            <h3>1. Información que Recopilamos</h3>
            <p>
                Recopilamos información que nos proporcionas directamente, incluyendo:
            </p>
            <ul>
                <li>Nombre completo y apellidos</li>
                <li>Correo electrónico</li>
                <li>Número de teléfono</li>
                <li>Foto de perfil (opcional)</li>
                <li>Información sobre mascotas reportadas</li>
            </ul>

            <h3>2. Cómo Usamos tu Información</h3>
            <p>
                Utilizamos la información recopilada para:
            </p>
            <ul>
                <li>Proporcionar y mantener nuestros servicios</li>
                <li>Facilitar la comunicación entre usuarios</li>
                <li>Enviar notificaciones sobre mascotas reportadas</li>
                <li>Mejorar la experiencia del usuario</li>
                <li>Cumplir con obligaciones legales</li>
            </ul>

            <h3>3. Compartir Información</h3>
            <p>
                No vendemos ni alquilamos tu información personal a terceros. Podemos compartir información limitada:
            </p>
            <ul>
                <li>Con otros usuarios cuando reportas una mascota (nombre y teléfono de contacto)</li>
                <li>Con autoridades cuando sea requerido por ley</li>
                <li>Con proveedores de servicios que nos ayudan a operar la plataforma</li>
            </ul>

            <h3>4. Seguridad de los Datos</h3>
            <p>
                Implementamos medidas de seguridad técnicas y organizativas para proteger tu información personal contra 
                acceso no autorizado, alteración, divulgación o destrucción.
            </p>

            <h3>5. Tus Derechos</h3>
            <p>
                Tienes derecho a:
            </p>
            <ul>
                <li>Acceder a tu información personal</li>
                <li>Corregir información inexacta</li>
                <li>Solicitar la eliminación de tu cuenta</li>
                <li>Oponerte al procesamiento de tus datos</li>
                <li>Retirar tu consentimiento en cualquier momento</li>
            </ul>

            <h3>6. Cookies y Tecnologías Similares</h3>
            <p>
                Utilizamos cookies y tecnologías similares para mejorar tu experiencia, analizar el uso del sitio y 
                personalizar el contenido. Puedes controlar las cookies a través de la configuración de tu navegador.
            </p>

            <h3>7. Retención de Datos</h3>
            <p>
                Conservamos tu información personal durante el tiempo que mantengas tu cuenta activa o según sea necesario 
                para proporcionar nuestros servicios y cumplir con obligaciones legales.
            </p>

            <h3>8. Cambios a esta Política</h3>
            <p>
                Podemos actualizar esta política de privacidad periódicamente. Te notificaremos sobre cambios significativos 
                publicando la nueva política en esta página.
            </p>

            <h3>9. Menores de Edad</h3>
            <p>
                Nuestro servicio está dirigido a personas mayores de 18 años. No recopilamos intencionalmente información 
                de menores de edad sin el consentimiento de sus padres o tutores.
            </p>

            <h3>10. Contacto</h3>
            <p>
                Si tienes preguntas sobre esta política de privacidad o sobre cómo manejamos tu información, 
                puedes contactarnos a través de la plataforma.
            </p>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-primary" id="closePrivacy">He leído esta política</button>
        </div>
    </div>
</div>

{{-- Modal de Política de Cookies --}}
<div id="cookiesModal" class="modal-overlay">
    <div class="modal-container">
        <div class="modal-header">
            <h2 class="modal-title">Política de Cookies</h2>
            <button type="button" class="modal-close" id="closeCookiesModal" aria-label="Cerrar">&times;</button>
        </div>
        <div class="modal-body">
            <h3>¿Qué son las Cookies?</h3>
            <p>
                Las cookies son pequeños archivos de texto que se almacenan en tu dispositivo cuando visitas nuestro sitio web. 
                Nos ayudan a mejorar tu experiencia, recordar tus preferencias y analizar cómo utilizas nuestros servicios.
            </p>

            <h3>Tipos de Cookies que Utilizamos</h3>
            
            <h4>1. Cookies Esenciales</h4>
            <p>
                Son necesarias para el funcionamiento básico del sitio web. Sin estas cookies, algunos servicios no pueden 
                proporcionarse. Incluyen:
            </p>
            <ul>
                <li>Cookies de sesión de usuario</li>
                <li>Cookies de autenticación</li>
                <li>Cookies de seguridad</li>
            </ul>

            <h4>2. Cookies de Funcionalidad</h4>
            <p>
                Permiten recordar tus preferencias y elecciones para personalizar tu experiencia:
            </p>
            <ul>
                <li>Idioma preferido</li>
                <li>Región o ubicación</li>
                <li>Configuraciones de visualización</li>
            </ul>

            <h4>3. Cookies de Rendimiento y Análisis</h4>
            <p>
                Nos ayudan a entender cómo los usuarios interactúan con nuestro sitio web:
            </p>
            <ul>
                <li>Páginas visitadas</li>
                <li>Tiempo de permanencia</li>
                <li>Errores encontrados</li>
            </ul>

            <h3>Cookies de Terceros</h3>
            <p>
                Algunas cookies son colocadas por servicios de terceros que aparecen en nuestras páginas:
            </p>
            <ul>
                <li><strong>Google Analytics:</strong> Para análisis de tráfico y uso del sitio</li>
                <li><strong>Servicios de autenticación:</strong> Google y Facebook para inicio de sesión</li>
                <li><strong>Mapas:</strong> Para mostrar ubicaciones de mascotas</li>
            </ul>

            <h3>Gestión de Cookies</h3>
            <p>
                Puedes controlar y gestionar las cookies de varias formas:
            </p>
            <ul>
                <li>
                    <strong>Configuración del navegador:</strong> Todos los navegadores modernos permiten cambiar la 
                    configuración de cookies. Generalmente se encuentra en el menú de "opciones" o "preferencias".
                </li>
                <li>
                    <strong>Eliminar cookies:</strong> Puedes eliminar todas las cookies almacenadas en tu dispositivo 
                    en cualquier momento a través de la configuración de tu navegador.
                </li>
                <li>
                    <strong>Bloquear cookies:</strong> Puedes configurar tu navegador para que no acepte cookies, 
                    aunque esto puede afectar el funcionamiento del sitio web.
                </li>
            </ul>

            <h3>Duración de las Cookies</h3>
            <p>
                Las cookies que utilizamos tienen diferentes duraciones:
            </p>
            <ul>
                <li><strong>Cookies de sesión:</strong> Se eliminan cuando cierras el navegador</li>
                <li><strong>Cookies persistentes:</strong> Permanecen en tu dispositivo durante un período específico 
                (generalmente de 30 días a 1 año)</li>
            </ul>

            <h3>Actualización de esta Política</h3>
            <p>
                Podemos actualizar esta Política de Cookies ocasionalmente. Te recomendamos revisarla periódicamente 
                para estar informado sobre cómo utilizamos las cookies.
            </p>

            <p class="mt-4">
                <strong>Última actualización:</strong> Febrero 2026
            </p>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-primary" id="closeCookies">He leído esta política</button>
        </div>
    </div>
</div>

{{-- Modal de Aviso Legal --}}
<div id="legalModal" class="modal-overlay">
    <div class="modal-container">
        <div class="modal-header">
            <h2 class="modal-title">Aviso Legal</h2>
            <button type="button" class="modal-close" id="closeLegalModal" aria-label="Cerrar">&times;</button>
        </div>
        <div class="modal-body">
            <h3>1. Datos Identificativos</h3>
            <p>
                En cumplimiento de la normativa vigente, informamos que:
            </p>
            <ul>
                <li><strong>Titular:</strong> Patitas Perdidas</li>
                <li><strong>Sitio web:</strong> {{ config('app.url') }}</li>
                <li><strong>Correo electrónico:</strong> contacto@patitasperdidas.com</li>
            </ul>

            <h3>2. Objeto y Ámbito</h3>
            <p>
                Este Aviso Legal regula el uso y utilización del sitio web Patitas Perdidas, del que es titular la entidad 
                anteriormente citada. El acceso al sitio web es gratuito salvo en lo relativo al costo de la conexión a 
                través de la red de telecomunicaciones suministrada por el proveedor de acceso contratado por los usuarios.
            </p>

            <h3>3. Condiciones de Acceso y Uso</h3>
            <p>
                El acceso y uso de este sitio web implica la aceptación expresa y sin reservas de todos los términos del 
                presente Aviso Legal. El usuario se compromete a:
            </p>
            <ul>
                <li>Hacer un uso adecuado y lícito del sitio web</li>
                <li>No realizar actividades ilícitas o contrarias a la buena fe</li>
                <li>No difundir contenidos o propaganda de carácter racista, xenófobo o que vulneren los derechos humanos</li>
                <li>No causar daños a los sistemas físicos y lógicos del sitio web</li>
                <li>No introducir o difundir virus informáticos o cualquier otro sistema que pueda causar daños</li>
            </ul>

            <h3>4. Propiedad Intelectual e Industrial</h3>
            <p>
                Todos los contenidos del sitio web, incluyendo pero no limitándose a textos, fotografías, gráficos, 
                imágenes, iconos, tecnología, software, links y demás contenidos audiovisuales o sonoros, así como su 
                diseño gráfico y códigos fuente, son propiedad exclusiva de Patitas Perdidas o de terceros que han 
                autorizado su uso.
            </p>
            <p>
                Quedan expresamente prohibidas la reproducción, distribución, comercialización, transformación y, en 
                general, cualquier otra forma de explotación, por cualquier procedimiento, de todo o parte de los 
                contenidos de este sitio web sin autorización expresa y por escrito.
            </p>

            <h3>5. Responsabilidad</h3>
            <p>
                Patitas Perdidas no se hace responsable:
            </p>
            <ul>
                <li>De la información y contenidos almacenados en foros, redes sociales u otras herramientas participativas</li>
                <li>De los encuentros o transacciones entre usuarios que se contactan a través de la plataforma</li>
                <li>De la veracidad de la información proporcionada por los usuarios</li>
                <li>De los daños producidos por el uso indebido de la plataforma</li>
                <li>De la disponibilidad y continuidad del funcionamiento del sitio web</li>
                <li>De los virus o elementos lesivos en el sitio web o el servidor</li>
            </ul>

            <h3>6. Enlaces</h3>
            <p>
                El sitio web puede contener enlaces a otros sitios web. Patitas Perdidas no se hace responsable del 
                contenido, políticas de privacidad o prácticas de los sitios web de terceros enlazados.
            </p>

            <h3>7. Protección de Datos</h3>
            <p>
                El tratamiento de los datos personales se realiza conforme a lo establecido en nuestra Política de 
                Privacidad, en cumplimiento del Reglamento General de Protección de Datos (RGPD) y la legislación 
                vigente en materia de protección de datos.
            </p>

            <h3>8. Modificaciones</h3>
            <p>
                Patitas Perdidas se reserva el derecho a modificar este Aviso Legal en cualquier momento. Los cambios 
                serán efectivos desde su publicación en el sitio web. Se recomienda revisar periódicamente este aviso.
            </p>

            <h3>9. Legislación Aplicable y Jurisdicción</h3>
            <p>
                Este Aviso Legal se rige por la legislación vigente. Para cualquier controversia que pudiera surgir en 
                relación con el sitio web, las partes se someten expresamente a los juzgados y tribunales correspondientes.
            </p>

            <h3>10. Contacto</h3>
            <p>
                Para cualquier consulta relacionada con este Aviso Legal, puedes ponerte en contacto con nosotros a través 
                de los medios indicados en la sección de datos identificativos.
            </p>

            <p class="mt-4">
                <strong>Última actualización:</strong> Febrero 2026
            </p>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-primary" id="closeLegal">He leído este aviso</button>
        </div>
    </div>
</div>
