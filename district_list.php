<?php
$districts = array(1=>["dgfg","dsgf"],2=>["chijhjkk","chisgf"],3=>["bdgfg","bsgf"]);

$id = $_POST['id'];
$lists = $districts[$id];
foreach($lists as $list){
echo "<option>" . $list . "</option>";
}

?>