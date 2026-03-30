<?php
/**
 * Created by PhpStorm.
 * User: Lebedev Vitaly
 * Email: eslovo@gmail.com
 * WWW: netexe.com
 * Date: 8/26/14
 * Time: 2:59 PM
 */



class FILTER {

//@url docs on filter_input http://www.php.net//manual/en/function.filter-input.php

//@url click the "Types of Filters" link. http://www.php.net/manual/en/filter.filters.php


private $emailToValidate;

private $emptyEmailMsg;
private $notValidEmailMsg;

    //---------------------------------------------------------------------//
    /**
     * Constructor
     */

    function __construct(){

        $this->emptyEmailMsg ='Адрес эл.почты не получен';
        $this->notValidEmailMsg ='Эл.почта '.$this->emailToValidate.' не прошел верификацию';

    }


    //---------------------------------------------------------------------//
    /**
     * Destructor
     */

    function __destruct(){


    }


    //---------------------------------------------------------------------//
    /**
     * Call
     */

    function __call($name, $arguments){

        throw new ErrorException ('Call to Undefined Method/Class Function', 0, E_ERROR);
    }


    //---------------------------------------------------------------------//
    /**
     * Autoload
     *
     * @access public
     * @return requested parameter
     */

    public function __autoload($class){
        $className = strtolower(preg_replace('/([a-z])([A-Z])/', '$1/$2', $class));
        if (file_exists(NET_ROOT_PATH . '/' . NET_STATIC . '/lib/' . $className . '.model.php')) {
            require_once(NET_ROOT_PATH . '/' . NET_STATIC . '/lib/' . $className . '.model.php');
        }
    }


    //---------------------------------------------------------------------//
    /**
     * getting private data
     *
     * @access public
     * @return requested parameter
     */

    public function get($key){

        return $this->$key;

    }


    //---------------------------------------------------------------------//

    /**
     * @param $string
     * @param $option (post, get, cookie)
     *
     * @return string
     */

    public function validateEmail($email){
        //echo __METHOD__; die;
        $this->emailToValidate =$email;
        //echo $this->emailToValidate; die;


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

    //---------------------------------------------------------------------//

    /**
     * @param $string
     * @param $option (post, get, request, cookie)
     *
     * @return string
     */

    public function sanitizeEmail($stringName, $option=null){

    //echo __METHOD__; die;

    if($option =='POST'){

        $var = filter_input(INPUT_POST, $stringName, FILTER_SANITIZE_EMAIL);
    }
    if($option =='GET'){

        $var = filter_input(INPUT_GET, $stringName, FILTER_SANITIZE_EMAIL);
    }
    if($option =='COOKIE'){

        $var = filter_input(INPUT_COOKIE, $stringName, FILTER_SANITIZE_EMAIL);
    }

        $var = trim(strip_tags($var));

        return $var;

    }


    //---------------------------------------------------------------------//

    /**
     * @param $string
     * @param $option (post, get, request, cookie)
     *
     * @return string
     */

    public function sanitizePhone($stringName, $option=null){

    //echo __METHOD__; die;

    if($option =='POST'){

        $var = filter_input(INPUT_POST, $stringName, FILTER_SANITIZE_NUMBER_INT);
    }
    if($option =='GET'){

        $var = filter_input(INPUT_GET, $stringName, FILTER_SANITIZE_NUMBER_INT);
    }
    if($option =='COOKIE'){

        $var = filter_input(INPUT_COOKIE, $stringName, FILTER_SANITIZE_NUMBER_INT);
    }

        $var = trim(strip_tags($var));

        return $var;  // allowed: +798-98-887

    }


    //---------------------------------------------------------------------//

    /**
     * @param $string
     * @param $option (post, get, request, cookie)
     *
     * @return string
     */

    public function sanitizeString($stringName, $option=null){

    //echo __METHOD__; die;

    if($option =='POST'){

        $var = filter_input(INPUT_POST, $stringName, FILTER_SANITIZE_STRING);
    }
    if($option =='GET'){

        $var = filter_input(INPUT_GET, $stringName, FILTER_SANITIZE_STRING);
    }
    if($option =='COOKIE'){

        $var = filter_input(INPUT_COOKIE, $stringName, FILTER_SANITIZE_STRING);
    }

        $var = trim(strip_tags($var));

        return $var;

    }


    //---------------------------------------------------------------------//

    /**
     * @param $string
     * @param $option (post, get, request, cookie)
     *
     * @return string
     */

    public function sanitizeUrl($stringName, $option=null){

    //echo __METHOD__; die;

    if($option =='POST'){

        $var = filter_input(INPUT_POST, $stringName, FILTER_SANITIZE_URL);
    }
    if($option =='GET'){

        $var = filter_input(INPUT_GET, $stringName, FILTER_SANITIZE_URL);
    }
    if($option =='COOKIE'){

        $var = filter_input(INPUT_COOKIE, $stringName, FILTER_SANITIZE_URL);
    }

        $var = trim(strip_tags($var));

        return $var;

    }


    //---------------------------------------------------------------------//

    /**
     * @param $dirtyString
     */

    public function trasher($dirtyString){

     $knownTrash =array();

     $knownTrash[]='&lt;p&gt;&amp;lt;p&amp;gt;';
     $knownTrash[]='&amp;lt;/p&amp;gt;&lt;/p&gt;';
     $knownTrash[]='&amp;amp;quot;';
     $knownTrash[]='&lt;pgt;';
     $knownTrash[]='lt;pgt;';
     $knownTrash[]='&quot;';
     $knownTrash[]='quot;';
     $knownTrash[]='&amp;';
     $knownTrash[]='amp;';
     //$knownTrash[]='&lt;p&gt;&amp;lt;p&amp;gt;&amp;amp;lt;p&amp;amp;gt;';
     //$knownTrash[]='XXX';

        foreach($knownTrash as $trash){

            $cleanString =str_replace($trash, '',$dirtyString);

        }

        return $cleanString;

    }

    //---------------------------------------------------------------------//
    /**
     * Sample method
     */

    public function Sample($PK =null){
    //@TODO writeDateSessions

    echo __METHOD__; die;

    }

} // END OF SAMPLE CLASS
