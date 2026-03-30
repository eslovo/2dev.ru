<?php
/**
 * Created by JetBrains PhpStorm.
 * User: Lebedev Vitaly
 * Email: eslovo@gmail.com
 * WWW: netexe.com
 * Date: 20.12.11
 * Time: 13:42
 */



/**
 * @param $dateTimeUTC (e.g. 2015-05-12T15:21:24.637+03:00)
 * @return array
 */

function sharedDateTimeUTC($dateTimeUTC){

    $TimeUTC =explode('T', $dateTimeUTC);
    $DateISO =$TimeUTC[0];
    $TimeISO =$TimeUTC[1];
    $TimeISO =substr($TimeISO,0,5);
    $Time =explode(':', $TimeISO);
    $Hour =$Time[0];
    $Min =$Time[1];

    $dateStamp =strtotime($DateISO);
    $hourStamp =$Hour*60*60;
    $minStamp =$Min*60;

    $Stamp = $dateStamp+$hourStamp+$minStamp;

    $data =array(
        'inputDateUTC'=>$dateTimeUTC,
        'dateISO'=>$DateISO,
        'timeISO'=>$Hour.':'.$Min,
        'hour'=>$Hour,
        'min'=>$Min,
        'dateStamp'=>$dateStamp,
        'hourStamp'=>$hourStamp,
        'minStamp'=>$minStamp,
        'totalStamp'=>$Stamp
    );

    return $data;

}

/**
 * @param $startTimeStamp
 * @param $endTimeStamp
 * @return array
 */

function sharedTimeStampDiffFormat($startTimeStamp, $endTimeStamp)
{
$total_time = $endTimeStamp - $startTimeStamp;
$days       = floor($total_time /86400);
$hours      = floor($total_time /3600);
$minutes    = intval(($total_time/60) % 60);
$seconds    = intval($total_time % 60);
$results = array();

  if($days > 0) $results['days'] = $days;
  if($hours > 0) $results['hours'] = $hours;
  if($minutes > 0) $results['minutes'] = $minutes;
  if($seconds > 0) $results['seconds'] = $seconds;

return $results;
}



function sharedCreateToken($data){

include(NET_ROOT_PATH.'/'.NET_STATIC.'/lib/token/class.keygenerator.php'); //First include the class
$token = new KeyGenerator();
return $token->Generate($data);

}

function sharedRandomString($numLetters){

    $characters ='abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    //$length =strlen($characters);
    $length =50;

        $randstring = '';
        for ($i = 0; $i < $numLetters; $i++) {
            $rand =rand(0, $length);
            $randstring .= $characters[$rand];
        }
        return $randstring;
}

function sharedRandomStringDigit($numLetters){

    $characters ='abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    //$length =strlen($characters);
    $length =60;

        $randstring = '';
        for ($i = 0; $i < $numLetters; $i++) {
            $rand =rand(0, $length);
            $randstring .= $characters[$rand];
        }
        return $randstring;
}

function sharedHTTPLogToNoticeToken(){

    $characters ='0123456789';
    $length =strlen($characters)-1;

        $randstring = '';
        for ($i = 0; $i < 5; $i++) {
            if($i!=0){$randstring .= '-';}
            for ($b = 0; $b < 5; $b++) {

                $rand =rand(0, $length);
                $randstring .= $characters[$rand];
            }
        }
        return $randstring;
}

//http://www.linuxjournal.com/article/9585?page=0,2
/**
Validate an email address.
Provide email address (raw input)
Returns true if the email address has the email
address format and the domain exists.
*/
function sharedValidEmail($email)
{
   $isValid = true;
   $atIndex = strrpos($email, "@");
   if (is_bool($atIndex) && !$atIndex)
   {
      $isValid = false;
   }
   else
   {
      $domain = substr($email, $atIndex+1);
      $local = substr($email, 0, $atIndex);
      $localLen = strlen($local);
      $domainLen = strlen($domain);
      if ($localLen < 1 || $localLen > 64)
      {
         // local part length exceeded
         $isValid = false;
      }
      else if ($domainLen < 1 || $domainLen > 255)
      {
         // domain part length exceeded
         $isValid = false;
      }
      else if ($local[0] == '.' || $local[$localLen-1] == '.')
      {
         // local part starts or ends with '.'
         $isValid = false;
      }
      else if (preg_match('/\\.\\./', $local))
      {
         // local part has two consecutive dots
         $isValid = false;
      }
      else if (!preg_match('/^[A-Za-z0-9\\-\\.]+$/', $domain))
      {
         // character not valid in domain part
         $isValid = false;
      }
      else if (preg_match('/\\.\\./', $domain))
      {
         // domain part has two consecutive dots
         $isValid = false;
      }
      else if
(!preg_match('/^(\\\\.|[A-Za-z0-9!#%&`_=\\/$\'*+?^{}|~.-])+$/',
                 str_replace("\\\\","",$local)))
      {
         // character not valid in local part unless
         // local part is quoted
         if (!preg_match('/^"(\\\\"|[^"])+"$/',
             str_replace("\\\\","",$local)))
         {
            $isValid = false;
         }
      }
      if ($isValid && !(checkdnsrr($domain,"MX") || checkdnsrr($domain,"A")))
      {
         // domain not found in DNS
         $isValid = false;
      }
   }
   return $isValid;
}

//http://roshanbh.com.np/2007/12/getting-real-ip-address-in-php.html
/**
Validate an email address.
Provide email address (raw input)
Returns true if the email address has the email
address format and the domain exists.
*/

function sharedGetRealIpAddr()
{
    if (!empty($_SERVER['HTTP_CLIENT_IP']))   //check ip from share internet
    {
      $ip=$_SERVER['HTTP_CLIENT_IP'];
    }
    elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR']))   //to check ip is pass from proxy
    {
      $ip=$_SERVER['HTTP_X_FORWARDED_FOR'];
    }
    else
    {
      $ip=$_SERVER['REMOTE_ADDR'];
    }

    $ipS =explode(',', $ip);

    if(count($ipS) !=0){
        $ip =$ipS[0];
    }

    return $ip;


}

function sharedCurrentPageURL() {
 $pageURL = 'http';
 //if (@$_SERVER["HTTPS"] == "on") {$pageURL .= "s";}
 $pageURL .= "://";
 if ($_SERVER["SERVER_PORT"] != "80") {
  $pageURL .= $_SERVER["SERVER_NAME"].":".$_SERVER["SERVER_PORT"].$_SERVER["REQUEST_URI"];
 } else {
  $pageURL .= $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
 }
 return $pageURL;
}

function sharedRedirectHeader($url,$time=2,$msg){
    ?>

    <br/><br/><br/><br/>

    <div class="message"><?php echo $msg; ?></div>

    <br/><br/><br/><br/>

    <?php sleep($time); ?>
    <META HTTP-EQUIV="REFRESH" CONTENT="1;URL=<?php echo $url; ?>">

<?
}


function sharedParamMissingError($paramName){

   ?>
    <div style="border: 1px solid silver; margin: 10px 0; padding: 5px;background-color:white;text-align:left;">
        <img src="http://i2.biletsofit.ru/site/icons/greyset/exclamation.png" style="float:left;width:20px;">
        <div style="margin:2px 0 0 34px">
            <ul>
                <li style="list-style-type:none;">[#ERR] Обязательный параметр <?php echo $paramName; ?> отсутствует.</li>
            </ul>
        </div>
    </div>
   <?php

}

function sharedStopSignal(){

    $timeNow =date("Y-m-d G:i:s", time());

    $ipCurrent =sharedGetRealIpAddr();

    $pageCurrent =sharedCurrentPageURL();

    ?>
    <div style="border: 1px solid silver; margin: 10px 0; padding: 5px;background-color:white;text-align:left;">
            <img src="http://i2.biletsofit.ru/site/icons/greyset/exclamation.png" style="float:left;width:20px;">
            <div style="margin:2px 0 0 34px"">
                <ul>
                    <li style="list-style-type:none;">[TERMINATION SIGNAL] Получен сигнал на остановку обработчика.<br/><br/></li>
                    <li style="list-style-type:none;">Page: <?php echo $pageCurrent; ?></li>
                    <li style="list-style-type:none;">Time: <?php echo $timeNow; ?></li>
                    <li style="list-style-type:none;">IP: <?php echo $ipCurrent; ?></li>
                </ul>
            </div>
        </div>
    <?php

    die();

}

function xml_escape_data($string){

    $string =str_replace('&', '&amp;', $string);
    $string =str_replace('<', '&lt;', $string);
    $string =str_replace('>', '&gt;', $string);
    $string =str_replace('\'', '&apos;', $string);
    $string =str_replace('"', '&quot;', $string);
   return $string;

}

function xml_clean_data($string){

        $string =str_replace('«', '', $string);
        $string =str_replace('»', '', $string);
        $string =str_replace('quot;', '', $string);
        $string =str_replace('&', '', $string);
        $string =str_replace('<', '', $string);
        $string =str_replace('>', '', $string);
        $string =str_replace('\'', '', $string);
        $string =str_replace('"', '', $string);
        $string =str_replace("'", '', $string);
        $string =str_replace(" ", '-', $string);
        $string =str_replace(',', '', $string);
        $string =str_replace('.', '', $string);
        $string =str_replace('!', '', $string);
        $string =str_replace('?', '', $string);
        $string =str_replace(':', '', $string);
        $string =str_replace(';', '', $string);
        $string =str_replace('@', '', $string);
        $string =str_replace('#', '', $string);
        $string =str_replace('$', '', $string);
        $string =str_replace('%', '', $string);
        $string =str_replace('^', '', $string);
        $string =str_replace('&', '', $string);
        $string =str_replace('*', '', $string);
   return $string;

}

function sharedCreateTrans($title){

     $trans = array("а"=>"a", "б"=>"b", "в"=>"v", "г"=>"g", "д"=>"d", "е"=>"e",
    "ё"=>"jo", "ж"=>"zh", "з"=>"z", "и"=>"i", "й"=>"i", "к"=>"k", "л"=>"l",
    "м"=>"m", "н"=>"n", "о"=>"o", "п"=>"p", "р"=>"r", "с"=>"s", "т"=>"t", "у"=>"u",
    "ф"=>"f", "х"=>"kh", "ц"=>"c", "ч"=>"ch", "ш"=>"sh", "щ"=>"shh", "ы"=>"y",
     "ь"=>"", "ъ"=>"'",
    "э"=>"eh", "ю"=>"yu", "я"=>"ya", "А"=>"A", "Б"=>"B", "В"=>"V", "Г"=>"G",
    "Д"=>"D", "Е"=>"E", "Ё"=>"JO", "Ж"=>"ZH", "З"=>"Z", "И"=>"i", "Й"=>"Iy",
    "К"=>"K", "Л"=>"L", "М"=>"M", "Н"=>"N", "О"=>"O", "П"=>"P", "Р"=>"R", "С"=>"S",
    "Т"=>"T", "У"=>"U", "Ф"=>"F", "Х"=>"Kh", "Ц"=>"C", "Ч"=>"Ch", "Ш"=>"Sh",
    "Щ"=>"Sch", "Ы"=>"Y", "Ь"=>"", "Ъ"=>"'", "Э"=>"E", "Ю"=>"Yu", "Я"=>"Ya", " "=>"_");

    $alias = strip_tags(strtr($title,$trans));
    $alias = preg_replace('/&.+?;/', '', $alias);
    //$alias = preg_replace("/[^a-zA-Z0-9-]/","",$alias);
    $alias = preg_replace('/([-]){2,}/', '\1',$alias);
    $alias = trim($alias, '-');

    $alias =str_replace('&', '', $alias);
    $alias =str_replace('<', '', $alias);
    $alias =str_replace('>', '', $alias);
    $alias =str_replace('\'', '', $alias);
    $alias =str_replace('"', '', $alias);

    $alias =str_replace('&amp;', '', $alias);
    $alias =str_replace('&lt;', '', $alias);
    $alias =str_replace('&gt;', '', $alias);
    $alias =str_replace('&apos;', '', $alias);
    $alias =str_replace('&apos;', '', $alias);
    $alias =str_replace('&quot;', '', $alias);
    $alias =str_replace('quot;', '', $alias);

    return $alias;

    }

// Unlike above function this switches 'space' for '-' - see last entry: " "=>"_"

function sharedCreateTransURL($title){

     $trans = array("а"=>"a", "б"=>"b", "в"=>"v", "г"=>"g", "д"=>"d", "е"=>"e",
    "ё"=>"jo", "ж"=>"zh", "з"=>"z", "и"=>"i", "й"=>"i", "к"=>"k", "л"=>"l",
    "м"=>"m", "н"=>"n", "о"=>"o", "п"=>"p", "р"=>"r", "с"=>"s", "т"=>"t", "у"=>"u",
    "ф"=>"f", "х"=>"kh", "ц"=>"c", "ч"=>"ch", "ш"=>"sh", "щ"=>"shh", "ы"=>"y",
    "ь"=>"", "ъ"=>"'", "э"=>"eh", "ю"=>"yu", "я"=>"ya",
    "А"=>"A", "Б"=>"B", "В"=>"V", "Г"=>"G",
    "Д"=>"D", "Е"=>"E", "Ё"=>"JO", "Ж"=>"ZH", "З"=>"Z", "И"=>"i", "Й"=>"Iy",
    "К"=>"K", "Л"=>"L", "М"=>"M", "Н"=>"N", "О"=>"O", "П"=>"P", "Р"=>"R", "С"=>"S",
    "Т"=>"T", "У"=>"U", "Ф"=>"F", "Х"=>"Kh", "Ц"=>"C", "Ч"=>"Ch", "Ш"=>"Sh",
    "Щ"=>"Sch", "Ы"=>"Y", "Ь"=>"", "Ъ"=>"'", "Э"=>"E", "Ю"=>"Yu", "Я"=>"Ya", " "=>"_");

    $alias = strip_tags(strtr($title,$trans));
    $alias = preg_replace('/&.+?;/', '', $alias);
    //$alias = preg_replace("/[^a-zA-Z0-9-]/","",$alias);
    $alias = preg_replace('/([-]){2,}/', '\1',$alias);
    $alias = trim($alias, '-');

    return $alias;

    }

/*
 * CONVERTION BETWEEN HTMLNUMERIC (e.g.&#1040;) and UTF8 LETTERS
 *
 * Table is taken from http://www.utf8-chartable.de:
 * @link: http://www.utf8-chartable.de/unicode-utf8-table.pl?start=1024&number=128&names=-&utf8=-&unicodeinhtml=dec&view=3
 *
 * @param str string - string to convert
 * @param option string - 'makeAlfa' or 'makeNumeric' - type of convertion
 *
 */

function sharedTransUTF8andHTMLNumeric($str, $option, $variant=1){

    $trans =$str;

    if($variant ==2){ $str =str_replace('&amp;','&', $str); }

    $decodedStr ='';
    $encodedStr ='';

    $htmlNumCode4UTF8 =array();
    $htmlNumCode4UTF8['"'] ='&quot;';
    $htmlNumCode4UTF8['А'] ='&#1040;';
    $htmlNumCode4UTF8['Б'] ='&#1041;';
    $htmlNumCode4UTF8['В'] ='&#1042;';
    $htmlNumCode4UTF8['Г'] ='&#1043;';
    $htmlNumCode4UTF8['Д'] ='&#1044;';
    $htmlNumCode4UTF8['Е'] ='&#1045;';
    $htmlNumCode4UTF8['Ж'] ='&#1046;';
    $htmlNumCode4UTF8['З'] ='&#1047;';
    $htmlNumCode4UTF8['И'] ='&#1048;';
    $htmlNumCode4UTF8['Й'] ='&#1049;';
    $htmlNumCode4UTF8['К'] ='&#1050;';
    $htmlNumCode4UTF8['Л'] ='&#1051;';
    $htmlNumCode4UTF8['М'] ='&#1052;';
    $htmlNumCode4UTF8['Н'] ='&#1053;';
    $htmlNumCode4UTF8['О'] ='&#1054;';
    $htmlNumCode4UTF8['П'] ='&#1055;';
    $htmlNumCode4UTF8['Р'] ='&#1056;';
    $htmlNumCode4UTF8['С'] ='&#1057;';
    $htmlNumCode4UTF8['Т'] ='&#1058;';
    $htmlNumCode4UTF8['У'] ='&#1059;';
    $htmlNumCode4UTF8['Ф'] ='&#1060;';
    $htmlNumCode4UTF8['Х'] ='&#1061;';
    $htmlNumCode4UTF8['Ц'] ='&#1062;';
    $htmlNumCode4UTF8['Ч'] ='&#1063;';
    $htmlNumCode4UTF8['Ш'] ='&#1064;';
    $htmlNumCode4UTF8['Щ'] ='&#1065;';
    $htmlNumCode4UTF8['Ъ'] ='&#1066;';
    $htmlNumCode4UTF8['Ы'] ='&#1067;';
    $htmlNumCode4UTF8['Ь'] ='&#1068;';
    $htmlNumCode4UTF8['Э'] ='&#1069;';
    $htmlNumCode4UTF8['Ю'] ='&#1070;';
    $htmlNumCode4UTF8['Я'] ='&#1071;';
    $htmlNumCode4UTF8['а'] ='&#1072;';
    $htmlNumCode4UTF8['б'] ='&#1073;';
    $htmlNumCode4UTF8['в'] ='&#1074;';
    $htmlNumCode4UTF8['г'] ='&#1075;';
    $htmlNumCode4UTF8['д'] ='&#1076;';
    $htmlNumCode4UTF8['е'] ='&#1077;';
    $htmlNumCode4UTF8['ж'] ='&#1078;';
    $htmlNumCode4UTF8['з'] ='&#1079;';
    $htmlNumCode4UTF8['и'] ='&#1080;';
    $htmlNumCode4UTF8['й'] ='&#1081;';
    $htmlNumCode4UTF8['к'] ='&#1082;';
    $htmlNumCode4UTF8['л'] ='&#1083;';
    $htmlNumCode4UTF8['м'] ='&#1084;';
    $htmlNumCode4UTF8['н'] ='&#1085;';
    $htmlNumCode4UTF8['о'] ='&#1086;';
    $htmlNumCode4UTF8['п'] ='&#1087;';
    $htmlNumCode4UTF8['р'] ='&#1088;';
    $htmlNumCode4UTF8['с'] ='&#1089;';
    $htmlNumCode4UTF8['т'] ='&#1090;';
    $htmlNumCode4UTF8['у'] ='&#1091;';
    $htmlNumCode4UTF8['ф'] ='&#1092;';
    $htmlNumCode4UTF8['х'] ='&#1093;';
    $htmlNumCode4UTF8['ц'] ='&#1094;';
    $htmlNumCode4UTF8['ч'] ='&#1095;';
    $htmlNumCode4UTF8['ш'] ='&#1096;';
    $htmlNumCode4UTF8['щ'] ='&#1097;';
    $htmlNumCode4UTF8['ъ'] ='&#1098;';
    $htmlNumCode4UTF8['ы'] ='&#1099;';
    $htmlNumCode4UTF8['ь'] ='&#1100;';
    $htmlNumCode4UTF8['э'] ='&#1101;';
    $htmlNumCode4UTF8['ю'] ='&#1102;';
    $htmlNumCode4UTF8['я'] ='&#1103;';

    // Converting Numeric HTML ($val) to Letters ($key)

    if($option =='makeAlfa'){
        $NumArr =explode(';', $str);
        foreach($NumArr as $char){
            $charToConvert =strstr($char,'&');
            $otherChar =str_replace($charToConvert,'',$char);
            $decodedStr.=$otherChar;
            foreach ($htmlNumCode4UTF8 as $key=>$val){
               if($charToConvert.';' ==$val){
                   $decodedStr .=$key;
                   break;
               }
            }
        }
    $trans =  $decodedStr;
    }


    // Converting Letters ($key) to Numeric HTML ($val)

    if($option =='makeNumeric'){
        foreach ($htmlNumCode4UTF8 as $key=>$val){
                if($char ==$key){ $trans =$val; }
            }
    $trans =  $encodedStr;
    }

    return $trans;
}



function sharedZnakZodiakaRU($data){
$day = str_replace("-","",substr($data,5));
$zodiak = array('ot' => array('0120','0219','0321','0421','0521','0622','0723','0823','0923','1024','1123','1222','0101'),
                'do' => array('0218','0320','0420','0520','0621','0722','0822','0922','1023','1122','1221','1231','0119'),
                'zn' => array('Водолей','Рыбы','Овен','Телец','Близнец','Рак','Лев','Дева','Весы','Скорпион','Стрелец','Козерог','Козерог'));
$i = 0;
while (empty($znak) && ($i < 13)){
    $znak = (($zodiak['ot'][$i] <= $day) && ($zodiak['do'][$i] >= $day)) ? $zodiak['zn'][$i] : null;
    ++$i;
}
return $znak;
}

function sharedAge($date){
    //birthDate in yyyy-mm-dd format
    $birthDate = explode("-", $date);
    $age = (date("md", date("U", mktime(0, 0, 0, $birthDate[1], $birthDate[2], $birthDate[0]))) > date("md") ? ((date("Y")-$birthDate[0])-1):(date("Y")-$birthDate[0]));

    return $age;
}



function sharedFileWeightKb($url){
$fsize=0;
$fh = fopen($url, "r");
while(($str = fread($fh, 1024)) != null) $fsize += strlen($str);				
return intval($fsize/1024);	
	
}



function sharedWeekRuFull($num){
 $weekRuFull =array(1=>'Понедельник', 'Вторник', 'Среда', 'Четверг', 'Пятница', 'Суббота', 'Воскресенье');
 return $weekRuFull[$num];
}
function sharedWeekRuShort($num){
 $weekRuShort =array(1=>'Пн', 'Вт', 'Ср', 'Чт', 'Пт', 'Сб', 'Вс');
 return $weekRuShort[$num];
}

function sharedWeekEnFull($num){
 $weekEnFull =array(1=>'Monday', 'Tuesday', 'Wednsday', 'Thursday', 'Friday', 'Saturday', 'Sunday');
 return $weekEnFull[$num];
}
function sharedWeekEnShort($num){
 $weekEnShort =array(1=>'Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa', 'Su');
 return $weekEnShort[$num];
}


/*
 * This function uploads file by URL, using cURL
 * @link: http://codestips.com/php-save-image-from-url/
 *
 * @param url string
 * @param interface string
 * @return result
 */

function sharedGetImageFromUrl($url, $interface)

{

$ch = curl_init();

curl_setopt($ch, CURLOPT_POST, 0);

curl_setopt($ch,CURLOPT_URL,$url);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

curl_setopt($ch, CURLOPT_INTERFACE, $interface);

$result=curl_exec($ch);

curl_close($ch);

return $result;

}


/* Sorts by letter db data
 * 
 * @param db - db connector
 * @param tbl - db tbl name
 * @param idName - primary key, or any other field to be sorted against
 * @param $fieldName - field to search 'letter' in - target field
 */

function sharedListSortByLetter($db, $tbl,$idName,$fieldName){

$alphabet = array("А","Б","В","Г","Д","Е","Ж","З","И","Й","К","Л","М","Н","О","П","Р","С","Т","У","Ф","Х","Ц","Ч","Ш","Щ","Ъ","Ы","Ь","Э","Ю","Я", "А", "B", "C", "D", "E", "F", "G", "H", "I", "J", "K", "L", "M", "N", "O", "P", "Q", "R", "S", "T", "U", "V", "W", "X", "Y", "Z");

$digits = array("1","2","3","4","5","6","7","8","9","0");

$allSortedData=array();

    foreach ($alphabet as $letter){

     try {

            $sql ="SELECT * FROM `".$tbl."` WHERE ".$fieldName." LIKE '".$letter."%' ORDER BY ".$idName." ASC";

            $stmt = $db ->prepare($sql);
            $stmt->execute();

            $tempdata=array();

            while($row = $stmt->fetch(PDO::FETCH_ASSOC)){

            $tempdata[]=$row[$idName];

            }

            $allSortedData[$letter]=$tempdata;

        } catch(PDOExcetion $e){
            echo $db -> errorCode(); print_r($db -> errorInfo()); // for PDO::ATTR_ERRMODE, PDO::ERRMODE_WARNING
        }

    }


    return $allSortedData;
}


function sharedCutSringOnWord($string,$length){

mb_internal_encoding("UTF-8");
$string = mb_substr($string, 0, $length+1);
$pos = mb_strrpos($string, ' ');
$string = mb_substr($string, 0, $pos);
return $string;
}


function sharedGetBrowser()
{
    $u_agent = $_SERVER['HTTP_USER_AGENT'];
    $bname = 'Unknown';
    $platform = 'Unknown';
    $version= "";

    //First get the platform?
    if (preg_match('/linux/i', $u_agent)) {
        $platform = 'linux';
    }
    elseif (preg_match('/macintosh|mac os x/i', $u_agent)) {
        $platform = 'mac';
    }
    elseif (preg_match('/windows|win32/i', $u_agent)) {
        $platform = 'windows';
    }

    // Next get the name of the useragent yes seperately and for good reason
    if(preg_match('/MSIE/i',$u_agent) && !preg_match('/Opera/i',$u_agent))
    {
        $bname = 'Internet Explorer';
        $ub = "MSIE";
    }
    elseif(preg_match('/Firefox/i',$u_agent))
    {
        $bname = 'Mozilla Firefox';
        $ub = "Firefox";
    }
    elseif(preg_match('/Chrome/i',$u_agent))
    {
        $bname = 'Google Chrome';
        $ub = "Chrome";
    }
    elseif(preg_match('/Safari/i',$u_agent))
    {
        $bname = 'Apple Safari';
        $ub = "Safari";
    }
    elseif(preg_match('/Opera/i',$u_agent))
    {
        $bname = 'Opera';
        $ub = "Opera";
    }
    elseif(preg_match('/Netscape/i',$u_agent))
    {
        $bname = 'Netscape';
        $ub = "Netscape";
    }

    // finally get the correct version number
    $known = array('Version', $ub, 'other');
    $pattern = '#(?<browser>' . join('|', $known) .
    ')[/ ]+(?<version>[0-9.|a-zA-Z.]*)#';
    if (!preg_match_all($pattern, $u_agent, $matches)) {
        // we have no matching number just continue
    }

    // see how many we have
    $i = count($matches['browser']);
    if ($i != 1) {
        //we will have two since we are not using 'other' argument yet
        //see if version is before or after the name
        if (strripos($u_agent,"Version") < strripos($u_agent,$ub)){
            $version= $matches['version'][0];
        }
        else {
            $version= $matches['version'][1];
        }
    }
    else {
        $version= $matches['version'][0];
    }

    // check if we have a number
    if ($version==null || $version=="") {$version="?";}

    return array(
        'userAgent' => $u_agent,
        'name'      => $bname,
        'version'   => $version,
        'platform'  => $platform,
        'pattern'    => $pattern
    );
}


function sharedHtmlWaitBlock($I2URL){

    ?>

    <br/><br/><br/><br/>
    <br/><br/><br/><br/>

    <div style="width:100%;text-align:center;">
        <img src="<?php echo $I2URL; ?>/site/preloaders/preloader_circles.gif" />
        <br/>
        <p><small>&nbsp;&nbsp;&nbsp;&nbsp;секундочку ... </small></p>
    </div>

    <?php

}


function sharedBreadCrumbs($type, $city, $activePage){

    $crumbsTitles['gastrol'] ='гастроли';
    $crumbsTitles['fest'] ='фестивали';

    $output='';

        $output .='<style>';
        $output .='.breadcrumbs {text-transform:uppercase;font-size:10px;margin-bottom:10px;}';
        $output .='</style>';
        $output .='<div class="breadcrumbs">';
        $output .='<a href="'.NET_URL.'">главная</a> / <a href="'.NET_URL.'/'.$city.'/'.$type.'/list/all">'.$crumbsTitles[$type].'</a> / '.$activePage;
        $output .='</div>';


    return $output;

}