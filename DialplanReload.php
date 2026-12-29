<?php
function AMgrDialplanReload () {
        $Socket = AMgrConnect();
        if ($Socket != false) {
                fwrite($Socket, "Action: Command\r\n");
                fwrite($Socket, "Command: dialplan reload\r\n\r\n");
                AMgrPurgeSocket($Socket,"Dialplan reloaded",0);
                AMgrDisconnect($Socket);
        }
}
?>
