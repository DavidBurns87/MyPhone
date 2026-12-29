<?
include_once ("./Common.php");

function DisplayStatusPage () {

	session_start();
	$USER = $_SESSION['USERNAME'];

	print "<head>\n";
	print " <link href=main.css rel=stylesheet>\n";
	print " <script type=text/javascript src=javascripts.js></script>\n";
	print "</head>\n";

/*	print "<body leftmargin=0 topmargin=0 marginwidth=0 marginheight=0 bgcolor=#a9a9a9 onLoad=StartTimer()>\n";*/
	print "<body leftmargin=0 topmargin=0 marginwidth=0 marginheight=0 bgcolor=#a9a9a9>\n";
	print " <form action=StatusCGI.php method=post name=fmTitle>\n";
	print "  <table width=100% cellspacing=0 cellpadding=0>\n";
	print "   <tr>\n";
	print "    <td>\n";
	DisplayHeader("Status");
	print "    </td>\n";
	print "   </tr>\n";
	print "   <tr>\n";
	print "    <td>\n";
	print "     <table width=100% cellspacing=0 cellpadding=0>\n";
	print "      <tr>\n";
	print "       <td width=20% valign=top>\n";
	DisplayActionStatus();
	print "       </td>\n";
	print "       <td valign=top>\n";
	DisplayBodyStatus();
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

function DisplayActionStatus() {
	print "        <input type=hidden name=vForm value=Status>\n";
	print "        <table align=left bgcolor=#f5f5f5 width=100% cellpadding=1 cellspacing=0 border=0>\n";
	print "         <tr>\n";
	print "          <td valign=top rowspan=2 width=100% style=\"padding: 5px; border-right: #aaaaaa 1px solid;\" bgcolor=#f5f5f5>\n";
	print "           <table cellpadding=3 cellspacing=0 border=0 width=100%>\n";
        print "            <tr>\n";
        print "             <td class=textMenuHeader>Actions</td>\n";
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

function DisplayBodyStatus () {
	$UID = $_SESSION['USERNAME'];

	$ExtInfoArray = AMgrSIPShowPeer ($UID);
	$Context = $ExtInfoArray[$UID]["Context"];

/* Set default values */
	$DB = DBConnect("phoneinfo");
	$Query = "select * from prefs where phone=$UID";
	$QResult = DBCmd($DB,$Query);
	if (mysqli_num_rows($QResult) > 0) {
		$Update = "update prefs set context='$Context' where phone='$UID'";
		$UpdateRC = DBCmd($DB,$Update);
	} else {
		$Insert = "insert into prefs values ('$UID','$Context','14','','1')";
		$InsertRC = DBCmd($DB,$Insert);
		$Insert = "insert into features values ('$UID','findme','1')";
		$InsertRC = DBCmd($DB,$Insert);
	}
	DBDisconnect($DB);

        print "        <table width=100% cellpadding=0 cellspacing=0 align=left>\n";
        print "         <tr class=textSubHeaderDark>\n";
        print "         </tr>\n";
        print "         <tr>\n";
        print "          <td align=center bgcolor=#00438C class=textHeaderDark>\n";
        print "           <strong>Status</strong>\n";
        print "          </td>\n";
        print "         </tr>\n";
        print "         <tr bgcolor=#6d88ad class=textSubHeaderDark>\n";
        print "          <td align=center>Device</td>\n";
        print "         </tr>\n";
        print "         <tr>\n";
        print "          <td>\n";
        print "           <table width=100% cellpadding=0 cellspacing=0 align=left>\n";
	print "            <tr bgcolor=#F5F5F5 class=textSubHeader>\n";
	print "             <td align=center width=10%></td>\n";
	print "             <td align=center width=15%>Extension</td>\n";
	print "             <td align=center width=15%>Phone</td>\n";
	print "             <td align=center width=10%>Status</td>\n";
	print "             <td align=center width=25%>IP:Port</td>\n";
	print "             <td align=center width=25%></td>\n";
	print "            </tr>\n";
	print "            <tr>\n";
	print "             <td colspan=6>\n";
	print "              <div id=ScrollArea style=\"overflow:auto; height:380px;\" onScroll=SaveScroll()>\n";
	print "               <table width=100% cellpadding=0 cellspacing=0 align=left>\n";
	foreach ($ExtInfoArray as $Ext => $ExtInfo) {
		if ($ExtInfo["IP"] != "") {
			$IP = $ExtInfo["IP"];
			$UserAgent = $ExtInfo["UserAgent"];
			$Status = "ONLINE";
			$Color = "#99C68E";
			print "                <tr class=MsgText bgcolor=$Color align=left></tr>\n";
		} else {
			$IP = $ExtInfo["IP"];
			$UserAgent = "NA";
			$Status = "OFFLINE";
			$Color = "#777777";
			print "                <tr class=MsgText bgcolor=$Color align=left></tr>\n";
		}
		print "                <tr bgcolor=$Color>\n";
		print "             	<td align=center width=10%></td>\n";
		print "                 <td align=center width=15%>$Ext</td>";
		print "                 <td align=center width=15%>$UserAgent</td>";
		print "                 <td align=center width=10%>$Status</td>\n";
		print "                 <td align=center width=25%>$IP</td>\n";
		print "                 <td align=center width=25%></td>\n";
		print "                </tr>\n";
	}
	print "               </table>\n";
	print "              </div>\n";
	print "             </td>\n";
	print "            </tr>\n";
	print "           </table>\n";
	print "          </td>\n";
	print "         </tr>\n";
	print "        </table>\n";
}
?>
