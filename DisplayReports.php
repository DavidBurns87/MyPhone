<?
include_once ("./Common.php");

$QueryTypes = array("callin"=>"Calls In","normalout"=>"All Calls Out","regex"=>"Regular Expression","agent"=>"Agent Totals","QAllianceHSV"=>"Huntsville Main Queue","QAllianceDEC"=>"Decatur Main Queue");

function GetQueueInfo ($P_Socket,$P_Queue) {

        $AgentCNT = 0;
        $Info = array();

        fputs($P_Socket, "Action: Command\r\n");
        fputs($P_Socket, "Command: queue show $P_Queue\r\n\r\n");

	$DB = DBConnect("asterisk"); 
        while (1) {
                $Line = fgets($P_Socket);
                if (preg_match("/has ([0-9]+) calls .+ \(([0-9]+)s holdtime.+ ([0-9]+)s talktime\).+, C:([0-9]+), A:([0-9]+)/i",$Line,$Parse)) {
                        $Info["general"]["inqueue"] = "Calls currently in queue::".$Parse[1];
                        $Info["general"]["holdtime"] = "Average time in queue::".$Parse[2];
                        $Info["general"]["talktime"] = "Average time on call::".$Parse[3];
                        $Info["general"]["completed"] = "Number of answered calls::".$Parse[4];
                        $Info["general"]["abandoned"] = "Number of abandoned calls::".$Parse[5];
                } elseif (preg_match("/SIP\/([^ ]+) \([^)]+\) \([^)]+\) \(([^)]+)\).+has taken +([^ ]+)/i",$Line,$Parse)) {
			$Key = "agent".$Parse[1];
                        $Info[$Key]["status"] = $Parse[2];
                        if ($Parse[3] == "no") {
                                $Info[$Key]["calls"] = 0;
                        } else {
				$QString = "select id from queue_log where event regexp 'CONNECT' and agent regexp '".$Parse[1]."' and time regexp '".date('Y-m-d')."' and queuename='".$P_Queue."'";
				$Query = mysqli_query($DB,$QString);
                                $Info[$Key]["calls"] = mysqli_num_rows($Query);
                        }
                        $AgentCNT++;
                } elseif (preg_match("/([0-9]+). Local.+wait: ([^,]+)/i",$Line,$Parse)) {
                        $Key = "callback".$Parse[1];
                        $Info[$Key]["holdtime"] = $Parse[2];
                } elseif (preg_match("/([0-9]+). .+wait: ([^,]+)/i",$Line,$Parse)) {
                        $Key = "caller".$Parse[1];
                        $Info[$Key]["holdtime"] = $Parse[2];
                } elseif (preg_match("/end command/i",$Line)) {
                        break;
                }
        }
	DBDisconnect($DB);

        $Info["general"]["agentcnt"] = "Number of agents currently logged in to queue::".$AgentCNT;
        return($Info);

}

function GetHMS($P_Sec) {

	$MinSec = $P_Sec%3600;
	$CallHrs = sprintf("%02d",intval($P_Sec/3600));
	$CallMins = sprintf("%02d",intval($MinSec/60));
	$CallSecs = sprintf("%02d",$MinSec%60);

	return "$CallHrs:$CallMins:$CallSecs";

}

function DisplayReportsPage () {

	session_start();
	$USER = $_SESSION['USERNAME'];

	print "<head>\n";
	print " <link href=main.css rel=stylesheet>\n";
	print " <script type=text/javascript src=javascripts.js></script>\n";
	print "</head>\n";

/*	print "<body leftmargin=0 topmargin=0 marginwidth=0 marginheight=0 bgcolor=#a9a9a9 onLoad=SetResizeFunction() onResize=SetResizeFunction()>\n";*/
	print "<body leftmargin=0 topmargin=0 marginwidth=0 marginheight=0 bgcolor=#a9a9a9 onLoad=CheckQuery() onResize=SetResizeFunction()>\n";
	print " <form action=ReportsCGI.php method=post name=fmTitle>\n";
	print "  <table width=100% cellspacing=0 cellpadding=0>\n";
	print "   <tr>\n";
	print "    <td>\n";
	DisplayHeader("Reports");
	print "    </td>\n";
	print "   </tr>\n";
	print "   <tr>\n";
	print "    <td>\n";
	print "     <table width=100% cellspacing=0 cellpadding=0>\n";
	print "      <tr>\n";
	print "       <td width=20% valign=top>\n";
	DisplayActionReports();
	print "       </td>\n";
	print "       <td valign=top>\n";
	DisplayBodyReports();
	print "       </td>\n";
	print "      </tr>\n";
	print "     </table>\n";
	print "    </td>\n";
	print "   </tr>\n";
	print "  </table>\n";
	print "  <input type=hidden name=vAction value=>\n";
	print "  <input type=hidden name=vWinHeight value=>\n";
	print "  <input type=hidden id=idTimeoutHandler name=TimeoutHandler>\n";
	if (!file_exists("$USER.csv")) {
		print "  <script>HideSave()</script>\n";
	}
	print " </form>\n";
	print "</body>\n";

}

function DisplayActionReports() {
        session_start();
	$USER = $_SESSION['USERNAME'];
      
	global $QueryTypes;
	global $QueryTypes6388;

        print "        <table align=left bgcolor=#f5f5f5 width=100% cellpadding=1 cellspacing=0 border=0>\n";
        print "         <tr>\n";
        print "          <td valign=top rowspan=2 width=100% style=\"padding: 5px; border-right: #aaaaaa 1px solid;\" bgcolor=#f5f5f5>\n";
        print "           <table cellpadding=3 cellspacing=0 border=0 width=100%>\n";
        print "            <tr>\n";
        print "             <td colspan=2 class=textMenuHeader align=center>Actions</td>\n";
        print "            </tr>\n";
	print "            <tr>\n";
	print "             <td class=textMenuItem><b>Report Type:</b>\n";
	print "             </td>\n";
	$summary = "checked";
	$detailed = "";
	if (isset($_POST["vDetailedReport"])) {
		$detailed = "checked";
		$summary = "";
	} 
	print "             <td>\n";
	print "              <input type=checkbox name=vSummaryReport onClick=CheckReportType('Summary') $summary> Summary\n";
	print "              <input type=checkbox name=vDetailedReport onClick=CheckReportType('Detailed') $detailed> Detailed\n";
	print "             </td>\n";
        print "            </tr>\n";
	print "            <tr>\n"; 
	print "             <td colspan=2 background=images/menu_line.gif>\n";
        print "            </tr>\n";
	print "            <tr>\n"; 
        print "             <td class=textMenuItem><b>Company:</b>\n";
	print "             </td>\n";
	print "             <td>\n";
        print "              <select name=vRptCompany size=1 onChange=SubmitAction()>\n";
	print "	              <option selected>Select Company</option>\n";
	$Company = $_POST["vRptCompany"];
	$DB = DBConnect("asterisk");
        $QString = "select * from companys where cdr != 0 order by company";
	$Query = DBCmd($DB,$QString);
        if (mysqli_num_rows($Query) > 0) {
                while ($QRow = mysqli_fetch_array($Query)) {
                        $DBCompany = $QRow["company"];
			$CompanyArray[$DBCompany]=$QRow["cdr"];
			if ($Company == "") {
				print "               <option selected>$DBCompany</option>\n";
				$Company = $DBCompany;
			} else if ($DBCompany == $Company) {
				print "               <option selected>$DBCompany</option>\n";
			} else {
				print "               <option>$DBCompany</option>\n";
			}
                }
        }
	print "              </select>\n";
	print "             </td>\n";
	print "            </tr>\n";
	print "            <tr>\n"; 
	print "             <td colspan=2 background=images/menu_line.gif>\n";
        print "            </tr>\n";
	print "	           <tr>\n";
	print "             <td class=textMenuItem><b>Start Date:</b>\n";
	$QString = "select distinct year(calldate) from cdr_conf";
	$Query = mysqli_query($DB,$QString);
	$i=0;
	if (mysqli_num_rows($Query) > 0) {
		while ($QRow = mysqli_fetch_array($Query)) {
			$YearArray[$i++]=$QRow[0];
		}
	}
	DBDisconnect($DB);
	print "             </td>\n";
	print "             <td>\n";
	if (isset($_POST["vStartYear"])) {
		$StartYear = $_POST["vStartYear"];
	} else {
		$StartYear = date('Y');
	}
	print "              <select name=vStartYear size=1>\n";
	$Year = $YearArray[0];
	for ($i=$Year;$i<=date('Y');$i++) {
		if ($i == $StartYear) {
			print "               <option selected>$i</option>\n";
		} else {
			print "               <option>$i</option>\n";
		}
	}
	print "              </select>\n";
	print " / \n";
	if (isset($_POST["vStartMonth"])) {
		$StartMonth = $_POST["vStartMonth"];
	} else {
		$StartMonth = date('n');
	}
        print "              <select name=vStartMonth size=1>\n";
        for ($i=1;$i<=12;$i++) {
		if ($i == $StartMonth) {
			print "               <option selected>$i</option>\n";
		} else {
			print "               <option>$i</option>\n";
		}
        }
        print "              </select>\n";
	print " / \n";
	if (isset($_POST["vStartDay"])) {
		$StartDay = $_POST["vStartDay"];
	} else {
		$StartDay = date('j');
	}
        print "              <select name=vStartDay size=1>\n";
        for ($i=1;$i<=31;$i++) {
		if ($i == $StartDay) {
			print "               <option selected>$i</option>\n";
		} else {
			print "               <option>$i</option>\n";
		}
        }
        print "              </select>\n";
        print "             </td>\n";
        print "            </tr>\n";
	print "            <tr>\n"; 
	print "             <td colspan=2 background=images/menu_line.gif>\n";
        print "            </tr>\n";
	print "            <tr>\n";
        print "             <td class=textMenuItem><b>End Date:</b>\n";
	print "             </td>\n";
	print "             <td>\n";
	if (isset($_POST["vEndYear"])) {
		$EndYear = $_POST["vEndYear"];
	} else {
		$EndYear = date('Y');
	}
	$Year = $YearArray[0];
        print "              <select name=vEndYear size=1>\n";
	for ($i=$Year;$i<=date('Y');$i++) {
		if ($i == $EndYear) {
			print "               <option selected>$i</option>\n";
		} else {
			print "               <option>$i</option>\n";
		}
	}
        print "              </select>\n";
        print " / \n";
	if (isset($_POST["vEndMonth"])) {
		$EndMonth = $_POST["vEndMonth"];
	} else {
		$EndMonth = date('n');
	}
        print "              <select name=vEndMonth size=1>\n";
        for ($i=1;$i<=12;$i++) {
		if ($i == $EndMonth) {
			print "               <option selected>$i</option>\n";
		} else {
			print "               <option>$i</option>\n";
		}
        }
        print "              </select>\n";
        print " / \n";
	if (isset($_POST["vEndDay"])) {
		$EndDay = $_POST["vEndDay"];
	} else {
		$EndDay = date('j');
	}
        print "              <select name=vEndDay size=1>\n";
        for ($i=1;$i<=31;$i++) {
		if ($i == $EndDay) {
			print "               <option selected>$i</option>\n";
		} else {
			print "               <option>$i</option>\n";
		}
        }
        print "              </select>\n";
	print "             </td>\n";
        print "            </tr>\n";
	print "            <tr>\n"; 
	print "             <td colspan=2 background=images/menu_line.gif>\n";
        print "            </tr>\n";
	print "	           <tr>\n";
	print "		    <td class=textMenuItem><b>Query Type:</b>\n";
	print "             </td>\n";
	print "             <td>\n";
	$Query = $_POST["vQuery"];
	if ($Query == "") {
		$Query = "callin";
	} 
	print "              <select name=vQuery size=1 onChange=\"CheckExpression()\">\n";
	if ($USER == "6388") {
		$QArray = $QueryTypes6388;
	} else {
		$QArray = $QueryTypes;
	}
	foreach ($QArray as $Value => $Name) {
		if ($Query == $Value) {
			print "               <option selected value=$Value>$Name</option>\n";
		} else {
			print "               <option value=$Value>$Name</option>\n";
		}
	}
	print "              </select>\n";
	print "             </td>\n";
	print "            </tr>\n";
	print "            <tr>\n"; 
	print "             <td colspan=2 background=images/menu_line.gif>\n";
        print "            </tr>\n";
	print "	           <tr>\n";
	print "		    <td class=textMenuItem><b>Extension:</b>\n";
	print "             </td>\n";
	$Agent = $_POST["vAgent"];
	print "             <td>\n";
	print "		     <input type=text name=vAgent size=6 maxlength=64 value=$Agent>\n";
	print "             </td>\n";
	print "            </tr>\n";
	print "            <tr>\n"; 
	print "             <td colspan=2 background=images/menu_line.gif>\n";
        print "            </tr>\n";
	print "            <tr>\n";
	print "		    <td class=textMenuItem><b>External Number:</b>\n";
	print "             </td>\n";
	$PSTNNum = $_POST["vPSTNNum"];
	print "             <td>\n";
	print "		     <input type=text name=vPSTNNum size=14 maxlength=64 value=$PSTNNum>\n";
	print "             </td>\n";
	print "            </tr>\n";
	print "            <tr>\n"; 
	print "             <td colspan=2 background=images/menu_line.gif>\n";
        print "            </tr>\n";
	print "            <tr>\n";
	print "		    <td class=textMenuItem><b>Regular Expression:</b>\n";
	print "             </td>\n";
	$Expression = "\"".$_POST["vExpression"]."\"";
	print "             <td>\n";
	print "		     <input type=text name=vExpression size=30 maxlength=256 value=$Expression>\n";
	print "             </td>\n";
	print "            </tr>\n";
        print "            <tr>\n";
        print "             <td colspan=2 background=images/menu_line.gif></td>\n";
        print "            </tr>\n";
        print "            <tr>\n";
        print "             <td colspan=2 align=right>\n";
	print "              <input type=button id=idSave onClick=location.href='SaveCSV.php?AGENT=$USER' onMouseUp=HideSave() value=Save>\n";
	print "              <input type=submit id=idSubmit name=vSubmit value=Submit onClick=CheckQuery()>\n";
        print "             </td>\n";
        print "            </tr>\n";
	print "	           <tr>\n";
        print "             <td colspan=2 height=500></td>\n";
        print "            </tr>\n";
        print "           </table>\n";
        print "          </td>\n";
        print "         </tr>\n";
        print "        </table>\n";
	print "        <input type=hidden name=vForm value=Reports>\n";
}

function DisplayBodyReports() {
	session_start();

	global $QueryTypes;
	global $QueryTypes6388;

	$count = 1;

	$DB = DBConnect("asterisk"); 
	if (isset($_POST["vStartMonth"])) {
		$CDRID = $_POST["vRptCompany"];
		$QString = "select * from companys where company = '$CDRID'";
		$Query = mysqli_query($DB,$QString);
		if (mysqli_num_rows($Query) > 0) {
			$QRow = mysqli_fetch_array($Query);
			$Value = $QRow["cdr"];
			if ($Value == "999") {
				$CDR = ".*";
			} else {
				$CDR = $QRow["cdr"];
			}
		} else {
			$CDR = ".*";
		}
		$StartDis = $_POST["vStartMonth"]."/".$_POST["vStartDay"]."/".$_POST["vStartYear"];
		$EndDis = $_POST["vEndMonth"]."/".$_POST["vEndDay"]."/".$_POST["vEndYear"];
		$SMonth = str_pad($_POST["vStartMonth"], 2, "0", STR_PAD_LEFT);
		$SDay = str_pad($_POST["vStartDay"], 2, "0", STR_PAD_LEFT);
		$EMonth = str_pad($_POST["vEndMonth"], 2, "0", STR_PAD_LEFT);
		$EDay = str_pad($_POST["vEndDay"], 2, "0", STR_PAD_LEFT);
		$StartCall = $_POST["vStartYear"]."-".$SMonth."-".$SDay." 00:00:00";
		$EndCall = $_POST["vEndYear"]."-".$EMonth."-".$EDay." 23:59:59";

		$TotalDuration = 0;
		$TotalBillable = 0;
		$Agent=$_POST["vAgent"];
		$PSTNNum=$_POST["vPSTNNum"];
		$Regex = $_POST["vExpression"];
		$QueryType = $_POST["vQuery"];
	}
	if ($QueryType == "callin") {
/* Added answered since a cdr line is logged for each pjsip endpoint in ringgroup */
		$QString = "select * from cdr_conf where calldate >= '$StartCall' and calldate <= '$EndCall' and channel regexp '^iax' and dstchannel not regexp '^iax' and disposition regexp 'answered'";
		if ($Agent != "") {
			$QString = $QString . " and dstchannel regexp '$Agent\[@-\]'";
		}
		if ($PSTNNum != "") {
			$QString = $QString . " and src regexp '$PSTNNum'";
		}
		if ($Regex != "") {
			$QString = "$QString and $Regex";
		}
	} else if ($QueryType == "normalout") {
/* attempt to weed out multiple attempts to dial a failed number.  If we can't place a call, we play the "I'm sorry" message to agent */
		$QString = "select * from cdr_conf where calldate >= '$StartCall' and calldate <= '$EndCall' and ((dstchannel regexp 'IAX' and disposition not regexp 'failed') or (lastdata regexp 'im-sorry'))";
		if ($Agent != "") {
			$QString = $QString . " and channel regexp '$Agent\[@-\]'";
		}
		if ($PSTNNum != "") {
			$QString = $QString . " and dst regexp '$PSTNNum'";
		}
		if ($Regex != "") {
			$QString = "$QString and $Regex";
		}
	} else if ($QueryType == "callout") {
/* attempt to weed out multiple attempts to dial a failed number.  If we can't place a call, we play the "I'm sorry" message to agent */
		$QString = "select * from cdr_conf where calldate >= '$StartCall' and calldate <= '$EndCall' and ((dstchannel regexp 'IAX' and channel not regexp 'numberplan' and disposition not regexp 'failed') or (channel not regexp 'numberplan' and lastdata regexp 'im-sorry'))";
		if ($Agent != "") {
			$QString = $QString . " and channel regexp '$Agent\[@-\]'";
		}
		if ($PSTNNum != "") {
			$QString = $QString . " and dst regexp '$PSTNNum'";
		}
		if ($Regex != "") {
			$QString = "$QString and $Regex";
		}
	} else if ($QueryType == "dialer") {
/* attempt to weed out multiple attempts to dial a failed number.  If we can't place a call, we play the "I'm sorry" message to agent */
		$QString = "select * from cdr_conf where calldate >= '$StartCall' and calldate <= '$EndCall' and ((dstchannel regexp 'IAX' and channel regexp 'numberplan' and disposition not regexp 'failed') or (channel regexp 'numberplan' and lastdata regexp 'im-sorry'))";
		if ($Agent != "") {
			$QString = $QString . " and channel regexp '$Agent\[@-\]'";
		}
		if ($PSTNNum != "") {
			$QString = $QString . " and dst regexp '$PSTNNum'";
		}
		if ($Regex != "") {
			$QString = "$QString and $Regex";
		}
	} else if ($QueryType == "transfer") {
		$QString = "select * from cdr_conf where calldate >= '$StartCall' and calldate <= '$EndCall' and dstchannel regexp 'IAX' and channel regexp 'iax'";
		if ($Agent != "") {
			$QString = $QString . " and channel regexp '$Agent\[@-\]'";
		}
		if ($PSTNNum != "") {
			$QString = $QString . " and dst regexp '$PSTNNum'";
		}
		if ($Regex != "") {
			$QString = "$QString and $Regex";
		}
	} else if ($QueryType == "station") {
		$QString = "select * from cdr_conf where calldate >= '$StartCall' and calldate <= '$EndCall' and channel regexp 'PJSIP' and dstchannel regexp 'PJSIP'";
		if ($Agent != "") {
			$QString = $QString . " and channel regexp '$Agent\[@-\]'";
		}
		if ($PSTNNum != "") {
			$QString = $QString . " and dst regexp '$PSTNNum'";
		}
		if ($Regex != "") {
			$QString = "$QString and $Regex";
		}
	} else if ($QueryType == "techsupport") {
		$QString = "select * from cdr_conf where calldate >= '$StartCall' and calldate <= '$EndCall' and dcontext regexp 'techsupport' and lastapp regexp 'queue'";
		if ($Agent != "") {
			$QString = $QString . " and channel regexp '$Agent\[@-\]'";
		}
		if ($PSTNNum != "") {
			$QString = $QString . " and dst regexp '$PSTNNum'";
		}
		if ($Regex != "") {
			$QString = "$QString and $Regex";
		}
        } else if ($QueryType == "agent") {
                $QStringBase = "select * from cdr_conf where calldate >= '$StartCall' and calldate <= '$EndCall' ";
                $QStringIn = $QStringBase . "and channel regexp '^iax' and dstchannel regexp '^pjsip' order by dstchannel";
                $QStringOut = $QStringBase . "and dstchannel regexp '^iax' and length(dst) < '12' and channel regexp '^pjsip' order by channel";
                $QStringDialer = "select * from cdr_conf where calldate >= '$StartCall' and calldate <= '$EndCall' and channel regexp 'numberplan-custom' order by calldate";
	} else if ($QueryType == "regex") {
		$QString = "select * from cdr_conf where calldate >= '$StartCall' and calldate <= '$EndCall' and $Expression";
	}

	print "  <table width=100% cellpadding=0 cellspacing=0 align=left>\n";
	print "   <tr>\n";
	print "    <td align=center bgcolor=#00438C class=textHeaderDark>\n";
	print "     <b>Reports</b>\n";
	print "    </td>\n";
	print "   </tr>\n";
	print "   <tr bgcolor=#6d88ad class=textSubHeaderDark>\n";
	print "    <td align=center>Call Report Information</td>\n";
	print "   </tr>\n";
	print "   <tr>\n";
	if($_POST["vSummaryReport"] == "on") {
		if ($QueryType == "agent") {

			$DialerCalls = 0;
			$InCalls = 0;
			$OutCalls = 0;
			$DialerDuration = 0;
			$InDuration = 0;
			$OutDuration = 0;

			print "    <td>\n";
			print "     <table width=100% cellpadding=0 cellspacing=0 align=left>\n";
			print "      <tr bgcolor=#a5a5a5 class=textHeader>\n";
			print "       <td width=33% align=center><b>Agent</b></td>\n";
			print "       <td width=33% align=center><b>Inbound Calls: (h:m:s)</b></td>\n";
			print "       <td width=33% align=center><b>Outbound Calls: (h:m:s)</b></td>\n";
			print "      </tr>\n";
			print "     </table>\n";
			print "    </td>\n";
			print "   </tr>\n";
			print "   <tr>\n";
			print "    <td>\n";
			print "     <div id=ScrollArea style=\"overflow:auto;\" onScroll=SaveScroll()>\n";
			print "     <table width=100% cellpadding=0 cellspacing=0 align=left>\n";
			$Query = mysqli_query($DB,$QStringIn); 
			$Result = mysqli_num_rows($Query);
			if ($Result > 0) {
				while ($QRow = mysqli_fetch_array($Query)) {
					$dstchannel = trim($QRow["dstchannel"]);
					preg_match('/SIP\/([0-9]+)-/i',$dstchannel,$Parse);
					$Agent=$Parse[1];
					if (isset($AgentData[$Agent])) {
						$AgentData[$Agent]["in"] = $AgentData[$Agent]["in"] + $QRow["billsec"];
						$Count[$Agent]["in"]++;
					} else {
						$AgentData[$Agent]["in"] = $QRow["billsec"];
						$AgentData[$Agent]["out"] = 0;
						$Count[$Agent]["in"] = 1;
						$Count[$Agent]["out"] = 0;
					}
					$InCalls++;
					$InDuration = $InDuration + $QRow["billsec"];
				}
			}
			$Query = mysqli_query($DB,$QStringOut); 
			$Result = mysqli_num_rows($Query);
			if ($Result > 0) {
				while ($QRow = mysqli_fetch_array($Query)) {
					$channel = trim($QRow["channel"]);
					preg_match('/SIP\/([0-9]+)-/i',$channel,$Parse);
					$Agent=$Parse[1];
					if (isset($AgentData[$Agent])) {
						$AgentData[$Agent]["out"] = $AgentData[$Agent]["out"] + $QRow["billsec"];
						$Count[$Agent]["out"]++;
					} else {
						$AgentData[$Agent]["in"] = 0;
						$AgentData[$Agent]["out"] = $QRow["billsec"];
						$Count[$Agent]["in"] = 0;
						$Count[$Agent]["out"] = 1;
					}
					$OutCalls++;
					$OutDuration = $OutDuration + $QRow["billsec"];
				}
			}
			ksort($AgentData);
			$USER = $_SESSION['USERNAME'];
			$FP=fopen("$USER.csv","w");
			fwrite($FP,"Agent,Dialer Calls: (h:m:s),Inbound Calls: (h:m:s),Outbound Calls: (h:m:s)\n");
			foreach ($AgentData as $Agent => $Data) {
				$ITime = GetHMS($Data["in"]);
				$OTime = GetHMS($Data["out"]);
				print "      <tr>\n";
				print "       <td width=33% align=center>$Agent</td>\n";
				print "       <td width=33% align=center><b>".$Count[$Agent]["in"].":</b> ($ITime)</td>\n";
				print "       <td width=33% align=center><b>".$Count[$Agent]["out"].":</b> ($OTime)</td>\n";
				print "      </tr>\n";
				fwrite($FP,"$Agent,".$Count[$Agent]["in"].": ($ITime),".$Count[$Agent]["out"].": ($OTime)\n");
			}
			fclose($FP);
			$TotalDialer = GetHMS($DialerDuration);
			$TotalIn = GetHMS($InDuration);
			$TotalOut = GetHMS($OutDuration);
			print "     </table>\n";
			print "     </div>\n";
			print "    </td>\n";
			print "   </tr>\n";
			print "   <tr>\n";
			print "    <td>\n";
			print "     <hr width=100%>\n";
			print "    </td>\n";
			print "   </tr>\n";
			print "   <tr>\n";
			print "    <td>\n";
			print "     <table width=100% cellpadding=0 cellspacing=0>\n";
			print "      <tr>\n";
			print "       <td width=33% align=center><b>".count($AgentData)."</b>\n";
			print "       <td width=33% align=center><b>$InCalls: ($TotalIn)</b>\n";
			print "       <td width=33% align=center><b>$OutCalls: ($TotalOut)</b>\n";
			print "      </tr>\n";
			print "     </table>\n";
			print "    </td>\n";
			print "   </tr>\n";
                } else if (preg_match("/Q/i",$QueryType)) {
			$Queue = preg_replace("/Q/i","",$QueryType);
                        print "   <tr>\n";
                        print "    <td>\n";
                        print "     <table width=100% cellpadding=0 cellspacing=0>\n";
                        print "      <tr>\n";
                        print "       <td><br><br></td>\n";
                        print "      </tr>\n";
                        print "      <tr>\n";
                        print "       <td class=textHeader align=center colspan=4>$Queue Queue Stat Totals</td>\n";
                        print "      </tr>\n";
                        print "      <tr>\n";
                        print "       <td><br></td>\n";
                        print "      </tr>\n";

/*			$Socket = AMgrConnect();
                        $Info = AMgrGetQueueInfo($Socket,$Queue);
			AMgrDisconnect();*/
			$Info = AMgrGetQueueInfo($Queue);
			error_log(print_r($Info, true));
			foreach ($Info as $ArrayKey => $Array) {
				if ($ArrayKey == "general") {
					foreach ($Array as $Key => $Value) {
                                                preg_match ("/([^:]+)::(.+)/i",$Value,$Parse);
                                                print "      <tr>\n";
                                                print "       <td width=35%></td>\n";
                                                print "       <td width=30% align=left>".$Parse[1]." <b>(".$Key."):</b></td>\n";
						print "       <td width=10% align=left>".$Parse[2]."</td>\n";
                                                print "       <td width=35%></td>\n";
                                                print "      </tr>\n";
                                        }
                                }
                        }

                        print "     </table>\n";
                        print "     <table width=100% cellpadding=0 cellspacing=0>\n";
                        print "      <tr>\n";
                        print "       <td><br><br></td>\n";
                        print "      </tr>\n";
                        print "      <tr>\n";
                        print "       <td class=textHeader align=center colspan=5>$Queue Agent Info</td>\n";
                        print "      </tr>\n";
                        print "      <tr>\n";
                        print "       <td><br></td>\n";
                        print "      </tr>\n";
                        print "      <tr>\n";
                        print "       <td width=20% class=textHeader align=center></td>\n";
                        print "       <td width=20% class=textHeader align=center>Agent</td>\n";
                        print "       <td width=20% class=textHeader align=center>Status</td>\n";
                        print "       <td width=20% class=textHeader align=center>Calls</td>\n";
                        print "       <td width=20% class=textHeader align=center></td>\n";
                        print "      </tr>\n";
			reset($Info);
			foreach ($Info as $ArrayKey => $Array) {
                                if (preg_match("/agent/i",$ArrayKey)) {
                                		preg_match("/([0-9]+)/i",$ArrayKey,$Parse);
						$Agent = $Parse[1];
                                                print "      <tr>\n";
                                                print "       <td width=20%></td>\n";
                                                print "       <td width=20% align=center>".$Agent."</td>\n";
                                                print "       <td width=20% align=center><b>".$Array["status"]."</b></td>\n";
                                                print "       <td width=20% align=center>".$Array["calls"]."</td>\n";
                                                print "       <td width=20%></td>\n";
                                                print "      </tr>\n";
                                }
                        }

                        print "      <tr>\n";
                        print "      </tr>\n";
                        print "     </table>\n";
                        print "     <table width=100% cellpadding=0 cellspacing=0>\n";
                        print "      <tr>\n";
                        print "       <td><br><br></td>\n";
                        print "      </tr>\n";
                        print "      <tr>\n";
                        print "       <td class=textHeader align=center colspan=5>$Queue Caller Info</td>\n";
                        print "      </tr>\n";
                        print "      <tr>\n";
                        print "       <td><br></td>\n";
                        print "      </tr>\n";
                        print "      <tr>\n";
                        print "       <td width=25% class=textHeader align=center></td>\n";
                        print "       <td width=20% class=textHeader align=center>Caller Number</td>\n";
                        print "       <td width=10% class=textHeader align=center>Position</td>\n";
                        print "       <td width=20% class=textHeader align=center>Holdtime</td>\n";
                        print "       <td width=25% class=textHeader align=center></td>\n";
                        print "      </tr>\n";
			reset($Info);
			foreach ($Info as $ArrayKey => $Array) {
                                if (preg_match("/caller/i",$ArrayKey)) {
                                		preg_match("/([0-9]+)/i",$ArrayKey,$Parse);
						$Position = $Parse[1];
						$CID = $Array["calleridname"]."<".$Array["calleridnum"].">";
                                                print "      <tr>\n";
                                                print "       <td width=25%></td>\n";
                                                print "       <td width=20% align=center><b>$CID</b></td>\n";
                                                print "       <td width=10% align=center><b>$Position</td>\n";
                                                print "       <td width=20% align=center>".$Array["wait"]."</td>\n";
                                                print "       <td width=25%></td>\n";
                                                print "      </tr>\n";
                                }
                        }

                        print "      <tr>\n";
                        print "      </tr>\n";
                        print "     </table>\n";
			print "     <input type=hidden id=idQueue name=vQueue>\n";
			print "     <input type=hidden id=idQAction name=vQAction>\n";
			print "     <input type=hidden id=idQAgent name=vQAgent>\n";
                        print "    </td>\n";
                        print "   </tr>\n";
		} else {
			$Query = mysqli_query($DB,$QString); 
			$Result = mysqli_num_rows($Query);
			if ($Result > 0) {
				while ($QRow = mysqli_fetch_array($Query)) {
					$TotalDuration = $TotalDuration+$QRow["duration"];
					$TotalBillable = $TotalBillable+$QRow["billsec"];
					$count++;
				}
			}

			$count--;
			$TotalTime = GetHMS($TotalDuration);

			print "   <tr>\n";
			print "    <td><br><br><br>\n";
			print "   </tr>\n";
			print "   <tr>\n";
			print "    <td>\n";
			print "     <table width=100% cellpadding=0 cellspacing=0>\n";
			print "      <tr>\n";
			print "       <td width=50% align=center><b>Number of Calls</b></td>\n";
			print "       <td width=50% align=center><b>Duration</b></td>\n";
			print "      </tr>\n";
			print "      <tr>\n";
			print "       <td width=50% align=center>".$count."</td>\n";
			print "       <td width=50% align=center>$TotalTime</td>\n";
			print "      </tr>\n";
			print "     </table>\n";
			print "    </td>\n";
			print "   </tr>\n";
		}
		print "   <tr>\n";
		print "    <td><br><br><br><br>\n";
		print "   </td></tr>\n";
		print "   <tr>\n";
		print "    <td><br><br><br></td>\n";
		print "   </tr>\n";
		print "  </table>\n";
	} else if($_POST["vDetailedReport"] == "on") {
		print "   <tr>\n";
		print "    <td>\n";
		print "     <table width=100% cellpadding=0 cellspacing=0>\n";
		print "      <tr bgcolor=#a5a5a5 class=textHeader>\n";
		print "       <td align=center width=5%><b>Call</b></td>\n";
		print "       <td align=center width=20%><b>Call Date</b></td>\n";
		print "       <td align=center width=20%><b>CallerID</b></td>\n";
		print "       <td align=center width=15%><b>Call Source</b></td>\n";
		print "       <td align=center width=10%><b>Extension</b></td>\n";
		print "       <td align=center width=10%><b>Duration</b></td>\n";
		print "       <td align=center width=10%><b>Disposition</b></td>\n";
		print "       <td align=center width=10%><b>Recording</b></td>\n";
		print "      </tr>\n";
		print "     </table>\n";
		print "    </td>\n";
		print "   </tr>\n";
		print "   <tr>\n";
		print "    <td>\n";
		print "     <div id=ScrollArea style=\"overflow:auto;\" onScroll=SaveScroll()>\n";
		print "     <table width=100% cellpadding=0 cellspacing=0>\n";
		$Query = mysqli_query($DB,$QString); 
		$Result = mysqli_num_rows($Query);
		if ($Result > 0) {
			while ($QRow = mysqli_fetch_array($Query)) {
				$CallDate = trim($QRow["calldate"]);
				$CLID = trim($QRow["clid"]);
				$channel = trim($QRow["channel"]);
				$Recording = $QRow["recording"];
				$SRC = trim($QRow["src"]);
				$Disposition = trim($QRow["disposition"]);
				$Lastdata = trim($QRow["lastdata"]);
				if (preg_match("/im-sorry/i",$Lastdata)) {
					$Disposition = "FAILED";
				}
				if ($QueryType == "callin") {
					$LastApp = $QRow["lastapp"];
					if (preg_match("/queue/i",$LastApp)) {
						$Temp = $QRow["lastdata"];
						preg_match("/([^,]+)/i",$Temp,$Parse);
						$Queue = $Parse[1];
					} else {
						$Queue = "NA";
					}
					$DST = $QRow["dstchannel"];
					if (preg_match("/([0-9]+)@faxdetect/i",$DST,$Parse)) {
						$DST = "Direct(".$Parse[1].")";
					} else if (preg_match("/SIP\/([0-9]+)/i",$DST,$Parse)) {
						$DST = $Parse[1];
					} else if (preg_match("/local\/([0-9]+)@/i",$DST,$Parse)) {
						$DST = $Parse[1];
					} else if (preg_match("/IAX2\/([0-9]+)/i",$DST,$Parse)) {
						$DST = "Fax(".$Parse[1].")";
					} else if (preg_match("/0901b([0-9]+)/i",$DST,$Parse)) {
						$DST = "VM(".$Parse[1].")";
					} else if ("foo$DST" == "foo") {
						$DST = "VM".$QRow["dst"];
					}
				} else {
					if (!preg_match("/Local\/([0-9]+)@/i",$QRow["channel"],$Parse)) {
						preg_match("/SIP\/([0-9]+)/i",$QRow["channel"],$Parse);
					}
					$SRC = $Parse[1];
					$DST = substr(trim($QRow["dst"]),-10);
				}
				$Duration = $QRow["duration"];
				$TotalDuration = $TotalDuration+$Duration;
				$TotalBillable = $TotalBillable+$QRow["billsec"];
				$TimeSTR = GetHMS($Duration);
				print "      <tr>\n";
				print "       <td align=center width=5%>$count</td>\n";
				print "       <td align=center width=20%>$CallDate</td>\n";
				print "       <td align=center width=20%>$CLID</td>\n";
				print "       <td align=center width=15%>$SRC</td>\n";
				print "       <td align=center width=10%>$DST</td>\n";
				print "       <td align=center width=10%>$TimeSTR</td>\n";
				print "       <td align=center width=10%>$Disposition</td>\n";
				$Filename = "record/" . $Recording . ".gsm";
				$Filename2 = "record/" . $Recording . ".wav";
				if ($Recording != "" && file_exists($Filename)) {
					print "       <td align=center width=10%><img height=15 width=15 src=images/play.jpg onclick=\"OpenPlayer('$CallDate','$QueryType','$SRC','$DST','$Filename')\"></td>\n";
				} else if ($Recording != "" && file_exists($Filename2)) {
					print "       <td align=center width=10%><img height=15 width=15 src=images/play.jpg onclick=\"OpenPlayer('$CallDate','$QueryType','$SRC','$DST','$Filename2')\"></td>\n";
				} else {
					print "       <td align=center width=10%></td>\n";
				}
				print "      </tr>\n";
				$count++;
			}
		}
		$count--;
		$TimeSTR = GetHMS($TotalDuration);
		print "     </table>\n";
		print "     </div>\n";
		print "    </td>\n";
		print "   </tr>\n";
		print "   <tr>\n";
		print "    <td>\n";
		print "     <hr width=100%>\n";
		print "    </td>\n";
		print "   </tr>\n";
		print "   <tr>\n";
		print "    <td>\n";
		print "     <table width=100% cellpadding=0 cellspacing=0>\n";
		print "      <tr>\n";
		print "       <td align=center width=5%><b>".$count."</b></td>\n";
		print "       <td align=center width=20%></td>\n";
		print "       <td align=center width=20%></td>\n";
		print "       <td align=center width=15%></td>\n";
		print "       <td align=center width=10%></td>\n";
		print "       <td align=center width=10%><b>$TimeSTR</b></td>\n";
		print "       <td align=center width=10%></td>\n";
		print "       <td align=center width=10%></td>\n";
		print "      </tr>\n";
		print "     </table>\n";
		print "    </td>\n";
		print "   </tr>\n";
	}
	DBDisconnect($DB);
}
?>
