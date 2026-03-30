<?php
/**
 * Created by Lebedev Vitaly
 * Email: eslovo@gmail.com
 * Date: 01-Dec-16 4:52 PM
 */

define( '_2DEV_CHECKER', true);
//require_once $_SERVER["DOCUMENT_ROOT"].'/../config/config.php';

/**
 *  Default file to open
 */
$routeFile ='';

/**
 *  1. Defines Dev of Product environment
 *  2. Dtores constants and vars
 */
require_once dirname(__FILE__).'/app.config.php';

/**
 *  Pages content data (title, description, keywords, h1)
 *  SiteMap data
 */
require_once dirname(__FILE__).'/app.content.php';

/**
 *  Global contacts
 */
require_once dirname(__FILE__).'/app.contacts.php';

/**
 *  Portfolio data
 */
require_once dirname(__FILE__).'/app.content.work.php';

/**
 *  Routing
 */
require_once dirname(__FILE__).'/app.router.php';




// Если мы знаем, что в сессии не надо ничего изменять,
// мы можем просто прочитать ее переменные и сразу закрыть,
// чтобы не блокировать файл сессии, который может понадобиться другим сессиям
session_start([
    'cookie_lifetime' => 86400,
    'read_and_close'  => true,
]);


if(empty($routeFile)){
    require_once dirname(__FILE__) .'/views/data.404.php';
} else {
    require_once $routeFile;
}
