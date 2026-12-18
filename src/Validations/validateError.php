<?php

namespace Api\Restaurant\Validations;
class ValidateError {
    static public function  validate($data, $rules) {
    $errors = [];

    foreach ($rules as $field => $fieldRules) {
        $value = $data[$field] ?? null;

        foreach ($fieldRules as $rule) {

            // required
            if ($rule === 'required') {
                if (empty($value) && $value !== '0') {
                    $errors[$field] = "$field is required";
                    break;
                }
            }

            // min
            if (str_starts_with($rule, 'min:')) {
                $min = (int) explode(':', $rule)[1];
                if (strlen($value) < $min) {
                    $errors[$field] = "$field min $min chars";
                    break;
                }
            }

            // max
            if (str_starts_with($rule, 'max:')) {
                $max = (int) explode(':', $rule)[1];
                if (strlen($value) > $max) {
                    $errors[$field] = "$field max $max chars";
                    break;
                }
            }

            // numeric
            if ($rule === 'numeric') {
                if (!is_numeric($value)) {
                    $errors[$field] = "$field must be numeric";
                    break;
                }
            }

            // in
            if (str_starts_with($rule, 'in:')) {
                $allowed = explode(':', $rule)[1];
                $allowed = explode(',', $allowed);

                if (!in_array($value, $allowed)) {
                    $errors[$field] = "$field invalid value";
                    break;
                }
            }
        }
    }

    return $errors;
}
}
