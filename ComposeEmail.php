<?
	include_once ("./Common.php");

	$ARGS = $_GET["ARGS"];
	$ArgList = split(":",$ARGS);
	$Msgs = $ArgList[0];
	$UNAME = $ArgList[1];
	$FromNumber = preg_replace("/XX/i"," ",$UNAME);

        $DB = DBConnect("asterisk");
        $QString = "select callerid from nss_conf where name='$FromNumber'";
        $Query = mysqli_query($DB,$QString);
	$QRow = mysqli_fetch_array($Query);
	$FullName = preg_replace("/\"/i","",$QRow["callerid"]);
	$ArgList = split("<",$FullName);
	$FullName = trim($ArgList[0]);
        DBDisconnect($DB);

	$FromName = $FullName . " ($FromNumber)";
	$FromNameARG = preg_replace("/ /i","XX",$FromName);
	$ARGS .= ":$FromNameARG";

	print "<head>\n";
	print " <script language=javascript src=javascripts.js></script>\n";
	print " <link href=email.css rel=stylesheet>\n";
	print "</head>\n";
	print "<html>\n";
	print "	<title>Compose E-Mail Window</title>\n";
	print "	<form action=ComposeCGI.php?ARGS=$ARGS method=post name=fmCompose onSubmit=\"return ValidateEmail()\">\n";
	print "  <table>\n";
	print "   <tr bgcolor=lightsteelblue>\n";
	print "    <td align=center colspan=2 class=textTitle>E-Mail Message Editor</td>\n";
	print "   </tr>\n";
	print "   <tr>\n";
	print "    <td colspan=2><hr width=95%></td>\n";
	print "   </tr>\n";
	print "   <tr>\n";
	print "    <td class=textSubHeaderDark>Attached Msgs: </td>\n";
	print "    <td>$Msgs</td>\n";
	print "   </tr>\n";
	print "   <tr>\n";
	print "    <td class=textSubHeaderDark>Subject: </td>\n";
	print "    <td>Forwarded Voicemail From $FromName</td>\n";
	print "   </tr>\n";
	print "   <tr>\n";
	print "    <td class=textSubHeaderDark>To: </td>\n";
	print "    <td class=Text><input class=BorderBlue type=text id=idEmail\n";
	print "     name=vEmail maxlength=100 size=30></td>\n";
	print "   </tr>\n";
	print "   <tr>\n";
	print "    <td class=textSubHeaderDark>Message: </td>\n";
	print "    <td><textarea name=vMsgTxt cols=50 rows=6></textarea></td>\n";
	print "   </tr>\n";
	print "  </table>\n";
	print "  <br>\n";
	print "  <table border=0 align=left>\n";
	print "   <tr>\n";
/*	print "    <td width=40><input title=\"Forward Voicemail\" type=image src=images/mailfwd.png name=vVMfwd></td>\n";*/
	print "    <td><input type=submit id=idSubmit name=vSubmit value=Submit></td>\n";
	print "   </tr>\n";
	print "  </table>\n";
	print "	</form>\n";
	print " <script>fmCompose.vEmail.select()</script>\n";
	print " <script>fmCompose.vEmail.focus()</script>\n";
	print "</html>\n";
?>
