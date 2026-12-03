<?php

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

    public function addField($name, $label, $type = "text", $options = [])
    {
        $allowed = [
            "text", "textarea", "select",
            "radio", "checkbox", "password"
        ];

        if (!in_array($type, $allowed, true)) {
            $type = "text";
        }

        $this->fields[] = [
            "name" => $name,
            "label" => $label,
            "type" => $type,
            "options" => $options
        ];
    }

    private function e($value)
    {
        return htmlspecialchars(
            (string) $value,
            ENT_QUOTES,
            "UTF-8"
        );
    }

    public function displayForm($values = [], $hidden = [])
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST">';
        foreach ($hidden as $name => $value) {
    echo '<input type="hidden" name="' . $this->e($name)
        . '" value="' . $this->e($value) . '">';
}
        echo '<table>';

        foreach ($this->fields as $field) {
            $name = $this->e($field["name"]);
            $label = $this->e($field["label"]);
            $value = $values[$field["name"]] ?? "";

            echo '<tr><td><label>' . $label . '</label></td><td>';

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="4">'
                        . $this->e($value) . '</textarea>';
                    break;

                case "select":
                    echo '<select name="' . $name . '">';
                    foreach ($field["options"] as $v => $text) {
                        $selected = ((string) $value === (string) $v)
                            ? ' selected'
                            : '';

                        echo '<option value="' . $this->e($v) . '"' . $selected . '>'
                            . $this->e($text) . '</option>';
                    }
                    echo '</select>';
                    break;

                case "radio":
                    foreach ($field["options"] as $v => $text) {
                        $checked = ((string) $value === (string) $v)
                            ? ' checked'
                            : '';

                        echo '<label><input type="radio" name="' . $name
                            . '" value="' . $this->e($v) . '"' . $checked . '> '
                            . $this->e($text) . '</label> ';
                    }
                    break;

                case "checkbox":
                    $selectedValues = is_array($value) ? $value : [];

                    foreach ($field["options"] as $v => $text) {
                        $checked = in_array($v, $selectedValues)
                            ? ' checked'
                            : '';

                        echo '<label><input type="checkbox" name="' . $name
                            . '[]" value="' . $this->e($v) . '"' . $checked . '> '
                            . $this->e($text) . '</label> ';
                    }
                    break;

                case "password":
                    echo '<input type="password" name="' . $name . '">';
                    break;

                default:
                    echo '<input type="text" name="' . $name
                        . '" value="' . $this->e($value) . '">';
            }

            echo '</td></tr>';
        }

        echo '<tr><td colspan="2"><button type="submit">'
            . $this->e($this->submit)
            . '</button></td></tr>';

        echo '</table></form>';
    }
}
?>
