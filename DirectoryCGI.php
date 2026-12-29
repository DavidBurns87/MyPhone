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
        DirectoryCGI();
}


function DirectoryCGI() {
	$Action = $_POST["vAction"];
	$Form = $_POST["vForm"];
	$USER = $_SESSION['USERNAME'];
	if ($Action == "ChangeCompany") {
		ChangeCompany();
	} else if ($Action == "CallContact") {
		CallBuddy();
	}
	DisplayDirectoryPage();
	if ($Action == "SetSearch") {
		SetSearch();
	} else if ($Action == "SetSource") {
		SetSource();
	}
}

function SetSource() {
        $USER = $_SESSION['USERNAME'];
	$SOURCE = preg_replace("/\-/i","",$_POST['vSource']);

	if ($SOURCE != "") {
		$DB = DBConnect("phoneinfo");
		$CMD = "delete from buddies where user='$USER'";
		$RC = mysqli_query($DB,$CMD);
		$CMD = "insert into buddies (user,sourcephone) values ('$USER','$SOURCE')";
		$RC = mysqli_query($DB,$CMD);
		DBDisconnect($DB);
	}
	print "<script>SetSourceString('$SOURCE')</script>\n";
}

function ChangeCompany() {
        $USER = $_SESSION['USERNAME'];
	$COMPANY = $_POST["vCompany"];

	$DB = DBConnect("asterisk");
	$QString = "select * from companys where company='$COMPANY'";
	$Query = mysqli_query($DB,$QString);
	$QRow = mysqli_fetch_array($Query);
	$CDR = $QRow["cdr"];
	DBDisconnect($DB);

	$_POST["vCompanyCDR"] = $CDR;
}

function SetSearch() {
	$Str = $_POST["vSearch"];
	print "<script>SetSearchString('$Str')</script>\n";
}

?>
