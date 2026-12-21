<?php
function anagram($str)
{
    $gropus = [];
    foreach ($str as $word) {
        $value = str_split($word);
        sort($value);
        $label=implode("", $value);
        $groups[$label][] = $word;
    }
    return array_values($groups);
}
$words = ["eat", "tea", "ate", "nat", "bat"];
print_r(anagram($words));
