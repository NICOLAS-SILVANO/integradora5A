@extends('layouts.app')

@section('page-title', 'Política de Cookies')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="legal-document">
                <h1 class="legal-document__title">Política de Cookies</h1>
                <p class="legal-document__intro">
                    Última actualización: {{ now()->format('d/m/Y') }}
                </p>

                <div class="legal-document__content">
                    <section class="legal-section">
                        <h2>1. ¿Qué son las Cookies?</h2>
                        <p>
                            Las cookies son pequeños archivos de texto que se almacenan en su dispositivo (ordenador, 
                            tablet o móvil) cuando visita un sitio web. Las cookies permiten al sitio web recordar 
                            sus acciones y preferencias durante un período de tiempo, para que no tenga que volver 
                            a configurarlas cada vez que regrese al sitio o navegue de una página a otra.
                        </p>
                    </section>

                    <section class="legal-section">
                        <h2>2. ¿Cómo Utiliza PatitasPerdidas las Cookies?</h2>
                        <p>
                            Utilizamos cookies y tecnologías similares por varias razones, algunas de las cuales 
                            son esenciales para el funcionamiento del sitio, mientras que otras nos ayudan a 
                            mejorar su experiencia, analizar el uso del sitio y personalizar el contenido.
                        </p>
                    </section>

                    <section class="legal-section">
                        <h2>3. Tipos de Cookies que Utilizamos</h2>

                        <h3>3.1 Cookies Estrictamente Necesarias (Técnicas)</h3>
                        <div class="cookie-category cookie-category--essential">
                            <p>
                                <strong>⚠️ Estas cookies son esenciales y no pueden ser desactivadas.</strong>
                            </p>
                            <p>
                                Son necesarias para el funcionamiento básico del sitio web y permiten funciones 
                                como la autenticación de usuarios, protección contra ataques y mantenimiento de 
                                la sesión. Sin estas cookies, no podríamos proporcionar nuestros servicios.
                            </p>
                        </div>

                        <div class="table-responsive">
                            <table class="legal-table">
                                <thead>
                                    <tr>
                                        <th>Nombre</th>
                                        <th>Propósito</th>
                                        <th>Duración</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><code>laravel_session</code></td>
                                        <td>Mantiene su sesión activa mientras navega por el sitio</td>
                                        <td>2 horas</td>
                                    </tr>
                                    <tr>
                                        <td><code>XSRF-TOKEN</code></td>
                                        <td>Protección contra ataques de falsificación de solicitudes entre sitios (CSRF)</td>
                                        <td>2 horas</td>
                                    </tr>
                                    <tr>
                                        <td><code>patitasperdidas_session</code></td>
                                        <td>Identificador único de sesión del usuario</td>
                                        <td>Variable</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <h3>3.2 Cookies Funcionales</h3>
                        <div class="cookie-category cookie-category--functional">
                            <p>
                                <strong>✓ Estas cookies mejoran la funcionalidad del sitio.</strong>
                            </p>
                            <p>
                                Permiten que el sitio web recuerde sus elecciones (como su nombre de usuario, 
                                idioma o la región en la que se encuentra) y proporcionan características mejoradas 
                                y más personales.
                            </p>
                        </div>

                        <div class="table-responsive">
                            <table class="legal-table">
                                <thead>
                                    <tr>
                                        <th>Nombre</th>
                                        <th>Propósito</th>
                                        <th>Duración</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><code>remember_web</code></td>
                                        <td>Recordar sus credenciales de inicio de sesión</td>
                                        <td>400 días</td>
                                    </tr>
                                    <tr>
                                        <td><code>cookies_consent</code></td>
                                        <td>Almacena su preferencia sobre cookies</td>
                                        <td>1 año</td>
                                    </tr>
                                    <tr>
                                        <td><code>preferred_location</code></td>
                                        <td>Guarda su ubicación preferida para búsquedas</td>
                                        <td>30 días</td>
                                    </tr>
                                    <tr>
                                        <td><code>map_preferences</code></td>
                                        <td>Configuración de visualización de mapas</td>
                                        <td>30 días</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <h3>3.3 Cookies Analíticas</h3>
                        <div class="cookie-category cookie-category--analytics">
                            <p>
                                <strong>Estas cookies nos ayudan a entender cómo los visitantes interactúan con el sitio.</strong>
                            </p>
                            <p>
                                Recopilan información de forma anónima sobre cómo los usuarios utilizan nuestro 
                                sitio web, qué páginas visitan con más frecuencia y si reciben mensajes de error. 
                                Esta información se utiliza únicamente para mejorar el funcionamiento del sitio.
                            </p>
                        </div>

                        <div class="table-responsive">
                            <table class="legal-table">
                                <thead>
                                    <tr>
                                        <th>Nombre</th>
                                        <th>Propósito</th>
                                        <th>Duración</th>
                                        <th>Proveedor</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><code>_ga</code></td>
                                        <td>Distinguir usuarios únicos mediante un ID anónimo</td>
                                        <td>2 años</td>
                                        <td>Google Analytics</td>
                                    </tr>
                                    <tr>
                                        <td><code>_ga_*</code></td>
                                        <td>Mantener el estado de la sesión</td>
                                        <td>2 años</td>
                                        <td>Google Analytics</td>
                                    </tr>
                                    <tr>
                                        <td><code>_gid</code></td>
                                        <td>Distinguir usuarios</td>
                                        <td>24 horas</td>
                                        <td>Google Analytics</td>
                                    </tr>
                                    <tr>
                                        <td><code>_gat</code></td>
                                        <td>Limitar la tasa de solicitudes</td>
                                        <td>1 minuto</td>
                                        <td>Google Analytics</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <p class="notice-box">
                            <strong>Nota:</strong> Puede optar por no participar en Google Analytics visitando 
                            <a href="https://tools.google.com/dlpage/gaoptout" target="_blank" rel="noopener">
                                https://tools.google.com/dlpage/gaoptout
                            </a>
                        </p>

                        <h3>3.4 Cookies de Redes Sociales</h3>
                        <div class="cookie-category cookie-category--social">
                            <p>
                                <strong>Estas cookies son establecidas por servicios de redes sociales.</strong>
                            </p>
                            <p>
                                Si interactúa con botones de compartir en redes sociales o plugins, estos servicios 
                                pueden establecer cookies a través de nuestro sitio que pueden usarse para mejorar 
                                su perfil o contribuir a los datos que poseen para varios propósitos.
                            </p>
                        </div>

                        <div class="table-responsive">
                            <table class="legal-table">
                                <thead>
                                    <tr>
                                        <th>Servicio</th>
                                        <th>Propósito</th>
                                        <th>Política de Privacidad</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Facebook</td>
                                        <td>Botones de compartir y funcionalidad social</td>
                                        <td><a href="https://www.facebook.com/privacy/explanation" target="_blank" rel="noopener">Ver política</a></td>
                                    </tr>
                                    <tr>
                                        <td>Instagram</td>
                                        <td>Integración de contenido de Instagram</td>
                                        <td><a href="https://help.instagram.com/519522125107875" target="_blank" rel="noopener">Ver política</a></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <h3>3.5 Cookies de Servicios de Terceros</h3>
                        <div class="table-responsive">
                            <table class="legal-table">
                                <thead>
                                    <tr>
                                        <th>Servicio</th>
                                        <th>Propósito</th>
                                        <th>Proveedor</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Google Maps</td>
                                        <td>Visualización de mapas y geolocalización</td>
                                        <td>Google LLC</td>
                                    </tr>
                                    <tr>
                                        <td>Cloudflare</td>
                                        <td>Seguridad y rendimiento del sitio</td>
                                        <td>Cloudflare, Inc.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <h3>3.6 Cookies de Pasarelas de Pago y Transacciones</h3>
                        <div class="cookie-category cookie-category--essential">
                            <p>
                                <strong>⚠️ Estas cookies son necesarias para procesar pagos de forma segura.</strong>
                            </p>
                            <p>
                                Cuando realiza donaciones, ofrece recompensas o compra productos/servicios, los 
                                procesadores de pago establecen cookies temporales para:
                            </p>
                            <ul>
                                <li>Proteger contra fraude y transacciones no autorizadas</li>
                                <li>Autenticación 3D Secure de tarjetas</li>
                                <li>Mantener la seguridad de la sesión de pago</li>
                                <li>Cumplir con normativa PCI-DSS</li>
                            </ul>
                        </div>

                        <div class="table-responsive">
                            <table class="legal-table">
                                <thead>
                                    <tr>
                                        <th>Servicio</th>
                                        <th>Propósito</th>
                                        <th>Duración</th>
                                        <th>Proveedor</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><code>stripe_mid</code></td>
                                        <td>Detección de fraude y procesamiento de pagos</td>
                                        <td>1 año</td>
                                        <td>Stripe, Inc.</td>
                                    </tr>
                                    <tr>
                                        <td><code>stripe_sid</code></td>
                                        <td>Sesión de pago activa</td>
                                        <td>30 minutos</td>
                                        <td>Stripe, Inc.</td>
                                    </tr>
                                    <tr>
                                        <td><code>paypal_session</code></td>
                                        <td>Mantener sesión de pago con PayPal</td>
                                        <td>Sesión</td>
                                        <td>PayPal Holdings</td>
                                    </tr>
                                    <tr>
                                        <td><code>mp_*</code></td>
                                        <td>Procesamiento de pagos con Mercado Pago</td>
                                        <td>Variable</td>
                                        <td>Mercado Pago</td>
                                    </tr>
                                    <tr>
                                        <td><code>txn_token</code></td>
                                        <td>Token de transacción única (seguridad antifraude)</td>
                                        <td>15 minutos</td>
                                        <td>PatitasPerdidas</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <p class="notice-box">
                            <strong>Importante:</strong> Estas cookies NO almacenan números de tarjeta ni información 
                            sensible de pago. Solo contienen identificadores temporales necesarios para completar 
                            transacciones de forma segura. Desactivarlas impedirá realizar pagos en la plataforma.
                        </p>

                        <div class="privacy-links">
                            <h4>Políticas de Privacidad de Procesadores:</h4>
                            <ul>
                                <li><a href="https://stripe.com/privacy" target="_blank" rel="noopener">Stripe Privacy Policy</a></li>
                                <li><a href="https://www.paypal.com/privacy" target="_blank" rel="noopener">PayPal Privacy Statement</a></li>
                                <li><a href="https://www.mercadopago.com.mx/privacidad" target="_blank" rel="noopener">Mercado Pago - Privacidad</a></li>
                            </ul>
                        </div>
                    </section>

                    <section class="legal-section">
                        <h2>4. ¿Cómo Gestionar las Cookies?</h2>
                        
                        <h3>4.1 Panel de Configuración del Sitio</h3>
                        <p>
                            Puede gestionar sus preferencias de cookies en cualquier momento haciendo clic en el 
                            enlace "Configuración de Cookies" disponible en el pie de página de nuestro sitio.
                        </p>

                        <h3>4.2 Configuración del Navegador</h3>
                        <p>
                            La mayoría de los navegadores web permiten controlar las cookies a través de sus 
                            configuraciones. Sin embargo, si limita la capacidad de los sitios web para establecer 
                            cookies, puede empeorar su experiencia de usuario general.
                        </p>

                        <div class="browser-instructions">
                            <h4>Instrucciones por Navegador:</h4>
                            <ul>
                                <li>
                                    <strong>Google Chrome:</strong> 
                                    <a href="https://support.google.com/chrome/answer/95647" target="_blank" rel="noopener">
                                        Administrar cookies en Chrome
                                    </a>
                                </li>
                                <li>
                                    <strong>Mozilla Firefox:</strong> 
                                    <a href="https://support.mozilla.org/es/kb/habilitar-y-deshabilitar-cookies-sitios-web-rastrear-preferencias" target="_blank" rel="noopener">
                                        Administrar cookies en Firefox
                                    </a>
                                </li>
                                <li>
                                    <strong>Safari:</strong> 
                                    <a href="https://support.apple.com/es-es/guide/safari/sfri11471/mac" target="_blank" rel="noopener">
                                        Administrar cookies en Safari
                                    </a>
                                </li>
                                <li>
                                    <strong>Microsoft Edge:</strong> 
                                    <a href="https://support.microsoft.com/es-es/microsoft-edge/eliminar-las-cookies-en-microsoft-edge-63947406-40ac-c3b8-57b9-2a946a29ae09" target="_blank" rel="noopener">
                                        Administrar cookies en Edge
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <h3>4.3 Navegación Privada</h3>
                        <p>
                            Puede utilizar el modo de navegación privada o incógnito de su navegador para navegar 
                            sin que se almacenen cookies persistentes, aunque las cookies de sesión seguirán 
                            funcionando durante su visita.
                        </p>
                    </section>

                    <section class="legal-section">
                        <h2>5. Consecuencias de Desactivar las Cookies</h2>
                        <p>
                            Si decide desactivar las cookies, algunas funciones del sitio pueden no estar disponibles:
                        </p>
                        <ul class="consequences-list">
                            <li>❌ No podrá mantener su sesión de usuario activa</li>
                            <li>❌ Deberá iniciar sesión cada vez que visite el sitio</li>
                            <li>❌ Es posible que no se guarden sus preferencias de búsqueda y visualización</li>
                            <li>❌ La funcionalidad de "Recordarme" no estará disponible</li>
                            <li>❌ Algunas características de personalización no funcionarán correctamente</li>
                        </ul>
                        <p>
                            <strong>Las cookies técnicas no pueden desactivarse</strong> ya que son esenciales para 
                            el funcionamiento del sitio. La desactivación se refiere únicamente a cookies funcionales 
                            y analíticas.
                        </p>
                    </section>

                    <section class="legal-section">
                        <h2>6. Web Beacons y Píxeles de Seguimiento</h2>
                        <p>
                            Además de las cookies, utilizamos otras tecnologías como web beacons (también conocidos 
                            como píxeles de seguimiento o GIFs transparentes) en ciertas páginas de nuestro sitio 
                            y correos electrónicos HTML.
                        </p>
                        <p>
                            Los web beacons son pequeñas imágenes gráficas que nos permiten contar los usuarios 
                            que han visitado ciertas páginas o abierto correos electrónicos. Esta información se 
                            utiliza para:
                        </p>
                        <ul>
                            <li>Medir la efectividad de nuestras comunicaciones por email</li>
                            <li>Compilar estadísticas agregadas sobre el uso del sitio</li>
                            <li>Mejorar nuestros servicios y contenido</li>
                        </ul>
                    </section>

                    <section class="legal-section">
                        <h2>7. Almacenamiento Local (Local Storage)</h2>
                        <p>
                            Además de las cookies, utilizamos el almacenamiento local del navegador (HTML5 Storage) 
                            para almacenar preferencias de interfaz y mejorar el rendimiento. Esta tecnología 
                            funciona de manera similar a las cookies, pero permite almacenar mayor cantidad de datos.
                        </p>
                        <p>
                            El almacenamiento local se utiliza para:
                        </p>
                        <ul>
                            <li>Guardar temporalmente datos de formularios para evitar pérdida de información</li>
                            <li>Almacenar preferencias de visualización de mapas</li>
                            <li>Cache de datos para mejorar el rendimiento del sitio</li>
                        </ul>
                    </section>

                    <section class="legal-section">
                        <h2>8. Cookies de Primera y Terceros</h2>
                        
                        <h3>Cookies de Primera Parte</h3>
                        <p>
                            Son las cookies establecidas directamente por PatitasPerdidas. Tenemos control total 
                            sobre estas cookies y son necesarias para el funcionamiento del sitio.
                        </p>

                        <h3>Cookies de Terceros</h3>
                        <p>
                            Son cookies establecidas por servicios externos que utilizamos (Google Analytics, 
                            Google Maps, etc.). No tenemos control directo sobre estas cookies. Le recomendamos 
                            revisar las políticas de privacidad de estos servicios.
                        </p>
                    </section>

                    <section class="legal-section">
                        <h2>9. Actualizaciones de Esta Política</h2>
                        <p>
                            Podemos actualizar esta Política de Cookies periódicamente para reflejar cambios en 
                            nuestras prácticas o por razones legales, operacionales o regulatorias. Le notificaremos 
                            sobre cualquier cambio significativo publicando la nueva política en esta página con 
                            una fecha de actualización revisada.
                        </p>
                        <p>
                            Le recomendamos revisar esta página periódicamente para estar al tanto de cualquier cambio.
                        </p>
                    </section>

                    <section class="legal-section">
                        <h2>10. Más Información</h2>
                        <p>
                            Para obtener más información sobre cómo utilizamos, almacenamos y mantenemos seguros 
                            sus datos personales, consulte nuestra 
                            <a href="{{ route('legal.privacidad') }}">Política de Privacidad</a>.
                        </p>
                        <p>
                            Si tiene preguntas sobre el uso de cookies en PatitasPerdidas, puede contactarnos en:
                        </p>
                        <ul class="contact-list">
                            <li><strong>Email:</strong> <a href="https://mail.google.com/mail/?view=cm&fs=1&to=ing.developer.patitas@gmail.com&su=Consulta%20sobre%20Cookies" target="_blank" rel="noopener noreferrer" title="Enviar correo">ing.developer.patitas@gmail.com</a></li>
                            <li><strong>Asunto:</strong> "Consulta sobre Cookies"</li>
                        </ul>
                    </section>

                    <section class="legal-section">
                        <h2>11. Recursos Útiles</h2>
                        <p>Para más información sobre cookies y cómo administrarlas:</p>
                        <ul>
                            <li>
                                <a href="https://www.aboutcookies.org/" target="_blank" rel="noopener">
                                    AboutCookies.org
                                </a> - Información completa sobre cookies
                            </li>
                            <li>
                                <a href="https://www.allaboutcookies.org/" target="_blank" rel="noopener">
                                    AllAboutCookies.org
                                </a> - Guías de administración de cookies
                            </li>
                            <li>
                                <a href="https://www.youronlinechoices.com/" target="_blank" rel="noopener">
                                    Your Online Choices
                                </a> - Herramientas de control de publicidad online
                            </li>
                        </ul>
                    </section>
                </div>

                <div class="legal-document__footer">
                    <p>
                        <strong>Fecha de última actualización:</strong> {{ now()->format('d \\d\\e F \\d\\e Y') }}
                    </p>
                    <p class="mt-3">
                        Al continuar navegando en PatitasPerdidas, usted acepta el uso de cookies conforme 
                        a esta política.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
