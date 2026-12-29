<?

function AMgrGetQueueInfo ($P_Queue) {
                
        $AgentCNT = 0;
        $Info = array();
                
	$Socket = AMgrConnect();
	if ($Socket != false) {
		fwrite($Socket, "Action: QueueStatus\r\n");
		fwrite($Socket, "Queue: $P_Queue\r\n\r\n");
               
		$Failsafe = 1; 
		for (;;) {
			$Failsafe++;
			$Junk = fgets($Socket);

			if (preg_match("/event: +queueparams/i",$Junk)) {
				for (;;) {
					if (preg_match("/calls: +([0-9]+)/i",$Junk,$Parse)) {
						$Info["general"]["inqueue"] = "Calls currently in queue::".$Parse[1];
					} elseif (preg_match("/holdtime: +([0-9]+)/i",$Junk,$Parse)) {
						$Info["general"]["holdtime"] = "Average time in queue::".$Parse[1];
					} elseif (preg_match("/completed: +([0-9]+)/i",$Junk,$Parse)) {
						$Info["general"]["completed"] = "Number of answered calls::".$Parse[1];
					} elseif (preg_match("/abandoned: +([0-9]+)/i",$Junk,$Parse)) {
						$Info["general"]["abandoned"] = "Number of abandoned calls::".$Parse[1];
						break;
					}
					$Junk = fgets($Socket);
				}
			}
			if (preg_match("/event: +queuemember/i",$Junk)) {
				for (;;) {
					if (preg_match("/name: +PJSIP\/([0-9]+)/i",$Junk,$Parse)) {
						$AgentNumber = $Parse[1];
					} elseif (preg_match("/callstaken: +([0-9]+)/i",$Junk,$Parse)) {
						$Info["agent$AgentNumber"]["calls"] = $Parse[1];
					} elseif (preg_match("/incall: +([0-9]+)/i",$Junk,$Parse)) {
						$Info["agent$AgentNumber"]["status"] = $Parse[1];
						break;
					}
					$Junk = fgets($Socket);
				}
			}
			if (preg_match("/event: +queueentry/i",$Junk)) {
				for (;;) {
					if (preg_match("/position: +([0-9]+)/i",$Junk,$Parse)) {
						$Position = $Parse[1];
					} elseif (preg_match("/calleridnum: +([0-9]+)/i",$Junk,$Parse)) {
						$Info["caller$Position"]["calleridnum"] = trim(substr($Parse[1],-10));
					} elseif (preg_match("/calleridname: +([^$]+)/i",$Junk,$Parse)) {
						$Info["caller$Position"]["calleridname"] = trim(preg_replace("/^[^-]+-/i","",$Parse[1]));
					} elseif (preg_match("/wait: +([0-9]+)/i",$Junk,$Parse)) {
						$Info["caller$Position"]["wait"] = $Parse[1];
						break;
					}
					$Junk = fgets($Socket);
				}
			}
			if (preg_match("/Event: QueueStatusComplete/i",$Junk)) {
				break;
			}
			if ($Failsafe > 10000) {
				break;
			}
			usleep(500);
		}
		AMgrDisconnect($Socket);
	}

        return($Info);
}

?>
