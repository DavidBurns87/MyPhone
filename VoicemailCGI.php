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
$Action = $_POST["vAction"];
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
	VoicemailCGI();
}

function VoicemailCGI() {
	$Action = $_POST["vAction"];

	if ($Action == "Move") {
		MoveMsg ();
	} else if ($Action == "Delete") {
		DeleteMsg ();
	} else if ($Action == "VMail") {
		VMailMsg ();
	} else if ($Action == "EMail") {
		EMailMsg ();
	}

	DisplayVoicemailPage();
}

function DeleteMsg() {
	$USER = $_SESSION['USERNAME'];
	$Folder = $_POST["vActiveFolder"];
	$Dir = "./vm/$USER/$Folder";
	$Selected = GetSelected ();

	foreach ($Selected as $SFNum) {
		$FileName = sprintf("msg%04d", $SFNum);
		system ("rm $Dir/$FileName.*");
        }

        Renumber($Dir);
}

function VMailMsg() {
	$USER = $_SESSION['USERNAME'];
	$Folder = $_POST["vActiveFolder"];
        $Mbox = $_POST["vFwdMbox"];
        $TDir = "./vm/$Mbox/INBOX";
	if (!file_exists($TDir)) {
		system ("cp -rp ./vm/1234 ./vm/$Mbox");
		system ("chown -R apache:apache ./vm/$Mbox");
	}
	$Dir = "./vm/$USER/$Folder";
	$Selected = GetSelected ();

        $Last = GetLastMsgNum($TDir);

	foreach ($Selected as $SFNum) {
		$SrcFile = sprintf("msg%04d", $SFNum);
		$DP = opendir($Dir);
		while ($FileName = readdir($DP)) {
			if (stristr($FileName,$SrcFile)) {
				$FExt = preg_replace("/^msg[0-9]+/i","",$FileName);
				$NewSFNum = sprintf("%04d", $Last);
				$TargetFile = preg_replace("/[0-9]+/i",$NewSFNum,$SrcFile);
				system ("cp $Dir/$FileName $TDir/$TargetFile$FExt");
			}
		}
		$Last++;
	}
}

function EMailMsg() {
	$USER = $_SESSION['USERNAME'];
	$Folder = $_POST["vActiveFolder"];
	$Dir = "./vm/$USER/$Folder";
        $Address = preg_replace ("/ /i","",$_POST["vEmail"]);
	$MsgNumStr = "";
	$Selected = GetSelected ();

	foreach ($Selected as $SFNum) {
		if ($MsgNumStr == "") {
			$MsgNumStr = "$SFNum";
		} else {
			$MsgNumStr .= ",$SFNum";
		}
	}

	if ($MsgNumStr == "") {
		print "<script>alert('ERROR: No messages selected!!!')</script>\n";
	} else {
		$MsgNumStr = "$MsgNumStr:$USER:$Dir";
		print "<head>\n";
		print " <script language=javascript src=javascripts.js></script>\n";
		print " <link href=email.css rel=stylesheet>\n";
		print "</head>\n";
		print "<script>OpenMailPopup('$MsgNumStr')</script>\n";
	}
}

function MoveMsg() {
	$USER = $_SESSION['USERNAME'];
	$Selected = GetSelected ();

	$Folder = $_POST["vActiveFolder"];
	$TFolder = $_POST["vSaveFolder"];
	$Dir = "./vm/$USER/$Folder";
	if ($TFolder != $Folder) {
		$SDir = sprintf("./vm/%s/%s", $USER,$Folder);
		$TDir = sprintf("./vm/%s/%s", $USER,$TFolder);
		$TFNum = -1;
		$TDP = opendir($TDir);
		while ($FileName = readdir($TDP)) {
			if (stristr($FileName,".txt")) {
				$FNumStr = preg_replace("/^[a-z]+|[a-z.]+$/i","",$FileName);
				$FNum = $FNumStr * 1;
				if ($FNum > $TFNum) {
					$TFNum = $FNum;
				}
			}
		}
		closedir($TDP);
		$TFNum++;

		foreach ($Selected as $SFNum) {
			$SFPre = sprintf("msg%04d",$SFNum);
			$TFPre = sprintf("msg%04d",$TFNum);
			$SDP = opendir($SDir);
			while ($FileName = readdir($SDP)) {
				if (stristr($FileName,$SFPre)) {
					$FExt = preg_replace("/$SFPre/i","",$FileName);
					$SFName = "$SDir/$SFPre$FExt";
					$TFName = "$TDir/$TFPre$FExt";
					rename ($SFName,$TFName);
				}
			}
			closedir($SDP);
			$TFNum++;
		}
	}
	Renumber($SDir);
}

function Renumber ($P_Dir) {
	$FList = array();
	$FCnt = 0;
	$DP = opendir($P_Dir);
	while ($FileName = readdir($DP)) {
		if (stristr($FileName,"msg")) {
			$FPre = preg_replace("/.[a-z]+$/i","",$FileName);
			if (!isset($FList[$FPre])) {
				$FList[$FPre] = $FPre;
			}
		}
	}
	closedir($DP);
	ksort($FList);

	foreach ($FList as $FPre) {
		$TFName = sprintf("$P_Dir/msg%04d.txt",$FCnt);
		if (!is_file($TFName)) {
			$DP = opendir($P_Dir);
			while ($FileName = readdir($DP)) {
				if (stristr($FileName,$FPre)) {
					$FExt = preg_replace("/^[a-z0-9]+/i","",$FileName);
					$SName = "$P_Dir/$FileName";
					$TName = sprintf("$P_Dir/msg%04d%s",$FCnt,$FExt);
					rename($SName, $TName);
				}
				unset($FList[$FPre]);
			}
			closedir($DP);
		}
		$FCnt++;
	}
}

function GetLastMsgNum ($P_Dir) {
	$FLast = -1;
	$DP = opendir($P_Dir);
	while ($FileName = readdir($DP)) {
		if (preg("/msg.*txt/i", $FileName)) {
			$FLast++;
		}
	}
	closedir($DP);
	$FLast++;
	return $FLast;
}
?>
