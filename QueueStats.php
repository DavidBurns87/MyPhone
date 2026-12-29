<?
include_once ("/var/www/html/myphone/Common.php");

$subject = "Queue Stats";

$headers = "From: asterisk@instantdiagnostics.com\r\n";
$headers .= "Reply-To: asterisk@instantdiagnostics.com.com\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/html; charset=ISO-8859-1\r\n";

$message = "<html>\n";
$message .= " <body>\n";
$message .= "  <table width=100% cellpadding=0 cellspacing=0>\n";
$message .= "   <tr>\n";
$message .= "    <td><br><br></td>\n";
$message .= "   </tr>\n";
$message .= "   <tr>\n";
$message .= "    <td class=textHeader align=center colspan=2><b>Queue Stat Totals</b></td>\n";
$message .= "    <td></td>\n";
$message .= "   </tr>\n";
$message .= "   <tr>\n";
$message .= "    <td><br></td>\n";
$message .= "   </tr>\n";

$Socket = AMgrConnect();
$Info = GetQueueInfo($Socket,9023);
AMgrDisconnect($Socket);
while (list($ArrayKey,$Array) = each($Info)) {
	if ($ArrayKey == "general") {
		while (list($Key,$Value) = each($Array)) {
			preg_match ("/([^:]+)::(.+)/i",$Value,$Parse);
			$message .= "   <tr>\n";
			$message .= "    <td width=30% align=left>".$Parse[1]." <b>(".$Key."):</b></td>\n";
			if ($Key == "holdtime") {
				$message .= "    <td width=10% align=left>".$Parse[2]."s</td>\n";
			} else {
				$message .= "    <td width=10% align=left>".$Parse[2]."</td>\n";
			}
			$message .= "    <td width=60%></td>\n";
			$message .= "   </tr>\n";
		}
	}
}

$message .= "  </table>\n";
$message .= "  <table width=100% cellpadding=0 cellspacing=0>\n";
$message .= "   <tr>\n";
$message .= "    <td><br><br></td>\n";
$message .= "   </tr>\n";
$message .= "   <tr>\n";
$message .= "    <td class=textHeader align=center colspan=3><b>9023 Agent Info</b></td>\n";
$message .= "    <td></td>\n";
$message .= "   </tr>\n";
$message .= "   <tr>\n";
$message .= "    <td><br></td>\n";
$message .= "   </tr>\n";
$message .= "   <tr>\n";
$message .= "    <td width=10% class=textHeader align=center><b>Agent</b></td>\n";
$message .= "    <td width=10% class=textHeader align=center><b>Status</b></td>\n";
$message .= "    <td width=10% class=textHeader align=center><b>Calls</b></td>\n";
$message .= "    <td width=70%></td>\n";
$message .= "   </tr>\n";
reset($Info);
$AgentInfo = GetQueueAgents(CSQ);
while (list($ArrayKey,$Array) = each($Info)) {
	if (preg_match("/[0-9]+/i",$ArrayKey)) {
		$message .= "   <tr>\n";
		$message .= "    <td width=10% align=center>".$ArrayKey."</td>\n";
		if (preg_match("/not/i",$Array["status"])) {
			$message .= "    <td width=10% align=left>in queue (idle)</td>\n";
		} else {
			$message .= "    <td width=10% align=left>in queue (on phone)</td>\n";
		}
		$message .= "    <td width=10% align=center>".$Array["calls"]."</td>\n";
		$message .= "    <td width=70%></td>\n";
		$message .= "   </tr>\n";
	}
}
while (list($Key,$Value) = each($AgentInfo)) {
	if (!isset($Info[$Key])) {
		$message .= "   <tr>\n";
		$message .= "    <td width=10% align=center>".$Key."</td>\n";
		$message .= "    <td width=10% align=left>logged out</td>\n";
		$message .= "    <td width=10% align=center>".$Value."</td>\n";
		$message .= "    <td width=70%></td>\n";
		$message .= "   </tr>\n";
	}
}
$message .= "   </tr>\n";
$message .= "  </table>\n";
$message .= " </body>\n";
$message .= "</html>\n";


$to = "scott.cechovic@nss-corp.com";
mail($to, $subject, $message, $headers);
/*$to = "spurdy@css-stl.com";
mail($to, $subject, $message, $headers);
$to = "arowe@css-stl.com";
mail($to, $subject, $message, $headers);
$to = "rrowe@css-stl.com";
mail($to, $subject, $message, $headers);*/

/*function AMgrConnect () {
	$Socket = fsockopen("127.0.0.1","5038");
	fputs($Socket, "Action: Login\r\n");
	fputs($Socket, "UserName: admin2\r\n");
	fputs($Socket, "Secret: NSS%Admin\r\n");
	fputs($Socket, "Events: off\r\n\r\n");
	return $Socket;
}

function AMgrDisconnect ($P_Socket) {
	fclose($P_Socket);
}

function GetQueueInfo ($P_Socket,$P_Queue) {

        $AgentCNT = 0;
        $Info = array();

        fputs($P_Socket, "Action: Command\r\n");
        fputs($P_Socket, "Command: show queue $P_Queue\r\n\r\n");

        while (1) {
                $Line = fgets($P_Socket);
                if (preg_match("/has ([0-9]+) calls .+ \(([0-9]+)s holdtime\).+, C:([0-9]+), A:([0-9]+)/i",$Line,$Parse)) {
                        $Info["general"]["inqueue"] = "Calls currently in queue::".$Parse[1];
                        $Info["general"]["holdtime"] = "Average time in queue::".$Parse[2];
                        $Info["general"]["completed"] = "Number of answered calls::".$Parse[3];
                        $Info["general"]["abandoned"] = "Number of abondoned calls::".$Parse[4];
                } elseif (preg_match("/SIP\/([^ ]+) \([^)]+\) \(([^)]+)\) +has taken +([^ ]+)/i",$Line,$Parse)) {
                        $Info[$Parse[1]]["status"] = $Parse[2];
                        if ($Parse[3] == "no") {
                                $Info[$Parse[1]]["calls"] = 0;
                        } else {
                                $Info[$Parse[1]]["calls"] = $Parse[3];
                        }
                        $AgentCNT++;
                } elseif (preg_match("/end command/i",$Line)) {
                        break;
                }
        }

        $Info["general"]["agentcnt"] = "Number of agents currently logged in to queue::".$AgentCNT;
        return($Info);
}*/

?>
