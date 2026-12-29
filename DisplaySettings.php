<?
include_once ("./Common.php");

function DisplaySettingsPage () {

	session_start();
	$USER = $_SESSION['USERNAME'];

	print "<head>\n";
	print " <link href=main.css rel=stylesheet>\n";
	print " <script type=text/javascript src=javascripts.js></script>\n";
	print "</head>\n";

	print "<body leftmargin=0 topmargin=0 marginwidth=0 marginheight=0 bgcolor=#a9a9a9>\n";
	print " <form action=SettingsCGI.php method=post name=fmTitle>\n";
	print "  <table width=100% cellspacing=0 cellpadding=0>\n";
	print "   <tr>\n";
	print "    <td>\n";
	DisplayHeader("Settings");
	print "    </td>\n";
	print "   </tr>\n";
	print "   <tr>\n";
	print "    <td>\n";
	print "     <table width=100% cellspacing=0 cellpadding=0>\n";
	print "      <tr>\n";
	print "       <td width=20% valign=top>\n";
	DisplayActionSettings();
	print "       </td>\n";
	print "       <td valign=top>\n";
	DisplayBodySettings();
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

function DisplayActionSettings() {
	$USER = $_SESSION['USERNAME'];
	$DB = DBConnect("phoneinfo");
        $Query = "select state from features where phone=$USER and feature='findme'";
        $PrefQ = mysqli_query($DB,$Query);
	$FMState = 1;
        if (mysqli_num_rows($PrefQ) > 0) {
                $QRow = mysqli_fetch_array($PrefQ);
                $FMState = $QRow["state"];
	}
	DBDisconnect($DB);
        print "        <table align=left bgcolor=#f5f5f5 width=100% cellpadding=1 cellspacing=0 border=0>\n";
        print "         <tr>\n";
        print "          <td valign=top rowspan=2 width=100% style=\"padding: 5px; border-right: #aaaaaa 1px solid;\" bgcolor=#f5f5f5>\n";
        print "           <table cellpadding=3 cellspacing=0 border=0 width=100%>\n";
        print "            <tr>\n";
        print "             <td class=textMenuHeader>Actions - General</td>\n";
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
        print "             <td class=textMenuHeader>Actions - Voicemail</td>\n";
        print "            </tr>\n";
	print "            <tr>\n";
        print "             <td class=textMenuItem background=images/menu_line.gif>\n";
	print "              <a id=idAddCID href=javascript:SubmitAction('AddCID')>Add Voicemail CID: </a>\n";
	print "              <input type=text name=vVmCID maxlength=10 size=10 value=>\n";
	print "             </td>\n";
        print "            </tr>\n";
	if (GetPriv($USER,"SET_findme") == 1) {
		print "            <tr>\n";
		print "             <td class=textMenuHeader>Actions - Findme/Followme</td>\n";
		print "            </tr>\n";
		print "            <tr>\n";
		print "             <td class=textEditTitle background=images/menu_line.gif>\n";
		if ($FMState == 0) {
			print "              Enable Findme/Followme: <input type=checkbox onClick=SubmitAction('ToggleFindme') name=vFMEnabled checked>\n";
			$Visibility = "visible";
		} else {
			print "              Enable Findme/Followme: <input type=checkbox onClick=SubmitAction('ToggleFindme') name=vFMEnabled>\n";
			$Visibility = "hidden";
		}
		print "             </td>\n";
		print "            </tr>\n";
		print "            <tr style=\"visibility:$Visibility\">\n";
		print "             <td class=textMenuItem background=images/menu_line.gif>\n";
		print "              &nbsp;&nbsp;&nbsp;&nbsp;<a id=idFindmeCID href=javascript:SubmitAction('AddFindme')>Add Findme Number: </a>\n";
		print "              <input type=text name=vFindmeCID maxlength=12 size=12 value=>\n";
		print "             </td>\n";
		print "            </tr>\n";
	}
	print "            <tr>\n";
	print "             <td class=textMeunItem background=images/menu_line.gif></td>\n";
	print "            </tr>\n";
	print "	           <tr>\n";
	print "             <td></td>\n";
	print "            </tr>\n";
        print "            <tr>\n";
        print "             <td></td>\n";
        print "            </tr>\n";
        print "            <tr>\n";
        print "             <td></td>\n";
        print "            </tr>\n";
	print "	           <tr>\n";
        print "             <td align=right>\n";
        print "               <input type=submit name=vReset value=Reset>\n";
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
	print "        <input type=hidden name=vForm value=Settings>\n";
}

function DisplayBodySettings () {
	$Ext = $_SESSION['USERNAME'];
	$FindmeCID = $_POST["vActiveFMCID"];
	$DB = DBConnect("phoneinfo");
	$Query = "select * from prefs where phone=$Ext";
	$PrefQ = mysqli_query($DB,$Query);
	if (mysqli_num_rows($PrefQ) > 0) {
		$QRow = mysqli_fetch_array($PrefQ);
		$Rings = $QRow["rings"] / 5;
		$Fwd = $QRow["fwd"];
		$MOH = $QRow["moh"];
	} else {
		$CMD = "insert into prefs (phone,rings,fwd,moh) values ('$Ext','15','','1')";
		$RC = mysqli_query($DB,$CMD);
	}
	$i = 0;
	$Query = "select * from vmCIDs where phone=$Ext";
	$VmCIDQ = mysqli_query($DB,$Query);
	while ($QRow = mysqli_fetch_array($VmCIDQ)) {
		$VmCIDs[$i++]=$QRow["CID"];
	}
	$Query = "select * from findme where phone=$Ext order by ordernum";
	$FindmeQ = mysqli_query($DB,$Query);
	while ($QRow = mysqli_fetch_array($FindmeQ)) {
		$FMCID=$QRow["followme"];
		$FindmeInfo[$FMCID]["ordernum"]=$QRow["ordernum"];
		$FindmeInfo[$FMCID]["rings"]=$QRow["rings"];
		$FindmeInfo[$FMCID]["active"]=$QRow["active"];
	}
        $Query = "select state from features where phone=$Ext and feature='findme'";
        $PrefQ = mysqli_query($DB,$Query);
	$FMState = 1;
        if (mysqli_num_rows($PrefQ) > 0) {
                $QRow = mysqli_fetch_array($PrefQ);
                $FMState = $QRow["state"];
	}
	if ($FMState == 0) {
		$Visibility="visible";
	} else {
		$Visibility="hidden";
	}
	DBChange($DB,"asterisk");
	$Query = "select * from voicemail_conf where mailbox=$Ext";
	$PrefQ = mysqli_query($DB,$Query);
	if (mysqli_num_rows($PrefQ) > 0) {
		$QRow = mysqli_fetch_array($PrefQ);
		$Passwd = $QRow["password"];
		$Email = $QRow["email"];
		$Pager = $QRow["pager"];
		$Attach = $QRow["attach"];
		$Envelope = $QRow["envelope"];
		$SayCID = $QRow["saycid"];
		$Operator = $QRow["operator"];
		$OpExten = $QRow["opexten"];
		$Review = $QRow["review"];
		$Delete = $QRow["deletevoicemail"];
	}
	DBDisconnect($DB);

	print "        <table width=100% cellpadding=0 cellspacing=0 align=left>\n";
	print "         <tr class=textSubHeaderDark>\n";
	print "         </tr>\n";
	print "         <tr>\n";
	print "          <td align=center bgcolor=#00438C class=textHeaderDark>\n";
	print "           <strong>Phone/Voicemail Settings</strong>\n";
	print "          </td>\n";
	print "         </tr>\n";
	print "         <tr bgcolor=#6d88ad class=textSubHeaderDark>\n";
	print "          <td align=center>Phone Settings</td>\n";
	print "         </tr>\n";
	print "         <tr>\n";
	print "          <td>\n";
	print "           <table width=100% cellpadding=0 cellspacing=0 align=left>\n";
	print "            <tr bgcolor=#F5F5F5>\n";
	print "             <td width=45%>\n";
	print "              <font class=textEditTitle>Rings</font><br>\n";
	print "              <font class=mini>Number of rings before going to voicemail.</font>\n";
	print "             </td>\n";
	$DA = "";
	if (GetPriv($Ext,"SET_rings") == 0) {
		$DA = "disabled";
	}
	print "             <td>\n";
	print "              <input $DA type=text name=vRings maxlength=2 size=2 value=$Rings>\n";
	print "             </td>\n";
	print "            </tr>\n";
	print "            <tr bgcolor=#E5E5E5>\n";
	print "             <td width=45%>\n";
	print "              <font class=textEditTitle>Forwarding Number</font><br>\n";
	print "              <font class=mini>Inbound calls are forwarded to this number.</font>\n";
	print "             </td>\n";
	$DA = "";
	if (GetPriv($Ext,"SET_fwd") == 0) {
		$DA = "disabled";
	}
	print "             <td>\n";
	print "              <input $DA type=text name=vFwd maxlength=11 size=11 value=$Fwd>\n";
	print "             </td>\n";
	print "            </tr>\n";
	print "            <tr bgcolor=#F5F5F5>\n";
	print "             <td width=45%>\n";
	print "              <font class=textEditTitle>Music On Hold</font><br>\n";
	print "              <font class=mini>Determines whether remote party hears music when put on hold.</font>\n";
	print "             </td>\n";
	print "             <td>\n";
	$DA = "";
	if (GetPriv($Ext,"SET_moh") == 0) {
		$DA = "disabled";
	}
	if ($MOH) {
		print "              <input $DA type=checkbox name=vMOH checked>\n";
	} else {
		print "              <input $DA type=checkbox name=vMOH>\n";
	}
	print "             </td>\n";
	print "            </tr>\n";
	print "           </table>\n";
	print "          </td>\n";
	print "         </tr>\n";
	print "         <tr bgcolor=#6d88ad class=textSubHeaderDark>\n";
	print "          <td align=center>Voicemail Settings</td>\n";
	print "         </tr>\n";
	print "         <tr>\n";
	print "          <td>\n";
	print "	          <table width=100% cellpadding=0 cellspacing=0 align=left>\n";
	print "            <tr bgcolor=#E5E5E5>\n";
	print "             <td width=45%>\n";
	print "              <font class=textEditTitle>Password</font><br>\n";
	print "              <font class=mini>Voicemail password.</font>\n";
	print "             </td>\n";
	print "             <td>\n";
	print "              <input type=text name=vPass maxlength=10 size=15 value=$Passwd>\n";
	print "             </td>\n";
	print "            </tr>\n";
        print "            <tr bgcolor=#F5F5F5>\n";
        print "             <td width=45%>\n";
        print "              <font class=textEditTitle>Email Notification</font><br>\n";
        print "              <font class=mini>Email address where voicemail notifications are delivered.</font>\n";
        print "             </td>\n";
	$DA = "";
	if (GetPriv($Ext,"VM_email") == 0) {
		$DA = "readonly=readonly";
	}
        print "             <td>\n";
        print "              <input $DA type=text name=vEmail maxlength=50 size=40 value=$Email>\n";
        print "             </td>\n";
        print "            </tr>\n";
        print "            <tr bgcolor=#E5E5E5>\n";
        print "             <td width=45%>\n";
        print "              <font class=textEditTitle>Attach Option</font><br>\n";
        print "              <font class=mini>Attach voicemail to e-mail notification.</font>\n";
        print "             </td>\n";
        print "             <td>\n";
	$DA = "";
	if (GetPriv($Ext,"VM_attach") == 0) {
		$DA = "disabled";
	}
	if ($Attach == "yes") {
		print "              <input $DA type=checkbox name=vAttach value=$Attach checked>\n";
	} else {
		print "              <input $DA type=checkbox name=vAttach value=$Attach>\n";
	}
        print "             </td>\n";
        print "            </tr>\n";
        print "            <tr bgcolor=#F5F5F5>\n";
        print "             <td width=45%>\n";
        print "              <font class=textEditTitle>Envelope Option</font><br>\n";
        print "              <font class=mini>Play message date/time before playing message content.</font>\n";
        print "             </td>\n";
        print "             <td>\n";
	$DA = "";
	if (GetPriv($Ext,"VM_envelope") == 0) {
		$DA = "disabled";
	}
	if ($Envelope == "yes") {
		print "              <input $DA type=checkbox name=vEnvelope value=$Envelope checked>\n";
	} else {
		print "              <input $DA type=checkbox name=vEnvelope value=$Envelope>\n";
	}
        print "             </td>\n";
        print "            </tr>\n";
        print "            <tr bgcolor=#E5E5E5>\n";
        print "             <td width=45%>\n";
        print "              <font class=textEditTitle>SayCID Option</font><br>\n";
        print "              <font class=mini>Say Caller-ID when listening to voicemail message.</font>\n";
        print "             </td>\n";
        print "             <td>\n";
	$DA = "";
	if (GetPriv($Ext,"VM_saycid") == 0) {
		$DA = "disabled";
	}
	if ($SayCID == "yes") {
		print "              <input $DA type=checkbox name=vSayCID value=$SayCID checked>\n";
	} else {
		print "              <input $DA type=checkbox name=vSayCID value=$SayCID>\n";
	}
        print "             </td>\n";
        print "            </tr>\n";
        print "            <tr bgcolor=#F5F5F5>\n";
        print "             <td width=45%>\n";
        print "              <font class=textEditTitle>Operator Option</font><br>\n";
        print "              <font class=mini>Allow caller to \"zero out\" to an operator during voicemail.</font>\n";
        print "             </td>\n";
        print "             <td>\n";
	$DA = "";
	$RO = "";
	if (GetPriv($Ext,"VM_operator") == 0) {
		$DA = "disabled";
		$RO = "readonly=readonly";
	}
	if ($Operator == "yes") {
		print "              <input $DA type=checkbox name=vOperator value=$Operator checked onChange=SetOpExtenVisibility()>\n";
	} else {
		print "              <input $DA type=checkbox name=vOperator value=$Operator onChange=SetOpExtenVisibility()>\n";
	}
        print "             </td>\n";
        print "            </tr>\n";

      	print "            <tr bgcolor=#E5E5E5>\n";
        print "             <td>\n";
        print "              &nbsp - <font class=textEditTitle>Operator</font><br>\n";
        print "              &nbsp&nbsp&nbsp&nbsp<font class=mini>Contains operator extension to exit to if caller presses 0.</font>\n";
        print "             </td>\n";
        print "             <td>\n";
        print "              <input $RO type=text name=vVMOpExten size=4 maxlength=4 value=$OpExten>\n";
        print "             </td>\n";
        print "            </tr>\n";

        print "            <tr bgcolor=#F5F5F5>\n";
        print "             <td width=45%>\n";
        print "              <font class=textEditTitle>Review Option</font><br>\n";
        print "              <font class=mini>Allow caller to review/rerecord message before sending it.</font>\n";
        print "             </td>\n";
        print "             <td>\n";
	$DA = "";
	if (GetPriv($Ext,"VM_review") == 0) {
		$DA = "disabled";
	}
	if ($Review == "yes") {
		print "              <input $DA type=checkbox name=vReview value=$Review checked>\n";
	} else {
		print "              <input $DA type=checkbox name=vReview value=$Review>\n";
	}
        print "             </td>\n";
        print "            </tr>\n";
        print "            <tr bgcolor=#E5E5E5>\n";
        print "             <td width=45%>\n";
        print "              <font class=textEditTitle>Delete Option</font><br>\n";
        print "              <font class=mini>Voicemail is deleted from server after it is sent via e-mail.</font>\n";
        print "             </td>\n";
        print "             <td>\n";
	$DA = "";
	if (GetPriv($Ext,"VM_delete") == 0) {
		$DA = "disabled";
	}
	if ($Delete == "yes") {
		print "              <input $DA type=checkbox name=vDelete value=$Delete checked>\n";
	} else {
		print "              <input $DA type=checkbox name=vDelete value=$Delete>\n";
	}
        print "             </td>\n";
        print "            </tr>\n";
	print "            <tr bgcolor=#F5F5F5>\n";
	print "             <td width=45%>\n";
	print "              <font class=textEditTitle>Voicemail CallerID List</font><br>\n";
	print "              <font class=mini>Contains a list of calling numbers exempt from voicemail authentication.</font>\n";
	print "             </td>\n";
	$DA = "";
	if (GetPriv($Ext,"VM_vmcid") == 0) {
		$DA = "disabled";
	}
        print "             <td>\n";
	if ($DA == "disabled") {
		print "              Delete CID\n";
	} else {
		print "              <a href=javascript:SubmitAction('DeleteCID')>Delete CID</a>\n";
	}
	print "              <select $DA class=textTiny name=vDelVmCID size=1 style=\"width: 125px\">\n";
	if ($VmCIDs != NULL) {
		for ($i=0; $i<sizeof($VmCIDs); $i++) {
			$VmCID = $VmCIDs[$i];
			print "               <option value=$VmCID>$VmCID</option>\n";
		}
	} else {
		print "               <option value=></option>\n";
	}
        print "              </select>\n";
        print "             </td>\n";
	print "            </tr>\n";
	if (GetPriv($Ext,"SET_findme") == 1) {
		print "            <tr style=\"visibility:$Visibility\" bgcolor=#E5E5E5>\n";
		print "             <td width=45%>\n";
		print "              <font class=textEditTitle>Findme/Followme List</font><br>\n";
		print "              <font class=mini>Contains a list of numbers to try before going to voicemail.</font>\n";
		print "             </td>\n";
		print "             <td>\n";
		print "              <a href=javascript:SubmitAction('DeleteFindme')>Delete</a>\n";
		print "              <select $DA class=textTiny onChange=SubmitAction() name=vActiveFMCID size=1 style=\"width: 125px\">\n";
		if ($FindmeCID == "") {
			$FindmeCID = "NO1";
		}
		foreach ($FindmeInfo as $Findme => $FindmeValues) {
			if ($FindmeCID == $Findme || $FindmeCID == "NO1") {
				$Order = $FindmeValues["ordernum"];
				$Rings = $FindmeValues["rings"];
				$Active = $FindmeValues["active"];
				print "               <option selected value=$Findme>$Findme</option>\n";
			} else {
				print "               <option value=$Findme>$Findme</option>\n";
			}
		}
		print "              </select>\n";
		print "              Order: <input type=text onKeyUp=SubmitAction('SaveFindme') name=vFMOrder maxlength=2 size=2 value=$Order>\n";
		print "              &nbsp;Rings: <input type=text onKeyUp=SubmitAction('SaveFindme') name=vFMRings maxlength=2 size=2 value=$Rings>\n";
		if ($Active == 1) {
			print "              &nbsp;Active: <input type=checkbox onChange=SubmitAction('SaveFindme') name=vFMActive checked>\n";
		} else {
			print "              &nbsp;Active: <input type=checkbox onChange=SubmitAction('SaveFindme') name=vFMActive>\n";
		}
		print "             </td>\n";
		print "            </tr>\n";
	}
	print "	          </table>\n";
	print "          </td>\n";
	print "         </tr>\n";
	print "        </table>\n";
}
?>
