<?php
/**
 * Class Form - menghasilkan form HTML secara dinamis.
 * Tipe field: text, textarea, select, radio, checkbox, password, date, number.
 */
class Form
{
    private $fields = [];
    private $action;
    private $submit;

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    /**
     * @param string $name     nama field (atribut name)
     * @param string $label    teks label
     * @param string $type     tipe field
     * @param array  $options  pilihan untuk select/radio/checkbox (value => label)
     * @param mixed  $value    nilai default / nilai terisi (array untuk checkbox)
     * @param bool   $required tambahkan atribut required
     */
    public function addField($name, $label, $type = "text", $options = [], $value = "", $required = false)
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date", "number"];
        if (!in_array($type, $allowed, true)) {
            $type = "text";
        }
        $this->fields[] = [
            "name" => $name, "label" => $label, "type" => $type,
            "options" => $options, "value" => $value, "required" => $required,
        ];
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST">';
        echo '<table>';
        foreach ($this->fields as $field) {
            $name  = $this->e($field["name"]);
            $value = $field["value"];
            $req   = $field["required"] ? " required" : "";

            echo '<tr><td><label>' . $this->e($field["label"]) . '</label></td><td>';

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="4"' . $req . '>'
                        . $this->e(is_array($value) ? "" : $value) . '</textarea>';
                    break;

                case "select":
                    echo '<select name="' . $name . '"' . $req . '>';
                    foreach ($field["options"] as $v => $label) {
                        $sel = ((string)$v === (string)$value) ? " selected" : "";
                        echo '<option value="' . $this->e($v) . '"' . $sel . '>'
                            . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;

                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        $chk = ((string)$v === (string)$value) ? " checked" : "";
                        echo '<label><input type="radio" name="' . $name . '" value="'
                            . $this->e($v) . '"' . $chk . $req . '> ' . $this->e($label) . '</label> ';
                    }
                    break;

                case "checkbox":
                    $selected = is_array($value) ? $value : [];
                    foreach ($field["options"] as $v => $label) {
                        $chk = in_array((string)$v, array_map('strval', $selected), true) ? " checked" : "";
                        echo '<label><input type="checkbox" name="' . $name . '[]" value="'
                            . $this->e($v) . '"' . $chk . '> ' . $this->e($label) . '</label> ';
                    }
                    break;

                case "password":
                    // Password tidak pernah diisi ulang
                    echo '<input type="password" name="' . $name . '"' . $req . '>';
                    break;

                default: // text, date, number
                    echo '<input type="' . $this->e($field["type"]) . '" name="' . $name
                        . '" value="' . $this->e(is_array($value) ? "" : $value) . '"' . $req . '>';
            }
            echo '</td></tr>';
        }
        echo '<tr><td colspan="2"><button type="submit">' . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}
