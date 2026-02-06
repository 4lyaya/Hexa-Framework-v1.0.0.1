<?php
namespace Hexa\Core;

class Validator
{
    protected $errors = [];

    /**
     * Fungsi utama untuk validasi data
     * $data = input dari user ($_POST/getBody)
     * $rules = aturan (misal: 'required|email')
     */
    public function validate($data, $rules)
    {
        foreach ($rules as $field => $fieldRules) {
            $value = $data[$field] ?? null;
            $allRules = explode('|', $fieldRules);

            foreach ($allRules as $rule) {
                // Rule: Wajib diisi
                if ($rule === 'required' && (is_null($value) || $value === '')) {
                    $this->errors[$field][] = "Field $field wajib diisi.";
                }

                // Rule: Format Email
                if ($rule === 'email' && !empty($value)) {
                    if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                        $this->errors[$field][] = "Format $field tidak valid.";
                    }
                }

                // Rule: Minimal Karakter (misal min:8)
                if (strpos($rule, 'min:') === 0) {
                    $min = (int) str_replace('min:', '', $rule);
                    if (strlen($value) < $min) {
                        $this->errors[$field][] = "Field $field minimal harus $min karakter.";
                    }
                }
            }
        }
        return empty($this->errors);
    }

    public function getErrors()
    {
        return $this->errors;
    }
}