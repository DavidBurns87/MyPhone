<?
include_once("Common.php");
include_once("DisplayStatus.php");
include_once("DisplayVoicemail.php");
include_once("DisplaySettings.php");
include_once("DisplayBuddies.php");
include_once("DisplayDirectory.php");
include_once("DisplayReports.php");
include_once("DisplayContacts.php");

$USER = $_SESSION['USERNAME'];
$Form = $_POST["vForm"];

session_start();
header("Expires: -1");
header("Cache-Control: no-cache,no-store");

if (isset($_POST["vStatus_x"])) {
	DisplayStatusPage();
} else if (isset($_POST["vVoicemail_x"])) {
	DisplayVoicemailPage();
} else if (isset($_POST["vSettings_x"])) {
	DisplaySettingsPage();
} else if (isset($_POST["vBuddies_x"])) {
	DisplayBuddiesPage();
} else if (isset($_POST["vDirectory_x"])) {
	DisplayDirectoryPage();
} else if (isset($_POST["vReports_x"])) {
	DisplayReportsPage();
} else if (isset($_POST["vContacts_x"])) {
	DisplayContactsPage();
} else {
	SettingsCGI();
}

function SettingsCGI() {
	$Action = $_POST["vAction"];
	$USER = $_SESSION['USERNAME'];

	if (isset($_POST["vSubmit"])) {
		$Rings = $_POST["vRings"] * 5;
		$Forward = $_POST["vFwd"];
		$Oncall = $_POST["vOncall"];
		$Forward = preg_replace ("/-/i","",$Forward);
		$Oncall = preg_replace ("/-/i","",$Oncall);
		if (strlen($Forward) == 8 || (strlen($Forward) == 11 && preg_match('/^9/i',$Forward)) || strlen($Forward) == 12 || preg_match('/^90/i',$Forward)) {
                        $Forward = preg_replace ("/^9/i","",$Forward);
                }
		if (strlen($Oncall) == 8 || (strlen($Oncall) == 11 && preg_match('/^9/i',$Oncall)) || strlen($Oncall) == 12 || preg_match('/^90/i',$Oncall)) {
                        $Oncall = preg_replace ("/^9/i","",$Oncall);
                }

		$MOH = $_POST["vMOH"];
		if ($MOH == "on") {
			$MOH = 1;
		} else {
			$MOH = 0;
		}
		$Passwd = $_POST["vPass"];
		$Pager = $_POST["vPager"];
		$Email = $_POST["vEmail"];
		if (isset($_POST["vAttach"])) {
			$Attach = "yes";
		} else {
			$Attach = "no";
		}
		if (isset($_POST["vEnvelope"])) {
			$Envelope = "yes";
		} else {
			$Envelope = "no";
		}
		if (isset($_POST["vSayCID"])) {
			$SayCID = "yes";
		} else {
			$SayCID = "no";
		}
		if (isset($_POST["vOperator"])) {
			$Operator = "yes";
		} else {
			$Operator = "no";
		}
		if (isset($_POST["vReview"])) {
			$Review = "yes";
		} else {
			$Review = "no";
		}
		if (isset($_POST["vDelete"])) {
			$Delete = "yes";
		} else {
			$Delete = "no";
		}
		$OpExten = $_POST["vVMOpExten"];

		$DB = DBConnect("phoneinfo");
		$SQLcmd = "update prefs set rings='$Rings',fwd='$Forward',moh='$MOH' where phone='$USER'";
		$RC = mysqli_query($DB,$SQLcmd);
		$VmCID = $_POST["vVmCID"];
		if ($VmCID != "") {
			$SQLcmd = "insert into vmCIDs values ('$USER','$VmCID')";
print "$SQLcmd<br>\n";
			$RC = mysqli_query($DB,$SQLcmd);
		}
		DBChange($DB,"asterisk");
		$SQLcmd = "update voicemail_conf set password='$Passwd',email='$Email',pager='$Pager',attach='$Attach',envelope='$Envelope',saycid='$SayCID',operator='$Operator',opexten='$OpExten',review='$Review',deletevoicemail='$Delete' where mailbox='$USER'";
		$RC = mysqli_query($DB,$SQLcmd);
		$SQLcmd = "delete from oncall where exten='$USER'";
		$RC = mysqli_query($DB,$SQLcmd);
		$SQLcmd = "insert into oncall values ('$USER','$Oncall','')";
		$RC = mysqli_query($DB,$SQLcmd);
		DBDisconnect($DB);
	} else if ($Action == "AddCID") {
		$DB = DBConnect("phoneinfo");
		$VmCID = $_POST["vVmCID"];
		$SQLcmd = "insert into vmCIDs values ('$USER','$VmCID')";
		$RC = mysqli_query($DB,$SQLcmd);
		DBDisconnect($DB);
	} else if ($Action == "DeleteCID") {
		$DB = DBConnect("phoneinfo");
		$VmCID = $_POST["vDelVmCID"];
		$SQLcmd = "delete from vmCIDs where phone='$USER' and CID='$VmCID'";
		$RC = mysqli_query($DB,$SQLcmd);
		DBDisconnect($DB);
	} else if ($Action == "AddFindme") {
		$FindmeCID = preg_replace ("/-/i","",$_POST["vFindmeCID"]);
		if ($FindmeCID != "") {
			$DB = DBConnect("phoneinfo");
/*			if (strlen($FindmeCID) == 8 || (strlen($FindmeCID) == 11 && preg_match('/^9/i',$FindmeCID)) || strlen($FindmeCID) == 12 || preg_match('/^90/i',$FindmeCID)) {
				$FindmeCID = preg_replace ("/^9/i","",$FindmeCID);
			}*/
			$Query = "select * from findme where phone='$USER' order by ordernum";
			$FindmeQ = mysqli_query($DB,$Query);
			while ($QRow = mysqli_fetch_array($FindmeQ)) {
				$Order=$QRow["ordernum"];
			}
			$Order++;
			$SQLcmd = "insert into findme values ('$USER','$FindmeCID','1','$Order','3')";
			$RC = mysqli_query($DB,$SQLcmd);
			DBDisconnect($DB);
		}
	} else if ($Action == "DeleteFindme") {
		$DB = DBConnect("phoneinfo");
		$FindmeCID = $_POST["vActiveFMCID"];
		$_POST["vActiveFMCID"] = "";
		$SQLcmd = "delete from findme where phone='$USER' and followme='$FindmeCID'";
		$RC = mysqli_query($DB,$SQLcmd);
		DBDisconnect($DB);
	} else if ($Action == "SaveFindme") {
		$DB = DBConnect("phoneinfo");
		$CID = $_POST["vActiveFMCID"];
		$Rings = $_POST["vFMRings"];
		$Order = $_POST["vFMOrder"];
		$Active = $_POST["vFMActive"];
		if ($Active == "on") {
			$Active = 1;
		} else {
			$Active = 0;
		}
		$SQLcmd = "update findme set rings='$Rings',ordernum='$Order',active='$Active' where phone='$USER' and followme='$CID'";
		$RC = mysqli_query($DB,$SQLcmd);
		DBDisconnect($DB);
	} else if ($Action == "ToggleFindme") {
		$DB = DBConnect("phoneinfo");
		$Enabled = $_POST["vFMEnabled"];
		if ($Enabled == "on") {
			$Enabled = 0;
		} else {
			$Enabled = 1;
		}
		$Query = "select state from features where phone='$USER' and feature='findme'";
		$PrefQ = mysqli_query($DB,$Query);
		if (mysqli_num_rows($PrefQ) > 0) {
			$SQLcmd = "update features set state='$Enabled' where phone='$USER' and feature='findme'";
		} else {
			$SQLcmd = "insert into features values ('$USER','findme','$Enabled')";
		}
		$RC = mysqli_query($DB,$SQLcmd);
		DBDisconnect($DB);
	}

	DisplaySettingsPage();
}
?>
