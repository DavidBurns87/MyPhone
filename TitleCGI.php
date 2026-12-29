<?
include_once("Common.php");
include_once("DisplayStatus.php");
include_once("DisplayVoicemail.php");
include_once("DisplaySettings.php");
include_once("DisplayBuddies.php");
include_once("DisplayDirectory.php");
include_once("DisplayReports.php");
include_once("DisplayContacts.php");

session_start();
header("Expires: -1");
header("Cache-Control: no-cache,no-store");

/*
###
### Program Functions
###
*/

/*
###
### Program Body
###
*/

$USER = $_SESSION['USERNAME'];
$Action = $_POST["vAction"];
$Form = $_POST["vForm"];
if (isset($_POST["vSubmit"])) {
	if ($Form == "Status") {
		DisplayStatusPage();
	} else if ($Form == "Voicemail") {
		DisplayVoicemailPage();
	} else if ($Form == "Settings") {
		DisplaySettingsPage();
	} else if ($Form == "Buddies") {
		DisplayBuddiesPage();
	} else if ($Form == "Reports") {
		DisplayPage("Reports");
	} else if ($Form == "Contacts") {
		DisplayPage("Contacts");
	}	
} else {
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
	}	
}
?>
