@extends('layouts.app')

@section('page-title', 'Términos y Condiciones')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="legal-document">
                <h1 class="legal-document__title">Términos y Condiciones</h1>
                <p class="legal-document__intro">
                    Última actualización: {{ now()->format('d/m/Y') }}
                </p>

                <div class="legal-document__content">
                    <section class="legal-section">
                        <h2>1. Aceptación de los Términos</h2>
                        <p>
                            Al acceder y utilizar PatitasPerdidas, 
                            usted acepta cumplir con estos Términos y Condiciones. Si no está de acuerdo con 
                            alguna parte de estos términos, no debe utilizar nuestros servicios.
                        </p>
                    </section>

                    <section class="legal-section">
                        <h2>2. Descripción del Servicio</h2>
                        <p>
                            PatitasPerdidas es una plataforma web que conecta a personas que han perdido mascotas 
                            con aquellas que pueden ayudar a encontrarlas. Nuestros servicios incluyen:
                        </p>
                        <ul>
                            <li>Publicación de reportes de mascotas perdidas y encontradas</li>
                            <li>Búsqueda y visualización de mascotas reportadas</li>
                            <li>Registro de avistamientos georreferenciados</li>
                            <li>Sistema de donaciones para apoyar la plataforma</li>
                            <li>Sistema de recompensas por mascotas encontradas</li>
                            <li>Marketplace de productos y servicios relacionados con mascotas</li>
                            <li>Perfiles de empresas verificadas</li>
                            <li>Comunicación entre usuarios</li>
                            <li>Sistema de alertas y notificaciones</li>
                            <li>Procesamiento seguro de transacciones monetarias</li>
                        </ul>
                    </section>

                    <section class="legal-section">
                        <h2>3. Registro y Cuenta de Usuario</h2>
                        <h3>3.1 Requisitos de Registro</h3>
                        <p>
                            Para utilizar ciertas funciones de la Plataforma, debe crear una cuenta proporcionando 
                            información precisa, completa y actualizada.
                        </p>
                        
                        <h3>3.2 Responsabilidad de la Cuenta</h3>
                        <p>
                            Usted es responsable de mantener la confidencialidad de su contraseña y de todas las 
                            actividades que ocurran bajo su cuenta. Debe notificarnos inmediatamente sobre cualquier 
                            uso no autorizado de su cuenta.
                        </p>

                        <h3>3.3 Información Veraz</h3>
                        <p>
                            Se compromete a proporcionar información veraz sobre las mascotas reportadas. La publicación 
                            de información falsa o engañosa puede resultar en la suspensión o terminación de su cuenta.
                        </p>
                    </section>

                    <section class="legal-section">
                        <h2>4. Uso Aceptable</h2>
                        <p>Al utilizar PatitasPerdidas, usted se compromete a NO:</p>
                        <ul>
                            <li>Publicar información falsa o engañosa sobre mascotas</li>
                            <li>Utilizar la plataforma para actividades ilegales o fraudulentas</li>
                            <li>Acosar, intimidar o amenazar a otros usuarios</li>
                            <li>Publicar contenido ofensivo, difamatorio o discriminatorio</li>
                            <li>Intentar acceder a cuentas de otros usuarios</li>
                            <li>Introducir virus, malware o código malicioso</li>
                            <li>Realizar scraping o extracción automatizada de datos</li>
                            <li>Utilizar la plataforma con fines comerciales sin autorización</li>
                        </ul>
                    </section>

                    <section class="legal-section">
                        <h2>5. Contenido Generado por Usuarios</h2>
                        <h3>5.1 Propiedad del Contenido</h3>
                        <p>
                            Usted conserva todos los derechos sobre el contenido (fotos, descripciones, etc.) que 
                            publica en la Plataforma. Sin embargo, al publicar contenido, nos otorga una licencia 
                            mundial, no exclusiva y libre de regalías para usar, reproducir y distribuir dicho 
                            contenido en el contexto de nuestros servicios.
                        </p>

                        <h3>5.2 Responsabilidad del Contenido</h3>
                        <p>
                            Usted es el único responsable del contenido que publica. PatitasPerdidas no se hace 
                            responsable por el contenido generado por usuarios, pero nos reservamos el derecho de 
                            eliminar cualquier contenido que viole estos términos.
                        </p>
                    </section>

                    <section class="legal-section">
                        <h2>6. Propiedad Intelectual</h2>
                        <p>
                            Todos los derechos de propiedad intelectual sobre la Plataforma, incluyendo diseño, 
                            código, textos, gráficos, logos y marcas, son propiedad de PatitasPerdidas o sus 
                            licenciantes. No se otorga ninguna licencia o derecho sobre estos elementos excepto 
                            el uso limitado necesario para acceder a los servicios.
                        </p>
                    </section>

                    <section class="legal-section">
                        <h2>7. Privacidad y Protección de Datos</h2>
                        <p>
                            El tratamiento de sus datos personales se rige por nuestra 
                            <a href="{{ route('legal.privacidad') }}">Política de Privacidad</a>, la cual forma 
                            parte integral de estos Términos y Condiciones. Le recomendamos leerla detenidamente.
                        </p>
                    </section>

                    <section class="legal-section">
                        <h2>8. Limitación de Responsabilidad</h2>
                        <h3>8.1 Disponibilidad del Servicio</h3>
                        <p>
                            PatitasPerdidas se proporciona "tal cual" sin garantías de ningún tipo. No garantizamos 
                            que el servicio mantenga una disponibilidad continua o sin errores.
                        </p>

                        <h3>8.2 Resultados</h3>
                        <p>
                            No garantizamos que el uso de PatitasPerdidas resulte 100% efectivo en la localización de mascotas 
                            perdidas. Actuamos únicamente como intermediarios facilitando la conexión entre usuarios, entre la comunidad.
                        </p>

                        <h3>8.3 Interacciones entre Usuarios</h3>
                        <p>
                            No somos responsables de las interacciones entre usuarios, ni de los acuerdos o 
                            desacuerdos que puedan surgir. Recomendamos tomar precauciones razonables al 
                            interactuar con otros usuarios.
                        </p>

                        <h3>8.4 Límite de Responsabilidad</h3>
                        <p>
                            En ningún caso PatitasPerdidas será responsable por daños indirectos, incidentales, 
                            especiales o consecuentes derivados del uso o la imposibilidad de uso de la Plataforma.
                        </p>
                    </section>

                    <section class="legal-section">
                        <h2>9. Tipos de Usuarios y Perfiles</h2>
                        <h3>9.1 Usuario Individual</h3>
                        <p>
                            Personas físicas que utilizan la plataforma para reportar mascotas perdidas/encontradas, 
                            realizar donaciones, ofrecer recompensas o adquirir productos y servicios.
                        </p>

                        <h3>9.2 Perfil de Empresa</h3>
                        <p>
                            Personas físicas o morales que operan con fines comerciales en la plataforma para:
                        </p>
                        <ul>
                            <li>Ofrecer productos relacionados con mascotas</li>
                            <li>Proveer servicios veterinarios, adiestramiento, hospedaje, etc.</li>
                            <li>Promocionar su marca o negocio</li>
                        </ul>
                        <p>
                            Las empresas deben completar un proceso de verificación y proporcionar documentación 
                            fiscal válida. PatitasPerdidas se reserva el derecho de aprobar o rechazar perfiles de empresa.
                        </p>

                        <h3>9.3 Requisitos para Empresas</h3>
                        <ul>
                            <li>Registro mercantil o alta ante el SAT (México)</li>
                            <li>RFC válido</li>
                            <li>Comprobante de domicilio fiscal</li>
                            <li>Identificación oficial del representante legal</li>
                            <li>Cumplir con todas las regulaciones aplicables a su actividad</li>
                        </ul>
                        <p>
                            Esta informacion es necesaria para emitir facturas y cumplir con obligaciones fiscales, al igual al ser datos de contenido delicado
                            se maneja con estrictas medidas de seguridad y confidencialidad, pasando por revisiones periódicas de parte de nuestro equipo de seguridad.
                        </p>
                    </section>

                    <section class="legal-section">
                        <h2>10. Transacciones y Pagos</h2>
                        <h3>10.1 Procesamiento de Pagos</h3>
                        <p>
                            PatitasPerdidas utiliza procesadores de pago de terceros seguros y certificados (PCI-DSS) 
                            para gestionar todas las transacciones. Nunca almacenamos información completa de tarjetas 
                            de crédito/débito en nuestros servidores.
                        </p>

                        <h3>10.2 Métodos de Pago Aceptados</h3>
                        <ul>
                            <li>Tarjetas de crédito y débito (Visa, Mastercard, American Express)</li>
                            <!-- <li>PayPal</li> -->
                            <li>Transferencias bancarias (SPEI)</li>
                            <li>Otros métodos que se habiliten y comuniquen oportunamente</li>
                        </ul>

                        <h3>10.3 Comisiones de la Plataforma</h3>
                        <p>
                            PatitasPerdidas cobra comisiones sobre ciertas transacciones:
                        </p>
                        <ul>
                            <li><strong>Recompensas:</strong> 8% del monto total</li>
                            <li><strong>Ventas de productos:</strong> 12% del monto total</li>
                            <li><strong>Servicios contratados:</strong> 10% del monto total</li>
                            <li><strong>Donaciones:</strong> Sin comisión (100% va al beneficiario)</li>
                        </ul>
                        <p>
                            Las comisiones se deducen automáticamente antes de transferir los fondos al vendedor/beneficiario.
                        </p>

                        <h3>10.4 Facturación</h3>
                        <!-- <p> -->
                            <!-- Para usuarios en México, PatitasPerdidas emite facturas electrónicas (CFDI) conforme a  -->
                            <!-- la normativa del SAT. Los usuarios deben proporcionar sus datos fiscales completos  -->
                            <!-- para recibir factura. -->
                        <!-- </p> -->

                        <h3>10.5 Seguridad en Transacciones</h3>
                        <p>
                            <!-- Implementamos medidas de seguridad avanzadas incluyendo encriptación SSL/TLS,  -->
                            <!-- autenticación 3D Secure para tarjetas, y sistemas de detección de fraude.  -->
                            <!-- Sin embargo, usted es responsable de proteger sus credenciales de acceso. -->
                        </p>
                    </section>

                    <section class="legal-section">
                        <h2>11. Donaciones</h2>
                        <h3>11.1 Donaciones a la Plataforma</h3>
                        <p>
                            Los usuarios pueden realizar donaciones voluntarias para apoyar el mantenimiento y 
                            mejora continua de PatitasPerdidas. Las donaciones son definitivas y no reembolsables, 
                            excepto en casos de error técnico comprobado.
                        </p>

                        <!-- <h3>11.2 Donaciones a Usuarios</h3> -->
                        <!-- <p> -->
                            <!-- Los usuarios pueden recibir donaciones (recompensas) de otros miembros de la comunidad. PatitasPerdidas  -->
                            <!-- actúa únicamente como intermediario en el procesamiento de estas transacciones y no cobra  -->
                            <!-- comisión sobre donaciones entre usuarios. -->
                        <!-- </p> -->

                        <h3>11.3 Transparencia</h3>
                        <!-- <p> -->
                            <!-- PatitasPerdidas mantiene registros de todas las donaciones y puede proporcionar reportes  -->
                            <!-- anuales de actividad filantrópica en la plataforma. -->
                        <!-- </p> -->

                        <h3>11.4 Aspectos Fiscales</h3>
                        <!-- <p> -->
                            <!-- Las donaciones pueden tener implicaciones fiscales. PatitasPerdidas no proporciona  -->
                            <!-- asesoría fiscal. Consulte con un profesional sobre las obligaciones tributarias de  -->
                            <!-- donar o recibir donaciones. -->
                        <!-- </p> -->
                    </section>

                    <section class="legal-section">
                        <h2>12. Sistema de Recompensas</h2>
                        <h3>12.1 Ofrecimiento de Recompensas</h3>
                        <p>
                            Los usuarios que reportan mascotas perdidas pueden ofrecer recompensas económicas 
                            a quien proporcione información que resulte en la recuperación de su mascota. El monto 
                            de la recompensa es determinado libremente por el usuario.
                        </p>

                        <h3>12.2 Pago de Recompensas</h3>
                        <!-- <p> -->
                            <!-- El pago de recompensas se procesa a través de la plataforma para garantizar seguridad  -->
                            <!-- y transparencia. PatitasPerdidas retiene la recompensa con la comisión correspondiente y la  -->
                            <!-- libera al beneficiario solo cuando: -->
                        <!-- </p> -->
                        <!-- <ul> -->
                            <!-- <li>El usuario que ofreció la recompensa confirma la recuperación de su mascota</li> -->
                            <!-- <li>Se verifica la identidad del beneficiario</li> -->
                            <!-- <li>Han transcurrido 7 días hábiles para posibles disputas</li> -->
                        <!-- </ul> -->

                        <h3>12.3 Cancelación de Recompensas</h3>
                        <p>
                            <!-- Si la mascota es encontrada sin intervención de terceros o por otros medios, el usuario  -->
                            <!-- puede cancelar la recompensa ofrecida y solicitar el reembolso completo del monto depositado. -->
                        </p>

                        <h3>12.4 Disputas</h3>
                        <p>
                            En caso de disputa sobre el pago de una recompensa, PatitasPerdidas actuará como mediador 
                            y tomará la decisión final basándose en la evidencia proporcionada por ambas partes.
                        </p>
                    </section>

                    <section class="legal-section">
                        <h2>13. Marketplace - Productos y Servicios</h2>
                        <h3>13.1 Descripción del Marketplace</h3>
                        <p>
                            PatitasPerdidas ofrece un espacio donde empresas verificadas pueden vender productos 
                            (alimento, accesorios, juguetes, etc.) y servicios (veterinaria, adiestramiento, 
                            estética, hospedaje, etc.) relacionados con mascotas.
                        </p>

                        <h3>13.2 Rol de PatitasPerdidas</h3>
                        <p>
                            PatitasPerdidas actúa únicamente como intermediario tecnológico que facilita la conexión 
                            entre compradores y vendedores. NO somos vendedores ni prestadores de servicios. 
                            Los contratos se establecen directamente entre usuario y empresa.
                        </p>

                        <h3>13.3 Descripción de Productos/Servicios</h3>
                        <p>
                            Las empresas son responsables de proporcionar descripciones precisas, fotografías reales, 
                            precios correctos y todos los términos y condiciones aplicables a sus productos/servicios.
                        </p>

                        <h3>13.4 Disponibilidad y Precios</h3>
                        <p>
                            Los precios y disponibilidad mostrados son responsabilidad exclusiva de cada empresa. 
                            Las empresas deben actualizar su inventario en tiempo real. PatitasPerdidas no garantiza 
                            disponibilidad de productos/servicios listados.
                        </p>

                        <h3>13.5 Proceso de Compra</h3>
                        <ol>
                            <li>El usuario selecciona productos/servicios y procede al pago</li>
                            <li>PatitasPerdidas procesa el pago de forma segura</li>
                            <li>La empresa recibe notificación de la venta</li>
                            <li>La empresa despacha el producto o coordina el servicio</li>
                            <li>El usuario confirma recepción/satisfacción</li>
                            <li>PatitasPerdidas libera el pago a la empresa (menos comisión)</li>
                        </ol>

                        <h3>13.6 Entrega de Productos</h3>
                        <p>
                            Cada empresa define sus políticas de envío, costos, tiempos de entrega y cobertura 
                            geográfica. PatitasPerdidas no se responsabiliza por retrasos, daños o pérdidas en envíos.
                        </p>

                        <h3>13.7 Prestación de Servicios</h3>
                        <p>
                            Los servicios se coordinan directamente entre el usuario y la empresa. PatitasPerdidas 
                            no interviene en la ejecución del servicio ni garantiza su calidad.
                        </p>
                    </section>

                    <section class="legal-section">
                        <h2>14. Responsabilidades de Empresas y Vendedores</h2>
                        <h3>14.1 Obligaciones Legales</h3>
                        <p>Las empresas que operan en el marketplace deben:</p>
                        <ul>
                            <li>Estar legalmente constituidas y al corriente con obligaciones fiscales</li>
                            <li>Contar con permisos y licencias requeridas para su actividad</li>
                            <li>Cumplir con leyes de protección al consumidor (PROFECO)</li>
                            <li>Respetar normativa sanitaria (SENASICA, COFEPRIS) según aplique</li>
                            <li>Emitir facturas fiscales conforme al SAT</li>
                            <li>Mantener pólizas de seguro de responsabilidad civil (servicios)</li>
                        </ul>

                        <h3>14.2 Calidad y Garantías</h3>
                        <p>
                            Las empresas son responsables de ofrecer productos en buen estado y servicios profesionales. 
                            Deben honrar las garantías ofrecidas según la legislación mexicana (Ley Federal de Protección 
                            al Consumidor).
                        </p>

                        <h3>14.3 Atención al Cliente</h3>
                        <p>
                            Las empresas deben proporcionar canales de atención al cliente y responder consultas, 
                            quejas y reclamaciones en un plazo máximo de 48 horas hábiles.
                        </p>

                        <h3>14.4 Prohibiciones</h3>
                        <p>Está estrictamente prohibido ofrecer:</p>
                        <ul>
                            <li>Animales vivos en venta</li>
                            <li>Medicamentos veterinarios controlados sin receta</li>
                            <li>Productos falsificados o piratas</li>
                            <li>Servicios no autorizados legalmente</li>
                            <li>Productos o servicios que violen derechos de propiedad intelectual</li>
                        </ul>

                        <h3>14.5 Sanciones</h3>
                        <p>
                            El incumplimiento de estas obligaciones puede resultar en suspensión temporal o 
                            permanente del perfil de empresa, retención de pagos pendientes y/o acciones legales.
                        </p>
                    </section>

                    <section class="legal-section">
                        <h2>15. Políticas de Reembolso y Cancelación</h2>
                        <h3>15.1 Derecho de Retracto (Productos)</h3>
                        <p>
                            Conforme a la Ley Federal de Protección al Consumidor, los usuarios tienen derecho 
                            a devolver productos dentro de los 5 días hábiles posteriores a la recepción, 
                            siempre que el producto:
                        </p>
                        <ul>
                            <li>Se encuentre en su empaque original</li>
                            <li>No haya sido usado, alterado o dañado</li>
                            <li>Conserve etiquetas y sellos de garantía</li>
                        </ul>
                        <p>
                            Los productos perecederos (alimento, medicamentos) no aplican para devolución una vez recibidos.
                        </p>

                        <h3>15.2 Reembolsos por Productos Defectuosos</h3>
                        <p>
                            Si un producto llega dañado o defectuoso, el usuario debe reportarlo dentro de las 
                            48 horas siguientes a la recepción con fotografías como evidencia. La empresa procesará 
                            el reembolso o reemplazo dentro de los 10 días hábiles.
                        </p>

                        <h3>15.3 Cancelación de Servicios</h3>
                        <p>
                            Los usuarios pueden cancelar servicios contratados con al menos 24 horas de anticipación 
                            sin penalización. Cancelaciones con menos de 24 horas pueden generar cargos de hasta 
                            el 50% del servicio según políticas de cada empresa.
                        </p>

                        <h3>15.4 Proceso de Reembolso</h3>
                        <p>
                            Los reembolsos aprobados se procesan en un plazo de 5 a 10 días hábiles. El tiempo de 
                            acreditación en la cuenta del usuario depende de su institución bancaria o procesador 
                            de pago (hasta 30 días adicionales).
                        </p>

                        <h3>15.5 Comisiones No Reembolsables</h3>
                        <p>
                            Las comisiones de la plataforma y costos de procesamiento de pago NO son reembolsables, 
                            excepto en casos de error técnico por parte de PatitasPerdidas.
                        </p>

                        <h3>15.6 Mediación de Disputas</h3>
                        <p>
                            PatitasPerdidas ofrece un servicio de mediación gratuito para resolver disputas entre 
                            compradores y vendedores. Nuestra decisión es vinculante solo si ambas partes aceptan 
                            someterse a este proceso.
                        </p>
                    </section>

                    <section class="legal-section">
                        <h2>16. Modificaciones del Servicio y Términos</h2>
                        <p>
                            Nos reservamos el derecho de modificar, suspender o discontinuar cualquier aspecto de 
                            la Plataforma en cualquier momento. También podemos actualizar estos Términos y Condiciones 
                            periódicamente. Los cambios significativos serán notificados a través del Sitio o por 
                            correo electrónico. El uso continuado de la Plataforma después de dichos cambios constituye 
                            su aceptación de los nuevos términos.
                        </p>
                    </section>

                    <section class="legal-section">
                        <h2>17. Suspensión y Terminación</h2>
                        <p>
                            Nos reservamos el derecho de suspender o terminar su cuenta y acceso a la Plataforma 
                            en cualquier momento, con o sin causa, incluyendo:
                        </p>
                        <ul>
                            <li>Violación de estos Términos y Condiciones</li>
                            <li>Comportamiento fraudulento o ilegal</li>
                            <li>Solicitud del propio usuario</li>
                            <li>Inactividad prolongada de la cuenta</li>
                        </ul>
                    </section>

                    <section class="legal-section">
                        <h2>18. Enlaces a Sitios de Terceros</h2>
                        <p>
                            La Plataforma puede contener enlaces a sitios web de terceros. No somos responsables 
                            del contenido, políticas de privacidad o prácticas de sitios de terceros. El acceso 
                            a estos sitios es bajo su propio riesgo.
                        </p>
                    </section>

                    <section class="legal-section">
                        <h2>19. Indemnización</h2>
                        <p>
                            Usted acepta indemnizar y mantener indemne a PatitasPerdidas, sus directivos, empleados 
                            y colaboradores de cualquier reclamación, daño, pérdida o gasto derivados de su uso de la Plataforma o violación de estos términos.
                        </p>
                    </section>

                    <section class="legal-section">
                        <h2>20. Ley Aplicable y Jurisdicción</h2>
                        <p>
                            Estos Términos y Condiciones se rigen por las leyes de los Estados Unidos Mexicanos. 
                            Cualquier disputa relacionada con estos términos se someterá a la jurisdicción exclusiva 
                            de los tribunales competentes de México.
                        </p>
                    </section>

                    <section class="legal-section">
                        <h2>21. Disposiciones Generales</h2>
                        <h3>21.1 Divisibilidad</h3>
                        <p>
                            Si alguna disposición de estos términos se considera inválida o inaplicable, las 
                            disposiciones restantes seguirán en pleno vigor y efecto.
                        </p>

                        <h3>21.2 Renuncia</h3>
                        <p>
                            La falta de ejercicio de cualquier derecho bajo estos términos no constituirá una 
                            renuncia a dicho derecho.
                        </p>

                        <h3>21.3 Acuerdo Completo</h3>
                        <p>
                            Estos Términos y Condiciones, junto con nuestra Política de Privacidad, constituyen 
                            el acuerdo completo entre usted y PatitasPerdidas respecto al uso de la Plataforma.
                        </p>
                    </section>

                    <section class="legal-section">
                        <h2>22. Contacto</h2>
                        <p>
                            Si tiene preguntas sobre estos Términos y Condiciones, puede contactarnos en:
                        </p>
                        <ul class="contact-list">
                            <li><strong>Email:</strong> <a href="https://mail.google.com/mail/?view=cm&fs=1&to=ing.developer.patitas@gmail.com&su=Consulta%20sobre%20Términos%20y%20Condiciones" target="_blank" rel="noopener noreferrer" title="Enviar correo">ing.developer.patitas@gmail.com</a></li>
                            <li><strong>Sitio web:</strong> {{ config('app.url') }}</li>
                        </ul>
                    </section>
                </div>

                <div class="legal-document__footer">
                    <p>
                        Al utilizar PatitasPerdidas, usted reconoce haber leído, comprendido y aceptado 
                        estos Términos y Condiciones en su totalidad.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
