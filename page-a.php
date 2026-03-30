<?php
/**
 * Created by Lebedev Vitaly
 * Email: eslovo@gmail.com
 * Date: 01-Dec-16 5:01 PM
 */
$pageTitle =SITE_NAME;
if(isset($pagesData[$op]['title'])){ $pageTitle =$pagesData[$op]['title']; }

$servername = "localhost";
$username   = "2d-caller-usr";
$password   = "43M%Y7&SaRy";
$dbname     = "2d_caller";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}



try
{
    $stmt = $conn->prepare("SELECT id, firstname, lastname FROM MyGuests");
    $stmt->execute();

    $result = $stmt->setFetchMode(PDO::FETCH_ASSOC);
    foreach($result as $data){
        print_r($data);
    }
}
catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

$conn = null;

die;
?>
<!DOCTYPE html>
<html lang="ru">
<head>

    <meta charset="utf-8">
	<title><?php if($ZONE =='dev'){ echo '(DEV) ';}; echo $pageTitle; ?></title>

	    <?php //include_once 'inc.a.meta.php'; ?>
	    <?php //include_once 'inc.a.css.header.php'; ?>
	    <?php //include_once 'inc.a.js.header.php'; ?>
        <?php //include_once 'inc.a.srv.ya.metrica.php'; ?>
        <?php //include_once 'inc.a.srv.redconnect.php'; ?>

    <style>

        body {
            text-align:center;
            font-size: 3em;
        }
        table.center {
            margin-left:auto;
            margin-right:auto;
        }
        td {
            border: 3px solid #666666;
            padding: 10px;
        }
        td a {text-decoration: none;}


    </style>

</head>

<!-- win chrome webkit ch54 projekte -->
<!-- win chrome webkit ch54 project -->
<!-- win chrome webkit ch54 agentur -->
<!-- win chrome webkit ch54 jobs -->

<body id="top" class="">

<?php
if(@$route[0] =='tpl') {
    $demoReturnUrl ='/templates/'.$route[1].'/';
}
if(@$route[0] =='work') {
    $demoReturnUrl ='/work/info/';
}

$targetData =[];
$targetData[] =[
        'phone'=>9778119170,
        'company'=>'ООО Рога и Копыта',
        'name'=>'Паша Кукуня'
];
$targetData[] =[
        'phone'=>9500451222,
        'company'=>'ООО Интер Дур',
        'name'=>'Ольга Ивановна'
];

?>
<table class="center">
    <?php

    foreach ($targetData as $k=>$val){

        $arr = str_split($val['phone']);
        $phoneLink ='+7'.$val['phone'];
        $phoneView ='+7 ('.$arr[0].$arr[1].$arr[2].') '.$arr[3].$arr[4].$arr[5].'-'.$arr[6].$arr[7].$arr[8].$arr[9];

        ?>
        <tr>
            <td><?php echo $k+1; ?></td>
            <td><a href="tel:<?php echo $phoneLink; ?>"><?php echo $phoneView; ?></a></td>
            <td><?php echo $val['company']; ?></td>
        </tr>
        <?php
    }

    ?>

</table>

</body>
</html>

