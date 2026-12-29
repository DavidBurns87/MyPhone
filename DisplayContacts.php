<?
include_once ("./Common.php");

function DisplayContactsPage () {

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
	print " <form action=ContactsCGI.php?USER=$USER method=post name=fmTitle>\n";
	print "  <table width=100% cellspacing=0 cellpadding=0>\n";
	print "   <tr>\n";
	print "    <td>\n";
	DisplayHeader("Contacts");
	print "    </td>\n";
	print "   </tr>\n";
	print "   <tr>\n";
	print "    <td>\n";
	print "     <table width=100% cellspacing=0 cellpadding=0>\n";
	print "      <tr>\n";
	print "       <td width=20% valign=top>\n";
	DisplayActionContacts();
	print "       </td>\n";
	print "       <td valign=top>\n";
	DisplayBodyContacts();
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

function DisplayActionContacts() {
	print "        <input type=hidden name=vForm value=Contacts>\n";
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
        print "              <a href=javascript:Help()>Help</a>\n";
        print "             </td>\n";
        print "            </tr>\n";
	print "            <tr>\n";
	print "             <td class=textMeunItem background=images/menu_line.gif></td>\n";
	print "            </tr>\n";
        print "            <tr>\n";
        print "             <td></td>\n";
        print "            </tr>\n";
        print "            <tr>\n";
        print "             <td></td>\n";
        print "            </tr>\n";
        print "            <tr>\n";
        print "             <td></td>\n";
        print "            </tr>\n";
        print "            <tr>\n";
        print "             <td align=right>\n";
        print "               <input type=submit name=vSubmit value=Submit>\n";
        print "             </td>\n";
        print "            </tr>\n";
	print "            <tr>\n";
	print "             <td height=1000></td>\n";
	print "            </tr>\n";
	print "           </table>\n";
	print "          </td>\n";
	print "         </tr>\n";
	print "        </table>\n";
}

function DisplayBodyContacts () {
	$Ext = $_SESSION['USERNAME'];
	$UsedButtons = array();

	$SpeedDials = GetSpeedDialNumbers($Ext,$UsedButtons,$Type);
	$Max = $UsedButtons["max"];

        print "        <table width=100% cellpadding=0 cellspacing=0 align=left>\n";
        print "         <tr class=textSubHeaderDark>\n";
        print "         </tr>\n";
        print "         <tr>\n";
        print "          <td align=center bgcolor=#00438C class=textHeaderDark>\n";
        print "           <strong>Contacts</strong>\n";
        print "          </td>\n";
        print "         </tr>\n";
        print "         <tr>\n";
        print "          <td>\n";
        print "           <table width=100% cellpadding=0 cellspacing=0 align=left>\n";
	print "            <tr bgcolor=#a5a5a5 class=textSubHeader>\n";
	print "             <td align=center width=4%><input type=checkbox id=idCheckAll onClick=javascript:SelectAll()></td>\n";
	print "             <td align=center width=23%>First Name</td>\n";
	print "             <td align=center width=23%>Last Name</td>\n";
	print "             <td align=center width=23%>Number</td>\n";
	if ($Type == "polycom") {
		print "             <td align=center width=14%>Order</td>\n";
		print "             <td align=center width=13%>BLF</td>\n";
	} else {
		print "             <td align=center width=14%>Button</td>\n";
	}
	print "            </tr>\n";
	print "           </table>\n";
	print "          </td>\n";
	print "         </tr>\n";
	print "         <tr>\n";
	print "          <td>\n";
	print "           <div id=ScrollArea style=\"overflow:auto;\" onScroll=SaveScroll()>\n";
	print "           <table width=100% cellpadding=0 cellspacing=0 align=left>\n";
	$Color = "#E5E5E5";
	$i = 1;
	while(list($Button,$SpdArray) = each($SpeedDials)) {
		$FName = $SpdArray["fname"];
		$LName = $SpdArray["lname"];
		$Number = $SpdArray["number"];
		print "            <tr bgcolor=$Color class=textSubHeader>\n";
		print "             <td align=center width=4%><input type=checkbox id=idSelect$i name=vSelect$i></td>\n";
		print "             <td align=center width=23%><input type=text name=vSpdFName$i maxlength=20 size=15 onKeyUp=ToUpper('vSpdFName$i') value=$FName></td>\n";
		print "             <td align=center width=23%><input type=text name=vSpdLName$i maxlength=20 size=15 onKeyUp=ToUpper('vSpdLName$i') value=$LName></td>\n";
		print "             <td align=center width=23%><input type=text name=vSpdNumber$i maxlength=11 size=11 value=$Number></td>\n";
		print "             <td align=center width=14%>\n";
		print "              <select id=idSpdButton class=textTiny name=vSpdButton$i size=1 style=\"width: 50px\">\n";
		for ($j=1;$j<=$Max;$j++) {
			if ($j == $Button) {
				print "               <option selected value=$j>$j</option>\n";
			} else {
				print "               <option value=$j>$j</option>\n";
			}
		}       
		print "              </select>\n";
		print "             </td>\n";
		if ($Type == "polycom") {
			$BW = $SpdArray["bw"];
			if ($BW == 1) {
				print "             <td align=center width=13%><input checked type=checkbox id=idSpdBW$i name=vSpdBW$i></td>\n";
			} else {
				print "             <td align=center width=4%><input type=checkbox id=idSpdBW$i name=vSpdBW$i></td>\n";
			}
		}
		print "            </tr>\n";
		if ($Color == "#E5E5E5") {
			$Color = "#F5F5F5";
		} else {
			$Color = "#E5E5E5";
		}
		$i++;
	}
	print "            <tr bgcolor=$Color class=textSubHeader>\n";
	print "             <td align=center width=4%><a id=idAddSpd href=javascript:SubmitAction('Add')>Add</a></td>\n";
	print "             <td align=center width=23%><input type=text name=vNewSpdFName maxlength=20 size=15 onKeyUp=ToUpper('vNewSpdFName') value=></td>\n";
	print "             <td align=center width=23%><input type=text name=vNewSpdLName maxlength=20 size=15 onKeyUp=ToUpper('vNewSpdLName') value=></td>\n";
	print "             <td align=center width=23%><input type=text name=vNewSpdNumber maxlength=11 size=11 value=></td>\n";
	print "             <td align=center width=14%>\n";
	print "              <select id=idSpdButton class=textTiny name=vNewSpdButton size=1 style=\"width: 50px\">\n";
	for ($j=1;$j<=$Max;$j++) {
		if (!isset($UsedButtons[$j])) {
			print "               <option value=$j>$j</option>\n";
		}
	}       
	print "              </select>\n";
	print "             </td>\n";
	if ($Type == "polycom") {
		print "             <td align=center width=13%><input type=checkbox id=idNewSpdBW name=vNewSpdBW></td>\n";
	}
	print "            </tr>\n";
	print "           </table>\n";
	print "           </div>\n";
	print "          </td>\n";
	print "         </tr>\n";
	print "        </table>\n";
}

function GetSpeedDialNumbers($P_Ext,&$P_UsedButtons,&$P_Type) {
	$SpeedDial = array();
	$P_Type = "UNKNOWN";
        $DB = DBConnect("asterisk");
        $Query = "select mac from nss_conf where name='$P_Ext'";
        $MacQ = mysqli_query($DB,$Query);
        if (mysqli_num_rows($MacQ) > 0) {
                $QRow = mysqli_fetch_array($MacQ);
                $MAC = $QRow["mac"];
                $MACnc = preg_replace("/:/i","",$QRow["mac"]);
		$Query = "select type,code from phones where mac='$MAC'";
		$TypeQ = mysqli_query($DB,$Query);
		if (mysqli_num_rows($TypeQ) > 0) {
			$QRow = mysqli_fetch_array($TypeQ);
			$P_Type = $QRow["type"];
			$Code = $QRow["code"];
		}
		if ($P_Type == "adtran") {
			preg_match("/ap([0-9]+)/i",$Code,$Parse);
			$P_UsedButtons = GetUsedButtons($MACnc,$P_Type);
			$P_UsedButtons["max"] = $Parse[1];
		} else {
			$P_UsedButtons = GetUsedButtons($MACnc,$P_Type);
			$P_UsedButtons["max"] = 100;
		}
        }
        DBDisconnect($DB);

	if ($P_Type == "adtran") {
		$Filename = "/tftpboot/directory_".$MACnc.".txt";
		if (file_exists($Filename)) {
			$FP = fopen ($Filename, "r");
			$i = 1;
			while (!feof($FP)) {
				$Line = trim(fgets($FP, 100));
				if (preg_match("/([0-9]+)\.label[[:space:]]+(.+)/i",$Line,$Parse)) {
					$Button = $Parse[1];
					$Name = trim($Parse[2]);
					if (preg_match("/ /i",$Name)) {
						preg_match("/([^ ]+)[[:space:]]+(.+)/i",$Name,$Parse2);
						$FName = $Parse2[1];
						$LName = $Parse2[2];
					} else {
						$FName = $Name;
						$LName = "";
					}
				}
				if (preg_match("/\.number[[:space:]]+(.+)/i",$Line,$Parse)) {
					if (strlen($Parse[1]) > 4) {
						$Number = preg_replace("/^9/i","",$Parse[1]);
					} else {
						$Number = $Parse[1];
					}
				}
				if (isset($Button) && isset($Name) && isset($Number)) {
					$SpeedDial[$Button]["fname"] = $FName;
					$SpeedDial[$Button]["lname"] = $LName;
					$SpeedDial[$Button]["number"] = $Number;
					unset ($Button);
					unset ($Name);
					unset ($Number);
				}
				$i++;
			}
			fclose ($FP);
			ksort($SpeedDial);
		}
	} else if ($P_Type == "polycom") {
		$Filename = "/tftpboot/contacts/".$MACnc."-directory.xml";
		if (file_exists($Filename)) {
			$FP = fopen ($Filename, "r");
			while (!feof($FP)) {
				$Line = trim(fgets($FP, 100));
				if (preg_match("/<item>/i",$Line)) {
					$BW = 0;
					while (!preg_match("/</item>/i",$Line)) {
						$Line = trim(fgets($FP, 100));
						if (preg_match("/<fn>([^<]+)</fn>/i",$Line,$Parse)) {
							$FName = $Parse[1];
						} else if (preg_match("/<ln>([^<]+)</ln>/i",$Line,$Parse)) {
							$LName = $Parse[1];
						} else if (preg_match("/<ct>([^<]+)</ct>/i",$Line,$Parse)) {
							$Number = $Parse[1];
						} else if (preg_match("/<sd>([^<]+)</sd>/i",$Line,$Parse)) {
							$Button = $Parse[1];
						} else if (preg_match("/<bw>([^<]+)</bw>/i",$Line,$Parse)) {
							$BW = $Parse[1];
						}
					}
					$SpeedDial[$Button]["fname"] = $FName;
					$SpeedDial[$Button]["lname"] = $LName;
					$SpeedDial[$Button]["number"] = $Number;
					$SpeedDial[$Button]["bw"] = $BW;
				}
			}
			fclose ($FP);
			ksort($SpeedDial);
		}
	}
	return ($SpeedDial);
}

function GetUsedButtons($P_Mac,$P_Type) {
	if ($P_Type == "adtran") {
		$DP = opendir("/tftpboot");
		while ($Filename = readdir($DP)) {
			if (preg_match("/$P_Mac/i",$Filename)) {
				$FP = fopen ("/tftpboot/$Filename", "r");
				while (!feof($FP)) {
					$Line = trim(fgets($FP, 100));
					if (preg_match("/button.([0-9]+)/i",$Line,$Parse)) {
						if (!isset($ButtonsUsed[$Parse[1]])) {
							$ButtonsUsed[$Parse[1]]=$Parse[1];
						}
					}
				}
				fclose($FP);
			}
		}
		closedir($DP);
	} else if ($P_Type == "polycom") {
		$FP = fopen ("/tftpboot/contacts/".$P_Mac."-directory.xml", "r");
		while (!feof($FP)) {
			$Line = trim(fgets($FP, 100));
			if (preg_match("/<sd>([^<]+)</sd>/i",$Line,$Parse)) {
				if (!isset($ButtonsUsed[$Parse[1]])) {
					$ButtonsUsed[$Parse[1]]=$Parse[1];
				}
			}
		}
		fclose($FP);
	}
	return($ButtonsUsed);
}
?>
