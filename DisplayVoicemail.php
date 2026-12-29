<?
include_once ("./Common.php");

function DisplayVoicemailPage () {

	session_start();
	$USER = $_SESSION['USERNAME'];

	NoCache();
	print "<head>\n";
        print " <META HTTP-EQUIV=\"Pragma\" CONTENT=\"no-cache\">\n";
        print " <META HTTP-EQUIV=\"Expires\" CONTENT=\"-1\">\n";
	print " <link href=main.css rel=stylesheet>\n";
	print " <script type=text/javascript src=javascripts.js></script>\n";
	print "</head>\n";

	print "<body leftmargin=0 topmargin=0 marginwidth=0 marginheight=0 bgcolor=#a9a9a9 onLoad=SetResizeFunction() onResize=SetResizeFunction()>\n";
	print " <form action=VoicemailCGI.php method=post name=fmTitle>\n";
	print "  <table width=100% cellspacing=0 cellpadding=0>\n";
	print "   <tr>\n";
	print "    <td>\n";
	DisplayHeader("Voicemail");
	print "    </td>\n";
	print "   </tr>\n";
	print "   <tr>\n";
	print "    <td>\n";
	print "     <table width=100% cellspacing=0 cellpadding=0>\n";
	print "      <tr>\n";
	print "       <td width=20% valign=top>\n";
	DisplayActionVoicemail();
	print "       </td>\n";
	print "       <td valign=top>\n";
	DisplayBodyVoicemail();
	print "       </td>\n";
	print "      </tr>\n";
	print "     </table>\n";
	print "    </td>\n";
	print "   </tr>\n";
	print "  </table>\n";
	print "  <input type=hidden name=vAction value=>\n";
	print "  <input type=hidden name=vWinHeight value=>\n";
	print " </form>\n";
	print "</body>\n";

}

function DisplayActionVoicemail() {
	$Mboxes = GetMboxes("default");

	print "        <input type=hidden name=vForm value=Voicemail>\n";
	print "        <table align=left bgcolor=#f5f5f5 width=100% cellpadding=1 cellspacing=0 border=0>\n";
	print "         <tr>\n";
	print "          <td valign=top rowspan=2 width=100% style=\"padding: 5px; border-right: #aaaaaa 1px solid;\" bgcolor=#f5f5f5>\n";
	print "           <table cellpadding=3 cellspacing=0 border=0 width=100%>\n";
	print "            <tr>\n";
	print "             <td class=textMenuHeader>Actions</td>\n";
	print "            </tr>\n";
	print "            <tr>\n";
	print "             <td class=textMenuItem background=images/menu_line.gif>\n";
	print "              <a id=idDelete href=javascript:SubmitAction('Delete')>Delete</a>\n";
	print "             </td>\n";
	print "            </tr>\n";
	print "            <tr>\n";
	print "             <td class=textMenuItem background=images/menu_line.gif>\n";
	print "              <a id=idEmail href=javascript:SubmitAction('EMail')>Email</a>\n";
/*	print "              Email\n";*/
	print "             </td>\n";
	print "            </tr>\n";
	print "            <tr>\n";
	print "             <td class=textMenuItem background=images/menu_line.gif>\n";
	print "              <a id=idForward href=javascript:SubmitAction('VMail')>Forward</a>\n";
	print "              <select id=idFwdMbox class=textTiny name=vFwdMbox size=1 style=\"width: 125px\">\n";
	print "               <option selected></option>\n";
	foreach ($Mboxes as $Mbox => $Name) {
		print "               <option value=$Mbox>$Name <$Mbox></option>\n";
	}
	print "              </select>\n";
	print "             </td>\n";
	print "            </tr>\n";
	print "            <tr>\n";
	print "             <td class=textMenuItem background=images/menu_line.gif>\n";
	print "              <a id=idMove href=javascript:SubmitAction()>Change folder:</a>\n";
	print "              <select name=vActiveFolder size=1 onChange=javascript:SubmitAction()>\n";
	if ($_POST['vActiveFolder'] == "INBOX" || $_POST['vActiveFolder'] == "") {
		print "               <option value=INBOX selected>Inbox</option>\n";
		print "               <option value=Old>Saved</option>\n";
	} else {
		print "               <option value=INBOX>Inbox</option>\n";
		print "               <option value=Old selected>Saved</option>\n";
	}
        print "              </select>\n";
        print "             </td>\n";
	print "            </tr>\n";
	print "            <tr>\n";
	print "             <td class=textMenuItem background=images/menu_line.gif>\n";
	print "              <a id=idMove href=javascript:SubmitAction('Move')>Move to:</a>\n";
	print "              <select name=vSaveFolder size=1>\n";
	if ($_SESSION['FOLDER'] == "INBOX") {
		print "               <option value=INBOX>Inbox</option>\n";
		print "               <option value=Old selected>Saved</option>\n";
	} else {
		print "               <option value=INBOX selected>Inbox</option>\n";
		print "               <option value=Old>Saved</option>\n";
	}
        print "              </select>\n";
        print "             </td>\n";
	print "            </tr>\n";
        print "            <tr>\n";
        print "             <td class=textMenuItem background=images/menu_line.gif>\n";
        print "              <a href=javascript:Help()>Help</a>\n";
        print "             </td>\n";
        print "            </tr>\n";
	print "            <tr>\n";
	print "             <td class=textMeunItem background=images/menu_line.gif></td>\n";
	print "            </tr>\n";
	print "            <tr>\n";
	print "             <td height=1000></td>\n";
	print "            </tr>\n";
	print "           </table>\n";
	print "          </td>\n";
	print "         </tr>\n";
	print "        </table>\n";
}

function DisplayBodyVoicemail () {
	$Ext = $_SESSION['USERNAME'];

        $DB = DBConnect("asterisk");
        $QString = "select mailboxes from nss_conf where name='$Ext'";
        $Query = mysqli_query($DB,$QString);
        $QRow = mysqli_fetch_array($Query);
	preg_match("/([^@]+)@/i",$QRow["mailboxes"],$Result);
	$Ext = $Result[1];
	DBDisconnect($DB);

	$Folder = $_POST["vActiveFolder"];
	if ($Folder == "") {
		$Folder = "INBOX";
	}

	$Files = array();
	$Mboxes = array();

	$Mboxes = GetMboxes ("default");
	$Dir = "/var/spool/asterisk/voicemail/default/$Ext/$Folder/";
	$DirRel = "vm/$Ext/$Folder";
	if ($DP = opendir($Dir)) {
		while ($FileName = readdir($DP)) {
			if (stristr($FileName,".txt")) {
				$FNumStr = preg_replace("/^[a-z]+|[a-z.]+$/i","",$FileName);
				$FNum = $FNumStr * 1;
				$Files[$FNum] = $FileName;
			}
		}
		closedir($DP);
	}

        print "        <table width=100% cellpadding=0 cellspacing=0 align=left>\n";
        print "         <tr class=textSubHeaderDark>\n";
        print "         </tr>\n";
        print "         <tr>\n";
        print "          <td align=center bgcolor=#00438C class=textHeaderDark>\n";
        print "           <strong>Voicemail</strong>\n";
        print "          </td>\n";
        print "         </tr>\n";
        print "         <tr bgcolor=#6d88ad class=textSubHeaderDark>\n";
        print "          <td align=center>$Folder</td>\n";
        print "         </tr>\n";
        print "         <tr>\n";
        print "          <td>\n";
        print "           <table width=100% cellpadding=0 cellspacing=0 align=left>\n";
	print "            <tr bgcolor=#a5a5a5 class=textSubHeader>\n";
	print "             <td align=center width=7%><input type=checkbox id=idCheckAll onClick=javascript:SelectAll()></td>\n";
	print "             <td align=center width=5%>Msg</td>\n";
	print "             <td align=center width=25%>Date</td>\n";
	print "             <td align=center width=33%>From</td>\n";
	print "             <td align=center width=15%>Duration</td>\n";
	print "             <td align=center width=15%></td>\n";
	print "            </tr>\n";
	print "           </table>\n";
	print "          </td>\n";
	print "         </tr>\n";
	print "         <tr>\n";
	print "          <td>\n";
	print "           <div id=ScrollArea style=\"overflow:auto;\" onScroll=SaveScroll()>\n";
	print "           <table width=100% cellpadding=0 cellspacing=0 align=left>\n";
	$Color = "#E5E5E5";
	if ($Files == NULL) {
		print "            <tr bgcolor=#ffffff>\n";
		print "             <td align=center height=100><strong>$Folder</strong> folder is empty.</td>\n";
		print "            </tr>\n";
		$Files = array();
	}
	for ($i=sizeof($Files)-1; $i>=0; $i--) {
		$WAVFile = preg_replace("/txt/i","wav",$Files[$i]);
		$FP = fopen ("$Dir/$Files[$i]", "r");
		print "             <tr bgcolor=$Color>\n";
		while (!feof($FP)) {
			$Line = trim(fgets($FP, 100));
                        if (stristr($Line, "origtime=")) {
                                $DateRaw = preg_replace("/^[a-z]+=/i","",$Line);
                                $Date = date("M/d/Y h:i:s A",$DateRaw);
			} else if (stristr($Line, "duration=")) {
				$Len = preg_replace("/^[a-z]+=/i","",$Line);
				$Len = sprintf("%d:%02d", $Len/60, $Len%60);
			} else if (stristr($Line, "callerid=")) {
				$From = preg_replace("/^[a-z]+=/i","",$Line);
				$From = preg_replace("/\"/i","",$From);
			}
		}
		fclose($FP);

		print "             <td align=center width=7%><input type=checkbox id=idSelect$i name=vSelect$i></td>\n";
		print "             <td align=center width=5%>$i</td>\n";
		print "             <td align=center width=25%>$Date</td>\n";
		print "             <td align=center width=33%>$From</td>\n";
		print "             <td align=center width=15%>$Len</td>\n";
		print "             <td valign=middle align=center width=15%>\n";
		$Filename = "$DirRel/$WAVFile";
		if (file_exists("$Dir/$WAVFile")) {
			$From = preg_replace("/'/","\'",$From);
			print "       <img height=15 width=15 src=images/play.jpg onclick=\"OpenVMPlayer('$Date','$From','$Len','$Filename')\">\n";
		}
		print "             </td>\n";
		print "            </tr>\n";
		if ($Color == "#E5E5E5") {
			$Color = "#F5F5F5";
		} else {
			$Color = "#E5E5E5";
		}
	}
	print "           </table>\n";
	print "           </div>\n";
	print "          </td>\n";
	print "         </tr>\n";
	print "        </table>\n";
}
?>
