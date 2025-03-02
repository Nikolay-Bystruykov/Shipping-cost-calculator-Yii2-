<?php
function getSelectedAttributeOtInputCondition (array $input, string $inputName, mixed $condition, bool $asInt = false): ?string {
    if(isset($input[$inputName])===false){
        return null;
    }
    $condition=$asInt===true?(int)$condition:(string)$condition;
    if($input[$inputName]!==$condition){
        return null;
    }
    return "selected";
}