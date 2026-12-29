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
	ReportsCGI();
}

function ReportsCGI() {
        $Queue = $_POST["vQueue"];
        $QAction = $_POST["vQAction"];
        $QAgent = $_POST["vQAgent"];
        if ($QAction == "pause") {
                AMgrQueuePause($QAgent);
        } elseif ($QAction == "unpause") {
                AMgrQueueUnPause($QAgent);
        }
	DisplayReportsPage();
}
?>
