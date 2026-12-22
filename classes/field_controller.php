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
 * Field settings for the link type: link text and allowed domains.
 *
 * @package    customfield_url
 * @copyright  2026 DevLMS
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class field_controller extends \core_customfield\field_controller {
    /** @var string Plugin type. */
    public const TYPE = 'url';

    /**
     * Add the type's settings to the field form.
     *
     * @param \MoodleQuickForm $mform
     */
    public function config_form_definition(\MoodleQuickForm $mform) {
        $mform->addElement('header', 'header_specificsettings', get_string('specificsettings', 'customfield_url'));
        $mform->setExpanded('header_specificsettings', true);

        $mform->addElement('text', 'configdata[linktext]', get_string('linktext', 'customfield_url'), ['size' => 40]);
        $mform->setType('configdata[linktext]', PARAM_TEXT);
        $mform->addHelpButton('configdata[linktext]', 'linktext', 'customfield_url');

        $mform->addElement(
            'textarea',
            'configdata[alloweddomains]',
            get_string('alloweddomains', 'customfield_url'),
            ['rows' => 3, 'cols' => 40]
        );
        $mform->setType('configdata[alloweddomains]', PARAM_TEXT);
        $mform->addHelpButton('configdata[alloweddomains]', 'alloweddomains', 'customfield_url');
    }

    /**
     * Check the default value against the field's own rules.
     *
     * @param array $data
     * @param array $files
     * @return array errors
     */
    public function config_form_validation(array $data, $files = []): array {
        $errors = parent::config_form_validation($data, $files);
        $default = (string)($data['configdata']['defaultvalue'] ?? '');
        $problem = data_controller::check_url($default, (string)($data['configdata']['alloweddomains'] ?? ''));
        if ($problem !== null) {
            $errors['configdata[defaultvalue]'] = get_string('error_invalid', 'customfield_url');
        }
        return $errors;
    }
}
