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

/**
 * Language strings.
 *
 * @package    customfield_url
 * @copyright  2026 DevLMS
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['alloweddomains'] = 'Allowed domains';
$string['alloweddomains_help'] = 'Optional. One domain per line, for example school.edu. Links must point to one of these domains or their subdomains. Leave empty to allow any web address.';
$string['error_domain'] = 'Use a link at {$a}.';
$string['error_invalid'] = 'Enter a full web address starting with https:// or http://.';
$string['linktext'] = 'Link text';
$string['linktext_help'] = 'Optional. The words shown instead of the address, for example "Open syllabus". Leave empty to show the site name.';
$string['pluginname'] = 'Link';
$string['privacy:metadata'] = 'The link field stores its value in Moodle core custom field data.';
$string['specificsettings'] = 'Link settings';
