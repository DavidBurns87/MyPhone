<?
include_once("Common.php");
include_once("DisplayStatus.php");
include_once("DisplayVoicemail.php");
include_once("DisplaySettings.php");
include_once("DisplayBuddies.php");
include_once("DisplayDirectory.php");
include_once("DisplayReports.php");
include_once("DisplayContacts.php");

$Action = $_POST["vAction"];
$Form = $_POST["vForm"];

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
	ContactsCGI();
}

function ContactsCGI() {
	$USER = $_GET['USER'];
	$Action = $_POST["vAction"];

        $DB = DBConnect("asterisk");
        $Query = "select mac from nss_conf where name='$USER'";
        $MacQ = mysqli_query($DB,$Query);
        if (mysqli_num_rows($MacQ) > 0) {
                $QRow = mysqli_fetch_array($MacQ);
                $MAC = $QRow["mac"];
                $MACnc = preg_replace("/:/i","",$MAC);
                $Query = "select type from phones where mac='$MAC'";
                $TypeQ = mysqli_query($DB,$Query);
                if (mysqli_num_rows($TypeQ) > 0) {
                        $QRow = mysqli_fetch_array($TypeQ);
                        $Type = $QRow["type"];
		}
	}
	DBDisconnect($DB);

        if (isset($_POST["vSubmit"])) {
		if ($Type == "adtran") {
			SaveSPD ($MACnc,$Type);
		}
		AddSPD ($MACnc,$Type);
	} else if ($Action == "Delete") {
		DeleteSPD ($MACnc,$Type);
	} else if ($Action == "Add") {
		AddSPD ($MACnc,$Type);
	}

	DisplayContactsPage();
}

function DeleteSPD($P_Mac,$P_Type) {
	$Selected = GetSelected ();

	foreach ($Selected as $Item) {
		$DeleteList[$_POST["vSpdButton$Item"]]=1;
        }

	if ($P_Type == "adtran") {
		$FP = fopen ("/tftpboot/directory_".$P_Mac.".txt", "r");
		$i = 0;
		while (!feof($FP)) {
			$Line = trim(fgets($FP, 100));
			preg_match("/^button.([0-9]+)/i",$Line,$Parse);
			if (!isset($DeleteList[$Parse[1]])) {
				$SpeedList[$i++] = $Line;
			}
		}
		fclose($FP);

		$FP = fopen ("/tftpboot/directory_".$P_Mac.".txt", "w");
		foreach ($SpeedList as $Item) {
			fwrite($FP,$Item."\n");
		}
		fclose($FP);
	} else {
		$FP = fopen ("/tftpboot/contacts/".$P_Mac."-directory.xml", "r");
		$i = 0;
		while (!feof($FP)) {
			$Save = 1;
			$Line = trim(fgets($FP, 100));
			if (preg_match("/<item>/i",$Line)) {
				$j = 1;
				while (!preg_match("/</item>/i",$Line)) {
					$TmpList[$j++] = "$Line";
					if (preg_match("/<sd>([^<]+)/i",$Line,$Parse)) {
						if (isset($DeleteList[$Parse[1]])) {
							$Save = 0;
							break;
						}
					}
					$Line = trim(fgets($FP, 100));
				}
				$TmpList[$j++] = "$Line";
				if ($Save == 1) {
					foreach ($TmpList as $Item) {
						$SpeedList[$i++] = $Item;
					}
				}
				unset($TmpList);
			}
		}
		fclose($FP);

		$i = 1;
		$FP = fopen ("/tftpboot/contacts/".$P_Mac."-directory.xml", "w");
		fwrite($FP,"<directory>\n");
		fwrite($FP,"\t<item_list>\n");
		foreach ($SpeedList as $Item) {
			if (preg_match("/item>/i",$Item)) {
				$Item = "\t\t$Item\n";
			} else {
				$Item = "\t\t\t$Item\n";
			}
			if (preg_match("/<sd>[^<]+</sd>/i",$Item)) {
				$Item = "\t\t\t<sd>".$i++."</sd>\n";
			}
			fwrite($FP,$Item);
		}
		fwrite($FP,"\t</item_list>\n");
		fwrite($FP,"</directory>\n");
		fclose($FP);
	}
}

function SaveSPD($P_Mac,$P_Type) {
        while (list ($Name, $Value) = each ($_POST)) {
                if (preg_match("/^vSpdButton([0-9]+)/i",$Name,$Parse)) {
			$Items[$Parse[1]] = $Parse[1];
                }
        }
	if ($P_Type == "adtran") {
		$FP = fopen("/tftpboot/directory_".$P_Mac.".txt","w");
		foreach ($Items as $Item) {
			$FName = $_POST["vSpdFName$Item"];
			$LName = $_POST["vSpdLName$Item"];
			$Number = $_POST["vSpdNumber$Item"];
			$Button = $_POST["vSpdButton$Item"];

			fwrite ($FP,"Button.$Button.Type\t\tSpeed\n");
			fwrite ($FP,"Button.$Button.Label\t\t$FName $LName\n");
			if (strlen($Number) == 10) {
				fwrite ($FP,"Button.$Button.Number\t\t9$Number\n");
			} else if (strlen($Number) == 7) {
				fwrite ($FP,"Button.$Button.Number\t\t9$Number\n");
			} else if (strlen($Number) == 11 && !(preg_match("/^9/i",$Number))) {
				fwrite ($FP,"Button.$Button.Number\t\t9$Number\n");
			} else {
				fwrite ($FP,"Button.$Button.Number\t\t$Number\n");
			}
		}
		fclose($FP);
	} else if ($P_Type == "polycom") {
		$FP = fopen("/tftpboot/contacts/".$P_Mac."-directory.xml","w");
		fwrite($FP,"<directory>\n");
		fwrite($FP,"\t<item_list>\n");

		foreach ($Items as $Item) {
			$FName = $_POST["vSpdFName$Item"];
			$LName = $_POST["vSpdLName$Item"];
			$Number = $_POST["vSpdNumber$Item"];
			$Button = $_POST["vSpdButton$Item"];

			fwrite ($FP,"\t\t<item>\n");
			fwrite ($FP,"\t\t\t<fn>$FName</fn>\n");
			fwrite ($FP,"\t\t\t<ln>$LName</ln>\n");
			fwrite ($FP,"\t\t\t<ct>$Number</ct>\n");
			fwrite ($FP,"\t\t\t<sd>$Button</sd>\n");
			if (isset($_POST["vSpdBW$Item"])) {
				fwrite ($FP,"\t\t\t<bw>1</bw>\n");
			}
			fwrite ($FP,"\t\t</item>\n");
		}

		fwrite($FP,"\t</item_list>\n");
		fwrite($FP,"</directory>\n");
		fclose($FP);
	}
}

function AddSPD($P_Mac,$P_Type) {
	$FName = $_POST["vNewSpdFName"];
	$LName = $_POST["vNewSpdLName"];
	$Number = $_POST["vNewSpdNumber"];
	$Button = $_POST["vNewSpdButton"];

	$Label = "$FName $LName";

	if (preg_match("/[[:alpha:]]+/i",$Label)) {
		if ($P_Type == "adtran") {
			$FP = fopen("/tftpboot/directory_".$P_Mac.".txt","a");
			fwrite ($FP,"Button.$Button.Type\t\tSpeed\n");
			fwrite ($FP,"Button.$Button.Label\t\t$Label\n");
			if (strlen($Number) == 10) {
				fwrite ($FP,"Button.$Button.Number\t\t9$Number\n");
			} else if (strlen($Number) == 7) {
				fwrite ($FP,"Button.$Button.Number\t\t9$Number\n");
			} else if (strlen($Number) == 11 && !(preg_match("/^9/i",$Number))) {
				fwrite ($FP,"Button.$Button.Number\t\t9$Number\n");
			} else {
				fwrite ($FP,"Button.$Button.Number\t\t$Number\n");
			}
			fclose($FP);
		} else if ($P_Type == "polycom") {
			while (list ($Name, $Value) = each ($_POST)) {
				if (preg_match("/^vSpdButton([0-9]+)/i",$Name,$Parse)) {
					$Items[$Parse[1]] = $Parse[1];
				}       
			}               
			$FP = fopen("/tftpboot/contacts/".$P_Mac."-directory.xml","w");
			fwrite($FP,"<directory>\n");
			fwrite($FP,"\t<item_list>\n");

			foreach ($Items as $Item) {
				$FNameTemp = $_POST["vSpdFName$Item"];
				$LNameTemp = $_POST["vSpdLName$Item"];
				$NumberTemp = $_POST["vSpdNumber$Item"];
				$ButtonTemp = $_POST["vSpdButton$Item"];

				fwrite ($FP,"\t\t<item>\n");
				fwrite ($FP,"\t\t\t<fn>$FNameTemp</fn>\n");
				fwrite ($FP,"\t\t\t<ln>$LNameTemp</ln>\n");
				fwrite ($FP,"\t\t\t<ct>$NumberTemp</ct>\n");
				fwrite ($FP,"\t\t\t<sd>$ButtonTemp</sd>\n");
				if (isset($_POST["vSpdBW$Item"])) {
					fwrite ($FP,"\t\t\t<bw>1</bw>\n");
				}
				fwrite ($FP,"\t\t</item>\n");
			}

			fwrite ($FP,"\t\t<item>\n");
			fwrite ($FP,"\t\t\t<fn>$FName</fn>\n");
			fwrite ($FP,"\t\t\t<ln>$LName</ln>\n");
			fwrite ($FP,"\t\t\t<ct>$Number</ct>\n");
			fwrite ($FP,"\t\t\t<sd>$Button</sd>\n");
			if (isset($_POST["vNewSpdBW"])) {
				fwrite ($FP,"\t\t\t<bw>1</bw>\n");
			}
			fwrite ($FP,"\t\t</item>\n");

			fwrite($FP,"\t</item_list>\n");
			fwrite($FP,"</directory>\n");
			fclose($FP);
		}
	}
}
?>
