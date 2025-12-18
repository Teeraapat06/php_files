<?php
$myfile = fopen("newfile.txt", "w") or die("Unable to open file!");
$txt = "Teerapat Chantra\n";
fwrite($myfile, $txt);
$txt = "ธีรภัทร์ จันทรา\n";
fwrite($myfile, $txt);
fclose($myfile);
echo บันทึกข้อมูลเรียบร้อย
?>