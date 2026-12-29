<?
/* 
####
#### Common Functions
####
*/

function GetQueueInfo ($P_Socket,$P_Queue) {

        $AgentCNT = 0;
        $Info = array();

        fputs($P_Socket, "Action: Command\r\n");
        fputs($P_Socket, "Command: show queue $P_Queue\r\n\r\n");

        while (1) {
                $Line = fgets($P_Socket);
                if (eregi("has ([0-9]+) calls .+ \(([0-9]+)s holdtime\).+, C:([0-9]+), A:([0-9]+)",$Line,$Parse)) {
                        $Info["general"]["inqueue"] = "Calls currently in queue::".$Parse[1];
                        $Info["general"]["holdtime"] = "Average time in queue::".$Parse[2];
                        $Info["general"]["completed"] = "Number of answered calls::".$Parse[3];
                        $Info["general"]["abandoned"] = "Number of abondoned calls::".$Parse[4];
                } elseif (eregi("SIP/([^ ]+) \([^)]+\) \(([^)]+)\) +has taken +([^ ]+)",$Line,$Parse)) {
                        $Info[$Parse[1]]["status"] = $Parse[2];
                        if ($Parse[3] == "no") {
                                $Info[$Parse[1]]["calls"] = 0;
                        } else {
                                $Info[$Parse[1]]["calls"] = $Parse[3];
                        }
                        $AgentCNT++;
                } elseif (eregi("end command",$Line)) {
                        break;
                }
        }

        $Info["general"]["agentcnt"] = "Number of agents currently logged in to queue::".$AgentCNT;
        return($Info);

}

function GetQueueAgents ($P_Queue) {

        $Info = array();
	$Date = date('Y-n-j');

	$DB = DBConnect("asterisk");
	$QString = "select dstchannel from cdr_conf where dcontext regexp '$P_Queue' and calldate regexp '$Date' order by dstchannel";
	$Query = mysqli_query($DB,$QString);
	if (mysqli_num_rows($Query) > 0) {
		while($QRow = mysqli_fetch_array($Query)) {
			if (eregi("SIP/([0-9]+)",$QRow["dstchannel"],$Parse)) {
				if (isset($Info[$Parse[1]])) {
					$Info[$Parse[1]]++;
				} else {
					$Info[$Parse[1]] = 1;
				}
			}
		}
	}
	DBDisconnect($DB);
        return($Info);

}
?>
