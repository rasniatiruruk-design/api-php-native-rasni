<?php
namespace Src\Validation;
class Validator {
    private array $data;
    private array $rules;
    private array $errors = [];
    private function __construct(array $data, array $rules) {
        $this->data = $data;
        $this->rules = $rules;
    }
    public static function make(array $data, array $rules): self {
        return new self($data, $rules);
    }
    public function fails(): bool {
        $this->errors = [];
        foreach ($this->rules as $field => $ruleString) {
            $value = $this->data[$field] ?? null;
            $rules = explode('|', $ruleString);
            foreach ($rules as $rule) {
                if ($rule === 'required' && ($value === null || $value === '')) {
                    $this->errors[$field][] = 'required';
                } elseif (str_starts_with($rule, 'min:') && strlen((string)$value) < (int)substr($rule, 4)) {
                    $this->errors[$field][] = $rule;
                } elseif (str_starts_with($rule, 'max:') && strlen((string)$value) > (int)substr($rule, 4)) {
                    $this->errors[$field][] = $rule;
                } elseif ($rule === 'email' && $value !== null && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->errors[$field][] = 'email';
                } elseif (str_starts_with($rule, 'enum:')) {
                    $options = explode(',', substr($rule, 5));
                    if ($value !== null && !in_array($value, $options, true)) {
                        $this->errors[$field][] = 'enum';
                    }
                } elseif ($rule === 'numeric' && $value !== null && !is_numeric($value)) {
                    $this->errors[$field][] = 'numeric';
                } elseif ($rule === 'integer' && $value !== null && filter_var($value, FILTER_VALIDATE_INT) === false) {
                    $this->errors[$field][] = 'integer';
                }
            }
        }
        return !empty($this->errors);
    }
    public function errors(): array {
        return $this->errors;
    }
    public static function sanitize(array $input): array {
        foreach ($input as $key => $value) {
            if (is_string($value)) {
                $input[$key] = trim($value);
            }
        }
        return $input;
    }
}
