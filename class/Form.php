<?php
// Class Form dinamis (Modul Praktikum 10, bagian 4.1).
// Pengembangan Latihan 2: tipe "date" ditambahkan ke daftar tipe yang
// diizinkan, dan addField() menerima parameter opsional $required dan
// $default (nilai awal / nilai terpilih) agar field tanggal lahir dan
// pengisian ulang form (mis. pada ubah artikel) dapat dirender.
class Form {
    private $fields = [];
    private $action;
    private $submit;

    public function __construct($action = "", $submit = "Submit Form") {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addField($name, $label, $type = "text", $options = [], $required = false, $default = null) {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date"];
        if (!in_array($type, $allowed, true)) $type = "text";

        $this->fields[] = [
            "name" => $name,
            "label" => $label,
            "type" => $type,
            "options" => $options,
            "required" => (bool)$required,
            "default" => $default,
        ];
    }

    private function e($value) {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    public function displayForm() {
        echo '<form action="' . $this->e($this->action) . '" method="POST">';
        echo '<table>';

        foreach ($this->fields as $field) {
            $name = $this->e($field["name"]);
            $req = !empty($field["required"]) ? ' required' : '';
            $def = $field["default"];
            echo '<tr><td><label>' . $this->e($field["label"]) . '</label></td><td>';

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="4"' . $req . '>' . $this->e($def ?? "") . '</textarea>';
                    break;

                case "select":
                    echo '<select name="' . $name . '"' . $req . '>';
                    foreach ($field["options"] as $v => $label) {
                        $sel = ((string)$v === (string)($def ?? "")) ? ' selected' : '';
                        echo '<option value="' . $this->e($v) . '"' . $sel . '>' . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;

                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        $chk = ((string)$v === (string)($def ?? "")) ? ' checked' : '';
                        echo '<label><input type="radio" name="' . $name . '" value="' . $this->e($v) . '"' . $chk . $req . '> ' . $this->e($label) . '</label> ';
                    }
                    break;

                case "checkbox":
                    $checked = is_array($def) ? $def : (array)$def;
                    foreach ($field["options"] as $v => $label) {
                        $chk = in_array((string)$v, array_map('strval', $checked), true) ? ' checked' : '';
                        echo '<label><input type="checkbox" name="' . $name . '[]" value="' . $this->e($v) . '"' . $chk . '> ' . $this->e($label) . '</label> ';
                    }
                    break;

                case "password":
                    echo '<input type="password" name="' . $name . '"' . $req . '>';
                    break;

                case "date":
                    $val = $def !== null && $def !== "" ? ' value="' . $this->e($def) . '"' : '';
                    echo '<input type="date" name="' . $name . '"' . $val . $req . '>';
                    break;

                default:
                    $val = $def !== null && $def !== "" ? ' value="' . $this->e($def) . '"' : '';
                    echo '<input type="text" name="' . $name . '"' . $val . $req . '>';
            }
            echo '</td></tr>';
        }

        echo '<tr><td colspan="2"><button type="submit">' . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}
