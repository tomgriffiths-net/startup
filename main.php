<?php
class startup{
    public static function command($line):void{
        $sleep = settings::read("incommand-delay");
        if(!is_int($sleep) || $sleep < 0){
            mklog(2, "Invalid incommand-delay set, using default of 1");
            $sleep = 1;
        }
        
        $commands = settings::read("commands");
        if(!is_array($commands) || !array_is_list($commands)){
            mklog(2, "Invalid commands list set");
            return;
        }
        
        foreach($commands as $command){
            echo "Running $command\n";
            cli::run($command);
            sleep($sleep);
        }
        
        echo "Done!\n";
    }
    public static function init():void{
        settings::set("commands", [], false);
        settings::set("incommand-delay", 1, false);
    }
}