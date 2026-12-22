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

#[\PHPUnit\Framework\Attributes\CoversClass(\customfield_url\data_controller::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(\customfield_url\field_controller::class)]
/**
 * Tests for the link course custom field.
 *
 * @package    customfield_url
 * @copyright  2026 DevLMS
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \customfield_url\data_controller
 * @covers     \customfield_url\field_controller
 */
final class url_test extends \advanced_testcase {
    public function test_check_url(): void {
        $this->assertNull(data_controller::check_url('https://school.edu/syllabus.pdf', ''));
        $this->assertNull(data_controller::check_url('http://example.com', ''));
        $this->assertNull(data_controller::check_url('', 'school.edu'), 'Empty is fine (required is core\'s job)');
        $this->assertSame('invalid', data_controller::check_url('javascript:alert(1)', ''));
        $this->assertSame('invalid', data_controller::check_url('ftp://school.edu/x', ''));
        $this->assertSame('invalid', data_controller::check_url('not a link', ''));
        $this->assertNull(data_controller::check_url('https://docs.school.edu/a', "school.edu\npartner.org"));
        $this->assertSame('domain', data_controller::check_url('https://evil.com/school.edu', 'school.edu'));
        $this->assertSame('domain', data_controller::check_url('https://school.edu.evil.com/', 'school.edu'));
    }

    /**
     * A url field on courses with the given config.
     *
     * @param array $config
     * @return field_controller
     */
    private function make_field(array $config): \core_customfield\field_controller {
        $this->resetAfterTest();
        $gen = $this->getDataGenerator()->get_plugin_generator('core_customfield');
        $cat = $gen->create_category();
        return $gen->create_field(['categoryid' => $cat->get('id'), 'type' => 'url', 'shortname' => 'syllabus',
            'configdata' => $config]);
    }

    public function test_export_is_a_safe_link_with_the_label(): void {
        $field = $this->make_field(['linktext' => 'Open syllabus']);
        $course = $this->getDataGenerator()->create_course();
        $data = $this->getDataGenerator()->get_plugin_generator('core_customfield')
            ->add_instance_data($field, $course->id, 'https://school.edu/s?a=1&b=2');
        $html = $data->export_value();
        $this->assertStringContainsString('href="https://school.edu/s?a=1&amp;b=2"', $html);
        $this->assertStringContainsString('>Open syllabus</a>', $html);
        $this->assertStringContainsString('rel="noopener noreferrer"', $html);
    }

    public function test_export_without_label_shows_the_host(): void {
        $field = $this->make_field([]);
        $course = $this->getDataGenerator()->create_course();
        $data = $this->getDataGenerator()->get_plugin_generator('core_customfield')
            ->add_instance_data($field, $course->id, 'https://www.school.edu/long/path');
        $this->assertStringContainsString('>www.school.edu</a>', $data->export_value());
    }

    public function test_form_validation_uses_the_domains(): void {
        $field = $this->make_field(['alloweddomains' => 'school.edu']);
        $data = data_controller::create(0, (object)['instanceid' => 1], $field);
        $name = 'customfield_syllabus';
        $this->assertArrayHasKey($name, $data->instance_form_validation([$name => 'https://other.org/x'], []));
        $this->assertSame([], $data->instance_form_validation([$name => 'https://school.edu/x'], []));
    }
}
