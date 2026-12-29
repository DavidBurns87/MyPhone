<?
include_once ("./Common.php");

function DisplayDirectoryPage () {

	session_start();
	$USER = $_SESSION['USERNAME'];

	print "<head>\n";
	print " <link href=main.css rel=stylesheet>\n";
	print " <script type=text/javascript src=javascripts.js></script>\n";
	print "</head>\n";

	print "<body leftmargin=0 topmargin=0 marginwidth=0 marginheight=0 onLoad=SetResizeFunction() onResize=SetResizeFunction()>\n";
	print " <form action=DirectoryCGI.php method=post name=fmTitle>\n";
	print "  <table width=100% cellspacing=0 cellpadding=0>\n";
	print "   <tr>\n";
	print "    <td>\n";
	DisplayHeader("Directory");
	print "    </td>\n";
	print "   </tr>\n";
	print "   <tr>\n";
	print "    <td>\n";
	print "     <table width=100% cellspacing=0 cellpadding=0>\n";
	print "      <tr>\n";
	print "       <td width=20% valign=top>\n";
	DisplayActionDirectory();
	print "       </td>\n";
	print "       <td valign=top>\n";
	DisplayBodyDirectory();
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

function DisplayActionDirectory() {
        $USER = $_SESSION['USERNAME'];
        $ACTION = $_POST['vAction'];
	$DB = DBConnect("phoneinfo");
        $QString = "select * from buddies where user='$USER'";
        $Query = mysqli_query($DB,$QString);
        if (mysqli_num_rows($Query) > 0) {
                $QRow = mysqli_fetch_array($Query);
                $SOURCE = $QRow["sourcephone"];
        } else {
                $SOURCE = $USER;
        }
	DBChange($DB,"asterisk");
	if (!isset($_POST["vCompany"])) {
		$QString = "select * from nss_conf where name='$USER'";
		$Query = mysqli_query($DB,$QString);
		if (mysqli_num_rows($Query) > 0) {
			$QRow = mysqli_fetch_array($Query);
			$CDR = $QRow["accountcode"];
		}
	} else {
		$CDR = $_POST["vCompanyCDR"];
	}
        $QString = "select * from companys order by company";
        $Query = mysqli_query($DB,$QString);
        if (mysqli_num_rows($Query) > 0) {
		while ($QRow = mysqli_fetch_array($Query)) {
			$cdr = $QRow["cdr"];
			$Companys[$cdr] = $QRow["company"];
		}
	}
	$SEARCH = $_POST["vSearch"];
        DBDisconnect($DB);

	print "        <table align=left bgcolor=#f5f5f5 width=100% cellpadding=1 cellspacing=0 border=0>\n";
	print "         <tr>\n";
	print "          <td valign=top rowspan=2 width=100% style=\"padding: 5px; border-right: #aaaaaa 1px solid;\" bgcolor=#f5f5f5>\n";
	print "           <table cellpadding=3 cellspacing=0 border=0 width=100%>\n";
	print "            <tr>\n";
	print "             <td class=textMenuHeader>Actions</td>\n";
	print "            </tr>\n";
	print "            <tr>\n";
	print "             <td>\n";
	print "              <a>Company: </a><select name=vCompany size=1 onChange=SubmitAction('ChangeCompany')>\n";
	if (isset($Companys)) {
		foreach ($Companys as $Cdr => $Company) {
			if ($CDR == $Cdr) {
				print "               <option selected>$Company</option>\n";
			} else {
				print "               <option>$Company</option>\n";
			}
		}
	} else {
		print "               <option selected>No Companys Defined</option>\n";
	}
	print "              </select>\n";
	print "              <input type=hidden name=vCompanyCDR value=$CDR>\n";
	print "             </td>\n";
	print "            </tr>\n";
	print "            <tr>\n";
	print "             <td class=textMenuItem background=images/menu_line.gif>\n";
	print "              <a>Source Number: </a><input type=text size=12 maxlength=12 name=vSource value=$SOURCE onKeyUp=javascript:SubmitAction('SetSource')>\n";
	print "             </td>\n";
	print "            </tr>\n";
	print "            <tr>\n";
	print "             <td class=textMenuItem background=images/menu_line.gif>\n";
	print "              <a href=javascript:SubmitAction()>Refresh</a>\n";
	print "             </td>\n";
	print "            </tr>\n";
	print "            <tr>\n";
	print "             <td class=textMenuItem background=images/menu_line.gif>\n";
	print "              <a href=javascript:Help()>Help</a>\n";
	print "             </td>\n";
	print "            </tr>\n";
	print "            <tr>\n";
	print "             <td class=textMenuItem background=images/menu_line.gif><a>Search:</a>&nbsp\n";
	print "              <input type=text size=15 maxlength=80 name=vSearch onKeyUp=javascript:SubmitAction('SetSearch') value=$SEARCH>\n";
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
	print "        <input type=hidden name=vForm value=Directory>\n";
}

function DisplayBodyDirectory() {
        $USER = $_SESSION['USERNAME'];
	$DB = DBConnect("asterisk");
	if (!isset($_POST["vCompany"])) {
		$QString = "select * from nss_conf where name='$USER'";
		$Query = mysqli_query($DB,$QString);
		if (mysqli_num_rows($Query) > 0) {
			$QRow = mysqli_fetch_array($Query);
			$CDR = $QRow["accountcode"];
		}
	} else {
		$CDR = $_POST["vCompanyCDR"];
	}

        $QString = "select * from companys where cdr=$CDR";
        $Query = mysqli_query($DB,$QString);
	$QRow = mysqli_fetch_array($Query);
	$Company = $QRow["company"];
	$SEARCH = $_POST["vSearch"];

	if ($CDR == 999) {
		$QString = "select * from nss_conf where mac not like '%xx:xx:xx%' and callerid like '%$SEARCH%' and directory='yes' order by callerid";
	} else {
		$QString = "select * from nss_conf where accountcode=$CDR and  callerid like '%$SEARCH%' and directory='yes' order by callerid";
	}
        $Query = mysqli_query($DB,$QString);
        if (mysqli_num_rows($Query) > 0) {
		$count = 0;
                while ($QRow = mysqli_fetch_array($Query)) {
                        $ID = $QRow["id"];
                        $Contact = $QRow["callerid"];
			preg_match("/\"([^\"]+)\" *<([0-9]+)>$/i",$Contact,$Parse);
			$Names = $Parse[1];
			$Number = $Parse[2];
			unset($Parse);
			if (preg_match("/^([^ ]+) (.+)$/i",$Names,$Parse)) {
				$FNames[$Number] = $Parse[1];
				$LNames[$Number] = $Parse[2];
			} else {
				$LNames[$Number] = $Names;
				$FNames[$Number] = "";
			}
		}
	}
	DBDisconnect($DB);

	print "        <table width=100% cellpadding=0 cellspacing=0 align=left>\n";
	print "         <tr class=textSubHeaderDark>\n";
	print "         </tr>\n";
	print "         <tr>\n";
	print "          <td align=center bgcolor=#00438C class=textHeaderDark>\n";
	print "           <strong>Directory</strong>\n";
	print "          </td>\n";
	print "         </tr>\n";
	print "         <tr bgcolor=#6d88ad class=textSubHeaderDark>\n";
	print "          <td align=center>Company: $Company</td>\n";
	print "         </tr>\n";
	print "         <tr>\n";
	print "          <td>\n";
	print "           <table width=100% cellpadding=0 cellspacing=0 align=center>\n";
	print "            <tr bgcolor=#a5a5a5 class=textHeader>\n";
	print "             <td width=32%></td>\n";
	print "             <td width=14% align=left>Lastname</td>\n";
	print "             <td width=10% align=left>Firstname</td>\n";
	print "             <td align=left>Number</td>\n";
	print "            </tr>\n";
	print "           </table>\n";
        print "          </td>\n";
        print "         </tr>\n";
        print "         <tr>\n";
        print "          <td>\n";
	print "           <div id=ScrollArea style=\"overflow:auto;\" onScroll=SaveScroll()>\n";
	print "           <table width=100% cellpadding=0 cellspacing=0 align=left>\n";

	$count = 0;
	asort($LNames);
	foreach ($LNames as $Number => $LName) {
		$count++;
		if ($count%2 == 0) {
			print "            <tr bgcolor=#E5E5E5>\n";
		} else {
			print "            <tr bgcolor=#F5F5F5>\n";
		}
		$FName = $FNames[$Number];
		$LName = $LNames[$Number];
		print "             <td align=left width=32%></td>\n";
		print "             <td align=left width=15%><a href=javascript:SetContact('$Number');javascript:SubmitAction('CallContact')>$LName</a></td>\n";
		print "             <td align=left width=10%>$FName</a></td>\n";
		print "             <td align=left width=5%>$Number</td>\n";
		print "             <td align=left width=38%></td>\n";
		print "            </tr>\n";
	}
	print "           </table>\n";
	print "           </div>\n";
	print "           <input type=hidden name=vContactNumber value=>\n";
	print "          </td>\n";
	print "         </tr>\n";
	print "        </table>\n";
}
?>
