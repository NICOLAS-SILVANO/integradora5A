@extends('layouts.app')

@section('page-title', 'Aviso Legal')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="legal-document">
                <h1 class="legal-document__title">Aviso Legal</h1>
                <p class="legal-document__intro">
                    Última actualización: {{ now()->format('d/m/Y') }}
                </p>

                <div class="legal-document__content">
                    <section class="legal-section">
                        <h2>1. Datos Identificativos</h2>
                        <p>
                            En cumplimiento de lo dispuesto en la legislación aplicable, se informa a los usuarios 
                            del sitio web {{ config('app.url') }} los siguientes datos identificativos:
                        </p>
                        <ul class="contact-list">
                            <li><strong>Titular:</strong> PatitasPerdidas</li>
                            <li><strong>Denominación comercial:</strong> PatitasPerdidas</li>
                            <li><strong>Correo electrónico:</strong> <a href="https://mail.google.com/mail/?view=cm&fs=1&to=ing.developer.patitas@gmail.com&su=Consulta%20sobre%20Aviso%20Legal" target="_blank" rel="noopener noreferrer" title="Enviar correo">ing.developer.patitas@gmail.com</a></li>
                            <li><strong>Sitio web:</strong> {{ config('app.url') }}</li>
                        </ul>
                    </section>

                    <section class="legal-section">
                        <h2>2. Objeto y Ámbito de Aplicación</h2>
                        <p>
                            El presente Aviso Legal regula el uso y utilización del sitio web 
                            <strong>{{ config('app.name') }}</strong>, que el titular pone a disposición de los usuarios de Internet.
                        </p>
                        <p>
                            El acceso y uso del Sitio Web atribuye la condición de usuario 
                            e implica la aceptación plena y sin reservas de todas y cada una de las disposiciones 
                            incluidas en este Aviso Legal y en la <a href="{{ route('legal.privacidad') }}">Política 
                            de Privacidad</a>, que puedan complementarlo o sustituirlo en el futuro.
                        </p>
                    </section>

                    <section class="legal-section">
                        <h2>3. Descripción del Servicio</h2>
                        <p>
                            PatitasPerdidas es una plataforma digital que tiene como objetivo facilitar la búsqueda 
                            y recuperación de mascotas perdidas mediante:
                        </p>
                        <ul>
                            <li>La publicación de reportes de mascotas perdidas y encontradas</li>
                            <li>Un sistema de geolocalización para visualizar reportes en mapas interactivos</li>
                            <li>Registro de avistamientos con ubicación precisa</li>
                            <li>Comunicación directa entre usuarios</li>
                            <li>Sistema de alertas y notificaciones</li>
                            <li>Recursos informativos para prevención y búsqueda de mascotas</li>
                        </ul>
                        <p>
                            Los servicios ofrecidos son de carácter informativo y de intermediación, actuando como 
                            una plataforma de conexión entre personas que han perdido mascotas y aquellas que 
                            pueden colaborar en su búsqueda.
                        </p>
                    </section>

                    <section class="legal-section">
                        <h2>4. Condiciones de Acceso y Uso</h2>
                        
                        <h3>4.1 Servicios Gratuitos y de Pago</h3>
                        <p>
                            El acceso y navegación en el Sitio Web, así como el uso de funciones básicas (registro, 
                            publicación de reportes, búsqueda), son <strong>gratuitos para los usuarios</strong>.
                        </p>
                        <p>
                            La plataforma también ofrece <strong>servicios de pago</strong> que incluyen:
                        </p>
                        <ul>
                            <li><strong>Donaciones voluntarias</strong> para apoyar la plataforma</li>
                            <li><strong>Sistema de recompensas</strong> por mascotas encontradas</li>
                            <li><strong>Marketplace de productos y servicios</strong> para mascotas</li>
                            <li><strong>Perfiles de empresa verificados</strong> (sujetos a tarifa mensual/anual)</li>
                        </ul>
                        <p>
                            Todas las transacciones monetarias están sujetas a los 
                            <a href="{{ route('legal.terminos') }}">Términos y Condiciones</a> específicos 
                            de cada servicio, incluyendo políticas de comisiones, reembolsos y facturación.
                        </p>

                        <h3>4.2 Registro de Usuario</h3>
                        <p>
                            Determinadas funciones de la Plataforma requieren el registro previo del Usuario. 
                            El Usuario se compromete a proporcionar información veraz, exacta, completa y actualizada 
                            en el proceso de registro.
                        </p>

                        <h3>4.3 Requisitos Técnicos</h3>
                        <p>Para el correcto funcionamiento del Sitio Web, el Usuario debe:</p>
                        <ul>
                            <li>Utilizar un navegador web actualizado (Chrome, Firefox, Safari, Edge)</li>
                            <li>Tener habilitado JavaScript</li>
                            <li>Aceptar cookies técnicas y funcionales</li>
                            <li>Contar con conexión a Internet estable</li>
                            <li>Permitir el acceso a geolocalización (opcional, pero recomendado)</li>
                        </ul>

                        <h3>4.4 Uso Responsable</h3>
                        <p>
                            El Usuario se compromete a utilizar el Sitio Web y sus servicios de conformidad con 
                            la ley, el presente Aviso Legal, los 
                            <a href="{{ route('legal.terminos') }}">Términos y Condiciones</a>, y las buenas 
                            costumbres generalmente aceptadas y el orden público.
                        </p>
                    </section>

                    <section class="legal-section">
                        <h2>5. Propiedad Intelectual e Industrial</h2>
                        
                        <h3>5.1 Derechos del Titular</h3>
                        <p>
                            Todos los contenidos del Sitio Web, entendiendo por estos a título meramente enunciativo 
                            los textos, fotografías, gráficos, imágenes, iconos, tecnología, software, links y demás 
                            contenidos audiovisuales o sonoros, así como su diseño gráfico y códigos fuente (en 
                            adelante, "los Contenidos"), son propiedad intelectual de PatitasPerdidas o de terceros, 
                            sin que puedan entenderse cedidos al Usuario ninguno de los derechos de explotación 
                            reconocidos por la normativa vigente en materia de propiedad intelectual sobre los mismos.
                        </p>

                        <h3>5.2 Marcas y Nombres Comerciales</h3>
                        <p>
                            Las marcas, nombres comerciales o signos distintivos, incluyendo el nombre 
                            "PatitasPerdidas" y su logotipo, son titularidad de PatitasPerdidas o de terceros, 
                            sin que pueda entenderse que el acceso al Sitio Web atribuya al Usuario derecho alguno 
                            sobre las citadas marcas, nombres comerciales y/o signos distintivos.
                        </p>

                        <h3>5.3 Uso Permitido</h3>
                        <p>
                            El Usuario únicamente está autorizado a visualizar y, en su caso, imprimir, copiar y 
                            almacenar los Contenidos exclusivamente para su uso personal y privado, quedando 
                            prohibida su reproducción, distribución, comercialización, transformación y, en general, 
                            cualquier otro acto de explotación pública realizado sin la previa autorización expresa 
                            y por escrito del titular.
                        </p>

                        <h3>5.4 Contenido Generado por Usuarios</h3>
                        <p>
                            Los usuarios que publiquen contenidos (fotografías, descripciones, etc.) en la plataforma 
                            conservan la propiedad intelectual sobre dichos contenidos. Sin embargo, al publicarlos, 
                            otorgan a PatitasPerdidas una licencia mundial, no exclusiva, transferible y libre de 
                            regalías para usar, reproducir, distribuir y mostrar dichos contenidos en el contexto 
                            del servicio prestado.
                        </p>
                    </section>

                    <section class="legal-section">
                        <h2>6. Responsabilidades y Garantías</h2>
                        
                        <h3>6.1 Disponibilidad del Servicio</h3>
                        <p>
                            PatitasPerdidas no garantiza la disponibilidad y continuidad del funcionamiento del 
                            Sitio Web ni de los servicios. En la medida permitida por la legislación vigente, 
                            el titular excluye cualquier responsabilidad por los daños y perjuicios de toda 
                            naturaleza que puedan deberse a la falta de disponibilidad o de continuidad del 
                            funcionamiento del Sitio Web y de los servicios.
                        </p>

                        <h3>6.2 Exactitud de la Información</h3>
                        <p>
                            PatitasPerdidas no garantiza la exactitud, veracidad ni la actualización de los 
                            contenidos publicados por los usuarios. El titular actúa únicamente como intermediario, 
                            facilitando un espacio para que los usuarios publiquen información sobre mascotas 
                            perdidas y encontradas.
                        </p>

                        <h3>6.3 Contenido de los Usuarios</h3>
                        <p>
                            PatitasPerdidas no es responsable de los contenidos publicados por los usuarios. 
                            Sin embargo, nos reservamos el derecho de eliminar, en cualquier momento y sin necesidad 
                            de previo aviso, cualquier contenido que:
                        </p>
                        <ul>
                            <li>Sea ilegal, ofensivo, difamatorio o inapropiado</li>
                            <li>Viole derechos de terceros</li>
                            <li>Contenga virus o código malicioso</li>
                            <li>Incumpla los Términos y Condiciones</li>
                            <li>Sea considerado spam o contenido comercial no autorizado</li>
                        </ul>

                        <h3>6.4 Virus y Seguridad</h3>
                        <p>
                            PatitasPerdidas no se responsabiliza de los daños o perjuicios de cualquier tipo 
                            producidos en el Usuario que traigan causa de fallos o desconexiones en las redes 
                            de telecomunicaciones que produzcan la suspensión, cancelación o interrupción del 
                            servicio del Sitio Web durante la prestación del mismo o con carácter previo.
                        </p>

                        <h3>6.5 Uso por Menores</h3>
                        <p>
                            La Plataforma no está dirigida a menores de 18 años. El acceso y uso por menores 
                            debe realizarse bajo la supervisión de padres o tutores legales, quienes serán 
                            responsables del uso que dichos menores hagan del Sitio Web.
                        </p>
                    </section>

                    <section class="legal-section">
                        <h2>7. Transacciones Económicas y Marketplace</h2>
                        
                        <h3>7.1 Naturaleza de la Plataforma</h3>
                        <p>
                            PatitasPerdidas actúa exclusivamente como <strong>intermediario tecnológico</strong> 
                            que facilita:
                        </p>
                        <ul>
                            <li>Conexiones entre usuarios que perdieron y encontraron mascotas</li>
                            <li>Procesamiento seguro de donaciones y recompensas</li>
                            <li>Marketplace para transacciones entre compradores y empresas vendedoras</li>
                        </ul>
                        <p>
                            <strong>NO somos vendedores, no fabricamos productos, ni prestamos servicios veterinarios 
                            directamente.</strong> Todas las relaciones comerciales se establecen directamente entre 
                            usuarios y empresas registradas.
                        </p>

                        <h3>7.2 Limitación de Responsabilidad en Transacciones</h3>
                        <p>
                            PatitasPerdidas <strong>NO se hace responsable</strong> de:
                        </p>
                        <ul>
                            <li>La calidad, cantidad, autenticidad o descripción exacta de productos vendidos</li>
                            <li>La ejecución, calidad o resultados de servicios prestados por empresas</li>
                            <li>El cumplimiento de garantías ofrecidas por vendedores</li>
                            <li>Daños derivados del uso de productos o servicios adquiridos</li>
                            <li>Incumplimientos contractuales entre comprador y vendedor</li>
                            <li>Retrasos, extravíos o daños en envíos de productos</li>
                            <li>Información fraudulenta proporcionada por empresas o usuarios</li>
                        </ul>

                        <h3>7.3 Verificación de Empresas</h3>
                        <p>
                            Realizamos verificación básica de documentos fiscales de empresas (RFC, identificación), 
                            pero <strong>NO garantizamos la solvencia, reputación o legitimidad total de vendedores</strong>.
                            Los usuarios son responsables de:
                        </p>
                        <ul>
                            <li>Investigar antecedentes de empresas antes de comprar</li>
                            <li>Leer opiniones y calificaciones de otros usuarios</li>
                            <li>Verificar licencias profesionales (veterinarios, adiestrados, etc.)</li>
                            <li>Solicitar comprobantes y garantías por escrito</li>
                        </ul>

                        <h3>7.4 Procesamiento de Pagos</h3>
                        <p>
                            Utilizamos procesadores de pago certificados PCI-DSS (Stripe, PayPal, Mercado Pago). 
                            PatitasPerdidas:
                        </p>
                        <ul>
                            <li>✓ Garantiza encriptación SSL/TLS en todas las transacciones</li>
                            <li>✓ NO almacena números completos de tarjeta ni códigos CVV</li>
                            <li>✓ Implementa medidas antifraude y autenticación 3D Secure</li>
                            <li>✗ NO se responsabiliza por errores de procesadores terceros</li>
                            <li>✗ NO se responsabiliza por cargos no reconocidos (dirigirse al banco emisor)</li>
                        </ul>

                        <h3>7.5 Comisiones y Retención de Fondos</h3>
                        <p>
                            PatitasPerdidas cobra comisiones sobre transacciones comerciales según lo establecido 
                            en los <a href="{{ route('legal.terminos') }}">Términos y Condiciones</a> (apartado 10.3).
                        </p>
                        <p>
                            Los fondos de transacciones se retienen temporalmente (3-7 días hábiles) hasta confirmar 
                            recepción del producto/servicio, permitiendo disputas en caso de problemas. Esta retención 
                            protege tanto a compradores como vendedores.
                        </p>

                        <h3>7.6 Reembolsos y Disputas</h3>
                        <p>
                            Las políticas de reembolso son establecidas por cada empresa vendedora, dentro del marco 
                            legal de la Ley Federal de Protección al Consumidor (PROFECO). PatitasPerdidas ofrece 
                            mediación gratuita pero <strong>NO es árbitro obligatorio</strong>. Las disputas no resueltas 
                            deben dirigirse a PROFECO o autoridades judiciales.
                        </p>

                        <h3>7.7 Exclusión de Garantías</h3>
                        <p>
                            Las transacciones en el marketplace se realizan bajo el principio de <strong>"tal como se ofrecen"</strong>. 
                            PatitasPerdidas no otorga garantías implícitas o explícitas sobre:
                        </p>
                        <ul>
                            <li>Idoneidad de productos para un propósito particular</li>
                            <li>Resultados de servicios veterinarios o de adiestramiento</li>
                            <li>Disponibilidad permanente de productos/servicios listados</li>
                            <li>Exactitud de precios publicados (sujetos a cambio por vendedor)</li>
                        </ul>

                        <h3>7.8 Obligaciones Fiscales</h3>
                        <p>
                            PatitasPerdidas emite facturas electrónicas (CFDI) conforme al SAT únicamente por:
                        </p>
                        <ul>
                            <li>Comisiones de la plataforma retenidas</li>
                            <li>Tarifas de suscripción de perfiles de empresa</li>
                        </ul>
                        <p>
                            Las <strong>empresas vendedoras son responsables de emitir facturas directamente a compradores</strong> 
                            por productos/servicios vendidos. PatitasPerdidas NO emite facturas en nombre de terceros.
                        </p>

                        <h3>7.9 Protección al Consumidor</h3>
                        <p>
                            Los usuarios tienen todos los derechos establecidos en la Ley Federal de Protección al 
                            Consumidor (PROFECO), incluyendo:
                        </p>
                        <ul>
                            <li>Derecho a información veraz y oportuna</li>
                            <li>Derecho de retracto (devolución dentro de 5 días hábiles)</li>
                            <li>Derecho a garantías legales sobre productos</li>
                            <li>Derecho a presentar quejas ante PROFECO</li>
                        </ul>
                        <p>
                            Para ejercer estos derechos, contacte primero a la empresa vendedora. Si no obtiene 
                            respuesta satisfactoria, puede presentar queja en: 
                            <a href="https://www.gob.mx/profeco" target="_blank" rel="noopener">www.gob.mx/profeco</a>
                        </p>
                    </section>

                    <section class="legal-section">
                        <h2>8. Hiperenlaces</h2>
                        
                        <h3>8.1 Enlaces desde el Sitio Web</h3>
                        <p>
                            El Sitio Web puede contener enlaces o links a otros sitios de Internet. PatitasPerdidas 
                            no ejerce ningún control sobre dichos sitios y no es responsable de sus contenidos ni 
                            de las modificaciones o actualizaciones de los mismos. La inclusión en el Sitio Web 
                            de enlaces a otros sitios se realiza con fines exclusivamente informativos y no implica 
                            la aprobación de sus contenidos o la existencia de relación alguna entre el titular 
                            y el propietario del sitio enlazado.
                        </p>

                        <h3>8.2 Enlaces hacia el Sitio Web</h3>
                        <p>
                            El establecimiento de un hiperenlace desde una página web ajena al Sitio Web no implica 
                            ni presupone la existencia de relación alguna entre PatitasPerdidas y el propietario 
                            del sitio web en la que se establezca el hiperenlace.
                        </p>
                        <p>
                            Los propietarios de otros sitios web que deseen establecer hiperenlaces deberán cumplir 
                            con las siguientes condiciones:
                        </p>
                        <ul>
                            <li>El hiperenlace únicamente permitirá el acceso a la página de inicio del Sitio Web</li>
                            <li>No se crearán frames con el Sitio Web</li>
                            <li>No se realizarán manifestaciones o indicaciones falsas, inexactas o incorrectas sobre PatitasPerdidas</li>
                            <li>No se incluirán contenidos ilícitos o inapropiados en el sitio que establezca el enlace</li>
                        </ul>
                    </section>

                    <section class="legal-section">
                        <h2>9. Protección de Datos Personales</h2>
                        <p>
                            El tratamiento de los datos de carácter personal que pudieran recabarse mediante el 
                            uso del Sitio Web se regirá por lo dispuesto en la 
                            <a href="{{ route('legal.privacidad') }}">Política de Privacidad</a>, la cual el 
                            Usuario debe leer detenidamente antes de proporcionar sus datos personales.
                        </p>
                        <p>
                            PatitasPerdidas declara su compromiso con el cumplimiento de la normativa de protección 
                            de datos personales, especialmente la Ley Federal de Protección de Datos Personales 
                            en Posesión de los Particulares (LFPDPPP) y su Reglamento.
                        </p>
                    </section>

                    <section class="legal-section">
                        <h2>10. Cookies</h2>
                        <p>
                            El Sitio Web utiliza cookies y otras tecnologías similares para mejorar la experiencia 
                            del usuario y analizar el tráfico web. Para información detallada sobre el uso de 
                            cookies, por favor consulte nuestra <a href="{{ route('legal.cookies') }}">Política 
                            de Cookies</a>.
                        </p>
                    </section>

                    <section class="legal-section">
                        <h2>11. Comunicaciones Electrónicas</h2>
                        <p>
                            De conformidad con la Ley Federal de Protección al Consumidor y demás normativa 
                            aplicable en materia de comunicaciones comerciales, PatitasPerdidas se compromete a 
                            no enviar comunicaciones publicitarias o promocionales sin haber obtenido previamente 
                            el consentimiento expreso del Usuario.
                        </p>
                        <p>
                            En cualquier momento el Usuario podrá revocar el consentimiento otorgado para el 
                            envío de comunicaciones comerciales siguiendo las instrucciones proporcionadas en 
                            cada comunicación o contactando directamente con nosotros.
                        </p>
                    </section>

                    <section class="legal-section">
                        <h2>12. Modificaciones</h2>
                        <p>
                            PatitasPerdidas se reserva el derecho de efectuar sin previo aviso las modificaciones 
                            que considere oportunas en el Sitio Web, pudiendo cambiar, suprimir o añadir tanto 
                            los contenidos y servicios que se presten a través de la misma como la forma en la 
                            que estos aparezcan presentados o localizados.
                        </p>
                        <p>
                            Asimismo, nos reservamos el derecho a modificar en cualquier momento este Aviso Legal 
                            y demás avisos legales que resulten de aplicación. Los cambios entrarán en vigor desde 
                            el momento de su publicación y serán notificados a través del propio Sitio Web.
                        </p>
                    </section>

                    <section class="legal-section">
                        <h2>13. Nulidad Parcial</h2>
                        <p>
                            Si cualquier disposición del presente Aviso Legal fuera considerada nula o inaplicable, 
                            ya sea en su totalidad o en parte, por cualquier Juzgado, Tribunal u órgano administrativo 
                            competente, dicha nulidad o inaplicación no afectará a las restantes disposiciones del 
                            Aviso Legal.
                        </p>
                    </section>

                    <section class="legal-section">
                        <h2>14. Legislación y Jurisdicción Aplicables</h2>
                        <p>
                            Las relaciones establecidas entre el titular y el Usuario se regirán por lo dispuesto 
                            en la normativa vigente aplicable en los Estados Unidos Mexicanos.
                        </p>
                        <p>
                            Para la resolución de cualesquiera controversias o cuestiones relacionadas con el 
                            presente Aviso Legal o las actividades realizadas en el Sitio Web, el titular y el 
                            Usuario acuerdan someterse, con renuncia expresa a cualquier otro fuero que pudiera 
                            corresponderles, a los Juzgados y Tribunales competentes de México.
                        </p>
                    </section>

                    <section class="legal-section">
                        <h2>15. Denuncias y Reclamaciones</h2>
                        <p>
                            Si detecta cualquier contenido o actividad ilícita en el Sitio Web, o considera que 
                            algún contenido viola sus derechos o los de terceros, puede ponerse en contacto con 
                            nosotros para comunicárnoslo.
                        </p>
                        <p>
                            Las denuncias deben incluir:
                        </p>
                        <ul>
                            <li>Datos de identificación del denunciante</li>
                            <li>Descripción detallada del contenido o actividad denunciada</li>
                            <li>URL o ubicación del contenido cuestionado</li>
                            <li>Documentación que acredite, en su caso, la titularidad de derechos</li>
                        </ul>
                    </section>

                    <section class="legal-section">
                        <h2>16. Contacto</h2>
                        <p>
                            Para cualquier cuestión, duda o sugerencia relacionada con el presente Aviso Legal, 
                            puede contactarnos en:
                        </p>
                        <ul class="contact-list">
                            <li><strong>Email:</strong> <a href="https://mail.google.com/mail/?view=cm&fs=1&to=ing.developer.patitas@gmail.com&su=Aviso%20Legal" target="_blank" rel="noopener noreferrer" title="Enviar correo">ing.developer.patitas@gmail.com</a></li>
                            <li><strong>Asunto:</strong> "Aviso Legal"</li>
                            <li><strong>Sitio web:</strong> {{ config('app.url') }}</li>
                        </ul>
                    </section>
                </div>

                <div class="legal-document__footer">
                    <p>
                        <strong>Fecha de última actualización:</strong> {{ now()->format('d \\d\\e F \\d\\e Y') }}
                    </p>
                    <p class="mt-3">
                        El acceso y uso de este Sitio Web implica la aceptación expresa y sin reservas del 
                        presente Aviso Legal.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
