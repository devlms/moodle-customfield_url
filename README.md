# Link custom field (customfield_url)

A custom field type for courses (and anything else that uses Moodle custom fields) that only accepts real web links and shows them as a link.

- Only http and https addresses. `javascript:` and other schemes are refused.
- Optional allowed domains: limit links to your own sites (`school.edu` also allows `docs.school.edu`).
- Optional link text, for example "Open syllabus". Without it, the site name is shown.
- Links open in a new tab with `rel="noopener noreferrer"`.

Add it in Site administration > Courses > Default settings > Course custom fields > Add a new custom field > Link. Moodle 4.5 to 5.3.

Built by DevLMS: https://devlms.com
