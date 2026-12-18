<?php
namespace Api\Restaurant\Validations;

class Validator
{
    private array $errors = [];

    public function validate(array $data, array $rules): bool
    {
        // Reset old errors
        $this->errors = [];

        foreach ($rules as $field => $fieldRules) {

            $value = $data[$field] ?? null;

            // Check required first
            if (in_array('required', $fieldRules, true)) {

                if (!$this->required($value)) {
                    $this->addError($field, "$field is required");
                    continue;
                }
            }

            foreach ($fieldRules as $rule) {

                if ($rule === 'required') {
                    continue;
                }

                if ($rule === 'email') {

                    if (!$this->email($value)) {
                        $this->addError($field, "Invalid email format");
                    }
                }

                if ($rule === 'string') {

                    if (!$this->string($value)) {
                        $this->addError($field, "$field must be string");
                    }
                }

                if ($rule === 'number') {

                    if (!$this->number($value)) {
                        $this->addError($field, "$field must be number");
                    }
                }

                if (str_starts_with($rule, 'min:')) {

                    $min = (int) explode(':', $rule)[1];

                    if (!$this->min($value, $min)) {
                        $this->addError($field, "$field must be at least $min");
                    }
                }

                if (str_starts_with($rule, 'max:')) {

                    $max = (int) explode(':', $rule)[1];

                    if (!$this->max($value, $max)) {
                        $this->addError($field, "$field must not exceed $max");
                    }
                }
            }
        }

        return empty($this->errors);
    }

    private function required($value): bool
    {
        if ($value === null) {
            return false;
        }

        if (is_string($value)) {
            return trim($value) !== "";
        }

        return true;
    }

    private function email($value): bool
    {
        return is_string($value)
            && filter_var($value, FILTER_VALIDATE_EMAIL) !== false;
    }

    private function string($value): bool
    {
        return is_string($value);
    }

    private function number($value): bool
    {
        return is_numeric($value);
    }

    private function min($value, int $min): bool
    {
        if (is_numeric($value) && !is_string($value)) {
            return $value >= $min;
        }

        return is_string($value)
            && mb_strlen($value) >= $min;
    }

    private function max($value, int $max): bool
    {
        if (is_numeric($value) && !is_string($value)) {
            return $value <= $max;
        }

        return is_string($value)
            && mb_strlen($value) <= $max;
    }

    private function addError(string $field, string $message): void
    {
        $this->errors[$field][] = $message;
    }

    public function errors(): array
    {
        return $this->errors;
    }
}
