@core_course @customfield @customfield_url
Feature: Link course custom field
  In order to point learners at the right syllabus
  As a teacher
  I need a course field that only takes links to our own site and shows them as a link

  Background:
    Given the following "custom field categories" exist:
      | name    | component   | area   | itemid |
      | Details | core_course | course | 0      |
    And the following "custom fields" exist:
      | name     | category | type | shortname | configdata                                                       |
      | Syllabus | Details  | url  | syllabus  | {"linktext":"Open syllabus","alloweddomains":"school.edu","visibility":"2"} |
    And the following "courses" exist:
      | fullname | shortname | category |
      | Course 1 | C1        | 0        |

  Scenario: Only links at the allowed domain are saved and shown as a link
    Given I log in as "admin"
    And I am on "Course 1" course homepage
    And I navigate to "Settings" in current page administration
    And I expand all fieldsets
    When I set the field "Syllabus" to "https://other.org/syllabus"
    And I press "Save and display"
    Then I should see "Use a link at school.edu."
    And I set the field "Syllabus" to "https://docs.school.edu/syllabus"
    And I press "Save and display"
    And I am on site homepage
    And I am on course index
    And I should see "Open syllabus"
