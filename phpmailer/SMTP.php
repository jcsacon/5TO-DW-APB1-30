<?php

namespace PHPMailer\PHPMailer;

/**
 * Clase de transporte de correo electrónico SMTP RFC821 de PHPMailer.
 * Implementa comandos SMTP RFC 821 y proporciona algunos métodos de utilidad para enviar correo a un servidor SMTP.
 *
 * @author Chris Ryan
 * @author Marcus Bointon <phpmailer@synchromedia.co.uk>
 */
class SMTP
{
    /**
     * El número de versión SMTP de PHPMailer.
     *
     * @var string
     */
    const VERSION = '6.9.3';

    /**
     * Constante de salto de línea SMTP.
     *
     * @var string
     */
    const LE = "\r\n";

    /**
     * El puerto SMTP a usar si no se especifica uno.
     *
     * @var int
     */
    const DEFAULT_PORT = 25;

    /**
     * El puerto SMTPs a usar si no se especifica uno.
     *
     * @var int
     */
    const DEFAULT_SECURE_PORT = 465;

    /**
     * La longitud máxima de línea permitida por RFC 5321 sección 4.5.3.1.6,
     * *excluyendo* un salto CRLF final.
     *
     * @see https://www.rfc-editor.org/rfc/rfc5321#section-4.5.3.1.6
     *
     * @var int
     */
    const MAX_LINE_LENGTH = 998;

    /**
     * La longitud máxima de línea permitida para respuestas en RFC 5321 sección 4.5.3.1.5,
     * *incluyendo* un salto de línea CRLF final.
     *
     * @see https://www.rfc-editor.org/rfc/rfc5321#section-4.5.3.1.5
     *
     * @var int
     */
    const MAX_REPLY_LENGTH = 512;

    /**
     * Nivel de depuración sin salida.
     *
     * @var int
     */
    const DEBUG_OFF = 0;

    /**
     * Nivel de depuración para mostrar mensajes cliente -> servidor.
     *
     * @var int
     */
    const DEBUG_CLIENT = 1;

    /**
     * Nivel de depuración para mostrar mensajes cliente -> servidor y servidor -> cliente.
     *
     * @var int
     */
    const DEBUG_SERVER = 2;

    /**
     * Nivel de depuración para mostrar estado de conexión, mensajes cliente -> servidor y servidor -> cliente.
     *
     * @var int
     */
    const DEBUG_CONNECTION = 3;

    /**
     * Nivel de depuración para mostrar todos los mensajes.
     *
     * @var int
     */
    const DEBUG_LOWLEVEL = 4;

    /**
     * Nivel de salida de depuración.
     * Opciones:
     * * self::DEBUG_OFF (`0`) Sin salida de depuración, por defecto
     * * self::DEBUG_CLIENT (`1`) Comandos del cliente
     * * self::DEBUG_SERVER (`2`) Comandos del cliente y respuestas del servidor
     * * self::DEBUG_CONNECTION (`3`) Como DEBUG_SERVER más estado de conexión
     * * self::DEBUG_LOWLEVEL (`4`) Salida de datos de bajo nivel, todos los mensajes.
     *
     * @var int
     */
    public $do_debug = self::DEBUG_OFF;

    /**
     * Cómo manejar la salida de depuración.
     * Opciones:
     * * `echo` Salida de texto plano tal cual, apropiado para CLI
     * * `html` Salida escapada, saltos de línea convertidos a `<br>`, apropiado para salida de navegador
     * * `error_log` Salida al registro de errores como se configura en php.ini
     * Alternativamente, puede proporcionar un callable que espera dos parámetros: una cadena de mensaje y el nivel de depuración:
     *
     * ```php
     * $smtp->Debugoutput = function($str, $level) {echo "debug level $level; message: $str";};
     * ```
     *
     * Alternativamente, puede pasar una instancia de un logger compatible con PSR-3, aunque solo se usa
     * la salida de nivel `debug`:
     *
     * ```php
     * $mail->Debugoutput = new myPsr3Logger;
     * ```
     *
     * @var string|callable|\Psr\Log\LoggerInterface
     */
    public $Debugoutput = 'echo';

    /**
     * Si se debe usar VERP.
     *
     * @see https://en.wikipedia.org/wiki/Variable_envelope_return_path
     * @see https://www.postfix.org/VERP_README.html Información sobre VERP
     *
     * @var bool
     */
    public $do_verp = false;

    /**
     * El valor de tiempo de espera para la conexión, en segundos.
     * El valor predeterminado de 5 minutos (300seg) es de RFC2821 sección 4.5.3.2.
     * Esto debe ser bastante alto para funcionar correctamente con hosts que usan greetdelay como medida anti-spam.
     *
     * @see https://www.rfc-editor.org/rfc/rfc2821#section-4.5.3.2
     *
     * @var int
     */
    public $Timeout = 300;

    /**
     * Cuánto tiempo esperar a que se completen los comandos, en segundos.
     * El valor predeterminado de 5 minutos (300seg) es de RFC2821 sección 4.5.3.2.
     *
     * @var int
     */
    public $Timelimit = 300;

    /**
     * Patrones para extraer un ID de transacción SMTP de la respuesta a un comando DATA.
     * El primer grupo de captura en cada regex se usará como el ID.
     * MS ESMTP devuelve el ID del mensaje, que puede no ser correcto para el seguimiento interno.
     *
     * @var string[]
     */
    protected $smtp_transaction_id_patterns = [
        'exim' => '/[\d]{3} OK id=(.*)/',
        'sendmail' => '/[\d]{3} 2\.0\.0 (.*) Message/',
        'postfix' => '/[\d]{3} 2\.0\.0 Ok: queued as (.*)/',
        'Microsoft_ESMTP' => '/[0-9]{3} 2\.[\d]\.0 (.*)@(?:.*) Queued mail for delivery/',
        'Amazon_SES' => '/[\d]{3} Ok (.*)/',
        'SendGrid' => '/[\d]{3} Ok: queued as (.*)/',
        'CampaignMonitor' => '/[\d]{3} 2\.0\.0 OK:([a-zA-Z\d]{48})/',
        'Haraka' => '/[\d]{3} Message Queued \((.*)\)/',
        'ZoneMTA' => '/[\d]{3} Message queued as (.*)/',
        'Mailjet' => '/[\d]{3} OK queued as (.*)/',
    ];

    /**
     * Atributos XCLIENT SMTP permitidos.
     * Deben ser permitidos por el servidor SMTP. La respuesta EHLO no se verifica.
     *
     * @see https://www.postfix.org/XCLIENT_README.html
     *
     * @var array
     */
    public static $xclient_allowed_attributes = [
        'NAME', 'ADDR', 'PORT', 'PROTO', 'HELO', 'LOGIN', 'DESTADDR', 'DESTPORT'
    ];

    /**
     * El último ID de transacción emitido en respuesta a un comando DATA,
     * si se detectó uno.
     *
     * @var string|bool|null
     */
    protected $last_smtp_transaction_id;

    /**
     * El socket para la conexión del servidor.
     *
     * @var ?resource
     */
    protected $smtp_conn;

    /**
     * Información de error, si la hay, para el último comando SMTP.
     *
     * @var array
     */
    protected $error = [
        'error' => '',
        'detail' => '',
        'smtp_code' => '',
        'smtp_code_ex' => '',
    ];

    /**
     * La respuesta que el servidor nos envió para HELO.
     * Si es null, aún no se ha recibido ninguna cadena HELO.
     *
     * @var string|null
     */
    protected $helo_rply;

    /**
     * El conjunto de extensiones SMTP enviadas en respuesta al comando EHLO.
     * Los índices del array son nombres de extensión.
     * El valor en el índice 'HELO' o 'EHLO' (según el comando que se envió)
     * representa el nombre del servidor. En caso de HELO es el único elemento del array.
     * Otros valores pueden ser boolean TRUE o un array que contiene opciones de extensión.
     * Si es null, aún no se ha recibido ninguna cadena HELO/EHLO.
     *
     * @var array|null
     */
    protected $server_caps;

    /**
     * La respuesta más reciente recibida del servidor.
     *
     * @var string
     */
    protected $last_reply = '';

    /**
     * Mostrar información de depuración a través de un método seleccionado por el usuario.
     *
     * @param string $str   Cadena de depuración a mostrar
     * @param int    $level El nivel de depuración de este mensaje; ver constantes DEBUG_*
     *
     * @see SMTP::$Debugoutput
     * @see SMTP::$do_debug
     */
    protected function edebug($str, $level = 0)
    {
        if ($level > $this->do_debug) {
            return;
        }
        //¿Es este un logger PSR-3?
        if (is_object($this->Debugoutput) && method_exists($this->Debugoutput, 'debug')) {
            //Eliminar saltos de línea finales potencialmente agregados por llamadas a SMTP::client_send()
            $this->Debugoutput->debug(rtrim($str, "\r\n"));

            return;
        }
        //Evitar conflicto con nombres de funciones integradas
        if (is_callable($this->Debugoutput) && !in_array($this->Debugoutput, ['error_log', 'html', 'echo'])) {
            call_user_func($this->Debugoutput, $str, $level);

            return;
        }
        switch ($this->Debugoutput) {
            case 'error_log':
                //No mostrar salida, solo registrar
                /** @noinspection ForgottenDebugOutputInspection */
                error_log($str);
                break;
            case 'html':
                //Limpia un poco la salida para una mejor apariencia, salida segura para HTML
                echo gmdate('Y-m-d H:i:s'), ' ', htmlentities(
                    preg_replace('/[\r\n]+/', '', $str),
                    ENT_QUOTES,
                    'UTF-8'
                ), "<br>\n";
                break;
            case 'echo':
            default:
                //Normalizar saltos de línea
                $str = preg_replace('/\r\n|\r/m', "\n", $str);
                echo gmdate('Y-m-d H:i:s'),
                "\t",
                    //Recortar espacio final
                trim(
                    //Indentar para legibilidad, excepto para salto final
                    str_replace(
                        "\n",
                        "\n                   \t                  ",
                        trim($str)
                    )
                ),
                "\n";
        }
    }

    /**
     * Conectar a un servidor SMTP.
     *
     * @param string $host    IP del servidor SMTP o nombre de host
     * @param int    $port    El número de puerto al que conectarse
     * @param int    $timeout Cuánto tiempo esperar a que se abra la conexión
     * @param array  $options Un array de opciones para stream_context_create()
     *
     * @return bool
     */
    public function connect($host, $port = null, $timeout = 30, $options = [])
    {
        //Limpiar errores para evitar confusión
        $this->setError('');
        //Asegurarse de que __no__ estamos conectados
        if ($this->connected()) {
            //Ya conectado, generar error
            $this->setError('Already connected to a server');

            return false;
        }
        if (empty($port)) {
            $port = self::DEFAULT_PORT;
        }
        //Conectar al servidor SMTP
        $this->edebug(
            "Connection: opening to $host:$port, timeout=$timeout, options=" .
            (count($options) > 0 ? var_export($options, true) : 'array()'),
            self::DEBUG_CONNECTION
        );

        $this->smtp_conn = $this->getSMTPConnection($host, $port, $timeout, $options);

        if ($this->smtp_conn === false) {
            //La información de error ya está establecida dentro de `getSMTPConnection()`
            return false;
        }

        $this->edebug('Connection: opened', self::DEBUG_CONNECTION);

        //Obtener cualquier anuncio
        $this->last_reply = $this->get_lines();
        $this->edebug('SERVER -> CLIENT: ' . $this->last_reply, self::DEBUG_SERVER);
        $responseCode = (int)substr($this->last_reply, 0, 3);
        if ($responseCode === 220) {
            return true;
        }
        //Cualquier cosa que no sea una respuesta 220 significa que algo salió mal
        //RFC 5321 dice que el servidor esperará a que enviemos un QUIT en respuesta a un error 554
        //https://www.rfc-editor.org/rfc/rfc5321#section-3.1
        if ($responseCode === 554) {
            $this->quit();
        }
        //Esto manejará respuestas 421 que pueden no esperar un QUIT (ej. si el servidor se está apagando)
        $this->edebug('Connection: closing due to error', self::DEBUG_CONNECTION);
        $this->close();
        return false;
    }

    /**
     * Crear conexión al servidor SMTP.
     *
     * @param string $host    IP del servidor SMTP o nombre de host
     * @param int    $port    El número de puerto al que conectarse
     * @param int    $timeout Cuánto tiempo esperar a que se abra la conexión
     * @param array  $options Un array de opciones para stream_context_create()
     *
     * @return false|resource
     */
    protected function getSMTPConnection($host, $port = null, $timeout = 30, $options = [])
    {
        static $streamok;
        //Esto está habilitado por defecto desde 5.0.0 pero algunos proveedores lo deshabilitan
        //Verificar esto una vez y almacenar en caché el resultado
        if (null === $streamok) {
            $streamok = function_exists('stream_socket_client');
        }

        $errno = 0;
        $errstr = '';
        if ($streamok) {
            $socket_context = stream_context_create($options);
            set_error_handler(function () {
                call_user_func_array([$this, 'errorHandler'], func_get_args());
            });
            $connection = stream_socket_client(
                $host . ':' . $port,
                $errno,
                $errstr,
                $timeout,
                STREAM_CLIENT_CONNECT,
                $socket_context
            );
        } else {
            //Recurrir a fsockopen que debería funcionar en más lugares, pero le faltan algunas características
            $this->edebug(
                'Connection: stream_socket_client not available, falling back to fsockopen',
                self::DEBUG_CONNECTION
            );
            set_error_handler(function () {
                call_user_func_array([$this, 'errorHandler'], func_get_args());
            });
            $connection = fsockopen(
                $host,
                $port,
                $errno,
                $errstr,
                $timeout
            );
        }
        restore_error_handler();

        //Verificar que nos conectamos correctamente
        if (!is_resource($connection)) {
            $this->setError(
                'Failed to connect to server',
                '',
                (string) $errno,
                $errstr
            );
            $this->edebug(
                'SMTP ERROR: ' . $this->error['error']
                . ": $errstr ($errno)",
                self::DEBUG_CLIENT
            );

            return false;
        }

        //El servidor SMTP puede tardar más en responder, dar un tiempo de espera más largo para la primera lectura
        //Windows no tiene soporte para esta función de tiempo de espera
        if (strpos(PHP_OS, 'WIN') !== 0) {
            $max = (int)ini_get('max_execution_time');
            //No molestarse si es ilimitado, o si set_time_limit está deshabilitado
            if (0 !== $max && $timeout > $max && strpos(ini_get('disable_functions'), 'set_time_limit') === false) {
                @set_time_limit($timeout);
            }
            stream_set_timeout($connection, $timeout, 0);
        }

        return $connection;
    }

    /**
     * Iniciar una sesión TLS (cifrada).
     *
     * @return bool
     */
    public function startTLS()
    {
        if (!$this->sendCommand('STARTTLS', 'STARTTLS', 220)) {
            return false;
        }

        //Permitir la(s) mejor(es) versión(es) de TLS que podamos
        $crypto_method = STREAM_CRYPTO_METHOD_TLS_CLIENT;

        //PHP 5.6.7 eliminó la inclusión de TLS 1.1 y 1.2 en STREAM_CRYPTO_METHOD_TLS_CLIENT
        //así que agregarlos manualmente de nuevo si podemos
        if (defined('STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT')) {
            $crypto_method |= STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT;
            $crypto_method |= STREAM_CRYPTO_METHOD_TLSv1_1_CLIENT;
        }

        //Iniciar conexión cifrada
            set_error_handler(function () {
                call_user_func_array([$this, 'errorHandler'], func_get_args());
            });
        $crypto_ok = stream_socket_enable_crypto(
            $this->smtp_conn,
            true,
            $crypto_method
        );
        restore_error_handler();

        return (bool) $crypto_ok;
    }

    /**
     * Realizar autenticación SMTP.
     * Debe ejecutarse después de hello().
     *
     * @see    hello()
     *
     * @param string $username El nombre de usuario
     * @param string $password La contraseña
     * @param string $authtype El tipo de autenticación (CRAM-MD5, PLAIN, LOGIN, XOAUTH2)
     * @param object|null $OAuth Una instancia opcional de OAuthTokenProvider para autenticación XOAUTH2
     *
     * @return bool True si se autenticó exitosamente
     */
    public function authenticate(
        $username,
        $password,
        $authtype = null,
        $OAuth = null
    ) {
        if (!$this->server_caps) {
            $this->setError('Authentication is not allowed before HELO/EHLO');

            return false;
        }

        if (array_key_exists('EHLO', $this->server_caps)) {
            //Las extensiones SMTP están disponibles; intentar encontrar un método de autenticación apropiado
            if (!array_key_exists('AUTH', $this->server_caps)) {
                $this->setError('Authentication is not allowed at this stage');
                //'at this stage' significa que la autenticación puede permitirse después de que cambie la etapa
                //ej. después de STARTTLS

                return false;
            }

            $this->edebug('Auth method requested: ' . ($authtype ?: 'UNSPECIFIED'), self::DEBUG_LOWLEVEL);
            $this->edebug(
                'Auth methods available on the server: ' . implode(',', $this->server_caps['AUTH']),
                self::DEBUG_LOWLEVEL
            );

            //Si hemos solicitado un tipo de autenticación específico, verificar que el servidor lo soporte antes de probar otros
            if (null !== $authtype && !in_array($authtype, $this->server_caps['AUTH'], true)) {
                $this->edebug('Requested auth method not available: ' . $authtype, self::DEBUG_LOWLEVEL);
                $authtype = null;
            }

            if (empty($authtype)) {
                //Si no se especifica ningún mecanismo de autenticación, intentar usar estos, en este orden
                //Probar CRAM-MD5 primero ya que es más seguro que los otros
                foreach (['CRAM-MD5', 'LOGIN', 'PLAIN', 'XOAUTH2'] as $method) {
                    if (in_array($method, $this->server_caps['AUTH'], true)) {
                        $authtype = $method;
                        break;
                    }
                }
                if (empty($authtype)) {
                    $this->setError('No supported authentication methods found');

                    return false;
                }
                $this->edebug('Auth method selected: ' . $authtype, self::DEBUG_LOWLEVEL);
            }

            if (!in_array($authtype, $this->server_caps['AUTH'], true)) {
                $this->setError("The requested authentication method \"$authtype\" is not supported by the server");

                return false;
            }
        } elseif (empty($authtype)) {
            $authtype = 'LOGIN';
        }
        switch ($authtype) {
            case 'PLAIN':
                //Iniciar autenticación
                if (!$this->sendCommand('AUTH', 'AUTH PLAIN', 334)) {
                    return false;
                }
                //Enviar nombre de usuario y contraseña codificados
                if (
                    //Formato de https://www.rfc-editor.org/rfc/rfc4616#section-2
                    //Saltamos el primer campo (es falsificación), por lo que la cadena comienza con un byte nulo
                    !$this->sendCommand(
                        'User & Password',
                        base64_encode("\0" . $username . "\0" . $password),
                        235
                    )
                ) {
                    return false;
                }
                break;
            case 'LOGIN':
                //Iniciar autenticación
                if (!$this->sendCommand('AUTH', 'AUTH LOGIN', 334)) {
                    return false;
                }
                if (!$this->sendCommand('Username', base64_encode($username), 334)) {
                    return false;
                }
                if (!$this->sendCommand('Password', base64_encode($password), 235)) {
                    return false;
                }
                break;
            case 'CRAM-MD5':
                //Iniciar autenticación
                if (!$this->sendCommand('AUTH CRAM-MD5', 'AUTH CRAM-MD5', 334)) {
                    return false;
                }
                //Obtener el desafío
                $challenge = base64_decode(substr($this->last_reply, 4));

                //Construir la respuesta
                $response = $username . ' ' . $this->hmac($challenge, $password);

                //enviar credenciales codificadas
                return $this->sendCommand('Username', base64_encode($response), 235);
            case 'XOAUTH2':
                //La instancia OAuth debe configurarse antes de solicitar autenticación.
                if (null === $OAuth) {
                    return false;
                }
                $oauth = $OAuth->getOauth64();

                //Iniciar autenticación
                if (!$this->sendCommand('AUTH', 'AUTH XOAUTH2 ' . $oauth, 235)) {
                    return false;
                }
                break;
            default:
                $this->setError("Authentication method \"$authtype\" is not supported");

                return false;
        }

        return true;
    }

    /**
     * Calcular un hash MD5 HMAC.
     * Funciona como hash_hmac('md5', $data, $key)
     * en caso de que esa función no esté disponible.
     *
     * @param string $data Los datos a hashear
     * @param string $key  La clave con la que hashear
     *
     * @return string
     */
    protected function hmac($data, $key)
    {
        if (function_exists('hash_hmac')) {
            return hash_hmac('md5', $data, $key);
        }

        //Lo siguiente tomado de
        //https://www.php.net/manual/en/function.mhash.php#27225

        //Implementación HMAC RFC 2104 para php.
        //Crea un HMAC md5.
        //Elimina la necesidad de instalar mhash para calcular un HMAC
        //por Lance Rushing

        $bytelen = 64; //longitud de bytes para md5
        if (strlen($key) > $bytelen) {
            $key = pack('H*', md5($key));
        }
        $key = str_pad($key, $bytelen, chr(0x00));
        $ipad = str_pad('', $bytelen, chr(0x36));
        $opad = str_pad('', $bytelen, chr(0x5c));
        $k_ipad = $key ^ $ipad;
        $k_opad = $key ^ $opad;

        return md5($k_opad . pack('H*', md5($k_ipad . $data)));
    }

    /**
     * Verificar el estado de la conexión.
     *
     * @return bool True si está conectado
     */
    public function connected()
    {
        if (is_resource($this->smtp_conn)) {
            $sock_status = stream_get_meta_data($this->smtp_conn);
            if ($sock_status['eof']) {
                //El socket es válido pero no estamos conectados
                $this->edebug(
                    'SMTP NOTICE: EOF caught while checking if connected',
                    self::DEBUG_CLIENT
                );
                $this->close();

                return false;
            }

            return true; //todo se ve bien
        }

        return false;
    }

    /**
     * Cerrar el socket y limpiar el estado de la clase.
     * No use esta función sin intentar primero usar QUIT.
     *
     * @see quit()
     */
    public function close()
    {
        $this->server_caps = null;
        $this->helo_rply = null;
        if (is_resource($this->smtp_conn)) {
            //Cerrar la conexión y limpiar
            fclose($this->smtp_conn);
            $this->smtp_conn = null; //Hace una serialización más limpia
            $this->edebug('Connection: closed', self::DEBUG_CONNECTION);
        }
    }

    /**
     * Enviar un comando SMTP DATA.
     * Emite un comando data y envía msg_data al servidor,
     * finalizando la transacción de correo. $msg_data es el mensaje
     * que se va a enviar con los encabezados. Cada encabezado debe estar
     * en una sola línea seguida de un <CRLF> con los encabezados del mensaje
     * y el cuerpo del mensaje separados por un <CRLF> adicional.
     * Implementa RFC 821: DATA <CRLF>.
     *
     * @param string $msg_data Datos del mensaje a enviar
     *
     * @return bool
     */
    public function data($msg_data)
    {
        //Esto usará el límite de tiempo estándar
        if (!$this->sendCommand('DATA', 'DATA', 354)) {
            return false;
        }

        /* ¡El servidor está listo para aceptar datos!
         * Según rfc821 no deberíamos enviar más de 1000 caracteres en una sola línea (incluyendo el LE)
         * así que dividiremos los datos en líneas por \r y/o \n luego si es necesario dividiremos cada uno de esos en
         * líneas más pequeñas para ajustarse dentro del límite.
         * También buscaremos líneas que comiencen con un '.' y antepondremos un '.' adicional.
         * NOTA: esto no cuenta para el límite de longitud de línea.
         */

        //Normalizar saltos de línea antes de explotar
        $lines = explode("\n", str_replace(["\r\n", "\r"], "\n", $msg_data));

        /* Para distinguir entre un mensaje RFC822 completo y un cuerpo de mensaje plano, verificamos si el primer campo
         * de la primera línea (separado por ':') no contiene un espacio, entonces _debería_ ser un encabezado, y
         * procesaremos todas las líneas antes de una línea en blanco como encabezados.
         */

        $field = substr($lines[0], 0, strpos($lines[0], ':'));
        $in_headers = false;
        if (!empty($field) && strpos($field, ' ') === false) {
            $in_headers = true;
        }

        foreach ($lines as $line) {
            $lines_out = [];
            if ($in_headers && $line === '') {
                $in_headers = false;
            }
            //Dividir esta línea en varias líneas más pequeñas si es demasiado larga
            //Micro-optimización: isset($str[$len]) es más rápido que (strlen($str) > $len),
            while (isset($line[self::MAX_LINE_LENGTH])) {
                //Trabajando hacia atrás, intentar encontrar un espacio dentro de los últimos MAX_LINE_LENGTH caracteres de la línea para dividir
                //así como para evitar dividir en medio de una palabra
                $pos = strrpos(substr($line, 0, self::MAX_LINE_LENGTH), ' ');
                //Deliberadamente coincide tanto con false como con 0
                if (!$pos) {
                    //No se encontró un buen punto de división, agregar un corte forzado
                    $pos = self::MAX_LINE_LENGTH - 1;
                    $lines_out[] = substr($line, 0, $pos);
                    $line = substr($line, $pos);
                } else {
                    //Dividir en el punto encontrado
                    $lines_out[] = substr($line, 0, $pos);
                    //Avanzar por la cantidad que manejamos
                    $line = substr($line, $pos + 1);
                }
                //Si se están procesando encabezados, agregar un carácter LWSP al frente de la nueva línea RFC822 sección 3.1.1
                if ($in_headers) {
                    $line = "\t" . $line;
                }
            }
            $lines_out[] = $line;

            //Enviar las líneas al servidor
            foreach ($lines_out as $line_out) {
                //Relleno de puntos según RFC5321 sección 4.5.2
                //https://www.rfc-editor.org/rfc/rfc5321#section-4.5.2
                if (!empty($line_out) && $line_out[0] === '.') {
                    $line_out = '.' . $line_out;
                }
                $this->client_send($line_out . static::LE, 'DATA');
            }
        }

        //Los datos del mensaje se han enviado, completar el comando
        //Aumentar el límite de tiempo para el final del comando DATA
        $savetimelimit = $this->Timelimit;
        $this->Timelimit *= 2;
        $result = $this->sendCommand('DATA END', '.', 250);
        $this->recordLastTransactionID();
        //Restaurar el límite de tiempo
        $this->Timelimit = $savetimelimit;

        return $result;
    }

    /**
     * Enviar un comando SMTP HELO o EHLO.
     * Usado para identificar el servidor de envío al servidor receptor.
     * Esto asegura que el cliente y el servidor estén en un estado conocido.
     * Implementa RFC 821: HELO <SP> <domain> <CRLF>
     * y RFC 2821 EHLO.
     *
     * @param string $host El nombre de host o IP al que conectarse
     *
     * @return bool
     */
    public function hello($host = '')
    {
        //Probar hello extendido primero (RFC 2821)
        if ($this->sendHello('EHLO', $host)) {
            return true;
        }

        //Algunos servidores apagan el servicio SMTP aquí (RFC 5321)
        if (substr($this->helo_rply, 0, 3) == '421') {
            return false;
        }

        return $this->sendHello('HELO', $host);
    }

    /**
     * Enviar un comando SMTP HELO o EHLO.
     * Implementación de bajo nivel usada por hello().
     *
     * @param string $hello La cadena HELO
     * @param string $host  El nombre de host que decimos ser
     *
     * @return bool
     *
     * @see hello()
     */
    protected function sendHello($hello, $host)
    {
        $noerror = $this->sendCommand($hello, $hello . ' ' . $host, 250);
        $this->helo_rply = $this->last_reply;
        if ($noerror) {
            $this->parseHelloFields($hello);
        } else {
            $this->server_caps = null;
        }

        return $noerror;
    }

    /**
     * Analizar una respuesta al comando HELO/EHLO para descubrir extensiones del servidor.
     * En caso de HELO, el único parámetro que se puede descubrir es el nombre del servidor.
     *
     * @param string $type `HELO` o `EHLO`
     */
    protected function parseHelloFields($type)
    {
        $this->server_caps = [];
        $lines = explode("\n", $this->helo_rply);

        foreach ($lines as $n => $s) {
            //Los primeros 4 caracteres contienen el código de respuesta seguido de - o espacio
            $s = trim(substr($s, 4));
            if (empty($s)) {
                continue;
            }
            $fields = explode(' ', $s);
            if (!empty($fields)) {
                if (!$n) {
                    $name = $type;
                    $fields = $fields[0];
                } else {
                    $name = array_shift($fields);
                    switch ($name) {
                        case 'SIZE':
                            $fields = ($fields ? $fields[0] : 0);
                            break;
                        case 'AUTH':
                            if (!is_array($fields)) {
                                $fields = [];
                            }
                            break;
                        default:
                            $fields = true;
                    }
                }
                $this->server_caps[$name] = $fields;
            }
        }
    }

    /**
     * Enviar un comando SMTP MAIL.
     * Inicia una transacción de correo desde la dirección de correo electrónico especificada en
     * $from. Devuelve true si tiene éxito o false en caso contrario. Si es True
     * la transacción de correo se inicia y luego uno o más comandos de
     * destinatarios pueden llamarse seguidos de un comando data.
     * Implementa RFC 821: MAIL <SP> FROM:<reverse-path> <CRLF>.
     *
     * @param string $from Dirección de origen de este mensaje
     *
     * @return bool
     */
    public function mail($from)
    {
        $useVerp = ($this->do_verp ? ' XVERP' : '');

        return $this->sendCommand(
            'MAIL FROM',
            'MAIL FROM:<' . $from . '>' . $useVerp,
            250
        );
    }

    /**
     * Enviar un comando SMTP QUIT.
     * Cierra el socket si no hay error o el argumento $close_on_error es true.
     * Implementa de RFC 821: QUIT <CRLF>.
     *
     * @param bool $close_on_error ¿Debe cerrarse la conexión si ocurre un error?
     *
     * @return bool
     */
    public function quit($close_on_error = true)
    {
        $noerror = $this->sendCommand('QUIT', 'QUIT', 221);
        $err = $this->error; //Guardar cualquier error
        if ($noerror || $close_on_error) {
            $this->close();
            $this->error = $err; //Restaurar cualquier error del comando quit
        }

        return $noerror;
    }

    /**
     * Enviar un comando SMTP RCPT.
     * Establece el argumento TO a $toaddr.
     * Devuelve true si el destinatario fue aceptado, false si fue rechazado.
     * Implementa de RFC 821: RCPT <SP> TO:<forward-path> <CRLF>.
     *
     * @param string $address La dirección a la que se está enviando el mensaje
     * @param string $dsn     Lista separada por comas de notificaciones DSN. NEVER, SUCCESS, FAILURE
     *                        o DELAY. Si especifica NEVER todas las demás notificaciones se ignoran.
     *
     * @return bool
     */
    public function recipient($address, $dsn = '')
    {
        if (empty($dsn)) {
            $rcpt = 'RCPT TO:<' . $address . '>';
        } else {
            $dsn = strtoupper($dsn);
            $notify = [];

            if (strpos($dsn, 'NEVER') !== false) {
                $notify[] = 'NEVER';
            } else {
                foreach (['SUCCESS', 'FAILURE', 'DELAY'] as $value) {
                    if (strpos($dsn, $value) !== false) {
                        $notify[] = $value;
                    }
                }
            }

            $rcpt = 'RCPT TO:<' . $address . '> NOTIFY=' . implode(',', $notify);
        }

        return $this->sendCommand(
            'RCPT TO',
            $rcpt,
            [250, 251]
        );
    }

    /**
     * Enviar comando SMTP XCLIENT al servidor y verificar su código de retorno.
     *
     * @return bool True en caso de éxito
     */
    public function xclient(array $vars)
    {
        $xclient_options = "";
        foreach ($vars as $key => $value) {
            if (in_array($key, SMTP::$xclient_allowed_attributes)) {
                $xclient_options .= " {$key}={$value}";
            }
        }
        if (!$xclient_options) {
            return true;
        }
        return $this->sendCommand('XCLIENT', 'XCLIENT' . $xclient_options, 250);
    }

    /**
     * Enviar un comando SMTP RSET.
     * Abortar cualquier transacción que esté actualmente en progreso.
     * Implementa RFC 821: RSET <CRLF>.
     *
     * @return bool True en caso de éxito
     */
    public function reset()
    {
        return $this->sendCommand('RSET', 'RSET', 250);
    }

    /**
     * Enviar un comando a un servidor SMTP y verificar su código de retorno.
     *
     * @param string    $command       El nombre del comando - no se envía al servidor
     * @param string    $commandstring El comando real a enviar
     * @param int|array $expect        Uno o más códigos de éxito enteros esperados
     *
     * @return bool True en caso de éxito
     */
    protected function sendCommand($command, $commandstring, $expect)
    {
        if (!$this->connected()) {
            $this->setError("Called $command without being connected");

            return false;
        }
        //Rechazar saltos de línea en todos los comandos
        if ((strpos($commandstring, "\n") !== false) || (strpos($commandstring, "\r") !== false)) {
            $this->setError("Command '$command' contained line breaks");

            return false;
        }
        $this->client_send($commandstring . static::LE, $command);

        $this->last_reply = $this->get_lines();
        //Obtener código SMTP y posible explicación del código de error
        $matches = [];
        if (preg_match('/^([\d]{3})[ -](?:([\d]\\.[\d]\\.[\d]{1,2}) )?/', $this->last_reply, $matches)) {
            $code = (int) $matches[1];
            $code_ex = (count($matches) > 2 ? $matches[2] : null);
            //Cortar el código de error de cada línea de respuesta
            $detail = preg_replace(
                "/{$code}[ -]" .
                ($code_ex ? str_replace('.', '\\.', $code_ex) . ' ' : '') . '/m',
                '',
                $this->last_reply
            );
        } else {
            //Recurrir al análisis simple si falla la regex
            $code = (int) substr($this->last_reply, 0, 3);
            $code_ex = null;
            $detail = substr($this->last_reply, 4);
        }

        $this->edebug('SERVER -> CLIENT: ' . $this->last_reply, self::DEBUG_SERVER);

        if (!in_array($code, (array) $expect, true)) {
            $this->setError(
                "$command command failed",
                $detail,
                $code,
                $code_ex
            );
            $this->edebug(
                'SMTP ERROR: ' . $this->error['error'] . ': ' . $this->last_reply,
                self::DEBUG_CLIENT
            );

            return false;
        }

        //No limpiar el almacén de errores cuando se usa keepalive
        if ($command !== 'RSET') {
            $this->setError('');
        }

        return true;
    }

    /**
     * Enviar un comando SMTP SAML.
     * Inicia una transacción de correo desde la dirección de correo electrónico especificada en $from.
     * Devuelve true si tiene éxito o false en caso contrario. Si es True
     * la transacción de correo se inicia y luego uno o más comandos de
     * destinatario pueden llamarse seguidos de un comando data. Este comando
     * enviará el mensaje a la terminal del usuario si está conectado
     * y le enviará un correo electrónico.
     * Implementa RFC 821: SAML <SP> FROM:<reverse-path> <CRLF>.
     *
     * @param string $from La dirección de la que proviene el mensaje
     *
     * @return bool
     */
    public function sendAndMail($from)
    {
        return $this->sendCommand('SAML', "SAML FROM:$from", 250);
    }

    /**
     * Enviar un comando SMTP VRFY.
     *
     * @param string $name El nombre a verificar
     *
     * @return bool
     */
    public function verify($name)
    {
        return $this->sendCommand('VRFY', "VRFY $name", [250, 251]);
    }

    /**
     * Enviar un comando SMTP NOOP.
     * Usado para mantener vivo keep-alives, en realidad no hace nada.
     *
     * @return bool
     */
    public function noop()
    {
        return $this->sendCommand('NOOP', 'NOOP', 250);
    }

    /**
     * Enviar un comando SMTP TURN.
     * Este es un comando opcional para SMTP que esta clase no soporta.
     * Este método está aquí para hacer completa la Definición RFC821 para esta clase
     * y _puede_ ser implementado en el futuro.
     * Implementa de RFC 821: TURN <CRLF>.
     *
     * @return bool
     */
    public function turn()
    {
        $this->setError('The SMTP TURN command is not implemented');
        $this->edebug('SMTP NOTICE: ' . $this->error['error'], self::DEBUG_CLIENT);

        return false;
    }

    /**
     * Enviar datos sin procesar al servidor.
     *
     * @param string $data    Los datos a enviar
     * @param string $command Opcionalmente, el comando del que esto forma parte, usado solo para controlar la salida de depuración
     *
     * @return int|bool El número de bytes enviados al servidor o false en caso de error
     */
    public function client_send($data, $command = '')
    {
        //Si las transcripciones SMTP se dejan habilitadas, o la salida de depuración se publica en línea
        //puede filtrar credenciales, así que ocultar credenciales en todos excepto el nivel más bajo
        if (
            self::DEBUG_LOWLEVEL > $this->do_debug &&
            in_array($command, ['User & Password', 'Username', 'Password'], true)
        ) {
            $this->edebug('CLIENT -> SERVER: [credentials hidden]', self::DEBUG_CLIENT);
        } else {
            $this->edebug('CLIENT -> SERVER: ' . $data, self::DEBUG_CLIENT);
        }
        set_error_handler(function () {
            call_user_func_array([$this, 'errorHandler'], func_get_args());
        });
        $result = fwrite($this->smtp_conn, $data);
        restore_error_handler();

        return $result;
    }

    /**
     * Obtener el último error.
     *
     * @return array
     */
    public function getError()
    {
        return $this->error;
    }

    /**
     * Obtener las extensiones SMTP disponibles en el servidor.
     *
     * @return array|null
     */
    public function getServerExtList()
    {
        return $this->server_caps;
    }

    /**
     * Obtener metadatos sobre el servidor SMTP de su respuesta HELO/EHLO.
     * El método funciona de tres maneras, dependiendo del valor del argumento y el estado actual:
     *   1. HELO/EHLO no se ha enviado - devuelve null y llena $this->error.
     *   2. HELO se ha enviado -
     *     $name == 'HELO': devuelve el nombre del servidor
     *     $name == 'EHLO': devuelve boolean false
     *     $name == cualquier otra cadena: devuelve null y llena $this->error
     *   3. EHLO se ha enviado -
     *     $name == 'HELO'|'EHLO': devuelve el nombre del servidor
     *     $name == cualquier otra cadena: si existe la extensión $name, devuelve True
     *       o sus opciones (ej. mecanismos AUTH soportados). De lo contrario devuelve False.
     *
     * @param string $name Nombre de la extensión SMTP o 'HELO'|'EHLO'
     *
     * @return string|bool|null
     */
    public function getServerExt($name)
    {
        if (!$this->server_caps) {
            $this->setError('No HELO/EHLO was sent');

            return null;
        }

        if (!array_key_exists($name, $this->server_caps)) {
            if ('HELO' === $name) {
                return $this->server_caps['EHLO'];
            }
            if ('EHLO' === $name || array_key_exists('EHLO', $this->server_caps)) {
                return false;
            }
            $this->setError('HELO handshake was used; No information about server extensions available');

            return null;
        }

        return $this->server_caps[$name];
    }

    /**
     * Obtener la última respuesta del servidor.
     *
     * @return string
     */
    public function getLastReply()
    {
        return $this->last_reply;
    }

    /**
     * Leer la respuesta del servidor SMTP.
     * Ya sea antes del eof o que ocurra un timeout de socket en la operación.
     * Con SMTP podemos saber si tenemos más líneas para leer si el
     * 4º carácter es el símbolo '-'. Si es un espacio entonces no
     * necesitamos leer nada más.
     *
     * @return string
     */
    protected function get_lines()
    {
        //Si la conexión es mala, rendirse inmediatamente
        if (!is_resource($this->smtp_conn)) {
            return '';
        }
        $data = '';
        $endtime = 0;
        stream_set_timeout($this->smtp_conn, $this->Timeout);
        if ($this->Timelimit > 0) {
            $endtime = time() + $this->Timelimit;
        }
        $selR = [$this->smtp_conn];
        $selW = null;
        while (is_resource($this->smtp_conn) && !feof($this->smtp_conn)) {
            //Debe pasar vars aquí ya que los parámetros son por referencia
            //solución para señales inspirada por https://github.com/symfony/symfony/pull/6540
            set_error_handler(function () {
                call_user_func_array([$this, 'errorHandler'], func_get_args());
            });
            $n = stream_select($selR, $selW, $selW, $this->Timelimit);
            restore_error_handler();

            if ($n === false) {
                $message = $this->getError()['detail'];

                $this->edebug(
                    'SMTP -> get_lines(): select failed (' . $message . ')',
                    self::DEBUG_LOWLEVEL
                );

                //stream_select devuelve false cuando la llamada al sistema `select` es interrumpida
                //por una señal entrante, intentar el select de nuevo
                if (stripos($message, 'interrupted system call') !== false) {
                    $this->edebug(
                        'SMTP -> get_lines(): retrying stream_select',
                        self::DEBUG_LOWLEVEL
                    );
                    $this->setError('');
                    continue;
                }

                break;
            }

            if (!$n) {
                $this->edebug(
                    'SMTP -> get_lines(): select timed-out in (' . $this->Timelimit . ' sec)',
                    self::DEBUG_LOWLEVEL
                );
                break;
            }

            //Supresión deliberada de ruido - los errores se manejan después
            $str = @fgets($this->smtp_conn, self::MAX_REPLY_LENGTH);
            $this->edebug('SMTP INBOUND: "' . trim($str) . '"', self::DEBUG_LOWLEVEL);
            $data .= $str;
            //Si la respuesta es solo 3 caracteres (no válido, pero RFC5321 S4.2 dice que debe manejarse),
            //o el 4º carácter es un espacio o un carácter de salto de línea, hemos terminado de leer, romper el bucle.
            //El acceso a array de cadena es una micro-optimización significativa sobre strlen
            if (!isset($str[3]) || $str[3] === ' ' || $str[3] === "\r" || $str[3] === "\n") {
                break;
            }
            //¿Tiempo agotado? Registrar y romper
            $info = stream_get_meta_data($this->smtp_conn);
            if ($info['timed_out']) {
                $this->edebug(
                    'SMTP -> get_lines(): stream timed-out (' . $this->Timeout . ' sec)',
                    self::DEBUG_LOWLEVEL
                );
                break;
            }
            //Ahora verificar si las lecturas tomaron demasiado tiempo
            if ($endtime && time() > $endtime) {
                $this->edebug(
                    'SMTP -> get_lines(): timelimit reached (' .
                    $this->Timelimit . ' sec)',
                    self::DEBUG_LOWLEVEL
                );
                break;
            }
        }

        return $data;
    }

    /**
     * Habilitar o deshabilitar la generación de direcciones VERP.
     *
     * @param bool $enabled
     */
    public function setVerp($enabled = false)
    {
        $this->do_verp = $enabled;
    }

    /**
     * Obtener el modo de generación de direcciones VERP.
     *
     * @return bool
     */
    public function getVerp()
    {
        return $this->do_verp;
    }

    /**
     * Establecer mensajes y códigos de error.
     *
     * @param string $message      El mensaje de error
     * @param string $detail       Detalle adicional sobre el error
     * @param string $smtp_code    Un código de error SMTP asociado
     * @param string $smtp_code_ex Código SMTP extendido
     */
    protected function setError($message, $detail = '', $smtp_code = '', $smtp_code_ex = '')
    {
        $this->error = [
            'error' => $message,
            'detail' => $detail,
            'smtp_code' => $smtp_code,
            'smtp_code_ex' => $smtp_code_ex,
        ];
    }

    /**
     * Establecer el método de salida de depuración.
     *
     * @param string|callable $method El nombre del mecanismo a usar para la salida de depuración, o un callable para manejarlo
     */
    public function setDebugOutput($method = 'echo')
    {
        $this->Debugoutput = $method;
    }

    /**
     * Obtener el método de salida de depuración.
     *
     * @return string
     */
    public function getDebugOutput()
    {
        return $this->Debugoutput;
    }

    /**
     * Establecer el nivel de salida de depuración.
     *
     * @param int $level
     */
    public function setDebugLevel($level = 0)
    {
        $this->do_debug = $level;
    }

    /**
     * Obtener el nivel de salida de depuración.
     *
     * @return int
     */
    public function getDebugLevel()
    {
        return $this->do_debug;
    }

    /**
     * Establecer el tiempo de espera SMTP.
     *
     * @param int $timeout La duración del tiempo de espera en segundos
     */
    public function setTimeout($timeout = 0)
    {
        $this->Timeout = $timeout;
    }

    /**
     * Obtener el tiempo de espera SMTP.
     *
     * @return int
     */
    public function getTimeout()
    {
        return $this->Timeout;
    }

    /**
     * Reportar un número de error y cadena.
     *
     * @param int    $errno   El número de error devuelto por PHP
     * @param string $errmsg  El mensaje de error devuelto por PHP
     * @param string $errfile El archivo en el que ocurrió el error
     * @param int    $errline El número de línea en el que ocurrió el error
     */
    protected function errorHandler($errno, $errmsg, $errfile = '', $errline = 0)
    {
        $notice = 'Connection failed.';
        $this->setError(
            $notice,
            $errmsg,
            (string) $errno
        );
        $this->edebug(
            "$notice Error #$errno: $errmsg [$errfile line $errline]",
            self::DEBUG_CONNECTION
        );
    }

    /**
     * Extraer y devolver el ID de la última transacción SMTP basado en
     * una lista de patrones proporcionados en SMTP::$smtp_transaction_id_patterns.
     * Depende de que el host proporcione el ID en respuesta a un comando DATA.
     * Si aún no se ha recibido ninguna respuesta, devolverá null.
     * Si no se coincidió ningún patrón, devolverá false.
     *
     * @return bool|string|null
     */
    protected function recordLastTransactionID()
    {
        $reply = $this->getLastReply();

        if (empty($reply)) {
            $this->last_smtp_transaction_id = null;
        } else {
            $this->last_smtp_transaction_id = false;
            foreach ($this->smtp_transaction_id_patterns as $smtp_transaction_id_pattern) {
                $matches = [];
                if (preg_match($smtp_transaction_id_pattern, $reply, $matches)) {
                    $this->last_smtp_transaction_id = trim($matches[1]);
                    break;
                }
            }
        }

        return $this->last_smtp_transaction_id;
    }

    /**
     * Obtener el ID de cola/transacción de la última transacción SMTP
     * Si aún no se ha recibido ninguna respuesta, devolverá null.
     * Si no se coincidió ningún patrón, devolverá false.
     *
     * @return bool|string|null
     *
     * @see recordLastTransactionID()
     */
    public function getLastTransactionID()
    {
        return $this->last_smtp_transaction_id;
    }
}
