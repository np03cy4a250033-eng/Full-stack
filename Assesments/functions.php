<?php
function formatDate($date)
{
    return date('j M Y', strtotime($date));
}
