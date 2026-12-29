<?
$Body = $_POST["vMsgTxt"];
$Address = $_POST["vEmail"];
$ARGS = $_GET["ARGS"];
$ArgList = split(":",$ARGS);
$Msgs = $ArgList[0];
$MsgList = split("\,", $Msgs);
$EXT = $ArgList[1];
$Dir = $ArgList[2];
$FromName = preg_replace("/XX/i"," ",$ArgList[3]);
$From = "phone.system@hudsonalpha.org";
/*	$From = preg_replace("/XX/i",".",$UNAME);
	$From .= "@hudsonalpha.org";*/

$Address = preg_replace("/;/i",",",$Address);
$Subject = "Forwarded Voicemail From Extension: $FromName";
		
$time = md5(time());
$mail_boundary = "x{$time}x";
		
/*	$message = "From: {$FromName} <{$From}>\r\n";*/
$message = "From: {$From} <{$From}>\r\n";
$message .= "Reply-to: {$From}\r\n";	
$message .= "MIME-Version: 1.0\r\n";
$message .= "Content-type: multipart/mixed; boundary=\"{$mail_boundary}\"\r\n";
$message .= "This is a multi-part message in MIME format.\r\n\r\n";
$message .= "--{$mail_boundary}\r\n";
$message .= "Content-type: text/plain; charset=\"iso-8859-1\"\r\n";
$message .= "Content-Transfer-Encoding:7bit\r\n\r\n";
$message .= "$Body\r\n";

$MsgNumStr = "";
foreach ($MsgList as $MsgNum) {
	$File = sprintf("msg%04d.wav", $MsgNum);
	$FullFile = $Dir."/".$File;
	$fp = fopen($FullFile,"rb");
	$size = filesize($FullFile);
	$fileData = fread($fp,$size);
	fclose($fp);
				
	$file = base64_encode($fileData);
	$file = chunk_split($file);
				
	$message .= "--{$mail_boundary}\r\n";
	$message .= "Content-type: audio/x-WAV; name=\"{$File}\"\r\n";
	$message .= "Content-Transfer-Encoding:base64\r\n";
	$message .= "Content-Disposition: attachment; filename=\"{$File}\"\r\n\r\n";
	$message .= $file."\r\n\r\n";
}
$message .= "--{$mail_boundary}--\r\n";
		
$send = mail($Address,$Subject,"",$message);

print "<script>parent.close()</script>\n";
?>
