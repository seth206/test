<?php

// Set headers to tell the browser to download a file
header('Content-Type: text/plain');
header('Content-Disposition: attachment; filename="file.txt"');

// Output the file contents
echo "data";

?>
