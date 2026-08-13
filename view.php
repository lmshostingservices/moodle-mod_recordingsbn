<?php
// This file is part of Moodle - http://moodle.org/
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
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * View for mod_recordingsbn - Moodle 4.x compatible.
 *
 * This module was deprecated when BigBlueButtonBN 2.2 was released (2017).
 * Recordings are now displayed inside the BigBlueButton activity itself.
 * This view simply informs users where to find recordings.
 *
 * @package   mod_recordingsbn
 * @copyright 2011-2024 Blindside Networks Inc.
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v2 or later
 */

require_once(dirname(dirname(dirname(__FILE__))) . '/config.php');

$id = optional_param('id', 0, PARAM_INT);
$r  = optional_param('r', 0, PARAM_INT);

if ($id) {
    $cm           = get_coursemodule_from_id('recordingsbn', $id, 0, false, MUST_EXIST);
    $course       = $DB->get_record('course', ['id' => $cm->course], '*', MUST_EXIST);
    $recordingsbn = $DB->get_record('recordingsbn', ['id' => $cm->instance], '*', MUST_EXIST);
} else if ($r) {
    $recordingsbn = $DB->get_record('recordingsbn', ['id' => $r], '*', MUST_EXIST);
    $course       = $DB->get_record('course', ['id' => $recordingsbn->course], '*', MUST_EXIST);
    $cm           = get_coursemodule_from_instance('recordingsbn', $recordingsbn->id, $course->id, false, MUST_EXIST);
} else {
    throw new moodle_exception('missingparam', 'error', '', 'id');
}

require_login($course, true, $cm);

$context = context_module::instance($cm->id);
$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/mod/recordingsbn/view.php', ['id' => $cm->id]));
$PAGE->set_title(format_string($recordingsbn->name));
$PAGE->set_heading(format_string($course->fullname));

// Fire view event.
$event = \mod_recordingsbn\event\recordingsbn_resource_page_viewed::create([
    'context'  => $context,
    'objectid' => $recordingsbn->id,
]);
$event->trigger();

$ismanager = has_capability('moodle/category:manage', $context) ||
             has_capability('mod/bigbluebuttonbn:managerecordings', $context);

echo $OUTPUT->header();
echo $OUTPUT->heading(format_string($recordingsbn->name), 2);

echo $OUTPUT->notification(
    get_string($ismanager ? 'view_deprecated_msg_admin' : 'view_deprecated_msg_user', 'recordingsbn'),
    \core\output\notification::NOTIFY_WARNING
);

echo $OUTPUT->notification(
    get_string($ismanager ? 'view_deprecated_info_admin' : 'view_deprecated_info_user', 'recordingsbn'),
    \core\output\notification::NOTIFY_INFO
);

// Link to the course page so users can find the BBB activity that has recordings built in.
$courseurl = new moodle_url('/course/view.php', ['id' => $course->id]);
echo html_writer::div(
    html_writer::link($courseurl, get_string('backtocourse', 'recordingsbn', $course->fullname),
        ['class' => 'btn btn-secondary']),
    'mt-3'
);

echo $OUTPUT->footer();
