<?
include_once ("./Common.php");
include_once ("./DisplayStatus.php");
include_once ("./DisplayAuth.php");

function Authenticate ($P_User, $P_Pwd, &$P_Success) {

        $P_Success = 0;

	$DB = DBConnect("asterisk");
	$QString = "select mailboxes from nss_conf where name='$P_User'";
        $Query = mysqli_query($DB,$QString);
	$QRow = mysqli_fetch_array($Query);
	preg_match("/([^@]+)@/i",$QRow["mailboxes"],$Result);
        $MBOX = $Result[1];
	$QString = "select * from voicemail_conf where mailbox=$MBOX and password=$P_Pwd";
        $Query = mysqli_query($DB,$QString);
        if (mysqli_num_rows($Query) > 0) {
                session_start();
                $P_Success = 1;
                $QRow = mysqli_fetch_array($Query);
                $Fullname = $QRow["fullname"];
                $_SESSION['USERNAME'] = $P_User;
                $_SESSION['FOLDER'] = "INBOX";
                $_SESSION['UNAME'] = $Fullname;
        }
	DBDisconnect($DB);

}


if (isset($_POST["vUser"])) {
	$Userid = $_POST["vUser"];
}
if (isset($_POST["vPwd"])) {
	$Passwd = $_POST["vPwd"];
}

Authenticate($Userid, $Passwd, $Success);
DefineLoginStyles ();
if ($Success) {
	DisplayStatusPage ();
} else {
	WriteAuthForm ();
}

?>
