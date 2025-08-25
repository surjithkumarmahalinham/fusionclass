<?php
class Services_JSON
{
function Services_JSON($use = 0)
{
$this->use = $use;
}

function encode($var)
{

return json_encode($var);
}

}
?>
