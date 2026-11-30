<?php
/**
 * Class Form: menyimpan definisi field lalu menampilkannya sebagai form HTML.
 * Tipe: text, textarea, select, radio, checkbox, password, date, number, file.
 */
class Form
{
    private $fields = [];
    private $action;
    private $submit;
    private $values = [];   // nilai yang diisi ulang (default / data lama)
    private $errors = [];   // pesan error per field

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addField($name, $label, $type = "text", $options = [], $required = false)
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date", "number", "file"];
        if (!in_array($type, $allowed, true)) $type = "text";

        $this->fields[] = [
            "name" => $name, "label" => $label, "type" => $type,
            "options" => $options, "required" => $required
        ];
    }

    // Mengisi nilai awal / mengisi ulang form (mis. dari $_POST atau database)
    public function setValues(array $values) { $this->values = $values; }

    // Menampilkan pesan error di bawah field: ['nama' => 'Nama wajib diisi']
    public function setErrors(array $errors) { $this->errors = $errors; }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    private function val($name)
    {
        return $this->values[$name] ?? "";
    }

    public function displayForm()
    {
        // Form dengan field file otomatis memakai multipart
        $multipart = false;
        foreach ($this->fields as $f) { if ($f["type"] === "file") $multipart = true; }
        echo '<form action="' . $this->e($this->action) . '" method="POST" novalidate'
           . ($multipart ? ' enctype="multipart/form-data"' : '') . '>';

        foreach ($this->fields as $f) {
            $name = $this->e($f["name"]);
            $id   = "f_" . $name;
            $req  = $f["required"] ? " required" : "";
            $star = $f["required"] ? ' <span class="req" aria-hidden="true">*</span>' : "";
            $err  = $this->errors[$f["name"]] ?? "";
            $val  = $this->val($f["name"]);
            $isGroup = in_array($f["type"], ["radio", "checkbox"], true);

            echo '<div class="field' . ($err ? ' has-error' : '') . '">';

            if ($isGroup) {
                echo '<span class="label">' . $this->e($f["label"]) . $star . '</span>';
            } else {
                echo '<label for="' . $id . '">' . $this->e($f["label"]) . $star . '</label>';
            }

            switch ($f["type"]) {
                case "textarea":
                    echo '<textarea id="' . $id . '" name="' . $name . '" rows="5"' . $req . '>'
                       . $this->e($val) . '</textarea>';
                    break;

                case "select":
                    echo '<select id="' . $id . '" name="' . $name . '"' . $req . '>';
                    foreach ($f["options"] as $v => $label) {
                        $sel = ((string)$v === (string)$val) ? " selected" : "";
                        echo '<option value="' . $this->e($v) . '"' . $sel . '>' . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;

                case "radio":
                    echo '<div class="choices">';
                    foreach ($f["options"] as $v => $label) {
                        $chk = ((string)$v === (string)$val) ? " checked" : "";
                        echo '<label><input type="radio" name="' . $name . '" value="' . $this->e($v) . '"'
                           . $chk . $req . '> ' . $this->e($label) . '</label>';
                    }
                    echo '</div>';
                    break;

                case "checkbox":
                    $picked = is_array($val) ? array_map('strval', $val) : [];
                    echo '<div class="choices">';
                    foreach ($f["options"] as $v => $label) {
                        $chk = in_array((string)$v, $picked, true) ? " checked" : "";
                        echo '<label><input type="checkbox" name="' . $name . '[]" value="' . $this->e($v) . '"'
                           . $chk . '> ' . $this->e($label) . '</label>';
                    }
                    echo '</div>';
                    break;

                case "number":
                    echo '<input type="number" min="0" id="' . $id . '" name="' . $name . '" value="'
                       . $this->e($val) . '"' . $req . '>';
                    break;

                case "file":
                    echo '<input type="file" accept="image/*" id="' . $id . '" name="' . $name . '">';
                    break;

                case "password":
                    echo '<input type="password" id="' . $id . '" name="' . $name . '"' . $req . '>';
                    break;

                case "date":
                    echo '<input type="date" id="' . $id . '" name="' . $name . '" value="'
                       . $this->e($val) . '"' . $req . '>';
                    break;

                default:
                    echo '<input type="text" id="' . $id . '" name="' . $name . '" value="'
                       . $this->e($val) . '"' . $req . '>';
            }

            if ($err) echo '<p class="error-text">' . $this->e($err) . '</p>';
            echo '</div>';
        }

        echo '<button type="submit" class="btn">' . $this->e($this->submit) . '</button>';
        echo '</form>';
    }
}
