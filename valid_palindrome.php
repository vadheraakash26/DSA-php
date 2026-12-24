<?php
class Valid_palindrome
{
    function palindrome($a)
    {
        $a = strtolower($a);
        $a = preg_replace('/[^a-z0-9]]/', '', $a);
        $b = strrev($a);
        if ($a == $b) {
            return true;
        }
        return false;
    }
}
$result = new Valid_palindrome();

var_dump($result->palindrome('dda'));
