<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

namespace customfield_url;

/**
 * Values of the link type: an http(s) address, shown as a link.
 *
 * @package    customfield_url
 * @copyright  2026 DevLMS
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class data_controller extends \core_customfield\data_controller {
    /**
     * Why a value is not acceptable, or null when it is.
     *
     * @param string $url what was typed ('' is acceptable; required is checked by core)
     * @param string $domains allowed domains, one per line, or '' for any
     * @return string|null 'invalid', 'domain' or null
     */
    public static function check_url(string $url, string $domains): ?string {
        $url = trim($url);
        if ($url === '') {
            return null;
        }
        $parts = parse_url($url);
        if (
            !$parts || !in_array(strtolower($parts['scheme'] ?? ''), ['http', 'https'], true) || empty($parts['host'])
                || clean_param($url, PARAM_URL) !== $url
        ) {
            return 'invalid';
        }
        $allowed = preg_split('/[\s,;]+/', \core_text::strtolower($domains), -1, PREG_SPLIT_NO_EMPTY);
        if (!$allowed) {
            return null;
        }
        $host = \core_text::strtolower($parts['host']);
        foreach ($allowed as $domain) {
            $domain = ltrim($domain, '.');
            if ($host === $domain || str_ends_with($host, '.' . $domain)) {
                return null;
            }
        }
        return 'domain';
    }

    /**
     * Column in customfield_data that holds the value.
     *
     * @return string
     */
    public function datafield(): string {
        return 'charvalue';
    }

    /**
     * The input on the course form.
     *
     * @param \MoodleQuickForm $mform
     */
    public function instance_form_definition(\MoodleQuickForm $mform) {
        $field = $this->get_field();
        $name = $this->get_form_element_name();
        $mform->addElement('text', $name, $field->get_formatted_name(), ['size' => 60, 'type' => 'url']);
        $mform->setType($name, PARAM_RAW_TRIMMED);
        if ($field->get_configdata_property('defaultvalue')) {
            $mform->setDefault($name, $field->get_configdata_property('defaultvalue'));
        }
        if ($field->get_configdata_property('required')) {
            $mform->addRule($name, null, 'required', null, 'client');
        }
    }

    /**
     * Refuse anything that is not an http(s) link at an allowed domain.
     *
     * @param array $data
     * @param array $files
     * @return array errors
     */
    public function instance_form_validation(array $data, array $files): array {
        $errors = parent::instance_form_validation($data, $files);
        $name = $this->get_form_element_name();
        $domains = (string)$this->get_field()->get_configdata_property('alloweddomains');
        $problem = self::check_url((string)($data[$name] ?? ''), $domains);
        if ($problem === 'invalid') {
            $errors[$name] = get_string('error_invalid', 'customfield_url');
        } else if ($problem === 'domain') {
            $list = preg_split('/[\s,;]+/', trim($domains), -1, PREG_SPLIT_NO_EMPTY);
            $errors[$name] = get_string('error_domain', 'customfield_url', s(implode(', ', $list)));
        }
        return $errors;
    }

    /**
     * Default value for new courses.
     *
     * @return string
     */
    public function get_default_value() {
        return (string)$this->get_field()->get_configdata_property('defaultvalue');
    }

    /**
     * The value as a link that opens in a new tab.
     *
     * @return string|null
     */
    public function export_value() {
        $url = (string)$this->get_value();
        if ($url === '' || self::check_url($url, '') !== null) {
            return null;
        }
        $text = (string)$this->get_field()->get_configdata_property('linktext');
        $text = $text !== '' ? format_string($text, true, ['context' => $this->get_context()]) : s(parse_url($url, PHP_URL_HOST));
        return \html_writer::link(new \moodle_url($url), $text, ['target' => '_blank', 'rel' => 'noopener noreferrer']);
    }
}
