@extends('layouts.app')

@section('page-title', 'Política de Privacidad')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="legal-document">
                <h1 class="legal-document__title">Aviso de Privacidad</h1>
                <p class="legal-document__intro">
                    Última actualización: {{ now()->format('d/m/Y') }}<br>
                    Conforme a la Ley Federal de Protección de Datos Personales en Posesión de los Particulares
                </p>

                <div class="legal-document__content">
                    <section class="legal-section">
                        <h2>1. Identidad y Domicilio del Responsable</h2>
                        <p>
                            <strong>PatitasPerdidas</strong>, 
                            con domicilio para oír y recibir notificaciones, es el responsable del tratamiento de sus 
                            datos personales.
                        </p>
                        <ul class="contact-list">
                            <li><strong>Responsable:</strong> PatitasPerdidas</li>
                            <li><strong>Contacto:</strong> <a href="https://mail.google.com/mail/?view=cm&fs=1&to=ing.developer.patitas@gmail.com&su=Consulta%20sobre%20Privacidad" target="_blank" rel="noopener noreferrer" title="Enviar correo">ing.developer.patitas@gmail.com</a></li>
                            <li><strong>Sitio web:</strong> {{ config('app.url') }}</li>
                        </ul>
                    </section>

                    <section class="legal-section">
                        <h2>2. Datos Personales que Recabamos</h2>
                        <!-- <p>
                            Para cumplir con las finalidades de este Aviso de Privacidad, recabamos las siguientes 
                            categorías de datos personales:
                        </p>

                        <h3>2.1 Datos de Identificación y Contacto</h3>
                        <ul>
                            <li>Nombre completo</li>
                            <li>Correo electrónico</li>
                            <li>Número de teléfono (opcional)</li>
                            <li>Contraseña (encriptada)</li>
                        </ul>

                        <h3>2.2 Datos de Geolocalización</h3>
                        <ul>
                            <li>Ubicación aproximada de mascotas perdidas</li>
                            <li>Coordenadas geográficas de avistamientos</li>
                            <li>Dirección general (opcional)</li>
                        </ul>

                        <h3>2.3 Datos Visuales</h3>
                        <ul>
                            <li>Fotografías de mascotas</li>
                            <li>Fotografía de perfil (opcional)</li>
                        </ul>

                        <h3>2.4 Datos Técnicos</h3>
                        <ul>
                            <li>Dirección IP</li>
                            <li>Tipo de navegador</li>
                            <li>Sistema operativo</li>
                            <li>Cookies y tecnologías similares (ver <a href="{{ route('legal.cookies') }}">Política de Cookies</a>)</li>
                        </ul>

                        <h3>2.5 Datos de Mascotas</h3>
                        <ul>
                            <li>Nombre de la mascota</li>
                            <li>Especie, raza, tamaño</li>
                            <li>Características físicas</li>
                            <li>Fecha y lugar de pérdida</li>
                        </ul>

                        <h3>2.6 Datos Financieros (Transacciones)</h3>
                        <p>
                            Cuando realiza donaciones, ofrece recompensas o compra productos/servicios, recabamos:
                        </p>
                        <ul>
                            <li>Últimos 4 dígitos de la tarjeta</li>
                            <li>Tipo de tarjeta (crédito/débito)</li>
                            <li>Nombre del titular (según tarjeta)</li>
                            <li>Historial de transacciones en la plataforma</li>
                            <li>Dirección de facturación</li>
                        </ul>
                        <p class="notice-box">
                            <strong>Seguridad:</strong> NO almacenamos números completos de tarjeta ni códigos CVV. 
                            Toda información sensible de pago es procesada por proveedores certificados PCI-DSS 
                            (Stripe, PayPal, Mercado Pago) y nunca transita por nuestros servidores.
                        </p>

                        <h3>2.7 Datos Fiscales (Facturación)</h3>
                        <p>Para emitir facturas electrónicas (CFDI) conforme al SAT:</p>
                        <ul>
                            <li>RFC (Registro Federal de Contribuyentes)</li>
                            <li>Razón social o nombre fiscal</li>
                            <li>Domicilio fiscal</li>
                            <li>Régimen fiscal</li>
                            <li>Uso de CFDI</li>
                        </ul>

                        <h3>2.8 Datos de Empresas (Perfiles Comerciales)</h3>
                        <p>
                            Las empresas que operan en el marketplace proporcionan adicionalmente:
                        </p>
                        <ul>
                            <li>Denominación o razón social</li>
                            <li>RFC y registro mercantil</li>
                            <li>Comprobante de domicilio fiscal</li>
                            <li>Identificación oficial del representante legal</li>
                            <li>Cuenta bancaria (para transferencias - CLABE)</li>
                            <li>Licencias y permisos aplicables</li>
                            <li>Constancia de situación fiscal</li>
                            <li>Nombre comercial y logo</li>
                            <li>Catálogo de productos/servicios</li>
                        </ul>

                        <p class="notice-box">
                            <strong>Nota importante:</strong> No recabamos datos personales sensibles como origen racial 
                            o étnico, estado de salud, información genética, religiosa, filosófica, moral, afiliación 
                            sindical, opiniones políticas o preferencia sexual, excepto que usted los proporcione 
                            voluntariamente en descripciones de texto libre.
                        </p>
                    </section>

                    <section class="legal-section">
                        <h2>3. Finalidades del Tratamiento de Datos</h2>
                        
                        <h3>3.1 Finalidades Primarias (Necesarias para el Servicio)</h3>
                        <p>Sus datos personales serán utilizados para las siguientes finalidades necesarias:</p>
                        <ul>
                            <li>✓ Crear y administrar su cuenta de usuario</li>
                            <li>✓ Permitir la publicación de reportes de mascotas perdidas</li>
                            <li>✓ Facilitar la búsqueda de mascotas mediante geolocalización</li>
                            <li>✓ Registrar avistamientos de mascotas</li>
                            <li>✓ Facilitar la comunicación entre usuarios</li>
                            <li>✓ Enviar notificaciones sobre reportes relevantes</li>
                            <li>✓ Proporcionar soporte técnico</li>
                            <li>✓ Cumplir con obligaciones legales</li>
                            <li>✓ Garantizar la seguridad de la plataforma</li>
                            <li>✓ Procesar donaciones, recompensas y transacciones comerciales</li>
                            <li>✓ Verificar identidad de usuarios y empresas</li>
                            <li>✓ Prevenir fraude y lavado de dinero (KYC/AML)</li>
                            <li>✓ Emitir facturas fiscales (CFDI)</li>
                            <li>✓ Gestionar pagos, reembolsos y disputas</li>
                            <li>✓ Administrar perfiles de empresa y marketplace</li>
                            <li>✓ Calcular y retener comisiones de la plataforma</li>
                        </ul>
                        <p class="notice-box">
                            <strong>Importante:</strong> El tratamiento de datos para estas finalidades es necesario 
                            para la prestación del servicio. Si no proporciona estos datos, no podremos ofrecerle 
                            nuestros servicios.
                        </p>

                        <h3>3.2 Finalidades Secundarias (Opcionales)</h3>
                        <p>
                            De manera adicional, utilizaremos su información personal para las siguientes finalidades 
                            que no son necesarias para el servicio solicitado, pero que nos permiten brindarle una 
                            mejor atención:
                        </p>
                        <ul>
                            <li>⊙ Envío de boletines informativos y consejos sobre cuidado de mascotas</li>
                            <li>⊙ Marketing y promoción de funcionalidades de la plataforma</li>
                            <li>⊙ Realizar encuestas de satisfacción</li>
                            <li>⊙ Estadísticas y análisis de uso de la plataforma</li>
                            <li>⊙ Mejora y desarrollo de nuevas funcionalidades</li>
                            <li>⊙ Comunicación sobre eventos y colaboraciones</li>
                        </ul>
                        <p>
                            <strong>Usted puede negarse al tratamiento de sus datos personales para estas finalidades 
                            secundarias</strong> en cualquier momento, sin que ello afecte la prestación de nuestros 
                            servicios principales. Para manifestar su negativa, puede enviar un correo a 
                            <a href="https://mail.google.com/mail/?view=cm&fs=1&to=ing.developer.patitas@gmail.com&su=Limitación%20de%20Datos" target="_blank" rel="noopener noreferrer" title="Enviar correo">ing.developer.patitas@gmail.com</a> 
                            o ajustar sus preferencias en la configuración de su cuenta.
                        </p>
                    </section>

                    <section class="legal-section">
                        <h2>4. Opciones y Medios para Limitar el Uso o Divulgación de sus Datos</h2>
                        <p>
                            Usted puede limitar el uso y divulgación de sus datos personales mediante las 
                            siguientes opciones:
                        </p>
                        <ul>
                            <li>Configurando la privacidad de su perfil (público, privado o solo para contactos)</li>
                            <li>Decidiendo qué información de contacto es visible en sus publicaciones</li>
                            <li>Desactivando notificaciones en la configuración de su cuenta</li>
                            <li>Cancelando la suscripción a boletines mediante el enlace en los correos</li>
                            <li>Ajustando las preferencias de cookies (ver <a href="{{ route('legal.cookies') }}">Política de Cookies</a>)</li>
                            <li>Solicitando la limitación del tratamiento mediante correo electrónico</li>
                        </ul>
                        <p>
                            Para solicitar la limitación del uso de sus datos, envíe un correo a 
                            <a href="https://mail.google.com/mail/?view=cm&fs=1&to=ing.developer.patitas@gmail.com&su=Limitación%20de%20Datos" target="_blank" rel="noopener noreferrer" title="Enviar correo">ing.developer.patitas@gmail.com</a> 
                            con el asunto "Limitación de Datos".
                        </p>
                    </section>

                    <section class="legal-section">
                        <h2>5. Medios para Ejercer sus Derechos ARCO</h2>
                        <p>
                            Usted tiene derecho a conocer qué datos personales tenemos de usted, para qué los 
                            utilizamos y las condiciones del uso que les damos (Acceso). Asimismo, es su derecho 
                            solicitar la corrección de su información personal en caso de que esté desactualizada, 
                            sea inexacta o incompleta (Rectificación); que la eliminemos de nuestros registros o 
                            bases de datos cuando considere que la misma no está siendo utilizada adecuadamente 
                            (Cancelación); así como oponerse al uso de sus datos personales para fines específicos 
                            (Oposición). Estos derechos se conocen como derechos ARCO.
                        </p>

                        <h3>5.1 Procedimiento para Ejercer Derechos ARCO</h3>
                        <p>Para ejercer cualquiera de los derechos ARCO, debe enviar una solicitud a través de:</p>
                        <ul>
                            <li><strong>Correo electrónico:</strong> <a href="https://mail.google.com/mail/?view=cm&fs=1&to=ing.developer.patitas@gmail.com&su=Solicitud%20de%20Derechos%20ARCO" target="_blank" rel="noopener noreferrer" title="Enviar correo">ing.developer.patitas@gmail.com</a></li>
                            <li><strong>Asunto:</strong> "Solicitud de Derechos ARCO"</li>
                        </ul>

                        <h3>5.2 Requisitos de la Solicitud</h3>
                        <p>Su solicitud debe contener:</p>
                        <ol>
                            <li>Nombre completo del titular y correo electrónico registrado</li>
                            <li>Descripción clara del derecho que desea ejercer (Acceso, Rectificación, Cancelación u Oposición)</li>
                            <li>Descripción de los datos respecto de los cuales busca ejercer este derecho</li>
                            <li>Cualquier documento que facilite la localización de sus datos</li>
                            <li>En caso de Rectificación, indicar las modificaciones y aportar documentación que sustente su petición</li>
                        </ol>

                        <h3>5.3 Plazos de Respuesta</h3>
                        <ul>
                            <li><strong>Respuesta:</strong> 20 días hábiles contados desde la recepción de su solicitud</li>
                            <li><strong>Ejecución:</strong> 15 días hábiles siguientes a la comunicación de la respuesta</li>
                        </ul>
                        <p>
                            Estos plazos podrán ser ampliados por una sola vez y por un periodo igual, siempre 
                            que así lo justifiquen las circunstancias del caso.
                        </p>

                        <h3>5.4 Revocación del Consentimiento</h3>
                        <p>
                            Puede revocar el consentimiento que nos ha otorgado para el tratamiento de sus datos 
                            personales en cualquier momento. Sin embargo, es importante que tenga en cuenta que 
                            no en todos los casos podremos atender su solicitud o concluir el uso de forma inmediata, 
                            ya que es posible que por alguna obligación legal necesitemos seguir tratando sus datos.
                        </p>
                    </section>

                    <section class="legal-section">
                        <h2>6. Transferencia de Datos Personales</h2>
                        <p>
                            Sus datos personales pueden ser compartidos dentro del país o al extranjero con las 
                            siguientes categorías de terceros y para los siguientes fines:
                        </p>

                        <h3>6.1 Transferencias que Requieren Consentimiento</h3>
                        <div class="table-responsive">
                            <table class="legal-table">
                                <thead>
                                    <tr>
                                        <th>Destinatario</th>
                                        <th>Finalidad</th>
                                        <th>Ubicación</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Servicios de email marketing</td>
                                        <td>Envío de newsletters y comunicaciones</td>
                                        <td>Internacional</td>
                                    </tr>
                                    <tr>
                                        <td>Servicios de análisis (Google Analytics)</td>
                                        <td>Estadísticas de uso y mejora de la plataforma</td>
                                        <td>Internacional</td>
                                    </tr>
                                    <tr>
                                        <td>Servicios de mapas (Google Maps)</td>
                                        <td>Geolocalización y visualización de mapas</td>
                                        <td>Internacional</td>
                                    </tr>
                                    <tr>
                                        <td>Proveedores de almacenamiento en la nube</td>
                                        <td>Almacenamiento de fotos e información</td>
                                        <td>Internacional</td>
                                    </tr>
                                    <tr>
                                        <td>Procesadores de pago (Stripe, PayPal, Mercado Pago)</td>
                                        <td>Procesar transacciones de donaciones, recompensas y compras</td>
                                        <td>Internacional</td>
                                    </tr>
                                    <tr>
                                        <td>Instituciones bancarias</td>
                                        <td>Transferencias de fondos a empresas y usuarios</td>
                                        <td>México</td>
                                    </tr>
                                    <tr>
                                        <td>Proveedores de verificación de identidad (KYC)</td>
                                        <td>Prevención de fraude y validación de cuentas</td>
                                        <td>Internacional</td>
                                    </tr>
                                    <tr>
                                        <td>SAT (Sistema de Administración Tributaria)</td>
                                        <td>Emisión y timbrado de facturas electrónicas (CFDI)</td>
                                        <td>México</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <h3>6.2 Transferencias que No Requieren Consentimiento</h3>
                        <p>Compartiremos sus datos sin requerir su consentimiento en los siguientes casos:</p>
                        <ul>
                            <li>Cuando sea necesario por mandato legal o resolución de autoridad competente</li>
                            <li>Cuando sea necesario para la prevención o investigación de delitos</li>
                            <li>Cuando sea necesario para proteger los derechos o seguridad de PatitasPerdidas o de terceros</li>
                        </ul>

                        <p>
                            Si usted no manifiesta su oposición para que sus datos personales sean transferidos, 
                            se entenderá que ha otorgado su consentimiento para ello.
                        </p>
                    </section>

                    <section class="legal-section">
                        <h2>7. Conservación y Retención de Datos</h2>
                        <h3>7.1 Periodo de Conservación General</h3>
                        <p>
                            Conservaremos sus datos personales durante el tiempo necesario para cumplir con las 
                            finalidades descritas en este aviso y mientras su cuenta permanezca activa.
                        </p>

                        <h3>7.2 Datos Financieros y Fiscales</h3>
                        <p>
                            Conforme a la legislación fiscal mexicana (Código Fiscal de la Federación), estamos 
                            obligados a conservar:
                        </p>
                        <ul>
                            <li><strong>Facturas electrónicas (CFDI):</strong> 5 años</li>
                            <li><strong>Registros contables y transacciones:</strong> 5 años</li>
                            <li><strong>Datos de pagos y transferencias:</strong> 5 años</li>
                            <li><strong>Comprobantes de comisiones:</strong> 5 años</li>
                        </ul>
                        <p>
                            Este periodo inicia a partir de la fecha de emisión de la factura o realización de 
                            la transacción.
                        </p>

                        <h3>7.3 Datos de Empresas</h3>
                        <p>
                            La documentación de verificación de empresas (RFC, identificaciones, licencias) se 
                            conserva durante toda la vigencia del perfil de empresa más 5 años adicionales.
                        </p>

                        <h3>7.4 Eliminación de Cuenta</h3>
                        <p>
                            Cuando elimine su cuenta, sus datos personales básicos (nombre, email, perfil) se 
                            eliminarán inmediatamente. Sin embargo:
                        </p>
                        <ul>
                            <li>Los datos fiscales y transacciones se conservarán por el periodo legal obligatorio</li>
                            <li>Los reportes de mascotas pueden permanecer visibles para fines comunitarios (anonimizados)</li>
                            <li>Los datos en backups de seguridad se eliminarán en un plazo máximo de 90 días</li>
                        </ul>

                        <h3>7.5 Inactividad de Cuenta</h3>
                        <p>
                            Las cuentas inactivas por más de 3 años serán eliminadas automáticamente, previa 
                            notificación al último correo registrado con 30 días de anticipación.
                        </p>
                    </section>

                    <section class="legal-section">
                        <h2>8. Uso de Cookies y Tecnologías de Rastreo</h2>
                        <p>
                            Utilizamos cookies, web beacons y otras tecnologías de rastreo para mejorar su 
                            experiencia en nuestra plataforma. Para información detallada, consulte nuestra 
                            <a href="{{ route('legal.cookies') }}">Política de Cookies</a>.
                        </p>
                    </section>

                    <section class="legal-section">
                        <h2>9. Seguridad de sus Datos Personales</h2>
                        <p>
                            Implementamos medidas de seguridad administrativas, técnicas y físicas para proteger 
                            sus datos personales contra daño, pérdida, alteración, destrucción o uso no autorizado:
                        </p>
                        <ul>
                            <li>Encriptación de contraseñas y datos sensibles</li>
                            <li>Conexiones seguras mediante HTTPS</li>
                            <li>Acceso restringido a datos personales solo a personal autorizado</li>
                            <li>Respaldos periódicos de información</li>
                            <li>Protocolos de seguridad contra accesos no autorizados</li>
                        </ul>
                        <p>
                            Sin embargo, ningún método de transmisión por Internet o almacenamiento electrónico 
                            es 100% seguro. Le recomendamos mantener la confidencialidad de su contraseña.
                        </p>
                    </section>

                    <section class="legal-section">
                        <h2>10. Datos de Menores de Edad</h2>
                        <p>
                            Nuestros servicios no están dirigidos a menores de 18 años. No recabamos 
                            intencionalmente datos personales de menores. Si usted es padre o tutor y cree que 
                            su hijo nos ha proporcionado datos personales, contáctenos para que podamos eliminarlos.
                        </p>
                    </section>

                    <section class="legal-section">
                        <h2>11. Cambios al Aviso de Privacidad</h2>
                        <p>
                            Nos reservamos el derecho de efectuar modificaciones o actualizaciones al presente 
                            Aviso de Privacidad en cualquier momento. Los cambios estarán disponibles en:
                        </p>
                        <ul>
                            <li>Esta página web: {{ route('legal.privacidad') }}</li>
                            <li>Notificación por correo electrónico a los usuarios registrados</li>
                            <li>Aviso destacado en la página principal</li>
                        </ul>
                        <p>
                            Le recomendamos revisar periódicamente este Aviso de Privacidad. El uso continuado 
                            de la Plataforma después de dichos cambios constituirá su aceptación de los mismos.
                        </p>
                    </section>

                    <section class="legal-section">
                        <h2>12. Autoridad de Protección de Datos</h2>
                        <p>
                            Si considera que ha sido vulnerado su derecho a la protección de datos personales, 
                            puede acudir ante el Instituto Nacional de Transparencia, Acceso a la Información 
                            y Protección de Datos Personales (INAI):
                        </p>
                        <ul class="contact-list">
                            <li><strong>Sitio web:</strong> <a href="https://home.inai.org.mx" target="_blank" rel="noopener">home.inai.org.mx</a></li>
                            <li><strong>Teléfono:</strong> 800 835 4324</li>
                        </ul>
                    </section>

                    <section class="legal-section">
                        <h2>13. Consentimiento</h2>
                        <p>
                            Al utilizar PatitasPerdidas y proporcionar sus datos personales, usted consiente 
                            expresamente que tratemos sus datos conforme a este Aviso de Privacidad.
                        </p>
                    </section>

                    <section class="legal-section">
                        <h2>14. Contacto</h2>
                        <p>
                            Para cualquier duda, aclaración o solicitud relacionada con este Aviso de Privacidad, 
                            puede contactarnos en:
                        </p> -->
                        <ul class="contact-list">
                            <li><strong>Email:</strong> <a href="https://mail.google.com/mail/?view=cm&fs=1&to=ing.developer.patitas@gmail.com&su=Privacidad%20y%20Protección%20de%20Datos" target="_blank" rel="noopener noreferrer" title="Enviar correo">ing.developer.patitas@gmail.com</a></li>
                            <li><strong>Asunto:</strong> "Privacidad y Protección de Datos"</li>
                        </ul>
                    </section>
                </div>

                <div class="legal-document__footer">
                    <p>
                        Fecha de última actualización: <strong>{{ now()->format('d \\d\\e F \\d\\e Y') }}</strong>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
