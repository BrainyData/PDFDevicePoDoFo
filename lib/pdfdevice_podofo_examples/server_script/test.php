<?php 


//------------ script for testing acro form submissions -------------


$all_gets = "";
foreach($_GET as $key => $value){
	$all_gets .= $key . ":" . $value . "\r\n";
}
$all_posts = "";
$post_count = 0;
foreach($_POST as $key => $value){
	$all_posts .= $key . ":" . $value . " (" . $post_count . ")" . "\r\n";
	$post_count++;
	$value = "";
}

if (!empty($_POST['fldEmail']))
{
	$subject = "Test Request at " . date("Y-m-d H:i:s");
	$message = "ALL GETS --- \r\n" . $all_gets . "\r\nALL POSTS --- \r\n" . $all_posts;
	$mailto = $_POST['fldEmail'];//"mike.clacton@gmail.com";//"michael@brainydata.co.uk";
	$mailfrom = "Brainy Data Beta<beta@brainydata.co.uk>";
	mail_no_attachment($mailto,$mailfrom,$mailfrom,$subject,$message);
}

if ($_SERVER['HTTP_USER_AGENT'] == 'AcroForms') {
    header('Content-Type: application/vnd.fdf');
    if (empty($_POST['fldEmail']))
      echo "%FDF-1.2\r\n" .
         "1 0 obj<< /FDF << /Status (missing email) >>      >>endobj\r\n" .
         "trailer\r\n" .
         "<< /Root 1 0 R >>%%EOF";
    else
      echo "%FDF-1.2\r\n" .
         "1 0 obj<< /FDF << /Status (Thank you. Receieved at " . date("Y-m-d H:i:s") .") >>      >>endobj\r\n" .
         "trailer\r\n" .
         "<< /Root 1 0 R >>%%EOF";
}
else
	header('Location: https://www.brainydata.com');


function mail_no_attachment($mailto, $mailfrom, $mailreplyto, $subject, $message)
{
	$header = "From: ".$mailfrom."\r\n";
	$header .= "Reply-To: ".$mailreplyto."\r\n";
	$header .= "X-Mailer: PHP/".phpversion();
	if ( mail( $mailto, $subject, $message, $header ) )
	{
		return true;
	} 
	else 
	{
		return false;
	}
}



?>
