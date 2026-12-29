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
        BuddiesCGI();
}


function BuddiesCGI() {
	$Action = $_POST["vAction"];
	$Form = $_POST["vForm"];
	$USER = $_SESSION['USERNAME'];
	if (isset($_POST["vSubmit"])) {
		if ($Form == "AddBuddy") {
			AddBuddy();
		} else if ($Form == "EditBuddy") {
			EditBuddy();
		}
	} else if ($Action == "DeleteBuddy") {
		DeleteSelectedContacts();               
	} else if ($Action == "CallBuddy") {
		CallBuddy();
	}
	DisplayBuddiesPage();
	if ($Action == "SetSearch") {
		SetSearch();
	} else if ($Action == "SetSource") {
		SetSource();
	}

}

function AddBuddy() {          
        $USER = $_SESSION['USERNAME'];

	$DB = DBConnect("asterisk");
	$HomePhone = preg_replace ("/-/i","",$_POST[vHomePhone]);
	$WorkPhone = preg_replace ("/-/i","",$_POST[vWorkPhone]);
	$CellPhone = preg_replace ("/-/i","",$_POST[vCellPhone]);
	if (strlen($HomePhone) == 8 || (strlen($HomePhone) == 11 && preg_match('/^9/i',$HomePhone)) || strlen($HomePhone) == 12 || preg_match('/^90/i',$HomePhone)) {
		$HomePhone = preg_replace ("/^9/i","",$HomePhone);
	}
	if (strlen($WorkPhone) == 8 || (strlen($WorkPhone) == 11 && preg_match('/^9/i',$WorkPhone)) || strlen($WorkPhone) == 12 || preg_match('/^90/i',$WorkPhone)) {
		$WorkPhone = preg_replace ("/^9/i","",$WorkPhone);
	}
	if (strlen($CellPhone) == 8 || (strlen($CellPhone) == 11 && preg_match('/^9/i',$CellPhone)) || strlen($CellPhone) == 12 || preg_match('/^90/i',$CellPhone)) {
		$CellPhone = preg_replace ("/^9/i","",$CellPhone);
	}

	$QString = "insert into buddies (owner,contact,company,home,work,cell) values ('$USER','$_POST[vContact]','$_POST[vCompany]','$HomePhone','$WorkPhone','$CellPhone')";
	$Query = mysqli_query($DB,$QString);
	DBDisconnect($DB);
	$_POST["vAction"] = "";
}

function EditBuddy() {          
        $USER = $_SESSION['USERNAME'];
	$BUDDY = $_POST[vContact];

	$HomePhone = preg_replace ("/-/i","",$_POST[vHomePhone]);
	$WorkPhone = preg_replace ("/-/i","",$_POST[vWorkPhone]);
	$CellPhone = preg_replace ("/-/i","",$_POST[vCellPhone]);
	if (strlen($HomePhone) == 8 || (strlen($HomePhone) == 11 && preg_match('/^9/i',$HomePhone)) || strlen($HomePhone) == 12 || preg_match('/^90/i',$HomePhone)) {
		$HomePhone = preg_replace ("/^9/i","",$HomePhone);
	}
	if (strlen($WorkPhone) == 8 || (strlen($WorkPhone) == 11 && preg_match('/^9/i',$WorkPhone)) || strlen($WorkPhone) == 12 || preg_match('/^90/i',$WorkPhone)) {
		$WorkPhone = preg_replace ("/^9/i","",$WorkPhone);
	}
	if (strlen($CellPhone) == 8 || (strlen($CellPhone) == 11 && preg_match('/^9/i',$CellPhone)) || strlen($CellPhone) == 12 || preg_match('/^90/i',$CellPhone)) {
		$CellPhone = preg_replace ("/^9/i","",$CellPhone);
	}

	$DB = DBConnect("asterisk");
	$QString = "delete from buddies where owner='$USER' and contact='$BUDDY'";
	$Query = mysqli_query($DB,$QString);
	$QString = "insert into buddies (owner,contact,company,home,work,cell) values ('$USER','$_POST[vContact]','$_POST[vCompany]','$HomePhone','$WorkPhone','$CellPhone')";
	$Query = mysqli_query($DB,$QString);
	DBDisconnect($DB);
	$_POST["vAction"] = "";
}

function DeleteSelectedContacts() {          
        $USER = $_SESSION['USERNAME'];
        $Selected = GetSelected ();

	$DB = DBConnect("asterisk");
	rsort($Selected);
        foreach ($Selected as $ID) {
		$Command = "delete from buddies where owner='$USER' and id='$ID'";
		$RC = mysqli_query($DB,$Command);
        }
	DBDisconnect($DB);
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

function SetSearch() {
	$Str = $_POST["vSearch"];
	print "<script>SetSearchString('$Str')</script>\n";
}
?>
